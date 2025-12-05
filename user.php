   <?php
    include "proses/koneksi.php";
    $querry = mysqli_query($conn, "SELECT * FROM tbuser");
    while ($record = mysqli_fetch_array($querry)) {
        $result[] = $record;
    }
    ?>
   <div class="col-lg-9 mt-2">
       <?php
        if (isset($_SESSION['alert'])) {
            list($alertType, $message) = explode('|', $_SESSION['alert']);
            echo "
            <div class='alert alert-$alertType alert-dismissible fade show' role='alert'> $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
            unset($_SESSION['alert']); // Hapus alert setelah ditampilkan
        }
        ?>
       <div class="card">
           <div class="card-header">
               Daftar User Cafe
           </div>
           <div class="card-body">
               <div class="row">
                   <div class="col d-flex justify-content-end">
                       <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambahuser">
                           Tambah User
                       </button>
                   </div>
               </div>

               <!-- Awal Modal Tambah User -->
               <div class="modal fade" id="modaltambahuser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                   <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah User</h1>
                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                               <form action="proses/tambah_user.php" method="POST">

                                   <div class="row">
                                       <div class="col-lg-6">
                                           <div class="form-floating mb-3">
                                               <input type="text" name="nama" class="form-control" placeholder="name@example.com" required>
                                               <label>Nama</label>
                                               </input>
                                           </div>
                                       </div>
                                       <div class="col-lg-6">
                                           <div class="form-floating mb-3">
                                               <input type="text" name="username" class="form-control" placeholder="name@example.com " required>
                                               <label>Username</label>
                                               </input>
                                           </div>
                                       </div>

                                       <div class="form-floating col-lg-6">
                                           <div class="form-floating mb-3">
                                               <input type="password" class="form-control" placeholder="Password" name="password" required>
                                               <label>Password</label>
                                           </div>
                                       </div>

                                       <div class="col-lg-6">
                                           <div class="form-floating mb-3">
                                               <select class="form-select" name="level" id="floatingSelect" aria-label="Floating label select example" required>
                                                   <option selected hidden value="">Level karyawan</option>
                                                   <option value="1">Admin/Owner</option>
                                                   <option value="2">Pelayan</option>
                                                   <option value="3">Dapur</option>
                                                   <option value="4">Kasir</option>
                                               </select>
                                               <label for="floatingSelect">Pilih</label>
                                           </div>
                                       </div>

                                       <div class="col-lg-6 ">
                                           <div class="form-floating mb-3">
                                               <input class="form-control" name="alamat" style="height: 100px;" placeholder="Alamat" required>  
                                               <label for="floatingInput">Alamat</label>
                                               
                                           </div>
                                       </div>

                                       <div class="col-lg-6">
                                           <div class="form-floating">
                                               <input type="number" name="nohp" class="form-control" placeholder="name@example.com" required>
                                               <label>Nomor Handphone</label>
                                           </div>
                                       </div>

                                   </div>

                                   <div class="modal-footer">
                                       <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                       <button type="submit" class="btn btn-primary" name="submit_user">Submit </button>
                                   </div>
                               </form>
                           </div>

                       </div>
                   </div>
               </div>
               <!-- Akhir Modal Tambah User -->
               <?php
                foreach ($result as $row) {

                ?>

                   <!-- Awal Modal View -->
                   <div class="modal fade" id="modalview<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h1 class="modal-title fs-5" id="exampleModalLabel">Data User</h1>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   <form action="tambah_user.php" method="POST">
                                       <div class="row">
                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <input type="text" name="nama" class="form-control" placeholder="name@example.com" value="<?php echo $row['nama']; ?>" disabled>
                                                   <label>Nama</label>
                                                   </input>
                                               </div>
                                           </div>
                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <input type="text" name="username" class="form-control" placeholder="name@example.com " value="<?php echo $row['username']; ?>" disabled>
                                                   <label>Username</label>
                                                   </input>
                                               </div>
                                           </div>

                                           <div class="form-floating col-lg-6">
                                               <input type="text" class="form-control" placeholder="Password" name="password" value="<?php echo $row['password']; ?>" disabled>
                                               <label>Password</label>
                                               </input>
                                           </div>

                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <div class="form-floating ">
                                                       <input disabled class="form-control" name="level" id="floatingInput" value="
                                                       <?php
                                                        if ($row['level'] == 1) {
                                                            echo "Admin/Owner";
                                                        } elseif ($row['level'] == 2) {
                                                            echo "Pelayan";
                                                        } elseif ($row['level'] == 3) {
                                                            echo "Dapur";
                                                        } elseif ($row['level'] == 4) {
                                                            echo "Kasir";
                                                        }
                                                        ?>
                                                        ">

                                                       </input>
                                                       <label for="floatingInputt">Level karyawan</label>
                                                   </div>
                                               </div>
                                           </div>

                                           <div class="form-floating col-lg-6 ">
                                               <input class="form-control" name="alamat" style="height: 100px;" placeholder="Alamat" value="<?php echo $row['alamat']; ?>" disabled> </input>
                                               <label>Alamat</label>
                                           </div>

                                           <div class="col-lg-6">
                                               <div class="form-floating">
                                                   <input type="number" name="nohp" class="form-control" placeholder="name@example.com" value="<?php echo $row['nohp']; ?>" disabled>
                                                   <label>Nomor Handphone</label>
                                               </div>
                                           </div>

                                       </div>

                                       <div class="modal-footer">
                                           <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                       </div>
                                   </form>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!-- Akhir Modal View -->


                   <!-- Awal Modal Edit -->
                   <div class="modal fade" id="modalEdit<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h1 class="modal-title fs-5" id="exampleModalLabel">Data User</h1>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   <form action="proses/proses_edit_user.php" method="POST">
                                       <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                       </input>
                                       <div class="row">
                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <input required type="text" name="nama" class="form-control" placeholder="name@example.com" value="<?php echo $row['nama']; ?>">
                                                   <label>Nama</label>
                                                   </input>
                                               </div>
                                           </div>
                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <input
                                                       <?php echo ($row['username'] == $_SESSION['username_cafe']) ? 'disabled' : ''; ?>
                                                       type="text" name="username" class="form-control" placeholder="name@example.com " value="<?php echo $row['username']; ?>">
                                                   <label>Username</label>
                                                   </input>
                                               </div>
                                           </div>

                                           <div class="form-floating col-lg-6">
                                               <input type="text" class="form-control" placeholder="Password" name="password" value="<?php echo $row['password']; ?>">
                                               <label>Password</label>
                                               </input>
                                           </div>

                                           <div class="col-lg-6">
                                               <div class="form-floating mb-3">
                                                   <select class="form-select" aria-label="Default select example" name="level" id="">
                                                       <?php

                                                        $data = array("Owner/Admin", "Pelayan", "Dapur", "Kasir");
                                                        foreach ($data as $key => $value) {
                                                            $optionValue = $key + 1; // Sesuaikan value dengan level
                                                            if ($row['level'] == $optionValue) {
                                                                echo "<option selected value='$optionValue'>$value</option>";
                                                            } else {
                                                                echo "<option value='$optionValue'>$value</option>";
                                                            }
                                                        }
                                                        ?>

                                                   </select>
                                                   <label for="floatingInputt">Level karyawan</label>

                                               </div>
                                           </div>

                                           <div class="form-floating col-lg-6 ">
                                               <input class="form-control" name="alamat" style="height: 100px;" placeholder="Alamat" value="<?php echo $row['alamat']; ?>"> </input>
                                               <label>Alamat</label>
                                           </div>

                                           <div class="col-lg-6">
                                               <div class="form-floating">
                                                   <input type="number" name="nohp" class="form-control" placeholder="name@example.com" value="<?php echo $row['nohp']; ?>">
                                                   <label>Nomor Handphone</label>
                                               </div>
                                           </div>

                                       </div>

                                       <div class="modal-footer">
                                           <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                           <button type="submit" class="btn btn-primary" name="submit_user" value="<?= $row['id'] ?>">Ubah </button>
                                       </div>
                                   </form>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!-- Akhir Modal Edit-->

                   <!-- Awal Modal Delete -->
                   <div class="modal fade" id="modalDelete<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                       <div class="modal-dialog modal-md modal-fullscreen-md-down">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data User</h1>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                               </div>
                               <div class="modal-body">
                                   <form action="proses/proses_delete_user.php" method="POST">
                                       <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                       </input>
                                       <div class="row">
                                           <div class="col-lg-6">

                                               <?php
                                                if ($row['username'] == $_SESSION['username_cafe']) {
                                                    echo "<div class=alert-danger> Tidak dapat menghapus akun sendiri </div>";
                                                } else {
                                                    echo "Apakah anda yakin ingin menghapus  <b> $row[username] </b>";
                                                }

                                                ?>


                                           </div>

                                           <div class="modal-footer">
                                               <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                               <button type="submit" class="btn btn-primary" name="submit_user"
                                                   <?php
                                                    echo ($row['username'] == $_SESSION['username_cafe']) ? 'disabled' : '';

                                                    ?>>Delete</button>


                                           </div>
                                       </div>
                                   </form>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!-- Akhir Modal Delete-->

               <?php
                }

                if (empty($result)) {
                    echo "Data user tidak ditemukan";
                } else {


                ?>
                   <div class="table-responsive mt-2">
                       <table class="table table-hover">
                           <thead>
                               <tr class="text-nowrap">
                                   <th scope="col">No</th>
                                   <th scope="col">Nama</th>
                                   <th scope="col">Username</th>
                                   <th scope="col">Nomor Handphone</th>
                                   <th scope="col">Level karyawan</th>
                                   <th scope="col">Aksi</th>
                               </tr>
                           </thead>
                           <tbody>
                               <?php
                                $no = 1;
                                foreach ($result as $row) {

                                ?>
                                   <tr>
                                       <th scope="row"><?php echo $no++ ?></th>
                                       <td><?php echo $row['nama'] ?></td>
                                       <td><?php echo $row['username'] ?></td>
                                       <td><?php echo $row['nohp'] ?></td>
                                       <td>
                                           <?php
                                            if ($row['level'] == 1) {
                                                echo "Admin/Owner";
                                            } elseif ($row['level'] == 2) {
                                                echo "Pelayan";
                                            } elseif ($row['level'] == 3) {
                                                echo "Dapur";
                                            } elseif ($row['level'] == 4) {
                                                echo "Kasir";
                                            }

                                            ?>
                                       </td>

                                       <td class="d-flex">
                                           <button class="btn btn-info me-1" data-bs-toggle="modal" data-bs-target="#modalview<?php echo $row['id'] ?>"><i class=" bi bi-eye"></i></button>
                                           <button class="btn btn-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id'] ?>"><i class="bi bi-pencil-square"></i></button>
                                           <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete<?php echo $row['id'] ?>"> <i class=" bi bi-trash-fill"></i></button>
                                       </td>
                                   </tr>
                               <?php
                                }
                                ?>
                           </tbody>
                       </table>
                   </div>
               <?php
                }
                ?>
           </div>
       </div>

   </div>