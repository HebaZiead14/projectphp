<?php
require_once __DIR__.'/inc/function.php';
require_admin();

$users = get_users();
if (!is_array($users)) $users = [];

include __DIR__.'/inc/header.php';
?>

<div class="container mt-4">
    <h2>Users List </h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>E-mail </th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?? '-' ?></td>
                <td><?= htmlspecialchars($u['name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                <td><?= !empty($u['is_admin']) ? "Admin" : "User" ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>