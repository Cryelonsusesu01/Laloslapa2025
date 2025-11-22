<nav class="main-header navbar navbar-expand navbar-dark navbar-success">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('seller.dashboard') }}" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="fas fa-external-link-alt mr-1"></i> Visit Store
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Orders Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-shopping-bag"></i>
                <span class="badge badge-warning navbar-badge" id="pending-orders-count">
                    {{ auth()->user()->seller->orders()->where('status', 'pending')->count() }}
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">
                    {{ auth()->user()->seller->orders()->where('status', 'pending')->count() }} Pending Orders
                </span>
                <div class="dropdown-divider"></div>
                @foreach(auth()->user()->seller->orders()->where('status', 'pending')->latest()->take(3)->get() as $order)
                <a href="{{ route('seller.orders.show', $order) }}" class="dropdown-item">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                Order #{{ $order->order_no }}
                                <span class="float-right text-sm text-warning">
                                    <i class="fas fa-clock"></i>
                                </span>
                            </h3>
                            <p class="text-sm">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <p class="text-sm text-muted">
                                <i class="far fa-clock mr-1"></i>
                                {{ $order->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                @endforeach
                <a href="{{ route('seller.orders.index') }}" class="dropdown-item dropdown-footer">See All Orders</a>
            </div>
        </li>

        <!-- Notifications Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-danger navbar-badge" id="notification-count">5</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">5 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('seller.products.reviews') }}" class="dropdown-item">
                    <i class="fas fa-star mr-2 text-warning"></i> 3 New Reviews
                    <span class="float-right text-muted text-sm">3 mins</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('seller.orders.index') }}" class="dropdown-item">
                    <i class="fas fa-shopping-bag mr-2 text-info"></i> 2 New Orders
                    <span class="float-right text-muted text-sm">12 hours</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('seller.payouts.index') }}" class="dropdown-item">
                    <i class="fas fa-wallet mr-2 text-success"></i> Payout Processed
                    <span class="float-right text-muted text-sm">2 days</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('seller.notifications.index') }}" class="dropdown-item dropdown-footer">See All Notifications</a>
            </div>
        </li>

        <!-- Messages Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-comments"></i>
                <span class="badge badge-info navbar-badge" id="unread-messages-count">
                    {{ auth()->user()->chatsAsSeller()->withCount(['messages as unread_messages_count' => function($query) {
                        $query->where('read_at', null)->where('sender_id', '!=', auth()->id());
                    }])->get()->sum('unread_messages_count') }}
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">
                    {{ auth()->user()->chatsAsSeller()->withCount(['messages as unread_messages_count' => function($query) {
                        $query->where('read_at', null)->where('sender_id', '!=', auth()->id());
                    }])->get()->sum('unread_messages_count') }} Unread Messages
                </span>
                <div class="dropdown-divider"></div>
                @foreach(auth()->user()->chatsAsSeller()->with(['buyer', 'lastMessage'])->latest('last_message_at')->take(3)->get() as $chat)
                <a href="{{ route('seller.chats.show', $chat) }}" class="dropdown-item">
                    <div class="media">
                        <img src="https://adminlte.io/themes/v3/dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                {{ $chat->buyer->name }}
                                @if($chat->unread_messages_count > 0)
                                <span class="float-right text-sm text-danger">
                                    <i class="fas fa-circle"></i>
                                </span>
                                @endif
                            </h3>
                            <p class="text-sm">{{ Str::limit($chat->lastMessage->message ?? 'No messages', 30) }}</p>
                            <p class="text-sm text-muted">
                                <i class="far fa-clock mr-1"></i>
                                {{ $chat->last_message_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                @endforeach
                <a href="{{ route('seller.chats.index') }}" class="dropdown-item dropdown-footer">See All Messages</a>
            </div>
        </li>

        <!-- Fullscreen Toggle -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <!-- User Account Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user"></i>
                {{ auth()->user()->name }}
                <span class="badge seller-badge ml-1">Seller</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header bg-success">
                    <div class="text-center">
                        <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" alt="User Avatar" class="img-circle elevation-2" width="60">
                        <p class="mt-2 mb-0">{{ auth()->user()->name }}</p>
                        <small class="text-light">{{ auth()->user()->seller->shop_name }}</small>
                        <div class="mt-1">
                            <span class="badge badge-light">
                                <i class="fas fa-star text-warning"></i>
                                {{ number_format(auth()->user()->seller->rating_avg, 1) }} Rating
                            </span>
                        </div>
                    </div>
                </span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('seller.profile') }}" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> Profile
                </a>
                <a href="{{ route('seller.settings') }}" class="dropdown-item">
                    <i class="fas fa-cog mr-2"></i> Store Settings
                </a>
                <a href="{{ route('seller.payouts.index') }}" class="dropdown-item">
                    <i class="fas fa-wallet mr-2"></i> Balance: Rp {{ number_format(auth()->user()->seller->balance, 0, ',', '.') }}
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('home') }}" target="_blank" class="dropdown-item">
                    <i class="fas fa-store mr-2"></i> View Store
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
