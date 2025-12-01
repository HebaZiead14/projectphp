<?php
require 'inc/function.php';
include 'inc/header.php';

$order_id = $_GET['order_id'] ?? '';

echo "<div class='alert alert-success'>Your order #". htmlspecialchars($order_id) ." has been received — Thank you!</div>";
echo '<a href="index.php" class="btn btn-primary">Back to Home</a>';

include 'inc/footer.php';
?>