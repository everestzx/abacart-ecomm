<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ABACART') }}</title>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="Abacart" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animation.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('font/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('icon/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/sweetalert.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">

    @stack("styles")
</head>
<body class="body">
    <div id="wrapper">
        <div id="page" class="">
            <div class="layout-wrap">

                <!-- <div id="preload" class="preload-container">
    <div class="preloading">
        <span></span>
    </div>
</div> -->

                <div class="section-menu-left">
                    <div class="box-logo">
                        <a href="{{ route('admin.index') }}" id="site-logo-inner">
                            <img class="" id="logo_header1" alt="Abacart Logo" src="{{ asset('images/logo/logo.png') }}" style="max-height: 42px; width: auto; mix-blend-mode: multiply;">
                        </a>
                        <div class="button-show-hide">
                            <i class="icon-menu-left"></i>
                        </div>
                    </div>
                    <div class="center">
                        <div class="center-item">
                            <div class="center-heading">Main Home</div>
                            <ul class="menu-list">
                                <li class="menu-item">
                                    <a href="{{ route('admin.index') }}" class="">
                                        <div class="icon"><i class="icon-grid"></i></div>
                                        <div class="text">Dashboard</div>
                                    </a>
                                </li>

                            </ul>
                        </div>
                        <div class="center-item">
                            <ul class="menu-list">
                                <li class="menu-item has-children">
                                    <a href="javascript:void(0);" class="menu-item-button">
                                        <div class="icon"><i class="icon-shopping-cart"></i></div>
                                        <div class="text">Products</div>
                                    </a>
                                    <ul class="sub-menu">
                                        <li class="sub-menu-item">
                                            <a href="{{ route('admin.product.add') }}" class="">
                                                <div class="text">Add Product</div>
                                            </a>
                                        </li>
                                        <li class="sub-menu-item">
                                            <a href="{{ route('admin.products') }}" class="">
                                                <div class="text">Products</div>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="menu-item has-children">
                                    <a href="javascript:void(0);" class="menu-item-button">
                                        <div class="icon"><i class="icon-layers"></i></div>
                                        <div class="text">Category</div>
                                    </a>
                                    <ul class="sub-menu">
                                        <li class="sub-menu-item">
                                            <a href="{{ route('admin.category.add') }}" class="">
                                                <div class="text">New Category</div>
                                            </a>
                                        </li>
                                        <li class="sub-menu-item">
                                            <a href="{{ route('admin.categories') }}" class="">
                                                <div class="text">Categories</div>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="menu-item has-children">
                                    <a href="javascript:void(0);" class="menu-item-button">
                                        <div class="icon"><i class="icon-file-plus"></i></div>
                                        <div class="text">Order</div>
                                    </a>
                                    <ul class="sub-menu">
                                        <li class="sub-menu-item">
                                            <a href="{{ route('admin.orders') }}" class="">
                                                <div class="text">Orders</div>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('admin.online_payments') }}" class="">
                                        <div class="icon"><i class="icon-credit-card"></i></div>
                                        <div class="text">Online Payments</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('admin.coupons') }}" class="">
                                        <div class="icon"><i class="icon-grid"></i></div>
                                        <div class="text">Coupons</div>
                                    </a>
                                </li>

                                <li class="menu-item">
                                    <a href="{{ route('admin.sales') }}" class="">
                                        <div class="icon"><i class="icon-trending-up"></i></div>
                                        <div class="text">Sales</div>
                                    </a>
                                </li>

                                @if(Auth::user()->utype == 'ADM')
                                    <li class="menu-item">
                                        <a href="{{ route('admin.backups') }}" class="">
                                            <div class="icon"><i class="icon-database"></i></div>
                                            <div class="text">Backups</div>
                                        </a>
                                    </li>

                                    <li class="menu-item">
                                        <a href="{{ route('admin.users') }}" class="">
                                            <div class="icon"><i class="icon-users"></i></div>
                                            <div class="text">User</div>
                                        </a>
                                    </li>
                                @endif

                                <li class="menu-item">
                                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                        @csrf
                                    </form>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <div class="icon"><i class="icon-settings"></i></div>
                                        <div class="text">Logout</div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="section-content-right">

                    <div class="header-dashboard">
                        <div class="wrap">
                            <div class="header-left">
                                <a href="{{ route('admin.index') }}">
                                    <img class="" id="logo_header_mobile" alt="Abacart Logo" src="{{ asset('images/logo/logo.png') }}" style="max-height: 35px; width: auto; mix-blend-mode: multiply;">
                                </a>
                                <div class="button-show-hide">
                                    <i class="icon-menu-left"></i>
                                </div>


                                <div class="flex-grow"></div>


                            </div>
                            <div class="header-grid">

                                @php
                                    $new_orders_count = \App\Models\Order::where('order_status', 'ordered')->count();
                                    $new_orders = \App\Models\Order::where('order_status', 'ordered')->orderBy('created_at', 'desc')->take(5)->get();
                                @endphp
                                <div class="popup-wrap message type-header">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                            id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="header-item">
                                                <span class="text-tiny" id="notification-badge" style="{{ $new_orders_count > 0 ? '' : 'display:none;' }}">{{ $new_orders_count }}</span>
                                                <i class="icon-bell"></i>
                                            </span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end has-content"
                                            aria-labelledby="dropdownMenuButton2">
                                            <li>
                                                <h6>Notifications</h6>
                                            </li>
                                            @forelse($new_orders as $order)
                                            <li class="notification-item" data-id="{{ $order->Order_ID }}">
                                                <a href="{{ route('admin.orders') }}" class="message-item-link" data-id="{{ $order->Order_ID }}" style="text-decoration:none; color:inherit; display:block;">
                                                    <div class="message-item">
                                                        <div class="image">
                                                            <i class="icon-noti-1"></i>
                                                        </div>
                                                        <div>
                                                            <div class="body-title-2">New Order #{{ $order->Order_ID }}</div>
                                                            <div class="text-tiny">From {{ $order->user->name ?? 'User' }} - Total: ₱{{ $order->total }}</div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            @empty
                                            <li>
                                                <div class="message-item">
                                                    <div class="text-tiny px-3">No new orders</div>
                                                </div>
                                            </li>
                                            @endforelse
                                            <li><a href="{{ route('admin.orders', ['status' => 'ordered']) }}" class="tf-button w-full">View all new orders</a></li>
                                        </ul>
                                    </div>
                                </div>




                                <div class="popup-wrap user type-header">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                            id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="header-user wg-user">
                                                <span class="image">
                                                    @if(Auth::user()->image && file_exists(public_path('uploads/profiles/' . Auth::user()->image)))
                                                        <img src="{{ asset('uploads/profiles/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}">
                                                    @else
                                                        <img src="{{ asset('assets/images/avatar/user-1.png') }}" alt="">
                                                    @endif
                                                </span>
                                                <span class="flex flex-column">
                                                    <span class="body-title mb-2">{{ Auth::user()->name }}</span>
                                                    <span class="text-tiny text-capitalize">
                                                        {{ Auth::user()->utype == 'ADM' ? 'Administrator' : 'User' }}
                                                    </span>
                                                </span>
                                            </span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end has-content"
                                            aria-labelledby="dropdownMenuButton3">
                                            <li>
                                                <a href="{{ route('admin.account.details') }}" class="user-item">
                                                    <div class="icon">
                                                        <i class="icon-user"></i>
                                                    </div>
                                                    <div class="body-title-2">Account</div>
                                                </a>
                                            </li>

                                            <li>
                                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                                    @csrf
                                                    <a href="{{ route('logout') }}" class="user-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                        <div class="icon">
                                                            <i class="icon-log-out"></i>
                                                        </div>
                                                        <div class="body-title-2">Log out</div>
                                                    </a>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="main-content">
                        @yield("content")
                        <div class="bottom-page">
                            <!-- Removed Copyright -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('/js/jquery.min.js') }}"></script>
    <script src="{{ asset('/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/js/bootstrap-select.min.js') }}"></script>   
    <script src="{{ asset('/js/sweetalert.min.js') }}"></script>    
    <script src="{{ asset('/js/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('/js/main.js') }}"></script>

    @stack("scripts")
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let readNotifs = JSON.parse(localStorage.getItem('admin_read_notifs') || '[]');
            let badge = document.getElementById('notification-badge');
            let currentTotal = parseInt(badge ? badge.textContent : '0');
            
            let hiddenCount = 0;
            document.querySelectorAll('.notification-item').forEach(function(item) {
                let orderId = item.getAttribute('data-id');
                if (readNotifs.includes(orderId)) {
                    item.style.display = 'none';
                    hiddenCount++;
                }
            });

            if (badge) {
                let newTotal = currentTotal - hiddenCount;
                if (newTotal > 0) {
                    badge.textContent = newTotal;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }

            document.querySelectorAll('.message-item-link').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    let orderId = this.getAttribute('data-id');
                    if (!readNotifs.includes(orderId)) {
                        readNotifs.push(orderId);
                        localStorage.setItem('admin_read_notifs', JSON.stringify(readNotifs));
                    }
                });
            });
        });
    </script>
</body>
</html>
