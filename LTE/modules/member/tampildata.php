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
    