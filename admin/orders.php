<?php
require_once __DIR__.'/inc/function.php';
require_admin();

$orders = get_orders();
if (!is_array($orders)) $orders = [];

include __DIR__.'/inc/header.php';
?>

<div class="container mt-4">
    <h2>Orders List</h2>
    <?php if(empty($orders)): ?>
        <div class="alert alert-info">No orders yet.</div>
    <?php else: ?>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Products</th>
                    <th>Total</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $o): ?>
                <tr>
                    <td><?= $o['id'] ?? '-' ?></td>
                    <td><?= htmlspecialchars($o['user']['name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($o['user']['email'] ?? '-') ?></td>
                    <td>
                        <?php if(!empty($o['items']) && is_array($o['items'])): ?>
                            <ul>
                                <?php foreach($o['items'] as $item): ?>
                                <li>
                                    <?= htmlspecialchars($item['name'] ?? '-') ?> × <?= (int)($item['qty'] ?? 0) ?> 
                                    (<?= number_format($item['price'] ?? 0, 2) ?> EGP)
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <ul><li>No products</li></ul>
                        <?php endif; ?>
                    </td>
                    <td><?= isset($o['total']) ? number_format($o['total'],2) : '-' ?> EGP</td>
                    <td><?= $o['date'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>