<?php
// membership.php

echo "ini halaman membership<br>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Membership</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    .profile-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      margin-top: 15px;
    }

    .card {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Dashboard</a>
    <div class="ml-auto">
      <span class="mr-3">Alexander Pierce</span>
      <button class="btn btn-primary btn-sm">+ Entri Member</button>
    </div>
  </nav>

  <!-- Content -->
  < <div class="row">
    <?php

        $query = mysqli_query($mysqli, "SELECT id_member, jenis_member, nama_lengkap, foto_profil FROM tbl_member
                                        ORDER BY id_member")
                                        or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli))

                                $rows = mysqli_num_rows($query);
            if ($rows <> 0){
            while ($data = mysqli_fetch_assoc($query)) { 
                ?>

            
         
    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card text-center shadow-sm p-3">
            <h5 class="mt-2 mb-1">Nama Lengkap</h5>
            <img src="dist/assets/img/user8-128x128.jpg" class="rounded-circle mx-auto mb-2" width="80" height="80" alt="Foto">
            <p class="text-muted mb-2">Member </p>
            <a href="?module=tampil_detail_member&id=" class="btn btn-outline-danger btn-sm px-3 py-1 d-inline-block w-auto mx-auto">Detail</a>
        </div>
    </div>
    <?php
            } 
       } ?>
</div>
    