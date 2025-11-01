<?php require_once __DIR__.'/../inc/auth.php'; require_admin(); require_once __DIR__ . '/../inc/db.php'; include __DIR__.'/../header.php'; ?>
<h2>Painel do Administrador</h2>
<div class="grid">
  <div class="card"><div class="content"><strong>Produtos</strong><p>Gerencie os planos/itens.</p><a class="btn" href="/admin/products.php">Abrir</a></div></div>
  <div class="card"><div class="content"><strong>Usuários</strong><p>Planos ativos e vencidos.</p><a class="btn" href="/admin/users.php">Abrir</a></div></div>
  <div class="card"><div class="content"><strong>Ver site</strong><p>Página inicial e planos.</p><a class="btn secondary" href="/index.php">Abrir</a></div></div>
  <div class="card"><div class="content"><strong>Sair</strong><p>Encerrar sessão.</p><a class="btn secondary" href="/admin/logout.php">Logout</a></div></div>
</div><?php include __DIR__.'/../footer.php'; ?>