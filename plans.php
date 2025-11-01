<?php require_once __DIR__.'/inc/db.php'; include __DIR__.'/header.php'; ?>
<h2>Planos</h2><p class="badge">Todos os recursos, só alterando tempo de contrato</p>
<div class="grid">
<?php foreach ([['Mensal','mensal','STRIPE_PRICE_ID_MONTHLY','Cobrança mês a mês.'],['Trimestral','trimestral','STRIPE_PRICE_ID_QUARTERLY','Cobrança a cada 3 meses.'],['Semestral','semestral','STRIPE_PRICE_ID_SEMESTER','Cobrança a cada 6 meses.']] as $plano): list($title,$slug,$env,$desc) = $plano; ?>
  <div class="card">
    <img src="https://picsum.photos/seed/<?php echo h($slug); ?>/800/450" alt="<?php echo h($title); ?>">
    <div class="content">
      <div class="badge">Plano <?php echo h($title); ?></div>
      <p style="color:#c9c9c9"><?php echo h($desc); ?></p>
      <?php $priceId = getenv($env) ?: ''; if($priceId): ?>
        <form method="post" action="/create_checkout.php"><input type="hidden" name="price_id" value="<?php echo h($priceId); ?>"><button class="btn" type="submit">Assinar <?php echo h($title); ?> (Stripe)</button></form>
      <?php else: ?><p class="alert">Defina a variável de ambiente<span class="kbd"><?php echo h($env); ?></span> para habilitar o Checkout Stripe deste plano.</p><?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include __DIR__.'/footer.php'; ?>