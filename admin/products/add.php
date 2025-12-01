<?php
require_once("../inc/function.php");
require_admin();
include("../inc/header.php");

if($_SERVER['REQUEST_METHOD']==='POST'){
    $products = get_products();
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $id = next_id($products);

    $img = '';
    if(!empty($_FILES['image']['tmp_name'])){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = 'p'.$id.'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], images_folder().$img);
    }

    $products[] = [
        'id'=>$id,
        'name'=>$name,
        'price'=>$price,
        'description'=>$desc,
        'image'=>$img
    ];
    save_products($products);
    header("Location: ../index.php");
    exit;
}
?>

<h3>Add New Product</h3>
<form method="post" enctype="multipart/form-data">
<div class="mb-3">
    <label>Product Name</label>
    <input type="text" name="name" class="form-control" required>
</div>
<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" name="price" class="form-control" required>
</div>
<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control"></textarea>
</div>
<div class="mb-3">
    <label>Product Image</label>
    <input type="file" name="image" class="form-control">
</div>
<button class="btn btn-success">Save Product</button>
</form>

<?php include("../inc/footer.php"); ?>