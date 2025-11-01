<?php require_once __DIR__.'/inc/db.php'; require_once __DIR__.'/inc/auth.php'; require_login_user(); include __DIR__.'/header.php';
$uid = current_user_id();
$u = $pdo->prepare('SELECT id,name,email FROM users WHERE id=?'); $u->execute([$uid]); $user=$u->fetch(PDO::FETCH_ASSOC);
$s = $pdo->prepare('SELECT * FROM subscriptions WHERE user_id=? ORDER BY id DESC LIMIT 1'); $s->execute([$uid]); $sub=$s->fetch(PDO::FETCH_ASSOC);
?>
<h2>Minha Conta</h2>
<div class="grid">
  <div class="card"><div class="content"><div class="badge">Perfil</div><strong><?php echo h($user['name']); ?></strong><span style="color:#c9c9c9"><?php echo h($user['email']); ?></span><a class="btn" style="margin-top:10px" href="/account_edit.php">Editar nome</a></div></div>
  <div class="card"><div class="content"><div class="badge">Plano atual</div>
    <?php if($sub): ?><p>Plano: <strong><?php echo h($sub['plan']); ?></strong></p><p>Status: <strong><?php echo h($sub['status']); ?></strong></p><p>Início: <?php echo h($sub['start_date'] ?? '-'); ?> • Fim: <?php echo h($sub['end_date'] ?? '-'); ?></p>
    <?php else: ?><p>Você ainda não possui um plano. <a href="/plans.php">Assine agora</a>.</p><?php endif; ?>
    <hr><p>Baixe nosso app oficial para assistir. <a class="btn secondary" href="#">Baixar App</a></p>
    <p class="alert">Observação: <strong>os planos não alteram o login</strong>. Seu acesso é seu email + senha.</p>
  </div></div>
</div><?php include __DIR__.'/footer.php'; ?>