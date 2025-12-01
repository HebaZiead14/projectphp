<?php require_once('function.php'); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ background:#f8f9fa; }
.navbar{ background:#ff4f72; }
.navbar-brand, .nav-link{ color:#fff!important; font-weight:600; }
footer{ background:#ff4f72; color:#fff; padding:10px 0; margin-top:30px; }
.card-img-top{ height:180px; object-fit:cover; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🌸 Admin Dashboard</a>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/hi/admin/products/add.php">Add Product</a></li>
        <li class="nav-item"><a class="nav-link" href="/hi/admin/logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4"></div>