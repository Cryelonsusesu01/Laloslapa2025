<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link bg-gradient-primary text-center">
        <i class="brand-image fas fa-shopping-cart fa-2x"></i>
        <span class="brand-text font-weight-light"><b>ECOMMERCE</b> ADMIN</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Admin User' }}</a>
                <span class="text-success"><i class="fas fa-circle fa-xs"></i> Online</span>
            </div>
        </div>

        <!-- Sidebar Search -->
        <div class="form-inline mb-3">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search menu..." aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- 📊 DASHBOARD OVERVIEW -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard Overview</p>
                    </a>
                </li>

                <!-- Quick Stats Header -->
                <li class="nav-header bg-gradient-primary mt-2 mb-1 py-1 text-center" style="border-radius: 5px;">
                    <small class="text-light"><i class="fas fa-chart-line mr-1"></i> QUICK STATS</small>
                </li>

                <!-- 👥 MANAJEMEN USER -->
                <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Manajemen User
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-info right">3</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.users.sellers') }}" class="nav-link {{ request()->routeIs('admin.users.sellers') ? 'active' : '' }}">
                                <i class="fas fa-store nav-icon text-warning"></i>
                                <p>Seller
                                    <span class="badge badge-warning float-right">{{ \App\Models\Seller::count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.buyers') }}" class="nav-link {{ request()->routeIs('admin.users.buyers') ? 'active' : '' }}">
                                <i class="fas fa-shopping-cart nav-icon text-success"></i>
                                <p>Buyer
                                    <span class="badge badge-success float-right">{{ \App\Models\User::buyers()->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.admins') }}" class="nav-link {{ request()->routeIs('admin.users.admins') ? 'active' : '' }}">
                                <i class="fas fa-user-shield nav-icon text-danger"></i>
                                <p>Admin Staff
                                    <span class="badge badge-danger float-right">{{ \App\Models\User::admins()->count() }}</span>
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 🛒 MANAJEMEN PRODUK & PESANAN -->
                <li class="nav-item {{ request()->routeIs('admin.products.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>
                        <p>
                            Manajemen Produk
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-primary right">3</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon text-primary"></i>
                                <p>Semua Produk
                                    <span class="badge badge-primary float-right">{{ \App\Models\Product::count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.reviews.pending') }}" class="nav-link {{ request()->routeIs('admin.products.reviews.*') ? 'active' : '' }}">
                                <i class="fas fa-star nav-icon text-warning"></i>
                                <p>Review Produk
                                    <span class="badge badge-warning float-right">{{ \App\Models\Review::where('status', 'pending')->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.categories.index') }}" class="nav-link {{ request()->routeIs('admin.products.categories.*') ? 'active' : '' }}">
                                <i class="fas fa-tags nav-icon text-info"></i>
                                <p>Kategori & Atribut</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 📦 MANAJEMEN ORDER -->
                <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-bag"></i>
                        <p>
                            Manajemen Order
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-warning right">{{ \App\Models\Order::where('status', 'pending')->count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>Semua Pesanan
                                    <span class="badge badge-info float-right">{{ \App\Models\Order::count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.pending') }}" class="nav-link {{ request()->routeIs('admin.orders.pending') ? 'active' : '' }}">
                                <i class="fas fa-clock nav-icon text-warning"></i>
                                <p>Pending Payment
                                    <span class="badge badge-warning float-right">{{ \App\Models\Order::where('status', 'pending')->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.cancelled') }}" class="nav-link {{ request()->routeIs('admin.orders.cancelled') ? 'active' : '' }}">
                                <i class="fas fa-times nav-icon text-danger"></i>
                                <p>Pesanan Dibatalkan
                                    <span class="badge badge-danger float-right">{{ \App\Models\Order::where('status', 'cancelled')->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.completed') }}" class="nav-link {{ request()->routeIs('admin.orders.completed') ? 'active' : '' }}">
                                <i class="fas fa-check nav-icon text-success"></i>
                                <p>Pesanan Selesai
                                    <span class="badge badge-success float-right">{{ \App\Models\Order::where('status', 'completed')->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.refunds.index') }}" class="nav-link {{ request()->routeIs('admin.orders.refunds.*') ? 'active' : '' }}">
                                <i class="fas fa-undo nav-icon text-info"></i>
                                <p>Refund & Retur
                                    <span class="badge badge-info float-right">{{ \App\Models\Refund::where('status', 'requested')->count() }}</span>
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 💰 TRANSAKSI & WITHDRAW -->
                <li class="nav-item {{ request()->routeIs('admin.finance.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.finance.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-money-bill-wave"></i>
                        <p>
                            Transaksi & Keuangan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.finance.sales-report') }}" class="nav-link {{ request()->routeIs('admin.finance.sales-report') ? 'active' : '' }}">
                                <i class="fas fa-chart-line nav-icon text-success"></i>
                                <p>Laporan Penjualan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.finance.commissions') }}" class="nav-link {{ request()->routeIs('admin.finance.commissions') ? 'active' : '' }}">
                                <i class="fas fa-percentage nav-icon text-primary"></i>
                                <p>Komisi Marketplace</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.finance.payouts') }}" class="nav-link {{ request()->routeIs('admin.finance.payouts') ? 'active' : '' }}">
                                <i class="fas fa-wallet nav-icon text-warning"></i>
                                <p>Withdraw Seller
                                    <span class="badge badge-warning float-right">{{ \App\Models\Payout::where('status', 'pending')->count() }}</span>
                                </p>
                            </a>
                        </li>

                        <!-- 🚚 MANAJEMEN PAYMENT -->
                        <li class="nav-item {{ request()->routeIs('admin.finance.payments.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('admin.finance.payments.*') ? 'active' : '' }}">
                                <i class="fas fa-credit-card nav-icon"></i>
                                <p>Manajemen Payment <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admin.finance.payments.gateways') }}" class="nav-link {{ request()->routeIs('admin.finance.payments.gateways') ? 'active' : '' }}">
                                        <i class="fas fa-cog nav-icon"></i>
                                        <p>Payment Gateway</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.finance.payments.methods') }}" class="nav-link {{ request()->routeIs('admin.finance.payments.methods') ? 'active' : '' }}">
                                        <i class="fas fa-list nav-icon"></i>
                                        <p>Metode Pembayaran</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.finance.payments.history') }}" class="nav-link {{ request()->routeIs('admin.finance.payments.history') ? 'active' : '' }}">
                                        <i class="fas fa-history nav-icon"></i>
                                        <p>History Pembayaran</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- 🚚 MANAJEMEN SHIPPING -->
                        <li class="nav-item {{ request()->routeIs('admin.shipping.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                                <i class="fas fa-shipping-fast nav-icon"></i>
                                <p>Manajemen Shipping <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admin.shipping.couriers') }}" class="nav-link {{ request()->routeIs('admin.shipping.couriers') ? 'active' : '' }}">
                                        <i class="fas fa-truck nav-icon"></i>
                                        <p>Kurir / Ekspedisi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.shipping.costs') }}" class="nav-link {{ request()->routeIs('admin.shipping.costs') ? 'active' : '' }}">
                                        <i class="fas fa-money-bill nav-icon"></i>
                                        <p>Ongkos Kirim</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.shipping.tracking') }}" class="nav-link {{ request()->routeIs('admin.shipping.tracking') ? 'active' : '' }}">
                                        <i class="fas fa-map-marker-alt nav-icon"></i>
                                        <p>Tracking Pengiriman</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- 🎟️ PROMO & KUPON -->
                <li class="nav-item {{ request()->routeIs('admin.promotions.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>
                            Promosi & Marketing
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.promotions.banners') }}" class="nav-link {{ request()->routeIs('admin.promotions.banners') ? 'active' : '' }}">
                                <i class="fas fa-images nav-icon"></i>
                                <p>Banner & Slider</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.promotions.vouchers') }}" class="nav-link {{ request()->routeIs('admin.promotions.vouchers') ? 'active' : '' }}">
                                <i class="fas fa-ticket-alt nav-icon"></i>
                                <p>Voucher</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.promotions.flash-sales') }}" class="nav-link {{ request()->routeIs('admin.promotions.flash-sales') ? 'active' : '' }}">
                                <i class="fas fa-bolt nav-icon"></i>
                                <p>Flash Sale</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 🎫 MANAJEMEN CUSTOMER SUPPORT -->
                <li class="nav-item {{ request()->routeIs('admin.support.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-headset"></i>
                        <p>
                            Customer Support
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-danger right">{{ \App\Models\Ticket::where('status', 'open')->count() }}</span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.support.tickets') }}" class="nav-link {{ request()->routeIs('admin.support.tickets') ? 'active' : '' }}">
                                <i class="fas fa-ticket-alt nav-icon text-warning"></i>
                                <p>Ticketing System
                                    <span class="badge badge-warning float-right">{{ \App\Models\Ticket::where('status', 'open')->count() }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.support.chats') }}" class="nav-link {{ request()->routeIs('admin.support.chats') ? 'active' : '' }}">
                                <i class="fas fa-comments nav-icon text-info"></i>
                                <p>Chat History</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.support.faq-management') }}" class="nav-link {{ request()->routeIs('admin.support.faq-management') ? 'active' : '' }}">
                                <i class="fas fa-question-circle nav-icon text-success"></i>
                                <p>FAQ Management</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 📝 CMS -->
                <li class="nav-item {{ request()->routeIs('admin.cms.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.cms.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            CMS
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.cms.articles') }}" class="nav-link {{ request()->routeIs('admin.cms.articles') ? 'active' : '' }}">
                                <i class="fas fa-newspaper nav-icon"></i>
                                <p>Artikel / Blog</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.cms.pages') }}" class="nav-link {{ request()->routeIs('admin.cms.pages') ? 'active' : '' }}">
                                <i class="fas fa-file nav-icon"></i>
                                <p>Halaman Statis</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.cms.faqs') }}" class="nav-link {{ request()->routeIs('admin.cms.faqs') ? 'active' : '' }}">
                                <i class="fas fa-question-circle nav-icon"></i>
                                <p>FAQ</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- System Menu Header -->
                <li class="nav-header bg-gradient-primary mt-3 mb-1 py-1 text-center" style="border-radius: 5px;">
                    <small class="text-light"><i class="fas fa-cogs mr-1"></i> SYSTEM CONTROL</small>
                </li>

                <!-- 📈 LAPORAN & ANALITIK -->
                <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>
                            Laporan & Analitik
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.sales') }}" class="nav-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
                                <i class="fas fa-chart-line nav-icon"></i>
                                <p>Penjualan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.products') }}" class="nav-link {{ request()->routeIs('admin.reports.products') ? 'active' : '' }}">
                                <i class="fas fa-cube nav-icon"></i>
                                <p>Produk Terlaris</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.reports.sellers') }}" class="nav-link {{ request()->routeIs('admin.reports.sellers') ? 'active' : '' }}">
                                <i class="fas fa-store nav-icon"></i>
                                <p>Seller Terbaik</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 🔔 NOTIFIKASI -->
                <li class="nav-item {{ request()->routeIs('admin.notifications.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>
                            Notifikasi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.notifications.templates') }}" class="nav-link {{ request()->routeIs('admin.notifications.templates') ? 'active' : '' }}">
                                <i class="fas fa-envelope nav-icon"></i>
                                <p>Template Notifikasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.notifications.history') }}" class="nav-link {{ request()->routeIs('admin.notifications.history') ? 'active' : '' }}">
                                <i class="fas fa-history nav-icon"></i>
                                <p>History Notifikasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.notifications.settings') }}" class="nav-link {{ request()->routeIs('admin.notifications.settings') ? 'active' : '' }}">
                                <i class="fas fa-cog nav-icon"></i>
                                <p>Push Notification</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ⚙️ KONTROL SISTEM -->
                <li class="nav-item {{ request()->routeIs('admin.system.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.system.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Kontrol Sistem
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.system.settings') }}" class="nav-link {{ request()->routeIs('admin.system.settings') ? 'active' : '' }}">
                                <i class="fas fa-sliders-h nav-icon"></i>
                                <p>Setting Umum</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.system.audit-logs') }}" class="nav-link {{ request()->routeIs('admin.system.audit-logs') ? 'active' : '' }}">
                                <i class="fas fa-history nav-icon"></i>
                                <p>Log Aktivitas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.system.api-integrations') }}" class="nav-link {{ request()->routeIs('admin.system.api-integrations') ? 'active' : '' }}">
                                <i class="fas fa-plug nav-icon"></i>
                                <p>API Integrasi</p>
                            </a>
                        </li>

                        <!-- 📤 EXPORT / BACKUP DATA -->
                        <li class="nav-item">
                            <a href="{{ route('admin.system.backup') }}" class="nav-link {{ request()->routeIs('admin.system.backup') ? 'active' : '' }}">
                                <i class="fas fa-download nav-icon"></i>
                                <p>Export / Backup Data</p>
                            </a>
                        </li>

                        <!-- 🔐 KEAMANAN -->
                        <li class="nav-item">
                            <a href="{{ route('admin.system.security') }}" class="nav-link {{ request()->routeIs('admin.system.security') ? 'active' : '' }}">
                                <i class="fas fa-shield-alt nav-icon"></i>
                                <p>Keamanan
                                    <span class="badge badge-danger float-right">{{ \App\Models\User::where('status', 'suspended')->count() }}</span>
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Quick Actions Footer -->
                <li class="nav-header mt-3"></li>

                <!-- Quick Actions -->
                <li class="nav-item">
                    <a href="{{ route('admin.system.backup') }}" class="nav-link bg-gradient-success text-white">
                        <i class="nav-icon fas fa-download"></i>
                        <p><b>Export Data</b></p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.system.health') }}" class="nav-link bg-gradient-info text-white">
                        <i class="nav-icon fas fa-heartbeat"></i>
                        <p><b>System Health</b></p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
