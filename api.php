<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

function respond(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function input(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}
function strval_safe($v): string { return trim((string)($v ?? '')); }

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = $_GET['action'] ?? '';
    $data = $method === 'POST' ? input() : [];

    if ($method === 'GET' && $action === 'init') {
        $products = $pdo->query("SELECT p.id,p.code,p.name,p.category,p.brand,p.cost,p.price,p.quantity AS qty,p.min_quantity AS min,COALESCE(s.name,'') AS supplier FROM products p LEFT JOIN suppliers s ON s.id=p.supplier_id WHERE p.active=1 ORDER BY p.name")->fetchAll();
        $suppliers = $pdo->query("SELECT id,name,document AS doc,phone,email,address FROM suppliers ORDER BY name")->fetchAll();
        $movements = $pdo->query("SELECT m.id,DATE_FORMAT(m.created_at,'%d/%m/%Y %H:%i') AS date,p.name AS product,m.movement_type AS type,m.quantity AS qty,m.note FROM movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 500")->fetchAll();
        respond(['ok'=>true,'products'=>$products,'suppliers'=>$suppliers,'movements'=>$movements]);
    }

    if ($method === 'POST' && $action === 'product_save') {
        $id = (int)($data['id'] ?? 0);
        $code = strval_safe($data['code'] ?? '');
        $name = strval_safe($data['name'] ?? '');
        if ($code === '' || $name === '') respond(['ok'=>false,'error'=>'Código e nome são obrigatórios.'],422);
        $cost = max(0,(float)($data['cost'] ?? 0));
        $price = max(0,(float)($data['price'] ?? 0));
        $min = max(0,(int)($data['min'] ?? 0));
        $supplierName = strval_safe($data['supplier'] ?? '');
        $supplierId = null;
        if ($supplierName !== '') {
            $q=$pdo->prepare("SELECT id FROM suppliers WHERE name=? LIMIT 1");
            $q->execute([$supplierName]); $supplierId=$q->fetchColumn() ?: null;
        }
        if ($id) {
            $q=$pdo->prepare("UPDATE products SET code=?,name=?,category=?,brand=?,supplier_id=?,cost=?,price=?,min_quantity=? WHERE id=? AND active=1");
            $q->execute([$code,$name,strval_safe($data['category']??''),strval_safe($data['brand']??''),$supplierId,$cost,$price,$min,$id]);
        } else {
            $qty=max(0,(int)($data['qty']??0));
            $q=$pdo->prepare("INSERT INTO products(code,name,category,brand,supplier_id,cost,price,quantity,min_quantity) VALUES(?,?,?,?,?,?,?,?,?)");
            $q->execute([$code,$name,strval_safe($data['category']??''),strval_safe($data['brand']??''),$supplierId,$cost,$price,$qty,$min]);
            $id=(int)$pdo->lastInsertId();
            if ($qty>0) {
                $q=$pdo->prepare("INSERT INTO movements(product_id,movement_type,quantity,previous_quantity,new_quantity,note) VALUES(?,'Entrada',?,0,?,'Saldo inicial')");
                $q->execute([$id,$qty,$qty]);
            }
        }
        respond(['ok'=>true,'message'=>'Produto salvo no MySQL.']);
    }

    if ($method === 'POST' && $action === 'product_delete') {
        $id=(int)($data['id']??0);
        $q=$pdo->prepare("UPDATE products SET active=0 WHERE id=?"); $q->execute([$id]);
        respond(['ok'=>true]);
    }

    if ($method === 'POST' && $action === 'supplier_save') {
        $id=(int)($data['id']??0); $name=strval_safe($data['name']??'');
        if($name==='') respond(['ok'=>false,'error'=>'Nome do fornecedor é obrigatório.'],422);
        $fields=[ $name, strval_safe($data['doc']??''), strval_safe($data['phone']??''), strval_safe($data['email']??''), strval_safe($data['address']??'') ];
        if($id){$q=$pdo->prepare("UPDATE suppliers SET name=?,document=?,phone=?,email=?,address=? WHERE id=?");$q->execute([...$fields,$id]);}
        else{$q=$pdo->prepare("INSERT INTO suppliers(name,document,phone,email,address) VALUES(?,?,?,?,?)");$q->execute($fields);}
        respond(['ok'=>true,'message'=>'Fornecedor salvo no MySQL.']);
    }

    if ($method === 'POST' && $action === 'supplier_delete') {
        $q=$pdo->prepare("DELETE FROM suppliers WHERE id=?");$q->execute([(int)($data['id']??0)]);
        respond(['ok'=>true]);
    }

    if ($method === 'POST' && $action === 'movement_add') {
        $productId=(int)($data['product']??0);$type=strval_safe($data['type']??'');$qty=(int)($data['qty']??0);
        if(!in_array($type,['Entrada','Saída','Ajuste'],true)||$qty<=0) respond(['ok'=>false,'error'=>'Tipo ou quantidade inválida.'],422);
        $pdo->beginTransaction();
        $q=$pdo->prepare("SELECT id,name,quantity FROM products WHERE id=? AND active=1 FOR UPDATE");$q->execute([$productId]);$p=$q->fetch();
        if(!$p){$pdo->rollBack();respond(['ok'=>false,'error'=>'Produto não encontrado.'],404);}
        $previous=(int)$p['quantity'];
        if($type==='Entrada')$new=$previous+$qty;
        elseif($type==='Saída')$new=$previous-$qty;
        else $new=$qty;
        if($new<0){$pdo->rollBack();respond(['ok'=>false,'error'=>'Estoque insuficiente. Saldo atual: '.$previous],422);}
        $q=$pdo->prepare("UPDATE products SET quantity=? WHERE id=?");$q->execute([$new,$productId]);
        $q=$pdo->prepare("INSERT INTO movements(product_id,movement_type,quantity,previous_quantity,new_quantity,note) VALUES(?,?,?,?,?,?)");
        $q->execute([$productId,$type,$qty,$previous,$new,strval_safe($data['note']??'')]);
        $pdo->commit();
        respond(['ok'=>true,'message'=>'Movimentação gravada no MySQL.']);
    }

    respond(['ok'=>false,'error'=>'Ação não reconhecida.'],404);
} catch (PDOException $e) {
    if(isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Gestor Estoque API: '.$e->getMessage());
    $msg = $e->getCode()==='23000' ? 'Código já cadastrado ou registro relacionado.' : 'Erro ao gravar no banco. Confira a conexão e as tabelas.';
    respond(['ok'=>false,'error'=>$msg],500);
} catch (Throwable $e) {
    if(isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Gestor Estoque API: '.$e->getMessage());
    respond(['ok'=>false,'error'=>'Erro interno do sistema.'],500);
}
