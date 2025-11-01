<?php require_once __DIR__.'/../inc/auth.php'; require_admin(); require_once __DIR__.'/../inc/db.php'; include __DIR__.'/../header.php';
$id = (int)($_GET['id'] ?? 0);
$u=$pdo->prepare('SELECT id,name,email FROM users WHERE id=?'); $u->execute([$id]); $user=$u->fetch(PDO::FETCH_ASSOC);
$s=$pdo->prepare('SELECT * FROM subscriptions WHERE user_id=? ORDER BY id DESC LIMIT 1'); $s->execute([$id]); $sub=$s->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'){ $plan=$_POST['plan'] ?? 'mensal'; $status=$_POST['status'] ?? 'ativo'; $start=$_POST['start_date'] ?? null; $end=$_POST['end_date'] ?? null;
  if($sub){ $pdo->prepare('UPDATE subscriptions SET plan=?,status=?,start_date=?,end_date=? WHERE id=?')->execute([$plan,$status,$start,$end,$sub['id']]); }
  else { $pdo->prepare('INSERT INTO subscriptions (user_id,plan,status,start_date,end_date) VALUES (?,?,?,?,?)')->execute([$id,$plan,$status,$start,$end]); }
  header('Location:/admin/users.php'); exit; } ?>
<h2>Gerenciar Usuário</h2><?php if(!$user){ echo '<p class="alert">Usuário não encontrado.</p>'; include __DIR__.'/../footer.php'; exit; } ?>
<div class="card" style="max-width:720px"><div class="content"><div class="badge">Dados do usuário</div><p><strong><?php echo h($user['name']); ?></strong><br><?php echo h($user['email']); ?></p><hr>
<form method="post"><div class="form-grid">
  <div><label>Plano</label><select name="plan"><?php foreach(['mensal'=>'Mensal','trimestral'=>'Trimestral','semestral'=>'Semestral'] as $k=>$v): ?><option value="<?php echo h($k); ?>" <?php echo ($sub && $sub['plan']===$k)?'selected':''; ?>><?php echo h($v); ?></option><?php endforeach; ?></select></div>
  <div><label>Status</label><select name="status"><?php foreach(['ativo'=>'Ativo','vencido'=>'Vencido'] as $k=>$v): ?><option value="<?php echo h($k); ?>" <?php echo ($sub && $sub['status']===$k)?'selected':''; ?>><?php echo h($v); ?></option><?php endforeach; ?></select></div>
  <div><label>Início</label><input name="start_date" type="date" value="<?php echo h($sub['start_date'] ?? ''); ?>"></div>
  <div><label>Fim</label><input name="end_date" type="date" value="<?php echo h($sub['end_date'] ?? ''); ?>"></div>
</div><br><button class="btn" type="submit">Salvar</button> <a class="btn secondary" href="/admin/users.php">Voltar</a></form>
</div></div><?php include __DIR__.'/../footer.php'; ?>