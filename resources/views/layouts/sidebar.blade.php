<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="../dashboard/index.html" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="{{ asset('assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="SKY CAR Logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="/" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="pc-item pc-caption">
                    <label>UI Components</label>
                    <i class="ti ti-dashboard"></i>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-menu"></i></span><span class="pc-mtext">Menu</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <!-- menu tunggal start -->
                        <li class="pc-item"><a class="pc-link" href="user">Data Pembeli</a></li>
                        <li class="pc-item"><a class="pc-link" href="produk">Data Produk</a></li>
                        <li class="pc-item"><a class="pc-link" href="pesanan">Data Pesanan</a></li>
                        <!-- menu tunggal end -->

                        <!-- menu bercabang start -->
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">Transaksi<span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="transaksi">Data Transaksi</a></li>
                                <li class="pc-item"><a class="pc-link" href="detail_transaksi">Detail Transaksi</a></li>

                            </ul>
                        </li>
                        <!-- menu bercabang end -->
                        <!-- tambahkan menu di sini 👇 (li) -->

                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>
