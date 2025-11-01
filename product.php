<?php require_once __DIR__.'/inc/db.php'; include __DIR__.'/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id=?'); $stmt->execute([$id]); $p=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$p){ echo '<p class="alert">Produto não encontrado.</p>'; include __DIR__.'/footer.php'; exit; } ?>
<div class="card" style="max-width:900px;margin:auto"><img src="<?php echo h($p['image_url']); ?>" alt="Plano" style="height:320px"><div class="content"><div class="badge">Plano</div><h2><?php echo h($p['name']); ?></h2><div class="price" style="font-size:22px"><?php echo money($p['price']); ?>/mês</div><p style="color:#c9c9c9"><?php echo nl2br(h($p['description'])); ?></p></div></div>
<?php include __DIR__.'/footer.php'; ?>