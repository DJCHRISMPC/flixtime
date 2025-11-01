<?php require_once __DIR__.'/../inc/auth.php'; ?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login • Admin</title><link rel="stylesheet" href="/assets/css/styles.css"></head><body>
<div class="container" style="max-width:420px"><div class="brand" style="justify-content:center;margin-top:40px"><img src="/assets/logo.png" alt="logo" style="height:32px;border-radius:8px"> <strong>Admin • Flix Time</strong></div>
<?php if($_SERVER['REQUEST_METHOD']==='POST'){ $u=$_POST['user']??''; $p=$_POST['pass']??''; if(check_admin($u,$p)){ $_SESSION['admin_logged']=true; header('Location:/admin/dashboard.php'); exit; } else echo '<p class="alert" style="border-color:#4c1d1d;color:#fca5a5">Credenciais inválidas.</p>'; } ?>
<p class="alert">Padrão: <span class="kbd">admin</span>/<span class="kbd">admin123</span> (mude via env).</p>
<form method="post"><label>Usuário</label><input name="user" required><br><br><label>Senha</label><input type="password" name="pass" required><br><br><button class="btn" type="submit">Entrar</button></form>
</div></body></html>