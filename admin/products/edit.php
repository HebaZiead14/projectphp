<?php
require_once("../inc/function.php");
require_admin();
include("../inc/header.php");

$id = (int)($_GET['id'] ?? 0);
$products = get_products();
$found = null;
$idx = null;
foreach($products as $k=>$p){
    if($p['id']==$id){ $found=$p; $idx=$k; break; }
}
if(!$found){ header("Location: ../index.php"); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $img = $found['image'];

    if(!empty($_FILES['image']['tmp_name'])){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = 'p'.$id.'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], images_folder().$img);
    }

    $products[$idx] = ['id'=>$id,'name'=>$name,'price'=>$price,'description'=>$desc,'image'=>$img];
    save_products($products);
    header("Location: ../index.php");
    exit;
}
?>

<h3>Edit Product</h3>
<form method="post" enctype="multipart/form-data">
<div class="mb-3">
    <label>Product Name</label>
    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($found['name']); ?>" required>
</div>
<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $found['price']; ?>" required>
</div>
<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control"><?php echo htmlspecialchars($found['description']); ?></textarea>
</div>
<div class="mb-3">
    <label>Product Image</label>
    <input type="file" name="image" class="form-control">
    <?php if(!empty($found['image'])): ?>
      <img src="../../pms/assets/images/<?php echo $found['image']; ?>" style="max-width:100px;margin-top:5px;">
    <?php endif; ?>
</div>
<button class="btn btn-primary">Save Changes</button>
</form>

<?php include("../inc/footer.php"); ?>