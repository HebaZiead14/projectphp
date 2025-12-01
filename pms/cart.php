<?php
require 'inc/function.php';
if(!current_user()){
    header("Location: login.php");
    exit;
}
include 'inc/header.php';

$cart = get_cart();
?>

<h2>Shopping Cart</h2>

<?php if(empty($cart)): ?>
  <div class="alert alert-info">Your cart is empty — add products from <a href="index.php">Home</a>.</div>
<?php else: ?>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Remove</th>
      </tr>
    </thead>
    <tbody>
    <?php 
    $total = 0;
    foreach($cart as $pid => $qty):
        $p = find_product($pid);
        if(!$p) continue;
        $line = $p['price'] * $qty;
        $total += $line;
    ?>
      <tr>
        <td style="width:120px">
            <img src="assets/images/<?php echo $p['image']; ?>" style="width:100px;height:70px;object-fit:cover">
        </td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo number_format($p['price'],2); ?></td>
        <td style="width:140px">
          <form action="actions/cartAction.php" method="post" class="d-flex">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
            <input type="number" name="qty" value="<?php echo $qty; ?>" min="0" class="form-control me-2">
            <button class="btn btn-primary">Save</button>
          </form>
        </td>
        <td><?php echo number_format($line,2); ?></td>
        <td>
          <form action="actions/cartAction.php" method="post">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
            <button class="btn btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="text-end"><strong>Total</strong></td>
        <td colspan="2"><strong><?php echo number_format($total,2); ?> EGP</strong></td>
      </tr>
    </tfoot>
  </table>

  <div class="d-flex justify-content-between">
    <form action="actions/cartAction.php" method="post">
      <input type="hidden" name="action" value="clear">
      <button class="btn btn-outline-danger">Clear Cart</button>
    </form>

    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
  </div>
<?php endif; ?>

<?php include 'inc/footer.php'; ?>