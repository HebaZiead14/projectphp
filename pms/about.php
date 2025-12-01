<?php require_once('inc/header.php'); ?>

<!-- Header -->
<header class="bg-primary py-5" style="background-color:rgb(69 123 157) !important; border-radius: 10%;">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bolder">About Us</h1>
        <p class="lead fw-normal text-white-50 mb-0">Learn more about our mission, vision, and goals</p>
    </div>
</header>

<!-- Section: Mission & Vision -->
<section class="py-5" style="background-color:#f1faee;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="p-4 text-center border rounded shadow-sm" style="background-color:#a8dadc;">
                    <h2 style="color:#1d3557;">Our Mission</h2>
                    <p>Provide high-quality products at fair prices while delivering excellent customer service and user experience.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="p-4 text-center border rounded shadow-sm" style="background-color:#FC9C01FF;">
                    <h2 style="color:#1d3557;">Our Vision</h2>
                    <p>Continuously innovate in online shopping, expand product range, and maintain transparency and credibility with our customers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Goals -->
<section class="py-5" style="background-color:#f1faee;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color:#457b9d;">Our Goals</h2>
        </div>

        <div class="row justify-content-center g-4">
            <?php
            $goals = [
                "Provide high-quality products at fair prices.",
                "Enhance user experience through easy navigation and design.",
                "Offer fast and reliable customer service.",
                "Continuously expand product range to meet customer needs.",
                "Innovate in online shopping and introduce fresh ideas.",
                "Ensure fast and accurate order delivery.",
                "Maintain transparency and credibility with our customers."
            ];

            foreach($goals as $goal):
            ?>
            <div class="col-6 col-md-3 text-center">
                <div class="goal-circle p-4 mb-3" onclick="toggleActive(this)">
                    <?php echo $goal; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.goal-circle {
    background-color: #a8dadc;
    border-radius: 50%;
    height: 150px;
    width: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    padding: 10px;
    font-size: 14px;
    text-align: center;
}

.goal-circle:hover {
    transform: scale(1.05);
}

.goal-circle.active {
    background-color: #457b9d;
    color: #fff;
}
</style>

<script>
function toggleActive(el) {
    el.classList.toggle('active');
}
</script>

<?php require_once('inc/footer.php'); ?>