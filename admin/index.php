<?php
require_once __DIR__.'/inc/function.php'; 
require_admin(); 

include __DIR__.'/inc/header.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">Welcome to the Admin Dashboard</h2>

    <div class="row">

        <!-- Products Management -->
        <div class="col-md-4">
            <div class="card text-center shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="card-text"><?php echo count(get_products()); ?> products</p>
                    <a href="products/index.php" class="btn btn-primary">Manage Products</a>
                </div>
            </div>
        </div>

        <!-- Users Management -->
        <div class="col-md-4">
            <div class="card text-center shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="card-text"><?php echo count(get_users()); ?> users</p>
                    <a href="users.php" class="btn btn-primary">View Users</a>
                </div>
            </div>
        </div>

        <!-- Orders Management -->
        <div class="col-md-4">
            <div class="card text-center shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <p class="card-text"><?php echo count(get_orders()); ?> orders</p>
                    <a href="orders.php" class="btn btn-primary">View Orders</a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>