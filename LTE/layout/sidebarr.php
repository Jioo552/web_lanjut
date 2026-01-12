<?php

if($_GET['module']== 'dashboard'){?>
              <li class="nav-item">
                <a href="?module=dashboard" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <?php
}


else { ?>
              <li class="nav-item">
                <a href="?module=dashboard" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <?php
              }

?>

<?php

if($_GET['module']== 'member'){?>
              <li class="nav-item">
                <a href="?module=member" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Member</p>
                </a>
              </li>
              <?php
}


else { ?>
              <li class="nav-item">
                <a href="?module=member" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Member</p>
                </a>
              </li>
              <?php
              }

?>
