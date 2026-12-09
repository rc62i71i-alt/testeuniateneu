<?php
declare(strict_types=1);
session_start();
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gestor Estoque Pro</title>
<style>
:root{--bg:#f3f6fb;--panel:#fff;--ink:#172033;--muted:#68758b;--line:#e5eaf2;--blue:#2457d6;--blue2:#eaf0ff;--green:#16865b;--red:#c43d4b;--amber:#a96a08;--nav:#111d35}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.45 Inter,system-ui,Segoe UI,Arial,sans-serif}.app{display:grid;grid-template-columns:245px 1fr;min-height:100vh}.sidebar{background:var(--nav);color:white;padding:24px 16px;display:flex;flex-direction:column;gap:22px}.brand{font-size:19px;font-weight:800;padding:4px 10px}.brand span{color:#85a8ff}.nav{display:grid;gap:7px}.nav button{border:0;background:transparent;color:#c7d2e7;text-align:left;padding:12px;border-radius:10px;font-size:14px;cursor:pointer}.nav button.active,.nav button:hover{background:#263958;color:white}.side-note{margin-top:auto;color:#9cabc5;font-size:12px;padding:10px}.main{padding:26px;max-width:1600px;width:100%;margin:auto}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:24px}.top h1{font-size:25px;margin:0}.top p{color:var(--muted);margin:5px 0 0}.badge{background:#e8f7ef;color:var(--green);padding:7px 11px;border-radius:20px;font-weight:700;font-size:12px}.page{display:none}.page.active{display:block}.cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:18px}.card,.box{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:18px;box-shadow:0 3px 12px #17203308}.card .label{color:var(--muted);font-size:13px}.card .value{font-size:27px;font-weight:800;margin-top:7px}.card .hint{font-size:12px;color:var(--muted);margin-top:4px}.grid2{display:grid;grid-template-columns:1.2fr .8fr;gap:16px}.box h2{font-size:16px;margin:0 0 14px}.toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap}.toolbar h2{margin:0}.actions{display:flex;gap:8px;flex-wrap:wrap}button,.btn{cursor:pointer;border:0;border-radius:9px;padding:10px 13px;font-weight:650;font-size:13px}.primary{background:var(--blue);color:white}.secondary{background:var(--blue2);color:var(--blue)}.danger{background:#fff0f1;color:var(--red)}.plain{background:#f1f4f8;color:#344158}input,select,textarea{width:100%;border:1px solid #dce3ee;border-radius:9px;padding:10px 11px;font:inherit;background:white;color:var(--ink)}input:focus,select:focus,textarea:focus{outline:2px solid #d4e0ff;border-color:var(--blue)}.search{max-width:280px}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:650px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid var(--line);white-space:nowrap}th{color:var(--muted);font-size:12px;font-weight:700;background:#fafbfd}td{font-size:13px}.pill{padding:4px 8px;border-radius:20px;font-size:11px;font-weight:700}.ok{background:#e7f7ef;color:var(--green)}.low{background:#fff4df;color:var(--amber)}.zero{background:#ffeaec;color:var(--red)}.muted{color:var(--muted)}.empty{text-align:center;padding:28px;color:var(--muted)}.barrow{display:grid;grid-template-columns:120px 1fr 45px;gap:10px;align-items:center;margin:13px 0;font-size:12px}.bar{height:9px;background:#edf1f7;border-radius:10px;overflow:hidden}.bar i{display:block;height:100%;background:var(--blue);border-radius:10px}.formgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}.field label{display:block;font-size:12px;font-weight:700;color:#56647b;margin-bottom:5px}.field.full{grid-column:1/-1}.modal{position:fixed;inset:0;background:#10182788;display:none;align-items:center;justify-content:center;padding:18px;z-index:5}.modal.open{display:flex}.dialog{background:white;border-radius:16px;padding:22px;width:min(650px,100%);max-height:92vh;overflow:auto}.dialoghead{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}.dialoghead h2{margin:0;font-size:19px}.close{background:#f1f3f7}.formactions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}.notice{padding:12px 14px;background:#fff8e8;border:1px solid #f3dfb4;border-radius:10px;color:#79520e;margin-bottom:16px;font-size:12px}.small{font-size:12px}.reportline{display:flex;justify-content:space-between;padding:11px 0;border-bottom:1px solid var(--line)}.foot{margin-top:20px;color:var(--muted);font-size:11px;text-align:center}
@media(max-width:900px){.app{grid-template-columns:1fr}.sidebar{padding:12px;gap:10px}.brand{padding:5px}.nav{display:flex;overflow:auto}.nav button{white-space:nowrap;padding:9px}.side-note{display:none}.main{padding:17px}.cards{grid-template-columns:repeat(2,1fr)}.grid2{grid-template-columns:1fr}}
@media(max-width:520px){.cards{grid-template-columns:1fr 1fr;gap:9px}.card{padding:13px}.card .value{font-size:21px}.top h1{font-size:21px}.formgrid{grid-template-columns:1fr}.field.full{grid-column:auto}.search{max-width:none;width:100%}}
</style>
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="brand">Gestor <span>Estoque Pro</span></div>
  <nav class="nav">
    <button class="active" data-page="dashboard">▦ &nbsp; Visão geral</button>
    <button data-page="products">▣ &nbsp; Produtos</button>
    <button data-page="movements">⇄ &nbsp; Movimentações</button>
    <button data-page="suppliers">♙ &nbsp; Fornecedores</button>
    <button data-page="reports">▤ &nbsp; Relatórios</button>
    <button data-page="backup">⚙ &nbsp; Backup e dados</button>
  </nav>
  <div class="side-note">Controle simples e organizado do seu estoque.</div>
</aside>
<main class="main">
<header class="top"><div><h1 id="pageTitle">Visão geral</h1><p id="today"></p></div><span class="badge">● MySQL conectado</span></header>

<section class="page active" id="dashboard">
 <div class="cards">
  <div class="card"><div class="label">Produtos cadastrados</div><div class="value" id="kProducts">0</div><div class="hint">Itens diferentes</div></div>
  <div class="card"><div class="label">Unidades em estoque</div><div class="value" id="kUnits">0</div><div class="hint">Soma das quantidades</div></div>
  <div class="card"><div class="label">Estoque baixo</div><div class="value" id="kLow">0</div><div class="hint">No mínimo ou abaixo</div></div>
  <div class="card"><div class="label">Valor de custo</div><div class="value" id="kValue">R$ 0,00</div><div class="hint">Custo × quantidade</div></div>
 </div>
 <div class="grid2">
  <div class="box"><h2>Movimentações recentes</h2><div class="tablewrap"><table><thead><tr><th>Data</th><th>Produto</th><th>Tipo</th><th>Qtd.</th></tr></thead><tbody id="recentRows"></tbody></table></div></div>
  <div class="box"><h2>Produtos que precisam de atenção</h2><div id="lowList"></div></div>
 </div>
</section>

<section class="page" id="products">
 <div class="box">
  <div class="toolbar"><h2>Cadastro de produtos</h2><div class="actions"><input class="search" id="productSearch" placeholder="Buscar por nome ou código..."><button class="primary" onclick="openProduct()">+ Novo produto</button></div></div>
  <div class="tablewrap"><table><thead><tr><th>Código</th><th>Produto</th><th>Categoria</th><th>Custo</th><th>Venda</th><th>Estoque</th><th>Status</th><th>Ações</th></tr></thead><tbody id="productRows"></tbody></table></div>
 </div>
</section>

<section class="page" id="movements">
 <div class="box">
  <div class="toolbar"><h2>Histórico de movimentações</h2><div class="actions"><select id="movementFilter" style="width:auto"><option value="all">Todas</option><option value="Entrada">Entradas</option><option value="Saída">Saídas</option><option value="Ajuste">Ajustes</option></select><button class="primary" onclick="openMovement()">+ Registrar movimentação</button></div></div>
  <div class="tablewrap"><table><thead><tr><th>Data e hora</th><th>Produto</th><th>Tipo</th><th>Quantidade</th><th>Observação</th></tr></thead><tbody id="movementRows"></tbody></table></div>
 </div>
</section>

<section class="page" id="suppliers">
 <div class="box">
  <div class="toolbar"><h2>Fornecedores</h2><div class="actions"><input class="search" id="supplierSearch" placeholder="Buscar fornecedor..."><button class="primary" onclick="openSupplier()">+ Novo fornecedor</button></div></div>
  <div class="tablewrap"><table><thead><tr><th>Nome</th><th>Documento</th><th>Telefone</th><th>E-mail</th><th>Ações</th></tr></thead><tbody id="supplierRows"></tbody></table></div>
 </div>
</section>

<section class="page" id="reports">
 <div class="box"><div class="toolbar"><h2>Relatórios do estoque</h2><button class="secondary" onclick="exportCSV()">⇩ Exportar produtos CSV</button></div>
 <div class="reportline"><span>Quantidade de produtos diferentes</span><strong id="rProducts">0</strong></div>
 <div class="reportline"><span>Total de unidades</span><strong id="rUnits">0</strong></div>
 <div class="reportline"><span>Valor total a preço de custo</span><strong id="rCost">R$ 0,00</strong></div>
 <div class="reportline"><span>Valor potencial a preço de venda</span><strong id="rSale">R$ 0,00</strong></div>
 <div class="reportline"><span>Produtos abaixo do estoque mínimo</span><strong id="rLow">0</strong></div>
 <h2 style="margin-top:24px">Inventário</h2><div class="tablewrap"><table><thead><tr><th>Código</th><th>Produto</th><th>Quantidade</th><th>Custo total</th><th>Venda total</th></tr></thead><tbody id="inventoryRows"></tbody></table></div>
 </div>
</section>

<section class="page" id="backup">
 <div class="box">
  <h2>Backup e restauração</h2>
  <div class="notice">Os dados desta versão ficam armazenados neste navegador e neste dispositivo. Exporte backups regularmente. Limpar os dados do navegador pode apagar seu estoque.</div>
  <div class="actions"><button class="primary" onclick="backup()">Baixar backup completo (JSON)</button><label class="btn secondary" for="restoreFile">Restaurar backup<input id="restoreFile" type="file" accept=".json,application/json" style="display:none" onchange="restore(event)"></label><button class="danger" onclick="clearData()">Apagar todos os dados</button></div>
  <p class="muted small" style="margin-top:18px">Para uso por várias pessoas, em diferentes computadores, será necessário publicar uma versão com servidor, banco de dados central e autenticação.</p>
 </div>
</section>
<div class="foot">Gestor Estoque Pro • Seus dados permanecem no navegador deste dispositivo.</div>
</main></div>

<div class="modal" id="modal"><div class="dialog"><div class="dialoghead"><h2 id="modalTitle">Cadastro</h2><button class="close" onclick="closeModal()">✕</button></div><div id="modalBody"></div></div></div>
<script>
const $=id=>document.getElementById(id);
const money=n=>(Number(n)||0).toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let products=[],movements=[],suppliers=[];
async function api(action,data=null){
 const opts=data===null?{headers:{'Accept':'application/json'}}:{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(data)};
 const res=await fetch('api.php?action='+encodeURIComponent(action),opts);
 let out;try{out=await res.json()}catch{throw new Error('Resposta inválida do servidor. Confira PHP e api.php.')}
 if(!res.ok||!out.ok)throw new Error(out.error||'Não foi possível concluir a operação.');
 return out;
}
function dateNow(){return new Date().toLocaleString('pt-BR')}
$('today').textContent=new Date().toLocaleDateString('pt-BR',{weekday:'long',day:'2-digit',month:'long',year:'numeric'});
document.querySelectorAll('.nav button').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('.nav button').forEach(x=>x.classList.remove('active'));document.querySelectorAll('.page').forEach(x=>x.classList.remove('active'));b.classList.add('active');$(b.dataset.page).classList.add('active');$('pageTitle').textContent=b.textContent.replace(/^[▦▣⇄♙▤⚙]\s*/,'').trim();render()}));
function openModal(title,html){$('modalTitle').textContent=title;$('modalBody').innerHTML=html;$('modal').classList.add('open')}
function closeModal(){$('modal').classList.remove('open')}
$('modal').addEventListener('click',e=>{if(e.target===$('modal'))closeModal()});
async function refresh(){const d=await api('init');products=d.products;movements=d.movements;suppliers=d.suppliers;render()}
async function saveAndRefresh(message){await refresh();if(message)alert(message)}
function openProduct(id=null){
 const p=products.find(x=>String(x.id)===String(id))||{code:'',name:'',category:'',brand:'',supplier:'',cost:0,price:0,qty:0,min:0};
 openModal(id?'Editar produto':'Novo produto',`<form id="productForm" class="formgrid">
 <div class="field"><label>Código / SKU *</label><input name="code" required value="${esc(p.code)}"></div><div class="field"><label>Nome do produto *</label><input name="name" required value="${esc(p.name)}"></div>
 <div class="field"><label>Categoria</label><input name="category" value="${esc(p.category)}"></div><div class="field"><label>Marca</label><input name="brand" value="${esc(p.brand)}"></div>
 <div class="field"><label>Fornecedor</label><select name="supplier"><option value="">Selecione</option>${suppliers.map(s=>`<option ${p.supplier===s.name?'selected':''}>${esc(s.name)}</option>`).join('')}</select></div>
 <div class="field"><label>Preço de custo (R$)</label><input name="cost" type="number" min="0" step=".01" value="${p.cost}"></div>
 <div class="field"><label>Preço de venda (R$)</label><input name="price" type="number" min="0" step=".01" value="${p.price}"></div><div class="field"><label>Quantidade inicial</label><input name="qty" type="number" min="0" step="1" value="${p.qty}" ${id?'disabled':''}></div>
 <div class="field"><label>Estoque mínimo</label><input name="min" type="number" min="0" step="1" value="${p.min}"></div>
 <div class="formactions field full"><button type="button" class="plain" onclick="closeModal()">Cancelar</button><button class="primary">Salvar produto</button></div></form>`);
 $('productForm').onsubmit=async e=>{e.preventDefault();let d=Object.fromEntries(new FormData(e.target));d.id=id||null;try{await api('product_save',d);closeModal();await saveAndRefresh('Produto gravado com sucesso no banco MySQL.')}catch(err){alert(err.message)}};
}
async function deleteProduct(id){if(!confirm('Excluir este produto? O histórico será mantido.'))return;try{await api('product_delete',{id});await refresh()}catch(e){alert(e.message)}}
function status(p){return p.qty<=0?'<span class="pill zero">Sem estoque</span>':p.qty<=p.min?'<span class="pill low">Estoque baixo</span>':'<span class="pill ok">Normal</span>'}
function renderProducts(){let q=$('productSearch').value.toLowerCase();$('productRows').innerHTML=products.filter(p=>(p.name+' '+p.code+' '+p.category).toLowerCase().includes(q)).map(p=>`<tr><td>${esc(p.code)}</td><td><strong>${esc(p.name)}</strong><br><span class="muted small">${esc(p.brand)}</span></td><td>${esc(p.category||'—')}</td><td>${money(p.cost)}</td><td>${money(p.price)}</td><td>${p.qty}</td><td>${status(p)}</td><td><button class="secondary" onclick="openProduct(${p.id})">Editar</button> <button class="danger" onclick="deleteProduct(${p.id})">Excluir</button></td></tr>`).join('')||'<tr><td colspan="8" class="empty">Nenhum produto cadastrado.</td></tr>'}
function openMovement(){if(!products.length){alert('Cadastre um produto primeiro.');return}
 openModal('Registrar movimentação',`<form id="moveForm" class="formgrid"><div class="field full"><label>Produto *</label><select name="product" required>${products.map(p=>`<option value="${p.id}">${esc(p.code)} — ${esc(p.name)} (saldo: ${p.qty})</option>`).join('')}</select></div><div class="field"><label>Tipo *</label><select name="type"><option>Entrada</option><option>Saída</option><option>Ajuste</option></select></div><div class="field"><label>Quantidade *</label><input name="qty" type="number" min="1" step="1" required></div><div class="field full"><label>Observação</label><input name="note" placeholder="Ex.: compra, venda, perda, inventário..."></div><div class="formactions field full"><button type="button" class="plain" onclick="closeModal()">Cancelar</button><button class="primary">Registrar</button></div></form>`);
 $('moveForm').onsubmit=async e=>{e.preventDefault();let d=Object.fromEntries(new FormData(e.target));try{await api('movement_add',d);closeModal();await saveAndRefresh('Movimentação gravada no MySQL.')}catch(err){alert(err.message)}}
}
function renderMovements(){let f=$('movementFilter').value;$('movementRows').innerHTML=movements.filter(m=>f==='all'||m.type===f).map(m=>`<tr><td>${esc(m.date)}</td><td>${esc(m.product)}</td><td><span class="pill ${m.type==='Entrada'?'ok':m.type==='Saída'?'low':'zero'}">${esc(m.type)}</span></td><td>${m.qty}</td><td>${esc(m.note||'—')}</td></tr>`).join('')||'<tr><td colspan="5" class="empty">Nenhuma movimentação registrada.</td></tr>'}
function openSupplier(id=null){let s=suppliers.find(x=>String(x.id)===String(id))||{name:'',doc:'',phone:'',email:'',address:''};openModal(id?'Editar fornecedor':'Novo fornecedor',`<form id="supplierForm" class="formgrid"><div class="field full"><label>Nome / Razão social *</label><input name="name" required value="${esc(s.name)}"></div><div class="field"><label>CPF / CNPJ</label><input name="doc" value="${esc(s.doc)}"></div><div class="field"><label>Telefone</label><input name="phone" value="${esc(s.phone)}"></div><div class="field"><label>E-mail</label><input name="email" type="email" value="${esc(s.email)}"></div><div class="field"><label>Endereço</label><input name="address" value="${esc(s.address)}"></div><div class="formactions field full"><button type="button" class="plain" onclick="closeModal()">Cancelar</button><button class="primary">Salvar fornecedor</button></div></form>`);$('supplierForm').onsubmit=async e=>{e.preventDefault();let d=Object.fromEntries(new FormData(e.target));d.id=id||null;try{await api('supplier_save',d);closeModal();await saveAndRefresh('Fornecedor gravado no MySQL.')}catch(err){alert(err.message)}}}
async function deleteSupplier(id){if(!confirm('Excluir fornecedor?'))return;try{await api('supplier_delete',{id});await refresh()}catch(e){alert(e.message)}}
function renderSuppliers(){let q=$('supplierSearch').value.toLowerCase();$('supplierRows').innerHTML=suppliers.filter(s=>(s.name+' '+s.doc).toLowerCase().includes(q)).map(s=>`<tr><td><strong>${esc(s.name)}</strong></td><td>${esc(s.doc||'—')}</td><td>${esc(s.phone||'—')}</td><td>${esc(s.email||'—')}</td><td><button class="secondary" onclick="openSupplier(${s.id})">Editar</button> <button class="danger" onclick="deleteSupplier(${s.id})">Excluir</button></td></tr>`).join('')||'<tr><td colspan="5" class="empty">Nenhum fornecedor cadastrado.</td></tr>'}
function renderDashboard(){let units=products.reduce((a,p)=>a+Number(p.qty),0),low=products.filter(p=>Number(p.qty)<=Number(p.min)),value=products.reduce((a,p)=>a+p.qty*p.cost,0);$('kProducts').textContent=products.length;$('kUnits').textContent=units;$('kLow').textContent=low.length;$('kValue').textContent=money(value);$('recentRows').innerHTML=movements.slice(0,7).map(m=>`<tr><td>${esc(m.date)}</td><td>${esc(m.product)}</td><td>${esc(m.type)}</td><td>${m.qty}</td></tr>`).join('')||'<tr><td colspan="4" class="empty">Sem movimentações.</td></tr>';$('lowList').innerHTML=low.slice(0,8).map(p=>`<div class="reportline"><span>${esc(p.name)}</span><strong>${p.qty} / mín. ${p.min}</strong></div>`).join('')||'<p class="muted">Tudo certo! Nenhum produto abaixo do mínimo.</p>'}
function renderReports(){let units=products.reduce((a,p)=>a+Number(p.qty),0),cost=products.reduce((a,p)=>a+p.qty*p.cost,0),sale=products.reduce((a,p)=>a+p.qty*p.price,0);$('rProducts').textContent=products.length;$('rUnits').textContent=units;$('rCost').textContent=money(cost);$('rSale').textContent=money(sale);$('rLow').textContent=products.filter(p=>Number(p.qty)<=Number(p.min)).length;$('inventoryRows').innerHTML=products.map(p=>`<tr><td>${esc(p.code)}</td><td>${esc(p.name)}</td><td>${p.qty}</td><td>${money(p.qty*p.cost)}</td><td>${money(p.qty*p.price)}</td></tr>`).join('')||'<tr><td colspan="5" class="empty">Sem produtos.</td></tr>'}
function render(){renderDashboard();renderProducts();renderMovements();renderSuppliers();renderReports()}
$('productSearch').addEventListener('input',renderProducts);$('supplierSearch').addEventListener('input',renderSuppliers);$('movementFilter').addEventListener('change',renderMovements);
function download(name,content,type){let a=document.createElement('a'),u=URL.createObjectURL(new Blob([content],{type}));a.href=u;a.download=name;a.click();URL.revokeObjectURL(u)}
async function backup(){try{let d=await api('init');download('backup-gestor-estoque.json',JSON.stringify(d,null,2),'application/json')}catch(e){alert(e.message)}}
function restore(e){alert('A restauração de backup para o MySQL ainda não está habilitada nesta versão. Faça backup pelo phpMyAdmin.');e.target.value=''}
function clearData(){alert('Por segurança, a exclusão total deve ser feita pelo phpMyAdmin após um backup.')}
function exportCSV(){let rows=[['Código','Produto','Categoria','Custo','Venda','Quantidade','Estoque mínimo','Fornecedor'],...products.map(p=>[p.code,p.name,p.category,p.cost,p.price,p.qty,p.min,p.supplier])];let csv='\ufeff'+rows.map(r=>r.map(v=>'"'+String(v??'').replace(/"/g,'""')+'"').join(';')).join('\r\n');download('inventario-estoque.csv',csv,'text/csv;charset=utf-8')}
refresh().catch(e=>{alert('Não foi possível carregar os dados do MySQL: '+e.message);console.error(e)});
</script>
</body></html>