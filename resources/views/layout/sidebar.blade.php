<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">

                <!-- Menu Admin -->
                <li class="nav-small-cap">
                    <i class="mdi mdi-dots-horizontal"></i>
                    <span class="hide-menu">Admin</span>
                </li>

                <!-- Dashboard -->
                <li class="sidebar-item">
                    <a href="{{ route('dashboard.index') }}" class="sidebar-link">
                        <i class="mdi mdi-gauge"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <!-- Kelola Data -->
                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                        <i class="mdi mdi-tune"></i>
                        <span class="hide-menu">Kelola Data</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ route('customer.index') }}" class="sidebar-link">
                                <i class="mdi mdi-account"></i>
                                <span class="hide-menu">Customer</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('user.index') }}" class="sidebar-link">
                                <i class="mdi mdi-account"></i>
                                <span class="hide-menu">Kasir</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('barang.index') }}" class="sidebar-link">
                                <i class="mdi mdi-package-variant"></i>
                                <span class="hide-menu">Barang</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Pembayaran -->
                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                        <i class="mdi mdi-credit-card"></i>
                        <span class="hide-menu">Pembayaran</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ route('transaksi.index') }}" class="sidebar-link">
                                <i class="mdi mdi-cash"></i>
                                <span class="hide-menu">Transaksi</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Tambahan Menu Lain -->
                {{-- Tambahkan menu tambahan di sini jika perlu --}}

            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
