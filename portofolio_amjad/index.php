<?php
include 'admin/koneksi.php';

$queryHero = mysqli_query($koneksi, "SELECT * FROM hero LIMIT 1");
$rowHero = mysqli_fetch_assoc($queryHero);

$queryPortofolio = mysqli_query($koneksi, "SELECT * FROM portofolio ORDER BY id DESC");
$rowPortofolio = mysqli_fetch_all($queryPortofolio, MYSQLI_ASSOC);

$queryAbout = mysqli_query($koneksi, "SELECT * FROM about ORDER BY id DESC");
$rowAbout = mysqli_fetch_all($queryAbout, MYSQLI_ASSOC);

$queryTestimoni = mysqli_query($koneksi, "SELECT * FROM testimoni ORDER BY id DESC");
$rowTestimoni = mysqli_fetch_all($queryTestimoni, MYSQLI_ASSOC);

$querySkills = mysqli_query($koneksi, "SELECT * FROM skills ORDER BY id DESC");
$rowSkills = mysqli_fetch_all($querySkills, MYSQLI_ASSOC);

$queryBlog = mysqli_query($koneksi, "SELECT * FROM blog ORDER BY id DESC");
$rowBlog = mysqli_fetch_all($queryBlog, MYSQLI_ASSOC);

$queryContact = mysqli_query($koneksi, "SELECT * FROM contact ORDER BY id DESC");
$rowContact = mysqli_fetch_all($queryContact, MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Portofolio Amjad</title>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/flexslider.css" />
    <link rel="stylesheet" href="assets/fonts/icomoon/style.css" />

    <link rel="stylesheet" href="assets/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/css/style.css" />

    <link
      href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,700"
      rel="stylesheet"
    />
  </head>
  <body data-spy="scroll" data-target="#pb-navbar" data-offset="200">

	<?php include 'inc/header.php'; ?>

  <?php
        if (isset($_GET['page'])) {
            if (file_exists('content/' . $_GET['page'] . ".php")) {
                include 'content/' . $_GET['page'] . '.php';
            } else {
                include 'content/notfound.php';
            }
        } else {
            include 'content/home.php';
        }
  ?>

  <?php include 'inc/footer.php'; ?>

    <script src="assets/js/vendor/jquery.min.js"></script>
    <script src="assets/js/vendor/jquery-migrate-3.0.1.min.js"></script>
    <script src="assets/js/vendor/popper.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>

    <script src="assets/js/vendor/jquery.easing.1.3.js"></script>

    <script src="assets/js/vendor/jquery.stellar.min.js"></script>
    <script src="assets/js/vendor/jquery.waypoints.min.js"></script>

    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>
    <!-- <script src="assets/js/custom.js"></script> -->

    <!-- Google Map -->
    <!-- <script src="assets/https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    	<script src="js/google-map.js"></script> -->
  </body>
</html>
