<?php
require 'inc/function.php';


$err = "";
$ok  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $pass  = trim($_POST["password"]);

    if ($name=="" || $email=="" || $pass=="") {
        $err = " Please fill in all fields.";
    } else {

        $users = get_users();

        foreach ($users as $u) {
            if ($u["email"] === $email) {
                $err = " This email is already registered.";
                include 'inc/header.php';
                exit;
            }
        }

        $new = [
            "id"       => next_id($users),
            "name"     => $name,
            "email"    => $email,
            "password" => $pass, 
            "is_admin" => false
        ];

        $users[] = $new;
        save_users($users);

        $ok = "✔ Account created successfully. You can now log in.";
    }
}

include 'inc/header.php';
?>

<h2 class="text-center my-4">Register a New Account</h2>

<?php if ($err): ?>
    <div class="alert alert-danger"><?= $err ?></div>
<?php endif; ?>

<?php if ($ok): ?>
    <div class="alert alert-success"><?= $ok ?></div>
<?php endif; ?>

<form method="post" class="card card-body col-md-6 mx-auto">
    <div class="mb-3">
        <label>Name</label>
        <input name="name" type="text" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
    </div>

    <button class="btn btn-primary w-100">Register</button>
</form>

<?php include 'inc/footer.php'; ?>