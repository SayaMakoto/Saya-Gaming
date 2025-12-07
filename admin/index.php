<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Star Admin2</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="asset/vendors/feather/feather.css">
  <link rel="stylesheet" href="asset/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="asset/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="asset/vendors/typicons/typicons.css">
  <link rel="stylesheet" href="asset/vendors/simple-line-icons/css/simple-line-icons.css">
  <link rel="stylesheet" href="asset/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="asset/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="asset/js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="asset/css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="asset/images/favicon.png" />
</head>

<body>
  <div class="container-scroller">
    <?php
      error_reporting(E_ALL);
      ini_set('display_errors', 1);
      session_start();
      if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: ../index.php?page=login');
        exit;
      }
      include_once("../lib/coreFunction.php");
      $f = new CoreFunction();
      include_once("../lib/db.php");
      require_once('../config/path.php');
      require_once('../lib/paginator.php');
      require_once('../config/route_admin.php');
      require_once('partial/header.php');
    ?>

    <!-- Bắt đầu wrapper chính -->
    <div class="container-fluid page-body-wrapper">
      <?php require_once('partial/settings-panel.php'); ?>
      <?php require_once('partial/sidebar.php'); ?>

      <!-- MAIN PANEL -->
      <div class="main-panel">
        <div class="content-wrapper">
          <?php
            $page = isset($_GET['page']) ? $_GET['page'] : '';
            if ($page == '') {
              require_once('pages/home.php');
            } else {
              if (isset($route[$page])) {
                require_once(__DIR__ . '/' . $route[$page]);
              } else {
                echo "<h4>Trang bạn yêu cầu không tồn tại.</h4>";
              }
            }
          ?>
        </div>

        <!-- FOOTER -->
        <?php require_once('partial/footer.php'); ?>
      </div>
      <!-- End main-panel -->

    </div>
    <!-- End container-fluid page-body-wrapper -->
  </div>
  <!-- End container-scroller -->

  <!-- plugins:js -->
  <script src="asset/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="asset/vendors/chart.js/Chart.min.js"></script>
  <script src="asset/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
  <script src="asset/vendors/progressbar.js/progressbar.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="asset/js/off-canvas.js"></script>
  <script src="asset/js/hoverable-collapse.js"></script>
  <script src="asset/js/template.js"></script>
  <script src="asset/js/settings.js"></script>
  <script src="asset/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="asset/js/dashboard.js"></script>
  <script src="asset/js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page -->
</body>
</html>
