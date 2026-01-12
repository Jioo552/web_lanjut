<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}

include "../conf/config.php";

// Check if user is admin
$is_admin = ($_SESSION['user']['role'] == 'admin');

// Set default date range (last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

// Handle date filter
if (isset($_GET['filter'])) {
    $start_date = mysqli_real_escape_string($koneksi, $_GET['start_date']);
    $end_date = mysqli_real_escape_string($koneksi, $_GET['end_date']);
}

// Get sales data
$sales_query = "SELECT DATE(o.created_at) as date, 
                SUM(o.total) as total_sales, 
                COUNT(o.id) as order_count,
                SUM(oi.quantity) as items_sold
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
                GROUP BY DATE(o.created_at)
                ORDER BY date ASC";
$sales_result = mysqli_query($koneksi, $sales_query);

// Get coin sales data
$coin_sales_query = "SELECT DATE(created_at) as date, 
                     SUM(total) as total_sales, 
                     COUNT(id) as order_count
                     FROM coin_orders
                     WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
                     GROUP BY DATE(created_at)
                     ORDER BY date ASC";
$coin_sales_result = mysqli_query($koneksi, $coin_sales_query);

// Get top selling pets
$top_pets_query = "SELECT p.id, p.name, p.image, p.price, p.rarity, 
                   SUM(oi.quantity) as sold, SUM(oi.quantity * oi.price) as revenue
                   FROM order_items oi
                   JOIN pets p ON oi.pet_id = p.id
                   JOIN orders o ON oi.order_id = o.id
                   WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
                   GROUP BY p.id
                   ORDER BY sold DESC
                   LIMIT 5";
$top_pets_result = mysqli_query($koneksi, $top_pets_query);

// Get top selling coin packages
$top_coins_query = "SELECT c.id, c.name, c.price, 
                    SUM(co.quantity) as sold, SUM(co.quantity * c.price) as revenue
                    FROM coin_cart co
                    JOIN coins c ON co.coin_id = c.id
                    JOIN coin_orders o ON co.user_id = o.user_id
                    WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
                    GROUP BY c.id
                    ORDER BY sold DESC
                    LIMIT 5";
$top_coins_result = mysqli_query($koneksi, $top_coins_query);

// Get total stats
$total_stats_query = "SELECT 
                      (SELECT SUM(total) FROM orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date') as pet_sales,
                      (SELECT SUM(total) FROM coin_orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date') as coin_sales,
                      (SELECT COUNT(id) FROM orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date') as pet_orders,
                      (SELECT COUNT(id) FROM coin_orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date') as coin_orders";
$total_stats_result = mysqli_query($koneksi, $total_stats_query);
$total_stats = mysqli_fetch_assoc($total_stats_result);

// Prepare data for charts
$dates = [];
$pet_sales = [];
$coin_sales = [];
$items_sold = [];

while ($row = mysqli_fetch_assoc($sales_result)) {
    $dates[] = $row['date'];
    $pet_sales[] = $row['total_sales'];
    $items_sold[] = $row['items_sold'];
}

// Reset pointer to reuse result
mysqli_data_seek($sales_result, 0);

// Prepare coin sales data
$coin_dates = [];
$coin_sales_data = [];

while ($row = mysqli_fetch_assoc($coin_sales_result)) {
    $coin_dates[] = $row['date'];
    $coin_sales_data[] = $row['total_sales'];
}

// Reset pointer to reuse result
mysqli_data_seek($coin_sales_result, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Grow a Garden Store | Reports</title>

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
    
    .filter-card {
      background-color: var(--light-green);
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
    }
    
    .table-responsive {
      overflow-x: auto;
    }
    
    .rarity-badge {
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
    }
    
    .common {
      background-color: #6c757d;
      color: white;
    }
    
    .uncommon {
      background-color: #28a745;
      color: white;
    }
    
    .rare {
      background-color: #17a2b8;
      color: white;
    }
    
    .epic {
      background-color: #6f42c1;
      color: white;
    }
    
    .legendary {
      background-color: #fd7e14;
      color: white;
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
      <li class="nav-item d-none d-sm-inline-block">
        <a href="reports.php" class="nav-link active">Reports</a>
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
            <a href="index.php" class="nav-link">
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
            <a href="reports.php" class="nav-link active">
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
            <h1 class="m-0">Sales Reports</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Reports</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Date filter card -->
        <div class="filter-card">
          <form method="GET" action="reports.php">
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Start Date</label>
                  <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>End Date</label>
                  <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group" style="margin-top: 32px;">
                  <button type="submit" name="filter" class="btn btn-green">
                    <i class="fas fa-filter"></i> Filter
                  </button>
                </div>
              </div>
              <div class="col-md-4 text-right">
                <div class="form-group" style="margin-top: 32px;">
                  <span class="text-muted">
                    Showing data from <?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?>
                  </span>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- Summary cards -->
        <div class="row">
          <div class="col-md-3 col-sm-6">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-dollar-sign"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Pet Sales</span>
                <span class="info-box-number">$<?php echo number_format($total_stats['pet_sales'] ?? 0, 2); ?></span>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 col-sm-6">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-coins"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Coin Sales</span>
                <span class="info-box-number">$<?php echo number_format($total_stats['coin_sales'] ?? 0, 2); ?></span>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 col-sm-6">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-shopping-cart"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Orders</span>
                <span class="info-box-number"><?php echo number_format(($total_stats['pet_orders'] ?? 0) + ($total_stats['coin_orders'] ?? 0)); ?></span>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 col-sm-6">
            <div class="info-box mb-3 info-box-green">
              <span class="info-box-icon bg-green elevation-1"><i class="fas fa-chart-line"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Revenue</span>
                <span class="info-box-number">$<?php echo number_format(($total_stats['pet_sales'] ?? 0) + ($total_stats['coin_sales'] ?? 0), 2); ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts row -->
        <div class="row">
          <!-- Pet Sales Chart -->
          <div class="col-md-6">
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Pet Sales Trend</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="petSalesChart" height="250"></canvas>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Coin Sales Chart -->
          <div class="col-md-6">
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Coin Sales Trend</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="coinSalesChart" height="250"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Top Selling Items -->
        <div class="row">
          <!-- Top Selling Pets -->
          <div class="col-md-6">
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Top Selling Pets</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Pet</th>
                        <th>Rarity</th>
                        <th>Price</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while($pet = mysqli_fetch_assoc($top_pets_result)): ?>
                        <tr>
                          <td>
                            <div class="d-flex align-items-center">
                              <img src="dist/img/pets/<?php echo $pet['image'] ?: 'default-pet.jpg'; ?>" 
                                   class="img-circle img-size-50 mr-3" alt="<?php echo $pet['name']; ?>">
                              <div><?php echo $pet['name']; ?></div>
                            </div>
                          </td>
                          <td>
                            <span class="rarity-badge <?php echo strtolower($pet['rarity']); ?>">
                              <?php echo $pet['rarity']; ?>
                            </span>
                          </td>
                          <td>$<?php echo number_format($pet['price'], 2); ?></td>
                          <td><?php echo $pet['sold']; ?></td>
                          <td>$<?php echo number_format($pet['revenue'], 2); ?></td>
                        </tr>
                      <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Top Selling Coin Packages -->
          <div class="col-md-6">
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Top Selling Coin Packages</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Package</th>
                        <th>Price</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while($coin = mysqli_fetch_assoc($top_coins_result)): ?>
                        <tr>
                          <td><?php echo $coin['name']; ?></td>
                          <td>$<?php echo number_format($coin['price'], 2); ?></td>
                          <td><?php echo $coin['sold']; ?></td>
                          <td>$<?php echo number_format($coin['revenue'], 2); ?></td>
                        </tr>
                      <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Detailed Sales Data -->
        <div class="row">
          <div class="col-12">
            <div class="card card-green">
              <div class="card-header">
                <h3 class="card-title">Daily Sales Report</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Date</th>
                        <th>Pet Orders</th>
                        <th>Pet Sales</th>
                        <th>Coin Orders</th>
                        <th>Coin Sales</th>
                        <th>Total Sales</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      // Combine pet and coin sales data
                      $combined_data = [];
                      
                      while ($row = mysqli_fetch_assoc($sales_result)) {
                          $combined_data[$row['date']]['pet_orders'] = $row['order_count'];
                          $combined_data[$row['date']]['pet_sales'] = $row['total_sales'];
                          $combined_data[$row['date']]['coin_orders'] = 0;
                          $combined_data[$row['date']]['coin_sales'] = 0;
                      }
                      
                      while ($row = mysqli_fetch_assoc($coin_sales_result)) {
                          if (!isset($combined_data[$row['date']])) {
                              $combined_data[$row['date']]['pet_orders'] = 0;
                              $combined_data[$row['date']]['pet_sales'] = 0;
                          }
                          $combined_data[$row['date']]['coin_orders'] = $row['order_count'];
                          $combined_data[$row['date']]['coin_sales'] = $row['total_sales'];
                      }
                      
                      ksort($combined_data);
                      
                      foreach ($combined_data as $date => $data): 
                      ?>
                        <tr>
                          <td><?php echo date('M d, Y', strtotime($date)); ?></td>
                          <td><?php echo $data['pet_orders']; ?></td>
                          <td>$<?php echo number_format($data['pet_sales'], 2); ?></td>
                          <td><?php echo $data['coin_orders']; ?></td>
                          <td>$<?php echo number_format($data['coin_sales'], 2); ?></td>
                          <td>$<?php echo number_format($data['pet_sales'] + $data['coin_sales'], 2); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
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
    // Pet Sales Chart
    var petSalesChartCanvas = document.getElementById('petSalesChart').getContext('2d');
    
    var petSalesChartData = {
      labels: <?php echo json_encode($dates); ?>,
      datasets: [
        {
          label: 'Pet Sales ($)',
          backgroundColor: 'rgba(76, 175, 80, 0.5)',
          borderColor: 'rgba(76, 175, 80, 1)',
          pointRadius: 5,
          pointBackgroundColor: 'rgba(76, 175, 80, 1)',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: 'rgba(76, 175, 80, 1)',
          data: <?php echo json_encode($pet_sales); ?>
        }
      ]
    };
    
    var petSalesChartOptions = {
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
            callback: function(value) {
              return '$' + value.toLocaleString();
            }
          }
        }]
      },
      tooltips: {
        callbacks: {
          label: function(tooltipItem, data) {
            return '$' + tooltipItem.yLabel.toLocaleString();
          }
        }
      }
    };
    
    new Chart(petSalesChartCanvas, {
      type: 'line',
      data: petSalesChartData,
      options: petSalesChartOptions
    });
    
    // Coin Sales Chart
    var coinSalesChartCanvas = document.getElementById('coinSalesChart').getContext('2d');
    
    var coinSalesChartData = {
      labels: <?php echo json_encode($coin_dates); ?>,
      datasets: [
        {
          label: 'Coin Sales ($)',
          backgroundColor: 'rgba(255, 193, 7, 0.5)',
          borderColor: 'rgba(255, 193, 7, 1)',
          pointRadius: 5,
          pointBackgroundColor: 'rgba(255, 193, 7, 1)',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: 'rgba(255, 193, 7, 1)',
          data: <?php echo json_encode($coin_sales_data); ?>
        }
      ]
    };
    
    var coinSalesChartOptions = {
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
            callback: function(value) {
              return '$' + value.toLocaleString();
            }
          }
        }]
      },
      tooltips: {
        callbacks: {
          label: function(tooltipItem, data) {
            return '$' + tooltipItem.yLabel.toLocaleString();
          }
        }
      }
    };
    
    new Chart(coinSalesChartCanvas, {
      type: 'line',
      data: coinSalesChartData,
      options: coinSalesChartOptions
    });
  });
</script>
</body>
</html>