<?php
// Make sure the session is started on the Home page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main>
    <h1>Home</h1> 

    
<!-- welcome blurb about the company -->
    <div class="card">
        <h3>Welcome to Black Sheep Mods</h3>
        <p>Black Sheep Mods is a New Zealand-based automotive accessories company dedicated to providing high-quality, stylish, and functional upgrades for a wide range of vehicles. We specialise in aftermarket modifications such as spoilers, body kits, performance parts, and interior enhancements, catering to both everyday drivers and automotive enthusiasts. </p>
        <br>
        <p>Our mission is to combine innovative design with durable craftsmanship, ensuring each product not only looks impressive but also performs reliably. With a strong focus on customer satisfaction, we offer expert advice, fast delivery across New Zealand, and a commitment to helping our clients personalise their vehicles while maintaining safety and quality standards.</p>
    </div>

    <h1> Our Business </h1>

    <?php
    // call gallery to show my images
        include("functions.php");
        make_gallery("company");
    ?>
</main>


<div class="right">
    <?php include 'topbar.php'; ?>

    <!-- team profile section -->
    <div class="right-content">
        <h2>Our People</h2>
        <div class="card profile-card">

                <div class="profile-photo">
                <img src="../images/jayden.png" alt="">
            </div>
            <p>Jayden Holdaway - Chief Executive Officer</p>
                <div class="profile-photo">
                <img src="../images/shail.png" alt="">
            </div>
            <p>Shail Shah - Director of Finance</p>
                <div class="profile-photo">
                <img src="../images/ollie.png" alt="">
            </div>
            <p>Ollie Thorpe - Director of Human Resources</p>
            <div class="profile-photo">
                <img src="../images/sachin.png" alt="">
            </div>
            <p>Sachin Tiwari - Director of Logistics and Manufacturing</p>
            <div class="profile-photo">
                <img src="../images/finn.png" alt="">
            </div>
            <p>Finn Wilson - Director of Sales and Marketing</p>
            <div class="profile-photo">
                <img src="../images/brody.png" alt="">
            </div>
            <p>Brody Sutcliffe - Director of Information Technology</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
