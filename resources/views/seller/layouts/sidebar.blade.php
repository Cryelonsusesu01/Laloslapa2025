<aside class="main-sidebar sidebar-dark-success elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('seller.dashboard') }}" class="brand-link bg-gradient-success text-center">
        <i class="brand-image fas fa-store fa-2x"></i>
        <span class="brand-text font-weight-light"><b>SELLER</b> PORTAL</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="{{ route('seller.profile') }}" class="d-block">{{ auth()->user()->name }}</a>
                <span class="text-success">
                    <i class="fas fa-circle fa-xs"></i> Online
                </span>
                <small class="text-light">{{ auth()->user()->seller->shop_name }}</small>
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

        <!-- Quick Stats -->
        <div class="mb-3 p-2 bg-dark rounded">
            <div class="row text-center">
                <div class="col-4">
                    <small class="text-success"><i class="fas fa-shopping-bag fa-xs"></i></small>
                    <div class="text-white" style="font-size: 0.8rem;">
                        <strong id="today-orders-count">{{ auth()->user()->seller->orders()->whereDate('created_at', today())->count() }}</strong>
                    </div>
                    <small class="text-muted">Today</small>
                </div>
                <div class="col-4">
                    <small class="text-warning"><i class="fas fa-star fa-xs"></i></small>
                    <div class="text-white" style="font-size: 0.8rem;">
                        <strong>{{ number_format(auth()->user()->seller->rating_avg, 1) }}</strong>
                    </div>
                    <small class="text-muted">Rating</small>
                </div>
                <div class="col-4">
                    <small class="text-info"><i class="fas fa-box fa-xs"></i></small>
                    <div class="text-white" style="font-size: 0.8rem;">
                        <strong id="total-products-count">{{ auth()->user()->seller->products()->count() }}</strong>
                    </div>
                    <small class="text-muted">Products</small>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('seller.dashboard') }}" class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Quick Stats Header -->
                <li class="nav-header bg-gradient-success mt-2 mb-1 py-1 text-center" style="border-radius: 5px;">
                    <small class="text-light"><i class="fas fa-chart-line mr-1"></i> STORE OVERVIEW</small>
                </li>

                <!-- Orders Management -->
                <li class="nav-item {{ request()->routeIs('seller.orders.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-bag"></i>
                        <p>
                            Orders
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-warning right" id="sidebar-pending-orders">
                                {{ auth()->user()->seller->orders()->where('status', 'pending')->count() }}
                            </span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.index') }}" class="nav-link {{ request()->routeIs('seller.orders.index') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>All Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.pending') }}" class="nav-link {{ request()->routeIs('seller.orders.pending') ? 'active' : '' }}">
                                <i class="fas fa-clock nav-icon text-warning"></i>
                                <p>Pending
                                    <span class="badge badge-warning float-right">
                                        {{ auth()->user()->seller->orders()->where('status', 'pending')->count() }}
                                    </span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.processing') }}" class="nav-link {{ request()->routeIs('seller.orders.processing') ? 'active' : '' }}">
                                <i class="fas fa-cog nav-icon text-info"></i>
                                <p>Processing</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.completed') }}" class="nav-link {{ request()->routeIs('seller.orders.completed') ? 'active' : '' }}">
                                <i class="fas fa-check nav-icon text-success"></i>
                                <p>Completed</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.orders.cancelled') }}" class="nav-link {{ request()->routeIs('seller.orders.cancelled') ? 'active' : '' }}">
                                <i class="fas fa-times nav-icon text-danger"></i>
                                <p>Cancelled</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Products Management -->
                <li class="nav-item {{ request()->routeIs('seller.products.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>
                        <p>
                            Products
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-primary right">
                                {{ auth()->user()->seller->products()->count() }}
                            </span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.products.index') }}" class="nav-link {{ request()->routeIs('seller.products.index') ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>All Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.products.create') }}" class="nav-link {{ request()->routeIs('seller.products.create') ? 'active' : '' }}">
                                <i class="fas fa-plus nav-icon text-success"></i>
                                <p>Add New Product</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.products.inventory') }}" class="nav-link {{ request()->routeIs('seller.products.inventory') ? 'active' : '' }}">
                                <i class="fas fa-warehouse nav-icon text-warning"></i>
                                <p>Inventory</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.products.reviews') }}" class="nav-link {{ request()->routeIs('seller.products.reviews') ? 'active' : '' }}">
                                <i class="fas fa-star nav-icon text-warning"></i>
                                <p>Reviews & Ratings</p>
                            </a>
                        </li>
                    </ul>
                </li>



                <!-- Finance -->
                <li class="nav-item {{ request()->routeIs('seller.finance.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.finance.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-money-bill-wave"></i>
                        <p>
                            Finance
                            <i class="right fas fa-angle-left"></i>
                            <span class="badge badge-success right">
                                Rp {{ number_format(auth()->user()->seller->balance, 0, ',', '.') }}
                            </span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.payouts.index') }}" class="nav-link {{ request()->routeIs('seller.payouts.index') ? 'active' : '' }}">
                                <i class="fas fa-wallet nav-icon text-warning"></i>
                                <p>Payouts</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.commissions.index') }}" class="nav-link {{ request()->routeIs('seller.commissions.index') ? 'active' : '' }}">
                                <i class="fas fa-percentage nav-icon text-info"></i>
                                <p>Commissions</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- Customer Communication -->
                <li class="nav-item {{ request()->routeIs('seller.chats.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.chats.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>
                            Messages
                            <i class="right fas fa-angle-left"></i>
                            @php
                                $unreadCount = auth()->user()->chatsAsSeller()->withCount(['messages as unread_count' => function($query) {
                                    $query->where('read_at', null)->where('sender_id', '!=', auth()->id());
                                }])->get()->sum('unread_count');
                            @endphp
                            @if($unreadCount > 0)
                            <span class="badge badge-danger right">{{ $unreadCount }}</span>
                            @endif
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.chats.index') }}" class="nav-link {{ request()->routeIs('seller.chats.index') ? 'active' : '' }}">
                                <i class="fas fa-inbox nav-icon"></i>
                                <p>Inbox</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.chats.index') }}" class="nav-link {{ request()->routeIs('seller.chats.index') ? 'active' : '' }}">
                                <i class="fas fa-comment-dots nav-icon text-success"></i>
                                <p>All Chats</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Store Management Header -->
                <li class="nav-header bg-gradient-success mt-3 mb-1 py-1 text-center" style="border-radius: 5px;">
                    <small class="text-light"><i class="fas fa-store mr-1"></i> STORE MANAGEMENT</small>
                </li>

                <!-- Store Settings -->
                <li class="nav-item {{ request()->routeIs('seller.settings.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.settings.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Store Settings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-store nav-icon"></i>
                                <p>Store Profile</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-truck nav-icon"></i>
                                <p>Shipping Settings</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-credit-card nav-icon"></i>
                                <p>Payment Methods</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-search nav-icon"></i>
                                <p>SEO Settings</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Promotions -->
                <li class="nav-item {{ request()->routeIs('seller.promotions.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('seller.promotions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>
                            Promotions
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-ticket-alt nav-icon"></i>
                                <p>Coupons</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('seller.settings') }}" class="nav-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                                <i class="fas fa-tag nav-icon"></i>
                                <p>Discounts</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Support -->
                <li class="nav-item">
                    <a href="{{ route('seller.chats.index') }}" class="nav-link {{ request()->routeIs('seller.chats.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-life-ring"></i>
                        <p>Seller Support</p>
                    </a>
                </li>

                <!-- Quick Actions Footer -->
                <li class="nav-header mt-3"></li>

                <!-- Quick Actions -->
                <li class="nav-item">
                    <a href="{{ route('seller.products.create') }}" class="nav-link bg-gradient-success text-white">
                        <i class="nav-icon fas fa-plus"></i>
                        <p><b>Add New Product</b></p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('seller.payouts.index') }}" class="nav-link bg-gradient-warning text-white">
                        <i class="nav-icon fas fa-wallet"></i>
                        <p><b>Request Payout</b></p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
