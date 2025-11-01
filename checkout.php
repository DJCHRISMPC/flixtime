<?php include __DIR__.'/header.php'; ?>
<h2>Checkout</h2><p class="alert">Selecione um plano em <a href="/plans.php">Planos</a> para abrir o Stripe (assinaturas).</p>
<form method="post" action="#" style="max-width:700px"><div class="form-grid">
<div><label>Nome completo</label><input required></div><div><label>Email</label><input type="email" required></div>
<div class="form-grid-full"><label>Endereço</label><input required></div><div><label>Cidade</label><input required></div><div><label>CEP</label><input required></div>
<div class="form-grid-full"><label>Observações</label><textarea rows="4"></textarea></div></div><br><button class="btn" type="submit">Salvar dados (simulado)</button></form>
<?php include __DIR__.'/footer.php'; ?>