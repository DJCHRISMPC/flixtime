<?php require_once __DIR__.'/inc/functions.php'; require_once __DIR__.'/inc/auth.php'; ?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>FLIX TIME</title><link rel="icon" href="/assets/logo.png"><link rel="stylesheet" href="/assets/css/styles.css"></head><body>
<header class="header"><div class="container header-inner">
  <a class="brand" href="/index.php" title="Voltar para a página inicial"><img src="/assets/logo.png" alt="logo"><span>Flix Time</span></a>
  <nav class="nav">
    <a href="/index.php">Início</a><a href="/plans.php">Planos</a><a href="/cart.php">Carrinho</a>
    <?php if(is_logged_in()): ?><a href="/account.php">Minha Conta</a><a href="/logout.php">Sair</a><?php else: ?><a href="/login.php">Entrar</a><a href="/register.php">Criar conta</a><?php endif; ?>
    <a href="/admin/dashboard.php">Admin</a>
  </nav>
</div></header><main class="container">