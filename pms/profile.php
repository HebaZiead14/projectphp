<?php
require 'inc/function.php';

require_login();

$user = current_user();
?>

<?php include 'inc/header.php'; ?>

<div class="container py-4">
    <h2 class="text-center my-4">
        Welcome, <?= htmlspecialchars($user['name'] ?? 'Guest'); ?>
    </h2>
    
    <p class="text-center">
        Here you can update your account information or track your orders.
    </p>

    <div class="text-center mt-4">
        <a href="edit_profile.php" class="btn btn-primary me-2">Edit Profile</a>
        <a href="orders.php" class="btn btn-success">My Orders</a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>