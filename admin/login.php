<?php 
require_once "inc/function.php";

if (is_admin()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");
    $pass  = trim($_POST['password'] ?? "");

    if ($email === "" || $pass === "") {
        $error = "Please enter email and password";
    } else {

        $admin = authenticate_admin($email, $pass);

        if ($admin) {
            $_SESSION['admin'] = $admin;
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid login credentials";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:430px;">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-center mb-4">🔐 Admin Login</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control"
                        placeholder="admin@admin.com"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control"
                        placeholder="1234"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>