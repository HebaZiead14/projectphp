<?php
require 'inc/function.php';
require_login();

$user = current_user();
$orders = get_orders();
$user_orders = array_filter($orders, function($o) use ($user){
    return $o['email'] == $user['email'];
});
?>

<?php include 'inc/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4 text-center">My Orders</h2>

    <?php if(empty($user_orders)): ?>
        <div class="alert alert-info text-center">You have no orders yet.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($user_orders as $o): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td>
                            <ul>
                            <?php foreach($o['items'] as $item): ?>
                                <li><?= htmlspecialchars($item['name']) ?> × <?= $item['qty'] ?></li>
                            <?php endforeach; ?>
                            </ul>
                        </td>
                        <td><?= number_format($o['total'],2) ?> ج.م</td>
                        <td><?= htmlspecialchars($o['status']) ?></td>
                        <td><?= $o['created_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>