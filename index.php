<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <title>Saya Gaming</title>
    <link href="asset/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/fontawesome.css">
    <link rel="stylesheet" href="asset/css/templatemo-lugx-gaming.css">
    <link rel="stylesheet" href="asset/css/owl.css">
    <link rel="stylesheet" href="asset/css/animate.css">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="asset/css/menu-header.css">
    <link rel="stylesheet" href="asset/css/registration.css">
  </head>
  <body>
    <?php
      ob_start();
      session_start();
      require_once('lib/paginator.php');
      include_once("lib/coreFunction.php");
      $f = new CoreFunction();
      require_once('config/path.php');
    ?>

    <?php
      require_once('partial/header.php');
    ?>

    <?php
      require_once('config/route.php');
      if(!isset($_GET['page'])) {
        $page = "";
      } else {
        $page = $_GET['page'];
      }
      foreach($route as $r => $val) {
        if($r == $page) {
          require_once($val);
        }
      }
    ?>

    <?php
      require_once('partial/footer.php');
    ?>

    <script src="asset/jquery/jquery.min.js"></script>
    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
    <script src="asset/js/isotope.min.js"></script>
    <script src="asset/js/owl-carousel.js"></script>
    <script src="asset/js/counter.js"></script>
    <script src="asset/js/custom.js"></script>
  </body>
</html>
<?php ob_end_flush(); ?>