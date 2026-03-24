<?php

session_start();

if(!isset($_SESSION['email'])){
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; // จำหน้า
    header("Location: VerifyUser.php");
    exit();
}
?>

<?php
require('connect.php');

$sql = "SELECT * FROM sme_group_product";
$result = $conn->query($sql);
?>


<?php
$search = isset($_POST['search']) ? $_POST['search'] : '';
$sql = "SELECT * FROM sme_group_product WHERE sme_group_product_name LIKE '%$search%' ORDER BY sme_group_product_id ASC";
$result = $conn->query($sql);
?>


value="<?php echo $search; ?>"


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>AdminLTE 3 | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
 
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Messages Dropdown Menu -->

      <!-- Notifications Dropdown Menu -->
 
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>


    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="DashboardMain.php" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="DashboardMain.php" class="d-block"><?php echo $_SESSION['email']; ?></a>
        </div>
      </div>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            <a href="DashboardMain.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                แดชบอร์ด
                <span class="right badge badge-danger">New</span>
              </p>
            </a>

          </li>
          <li class="nav-item">
            <a href="pages/widgets.html" class="nav-link">
              <i class="nav-icon fas fa-shopping-basket"></i>
              <p>
                ผู้ประกอบการ
              </p>
            </a>

          <li class="nav-header">ตั้งค่าระบบ</li>
          <li class="nav-item">
            <a href="ProductViewAll.php " class="nav-link active">
              <i class="nav-icon fas fa-boxes"></i>
              <p>
                กลุ่มสินค้า
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link" onclick="logoutConfirm()">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>ออกจากระบบ</p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">จัดการข้อมูลกลุ่มสินค้า</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">จัดการข้อมูลกลุ่มสินค้า :)</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>  
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="wrapper">

  <div class="content-wrapper" style="margin-left: 0px;"> <section class="content-header">
      <div class="container-fluid">
        <!-- <h1>จัดการข้อมูลกลุ่มสินค้า</h1> -->
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <button class="btn btn-primary" onclick="addProductGroup()">
  <i class="fas fa-plus"></i> เพิ่มกลุ่มสินค้า
</button>
            
            <div class="card-tools">
              <form action="ProductViewAll.php" method="POST" class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" class="form-control" placeholder="ค้นหาชื่อกลุ่มสินค้า..." value="<?php echo $search; ?>">
                <div class="input-group-append">
                  <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                </div>
              </form>
            </div>
          </div>

          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>ชื่อกลุ่มสินค้า</th>
                  <th class="text-center">จัดการ</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>";
                        echo "<td>".$row['sme_group_product_id']."</td>";
                        echo "<td>".$row['sme_group_product_name']."</td>";
                        echo "<td class='text-center'>";
                        // 2) ปุ่มแก้ไข
                        echo "<button class='btn btn-warning btn-sm mr-1' 
onclick='editProduct(".$row['sme_group_product_id'].", \"".$row['sme_group_product_name']."\")'>
<i class='fas fa-edit mr-2'></i> แก้ไข</button>";  
                        // 3) ปุ่มลบ (มีการใช้ JavaScript confirm เพื่อความปลอดภัย)
                        echo "<button class='btn btn-danger btn-sm' onclick='deleteProduct(".$row['sme_group_product_id'].")'>
<i class='fas fa-trash mr-2'></i> ลบ</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>ไม่พบข้อมูล</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<script src="./plugins/jquery/jquery.min.js"></script>
<script src="./plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="./dist/js/adminlte.min.js"></script>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>


// ฟังก์ชันเพิ่มกลุ่มสินค้า
<script>
function addProductGroup() {
  Swal.fire({
    title: 'เพิ่มกลุ่มสินค้า',
    input: 'text',
    inputLabel: 'ชื่อกลุ่มสินค้า',
    inputPlaceholder: 'กรอกชื่อกลุ่มสินค้า...',
    showCancelButton: true,
    confirmButtonText: 'บันทึก',
    cancelButtonText: 'ยกเลิก',
    inputValidator: (value) => {
      if (!value) {
        return 'กรุณากรอกข้อมูล!';
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      // ส่งข้อมูลไป PHP
      $.ajax({
        url: 'ProductInsert.php',
        type: 'POST',
        data: {
          name: result.value
        },
        success: function(response) {
          Swal.fire({
            icon: 'success',
            title: 'เพิ่มสำเร็จ!',
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            location.reload();
          });
        }
      });
    }
  });
}
</script>

// ฟังก์ชันลบสินค้า
<script>
function deleteProduct(id) {
  Swal.fire({
    title: 'คุณแน่ใจไหม?',
    text: "ลบแล้วไม่สามารถกู้คืนได้!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'ใช่, ลบเลย!',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      
      $.ajax({
        url: 'ProductDelete.php',
        type: 'POST',
        data: { id: id },
        success: function(response) {
          Swal.fire({
            icon: 'success',
            title: 'ลบสำเร็จ!',
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            location.reload();
          });
        }
      });

    }
  });
}
</script>

// ฟังก์ชันแก้ไขสินค้า
<script>
function editProduct(id, name) {
  Swal.fire({
    title: 'แก้ไขกลุ่มสินค้า',
    input: 'text',
    inputLabel: 'ชื่อกลุ่มสินค้า',
    inputValue: name,
    showCancelButton: true,
    confirmButtonText: 'บันทึก',
    cancelButtonText: 'ยกเลิก',
    inputValidator: (value) => {
      if (!value) {
        return 'กรุณากรอกข้อมูล!';
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {

      $.ajax({
        url: 'ProductUpdate.php',
        type: 'POST',
        data: {
          id: id,
          name: result.value
        },
        success: function(response) {
          Swal.fire({
            icon: 'success',
            title: 'แก้ไขสำเร็จ!',
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            location.reload();
          });
        }
      });

    }
  });
}
</script>

<script>
  function logoutConfirm() {
  Swal.fire({
    title: 'ออกจากระบบ?',
    text: "คุณต้องการออกจากระบบใช่ไหม",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'ใช่, ออกจากระบบ',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {

      Swal.fire({
        title: 'กำลังออกจากระบบ...',
        timer: 1000,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        }
      }).then(() => {
        window.location.href = "logout.php";
      });

    }
  });
}
</script>

</body>
</html>
