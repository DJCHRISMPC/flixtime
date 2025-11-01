<?php require_once __DIR__ . '/inc/db.php';
include __DIR__ . '/header.php';
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($action === 'add' && $id) {
  $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
  header('Location:/cart.php');
  exit;
}
if ($action === 'remove' && $id) {
  unset($_SESSION['cart'][$id]);
  header('Location:/cart.php');
  exit;
}
$items = [];
$total = 0;
if ($_SESSION['cart']) {
  $in = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
  $rows = $pdo->query("SELECT * FROM products WHERE id IN ($in)")->fetchAll(PDO::FETCH_ASSOC);
  foreach ($rows as $r) {
    $qty = $_SESSION['cart'][$r['id']];
    $sub = $qty * (float)$r['price'];
    $total += $sub;
    $items[] = ['p' => $r, 'qty' => $qty, 'subtotal' => $sub];
  }
}

?>
<h2>Seu Carrinho</h2>
<?php if (!$items): ?>
  <p class="alert">Carrinho vazio. <a class="btn secondary" href="/index.php">Ver planos</a></p>
<?php else: ?>
  <table class="table">
    <tr>
      <th>Plano</th>
      <th>Preço</th>
      <th>Qtd</th>
      <th>Subtotal</th>
      <th></th>
    </tr>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?php echo h($it['p']['name']); ?></td>
        <td><?php echo money($it['p']['price']); ?></td>
        <td><?php echo (int)$it['qty']; ?></td>
        <td><?php echo money($it['subtotal']); ?></td>
        <td><a class="btn secondary" href="/cart.php?action=remove&id=<?php echo (int)$it['p']['id']; ?>">Remover</a></td>
      </tr>
    <?php endforeach; ?>
    <tr>
      <th colspan="3" style="text-align:right">Total</th>
      <th><?php echo money($total); ?></th>
      <th></th>
    </tr>
  </table>
  <div style="display:flex;gap:10px;margin-top:10px">
    <a class="btn" href="/checkout.php">Finalizar compra</a>
    <a class="btn secondary" href="/index.php">Continuar comprando</a>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>