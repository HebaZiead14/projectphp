<?php
require 'inc/function.php';
require_login();

$user = current_user();
$users = get_users();

$idx = null;
foreach($users as $k => $u){
    if($u['id'] == $user['id']){
        $idx = $k;
        break;
    }
}

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if(!$name || !$email){
        $error = "Name and email are required.";
    } else {
        $users[$idx]['name'] = $name;
        $users[$idx]['email'] = $email;
        $users[$idx]['phone'] = $phone;
        $users[$idx]['address'] = $address;
        save_users($users);

        $_SESSION['user'] = $users[$idx];
        $success = "Profile updated successfully!";
    }
}
?>

<?php include 'inc/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4 text-center">Edit Profile</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
</div>
<div class="mb-3">
    <label>Email</label>
    <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
</div>
<div class="mb-3">
    <label>Phone</label>
    <input name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
</div>
<div class="mb-3">
    <label>Address</label>
    <input name="address" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
</div>
        <button class="btn btn-primary">Save Changes</button>
    </form>
</div>

<?php include 'inc/footer.php'; ?>