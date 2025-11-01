<?php require_once __DIR__.'/../inc/auth.php'; require_admin(); require_once __DIR__.'/../inc/db.php'; include __DIR__.'/../header.php';
$id = isset($_GET['id'])?(int)$_GET['id']:0;
if(isset($_GET['delete']) && $id){ $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]); header('Location:/admin/products.php'); exit; }
$name=$description=$image_url=''; $price=0; $active=1;
if($id){ $p=$pdo->prepare('SELECT * FROM products WHERE id=?'); $p->execute([$id]); if($row=$p->fetch(PDO::FETCH_ASSOC)){ $name=$row['name']; $description=$row['description']; $price=$row['price']; $image_url=$row['image_url']; $active=$row['active']; } }
if($_SERVER['REQUEST_METHOD']==='POST'){ $name=$_POST['name']??''; $description=$_POST['description']??''; $price=(float)($_POST['price']??0); $image_url=$_POST['image_url']??''; $active=isset($_POST['active'])?1:0;
  if($id){ $pdo->prepare('UPDATE products SET name=?,description=?,price=?,image_url=?,active=? WHERE id=?')->execute([$name,$description,$price,$image_url,$active,$id]); }
  else { $pdo->prepare('INSERT INTO products (name,description,price,image_url,active) VALUES (?,?,?,?,?)')->execute([$name,$description,$price,$image_url,$active]); $id=(int)$pdo->lastInsertId(); }
  header('Location:/admin/products.php'); exit; } ?>
<h2><?php echo $id?'Editar':'Novo'; ?> Produto</h2>
<form method="post" style="max-width:800px"><div class="form-grid">
  <div class="form-grid-full"><label>Nome</label><input name="name" value="<?php echo h($name); ?>" required></div>
  <div><label>Preço (R$)</label><input name="price" type="number" step="0.01" value="<?php echo h($price); ?>" required></div>
  <div><label>Ativo</label><input type="checkbox" name="active" <?php echo $active?'checked':''; ?>></div>
  <div class="form-grid-full"><label>URL da Imagem</label><input name="image_url" value="<?php echo h($image_url); ?>"></div>
  <div class="form-grid-full"><label>Descrição</label><textarea name="description" rows="6"><?php echo h($description); ?></textarea></div>
</div><br><button class="btn" type="submit">Salvar</button> <a class="btn secondary" href="/admin/products.php">Cancelar</a></form>
<?php include __DIR__.'/../footer.php'; ?>