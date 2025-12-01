<?php require_once __DIR__.'/function.php'; ?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>🌸 Rose Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background:#fff8f8; }
    .navbar{ background:#ff4f72; }
    .navbar-brand, .nav-link{ color:#fff!important; font-weight:600; }
    footer{ background:#ff4f72; color:#fff; padding:18px 0; margin-top:30px; }
    .card-img-top{ height:220px; object-fit:cover; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🌸 Rose Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon" style="background:#fff;padding:6px;border-radius:3px"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item">
            <a class="nav-link" href="cart.php">
                🛒 Cart (<?php echo array_sum(array_values($_SESSION['cart'] ?? [])) ?: 0; ?>)
            </a>
        </li>

        <?php if(current_user()): ?>
        <li class="nav-item">
            <a class="nav-link" href="profile.php">
                Hello, <?= htmlspecialchars(current_user()['name'] ?? '') ?>
            </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="actions/logout.php">Logout</a></li>
        <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4"></div>