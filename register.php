<?php require_once __DIR__.'/inc/db.php'; require_once __DIR__.'/inc/auth.php'; include __DIR__.'/header.php';
$err=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??''; $confirm=$_POST['confirm']??'';
  if($pass!==$confirm){ $err='As senhas não conferem.'; }
  elseif(strlen($pass)<6){ $err='A senha deve ter pelo menos 6 caracteres.'; }
  elseif(!$name||!$email){ $err='Preencha todos os campos.'; }
  else { try{ $hash=password_hash($pass,PASSWORD_BCRYPT); $stmt=$pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)'); $stmt->execute([$name,$email,$hash]); $_SESSION['user_id']=(int)$pdo->lastInsertId(); header('Location: /account.php'); exit; } catch(Exception $e){ $err='Email já cadastrado.'; } } }
?>
<h2>Criar Conta</h2><?php if($err): ?><p class="alert" style="border-color:#4c1d1d;color:#fca5a5"><?php echo h($err); ?></p><?php endif; ?>
<form method="post" style="max-width:520px"><div class="form-grid">
<div class="form-grid-full"><label>Nome</label><input name="name" required></div><div class="form-grid-full"><label>Email</label><input name="email" type="email" required></div>
<div><label>Senha</label><input type="password" name="password" required></div><div><label>Confirmar Senha</label><input type="password" name="confirm" required></div></div><br>
<button class="btn" type="submit">Criar</button></form><?php include __DIR__.'/footer.php'; ?>