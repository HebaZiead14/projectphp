<?php
require 'inc/function.php';

if(!current_user()){
    header("Location: login.php");
    exit;
}
if(empty(get_cart())){ 
    header('Location: cart.php'); 
    exit; 
}

$users = get_users();
$user = current_user();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    $cart = get_cart();
    $products = get_products();
    $items = [];
    $total = 0;
    foreach($cart as $pid=>$qty){
        $p = find_product($pid);
        if(!$p) continue;
        $items[] = ['id'=>$p['id'],'name'=>$p['name'],'price'=>$p['price'],'qty'=>$qty];
        $total += $p['price'] * $qty;
    }

    $orders = get_orders();
    $oid = next_id($orders);
    $orders[] = [
      'id'=>$oid,
      'name'=>$name,
      'email'=>$email,
      'address'=>$address,
      'phone'=>$phone,
      'notes'=>$notes,
      'items'=>$items,
      'total'=>$total,
      'status'=>'Pending',
      'created_at'=>date('c')
    ];
    save_orders($orders);
    clear_cart();
    header("Location: success.php?order_id={$oid}");
    exit;
}

include 'inc/header.php';
?>

<h2>Checkout</h2>
<form method="post">
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
  </div>
  <div class="mb-3">
    <label>Address</label>
    <input name="address" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone Number</label>
    <input name="phone" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Notes</label>
    <textarea name="notes" class="form-control"></textarea>
  </div>

  <button class="btn btn-success">Place Order</button>
</form>

<?php include 'inc/footer.php'; ?>