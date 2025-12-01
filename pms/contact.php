<?php
require 'inc/function.php';
if(!current_user()){
    header("Location: login.php");
    exit;
}
include 'inc/header.php';
?>

<h2 class="my-4 text-center">Contact Us</h2>

<?php if(isset($_GET['success'])): ?>
  <div class="alert alert-success text-center">Your message has been sent successfully </div>
<?php elseif(isset($_GET['error'])): ?>
  <div class="alert alert-danger text-center">Error! Please make sure all fields are filled </div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <form action="actions/save_contact.php" method="post" class="card card-body shadow-sm">
      <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Message</label>
        <textarea name="message" class="form-control" rows="5" required></textarea>
      </div>
      <button class="btn btn-primary w-100">Send</button>
    </form>
  </div>
</div>

<?php include 'inc/footer.php'; ?>