<?php
require 'inc/function.php';
require_login(); 


$products = get_products();

include 'inc/header.php';
?>
<div class="row mb-3" style="width:100%;">
  <div class="col-12">
    <div class="p-4 rounded-3 text-center hero-section" 
         style="background-image: url('assets/images/t.gif'); 
                background-size: cover; 
                background-position: center; 
                color: white;
                height: 600px">
      <h1 style="padding: 260px 0; color: #f52750;">Welcome to Rose Shop</h1>
      <!-- <p class="lead">The most beautiful flower bouquets for gifts and occasions</p> -->
    </div>
  </div>
</div>

<div class="row" style="margin-top:50px;">
  <?php foreach($products as $p): ?>
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">

        <?php 
          $productImages = $p['images'] ?? ($p['image'] ? [$p['image']] : []);
        ?>
        <?php if(!empty($productImages)): ?>
          <div id="carousel<?php echo $p['id']; ?>" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <?php foreach($productImages as $index => $img): ?>
                <div class="carousel-item <?php echo $index===0 ? 'active' : ''; ?>">
                  <img src="assets/images/<?php echo htmlspecialchars($img); ?>" class="d-block w-100 card-img-top" alt="">
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $p['id']; ?>" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $p['id']; ?>" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        <?php else: ?>
          <img src="assets/images/placeholder.png" class="card-img-top" alt="">
        <?php endif; ?>

        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($p['name']); ?></h5>
          <p class="card-text text-muted"><?= htmlspecialchars($p['description'] ?? ''); ?></p>
          <p class="mb-2">Price: <strong><?= number_format($p['price'],2); ?> EGP</strong></p>

          <form action="actions/cartAction.php" method="post" class="d-grid gap-2">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
            <button class="btn btn-success">Add to Cart</button>
          </form>
        </div>

      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'inc/footer.php'; ?>

<style>
.card-img-top {
    height: 250px;
    object-fit: cover;
}
.card {
    max-width: 320px;
    margin: 0 auto;
}
.hero-section h1 {
    font-size: 3rem;
}
</style>