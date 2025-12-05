<div class="col-lg-3 mt-3">
    <nav class="navbar navbar-expand-lg bg-light rounded shadow-sm p-3">

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- SIDEBAR OFFCANVAS -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel" style="width:250px;">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title fw-bold" id="sidebarMenuLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav nav-pills flex-column">

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'home') || !isset($_GET['x']) ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                            href="home">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>

                    <!-- MENU -->
                    <li class="nav-item">
                        <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'menu') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                            href="menu">
                            <i class="bi bi-cart4"></i> Daftar Menu
                        </a>
                    </li>

                    <!-- KATEGORI -->
                    <li class="nav-item">
                        <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'katmenu') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                            href="katmenu">
                            <i class="bi bi-list-ul"></i> Kategori Menu
                        </a>
                    </li>

                    <!-- ORDER -->
                    <li class="nav-item">
                        <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'order') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                            href="order">
                            <i class="bi bi-shop"></i> Order
                        </a>
                    </li>

                    <!-- DAPUR -->
                    <?php if ($hasil['level'] == 1 || $hasil['level'] == 3): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'dapur') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                                href="dapur">
                                <i class="bi bi-door-open"></i> Dapur
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- ADMIN ONLY -->
                    <?php if ($hasil['level'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'user') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                                href="user">
                                <i class="bi bi-person-vcard"></i> User
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link ps-2 
                            <?= (isset($_GET['x']) && $_GET['x'] == 'report') ?
                                'active text-white bg-primary' : 'text-dark'; ?>"
                                href="report">
                                <i class="bi bi-stickies-fill"></i> History
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</div>