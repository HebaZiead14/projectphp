<?php
require 'inc/function.php'; 

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $pass  = trim($_POST["password"]);

    $users = get_users();

    foreach ($users as $u) {
        if ($u["email"] === $email && $u["password"] === $pass && (!isset($u["is_admin"]) || $u["is_admin"] == false)) {
            $_SESSION["user"] = $u;
            header("Location: index.php");
            exit;
        }
    }

    $err = "Invalid email or password";
}

include 'inc/header.php';
?>

<h2 class="text-center my-4">Login</h2>

<?php if ($err): ?>
    <div class="alert alert-danger text-center"><?= $err ?></div>
<?php endif; ?>

<form method="post" class="card card-body col-md-6 mx-auto">
    <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
    </div>

    <button class="btn btn-primary w-100">Login</button>
</form>

<?php include 'inc/footer.php'; ?>