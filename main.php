        <?php
        // session_start();
        if (empty($_SESSION['username_cafe'])) {
            header('location:login');
        }
        include "proses/koneksi.php";
        $querry = mysqli_query($conn, "SELECT * FROM tbuser WHERE username = '" . $_SESSION['username_cafe'] . "'");
        $hasil = mysqli_fetch_array($querry);
        ?>
        <!doctype html>
        <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Bootstrap demo</title>
            <link rel="stylesheet" href="aset/styles.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
                integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

            <!-- komen kasana -->
            <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
            <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
            <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
            <!-- komen kasana -->
        </head>

        <body>
            <!-- Header -->
            <?php include "header.php"; ?>
            <!-- End Header -->

            <div class="container-lg">
                <div class="row">
                    <!-- Sidebar -->
                    <?php include "sidebar.php" ?>
                    <!-- End Sidebar -->

                    <!-- Content -->
                    <?php
                    include $page;

                    ?>
                    <!-- End Content -->
                </div>
            </div>
            <br><br>
            <div class="bottom text-center ">
                <?php
                include "footer.php"
                ?>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
                crossorigin="anonymous"></script>

            <!-- diasnento -->

            <script>
                $(document).ready(function() {
                    $('#example').DataTable();
                });
            </script>
            <!-- dias nento -->
        </body>

        </html>