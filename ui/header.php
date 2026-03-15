<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
<style>
    /* Override the default background color for the sidebar */
    .main-sidebar {
      background-color: #ffc107 !important; /* Yellow */
    }
    .main-sidebar .nav-link,
    .main-sidebar .brand-text,
    .main-sidebar .user-panel .info a {
      color: #ffffff !important; /* White text */
    }

    /* Adjust color for icons in the sidebar */
    .main-sidebar .nav-icon {
      color: #ffffff !important; /* White icons */
    }

    /* Change text color on hover */
    .main-sidebar .nav-link:hover {
      color: #ffffff !important; /* Keep text white on hover */
    }
  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LLJ Apparel | SYSTEMS</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="../plugins/sweetalert2/sweetalert2.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="../plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-yellow navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
  
      </li>
      <li class="nav-item d-none d-sm-inline-block">
       
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->
           
      </li>
      <!-- Notifications Dropdown Menu -->
     
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="topRightMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-th-large"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="topRightMenu">
        <a href="registration.php" class="dropdown-item">
            <i class="nav-icon far fa-plus-square"></i> Registration
        </a>
        <a href="changepassword.php" class="dropdown-item">
            <i class="nav-icon fas fa-user-lock"></i> Change Password
        </a>
        <a href="logout.php" class="dropdown-item">
            <i class="nav-icon fas fa-sign-out-alt"></i> Log Out
        </a>
    </div>
</li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar elevation-4">
    <!-- Brand Logo -->
   <a href="index.php" class="brand-link">
      <img src="../dist/img/lljlogo.jpg" class="brand-image img-circle elevation-3" style="opacity: 2.0">
      <span class="brand-text font-weight-light">LLJ APPAREL </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar-light">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/dancyl.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">ADMIN</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
         
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
               
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="category.php" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Category
                
              </p>
            </a>
          </li>

         <!-- Add New Dropdown -->
<li class="nav-item dropdown">
    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <i class="nav-icon fas fa-plus"></i>
        <p>
            Add New
            <i class="right fas fa-angle-down"></i>
        </p>
    </a>
    <div class="dropdown-menu">
        <a href="addproduct.php" class="dropdown-item">
            <i class="fas fa-box nav-icon"></i> Add Product
        </a>
        <a href="addcustomer.php" class="dropdown-item">
            <i class="fas fa-user nav-icon"></i> Add Customer
        </a>
    </div>
</li>

<!-- Reports Dropdown -->
<li class="nav-item dropdown">
    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <i class="nav-icon fas fa-file-alt"></i>
        <p>
            Reports
            <i class="right fas fa-angle-down"></i>
        </p>
    </a>
    <div class="dropdown-menu">
        <a href="productlist.php" class="dropdown-item">
            <i class="nav-icon fas fa-edit"></i> Product List
        </a>
        <a href="orderlist.php" class="dropdown-item">
            <i class="nav-icon fas fa-list"></i> Order List
        </a>
        <a href="return.php" class="dropdown-item">
            <i class="nav-icon fas fa-minus"></i> Returns
        </a>
    </div>
</li>

<li class="nav-item">
            <a href="pos.php" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
               Job Order
                
              </p>
            </a>
          </li>



        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>