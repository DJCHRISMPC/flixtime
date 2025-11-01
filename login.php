<?php require_once __DIR__.'/inc/db.php'; require_once __DIR__.'/inc/auth.php'; include __DIR__.'/header.php';
$err=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??''; $u=$pdo->prepare('SELECT * FROM users WHERE email=?'); $u->execute([$email]); $user=$u->fetch(PDO::FETCH_ASSOC); if($user && password_verify($pass,$user['password_hash'])){ $_SESSION['user_id']=$user['id']; header('Location:/account.php'); exit; } else {$err='Credenciais inválidas.';} }
?>
<h2>Entrar</h2><?php if($err): ?><p class="alert" style="border-color:#4c1d1d;color:#fca5a5"><?php echo h($err); ?></p><?php endif; ?>
<form method="post" style="max-width:420px"><div class="form-grid">
<div class="form-grid-full"><label>Email</label><input name="email" type="email" required></div><div class="form-grid-full"><label>Senha</label><input type="password" name="password" required></div></div><br>
<button class="btn" type="submit">Entrar</button></form><?php include __DIR__.'/footer.php'; ?>