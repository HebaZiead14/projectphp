<?php
require_once("../inc/function.php");
require_admin();
include("../inc/header.php");

$products = get_products();
?>

<h3>Products List</h3>
<a href="add.php" class="btn btn-success mb-3">Add New Product</a>

<table class="table table-striped table-bordered">
<thead>
<tr>
<th>#ID</th>
<th>Name</th>
<th>Price</th>
<th>Image</th>
<th>Description</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($products as $p): ?>
<tr>
<td><?php echo $p['id']; ?></td>
<td><?php echo htmlspecialchars($p['name']); ?></td>
<td><?php echo number_format($p['price'],2); ?></td>
<td>
<?php if(!empty($p['image'])): ?>
<img src="../../pms/assets/images/<?php echo $p['image']; ?>" style="max-width:80px;">
<?php endif; ?>
</td>
<td><?php echo htmlspecialchars($p['description'] ?? ''); ?></td>
<td>
<a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php include("../inc/footer.php"); ?>