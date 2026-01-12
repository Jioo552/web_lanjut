<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}

// KONEKSI DATABASE
include "../conf/config.php";

// QUERY DATA STATISTIK
$total_pets = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pets"))['total'];
$total_coins = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(coin_amount) as total FROM coins"))['total'] ?? 0;
$items_sold = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(quantity) as total FROM order_items"))['total'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) as total FROM orders"))['total'] ?? 0;

// QUERY TOP PETS
$top_pets_query = "SELECT p.id, p.name, p.image, p.price, SUM(oi.quantity) as sold 
                   FROM order_items oi 
                   JOIN pets p ON oi.pet_id = p.id 
                   GROUP BY p.id 
                   ORDER BY sold DESC 
                   LIMIT 3";
$top_pets_result = mysqli_query($koneksi, $top_pets_query);

// QUERY DATA UNTUK CHART (contoh dummy data)
$sales_labels = ['January', 'February', 'March', 'April', 'May', 'June', 'July'];
$sales_pets = [65, 59, 80, 81, 56, 55, 90];
$sales_coins = [28, 48, 40, 19, 86, 27, 45];
$sales_items = [35, 25, 60, 45, 70, 50, 75];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Grow a Garden Store | Dashboard</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="../assets/img/logo-blue.ico" type="image/x-icon">
  
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <style>
    :root {
      --primary-green: #4CAF50;
      --secondary-green: #8BC34A;
      --dark-green: #2E7D32;
      --light-green: #E8F5E9;
    }
    
    .bg-green {
      background-color: var(--primary-green) !important;
    }
    
    .bg-light-green {
      background-color: var(--light-green) !important;
    }
    
    .text-green {
      color: var(--primary-green) !important;
    }
    
    .brand-link {
      background-color: var(--dark-green) !important;
    }
    
    .brand-link .brand-text {
      font-weight: 600;
    }
    
    .main-sidebar {
      background-color: var(--dark-green) !important;
    }
    
    .nav-sidebar > .nav-item > .nav-link.active {
      background-color: var(--primary-green);
    }
    
    .nav-treeview > .nav-item > .nav-link.active {
      background-color: rgba(255,255,255,0.1);
    }
    
    .btn-green {
      background-color: var(--primary-green);
      border-color: var(--primary-green);
      color: white;
    }
    
    .btn-green:hover {
      background-color: var(--dark-green);
      border-color: var(--dark-green);
      color: white;
    }
    
    .leaf-bg {
      position: absolute;
      bottom: 0;
      right: 0;
      opacity: 0.05;
      font-size: 20rem;
      z-index: 0;
    }
    
    .garden-icon {
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
      font-size: 1.2rem;
    }
    
    .card-green {
      border-top: 3px solid var(--primary-green);
    }
    
    .info-box-green {
      background-color: var(--light-green);
      border-left: 4px solid var(--primary-green);
    }
    
    .content-header {
      background-color: white;
      border-bottom: 1px solid #dee2e6;
    }
    
    .welcome-banner {
      background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
      color: white;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      position: relative;
      overflow: hidden;
    }
    
    .welcome-banner::before {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100px;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><path d="M0,20 Q25,0 50,20 Q75,0 100,20 Z" fill="white" opacity="0.1"/></svg>') bottom center no-repeat;
      background-size: 100% 100%;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Dashboard</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="logout.php" role="button">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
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
    <a href="index.php" class="brand-link text-center">
      <span class="brand-text font-weight-light">Grow a Garden Store</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $_SESSION['user']['nama']; ?></a>
          <small><?php echo ucfirst($_SESSION['user']['role']); ?></small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="index.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="pets.php" class="nav-link">
              <i class="nav-icon fas fa-paw"></i>
              <p>Pets</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="coins.php" class="nav-link">
              <i class="nav-icon fas fa-coins"></i>
              <p>Coins</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="items.php" class="nav-link">
              <i class="nav-icon fas fa-seedling"></i>
              <p>Other Items</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="reports.php" class="nav-link">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Reports</p>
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
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Welcome banner -->
        <div class="welcome-banner">
          <div class="row">
            <div class="col-md-8">
              <h3>Welcome back, <?php echo $_SESSION['user']['nama']; ?>!</h3>
              <p class="mb-0">Manage your Roblox Grow a Garden Store inventory and track your sales performance.</p>
            </div>
            <div class="col-md-4 text-right">
              <i class="fas fa-leaf fa-4x"></i>
            </div>
          </div>
        </div>
        
        <!-- Info boxes -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-paw"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Total Pets</span>
                <span class="info-box-number"><?php echo $total_pets; ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-coins"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Coins Sold</span>
                <span class="info-box-number"><?php echo number_format($total_coins); ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-shopping-cart"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Items Sold</span>
                <span class="info-box-number"><?php echo number_format($items_sold); ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-dollar-sign"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Total Revenue</span>
                <span class="info-box-number">$<?php echo number_format($total_revenue, 2); ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <div class="col-md-8">
            <!-- Sales chart -->
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Sales Report</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="chart">
                  <canvas id="salesChart" height="250" style="height: 250px;"></canvas>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- Top selling pets -->
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Top Selling Pets</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-2 pr-2">
                  <?php while($pet = mysqli_fetch_assoc($top_pets_result)): ?>
                  <li class="item">
                    <div class="product-img">
                      <img src="dist/img/pets/<?= $pet['image'] ?>" alt="Product Image" class="img-size-50">
                    </div>
                    <div class="product-info">
                      <a href="javascript:void(0)" class="product-title">
                        <?= $pet['name'] ?>
                        <span class="badge badge-success float-right">$<?= number_format($pet['price'], 2) ?></span>
                      </a>
                      <span class="text-green">
                        <i class="fas fa-chart-line mr-1"></i> <?= $pet['sold'] ?> sold
                      </span>
                    </div>
                  </li>
                  <?php endwhile; ?>
                </ul>
              </div>
              <!-- /.card-body -->
              <div class="card-footer text-center">
                <a href="pets.php" class="btn btn-green btn-sm">View All Pets</a>
              </div>
              <!-- /.card-footer -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->

          <div class="col-md-4">
            <!-- Recent activity -->
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Recent Activity</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <i class="fas fa-shopping-cart text-green mr-2"></i>
                    5 new orders received
                    <span class="float-right text-muted text-sm">3 mins ago</span>
                  </li>
                  <li class="list-group-item">
                    <i class="fas fa-user text-green mr-2"></i>
                    New customer registered: RobloxUser123
                    <span class="float-right text-muted text-sm">1 hour ago</span>
                  </li>
                  <li class="list-group-item">
                    <i class="fas fa-coins text-green mr-2"></i>
                    500 Coins package sold
                    <span class="float-right text-muted text-sm">2 hours ago</span>
                  </li>
                  <li class="list-group-item">
                    <i class="fas fa-tag text-green mr-2"></i>
                    New pet added: Emerald Turtle
                    <span class="float-right text-muted text-sm">4 hours ago</span>
                  </li>
                  <li class="list-group-item">
                    <i class="fas fa-star text-green mr-2"></i>
                    Received 5-star review from GamerPro99
                    <span class="float-right text-muted text-sm">1 day ago</span>
                  </li>
                </ul>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- Popular items -->
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Popular Items</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <ul class="nav nav-pills flex-column">
                  <li class="nav-item active">
                    <a href="#" class="nav-link">
                      <i class="fas fa-paw mr-2"></i> Golden Dragon
                      <span class="float-right text-green">
                        <i class="fas fa-arrow-up text-sm"></i>
                        12%
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="fas fa-coins mr-2"></i> 1000 Coins Pack
                      <span class="float-right text-green">
                        <i class="fas fa-arrow-up text-sm"></i> 4%
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="fas fa-seedling mr-2"></i> Magic Fertilizer
                      <span class="float-right text-green">
                        <i class="fas fa-arrow-up text-sm"></i> 8%
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="fas fa-paw mr-2"></i> Rainbow Unicorn
                      <span class="float-right text-green">
                        <i class="fas fa-arrow-up text-sm"></i> 7%
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="fas fa-gem mr-2"></i> Diamond Watering Can
                      <span class="float-right text-green">
                        <i class="fas fa-arrow-up text-sm"></i> 5%
                      </span>
                    </a>
                  </li>
                </ul>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y'); ?> Grow a Garden Store.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>

<!-- PAGE PLUGINS -->
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>

<script>
  $(function () {
    // Sales chart
    var salesChartCanvas = document.getElementById('salesChart').getContext('2d');
    
    var salesChartData = {
      labels: <?php echo json_encode($sales_labels); ?>,
      datasets: [
        {
          label: 'Pets',
          backgroundColor: 'rgba(76, 175, 80, 0.5)',
          borderColor: 'rgba(76, 175, 80, 1)',
          pointRadius: 5,
          pointBackgroundColor: 'rgba(76, 175, 80, 1)',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: 'rgba(76, 175, 80, 1)',
          data: <?php echo json_encode($sales_pets); ?>
        },
        {
          label: 'Coins',
          backgroundColor: 'rgba(255, 193, 7, 0.5)',
          borderColor: 'rgba(255, 193, 7, 1)',
          pointRadius: 5,
          pointBackgroundColor: 'rgba(255, 193, 7, 1)',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: 'rgba(255, 193, 7, 1)',
          data: <?php echo json_encode($sales_coins); ?>
        },
        {
          label: 'Other Items',
          backgroundColor: 'rgba(33, 150, 243, 0.5)',
          borderColor: 'rgba(33, 150, 243, 1)',
          pointRadius: 5,
          pointBackgroundColor: 'rgba(33, 150, 243, 1)',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: 'rgba(33, 150, 243, 1)',
          data: <?php echo json_encode($sales_items); ?>
        }
      ]
    };
    
    var salesChartOptions = {
      maintainAspectRatio: false,
      responsive: true,
      legend: {
        display: true,
        position: 'top',
      },
      scales: {
        xAxes: [{
          gridLines: {
            display: false,
          }
        }],
        yAxes: [{
          gridLines: {
            display: true,
          },
          ticks: {
            beginAtZero: true,
          }
        }]
      }
    };
    
    // This will get the first returned node in the jQuery collection.
    new Chart(salesChartCanvas, {
      type: 'line',
      data: salesChartData,
      options: salesChartOptions
    });
  });
</script>
</body>
</html>