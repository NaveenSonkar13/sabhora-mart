<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manage Orders | SABHORA MART</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f7f5;
            color: #26372e;
            font-family: Arial, sans-serif;
        }

        .layout { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 245px;
            background: #06432f;
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            padding: 22px 15px;
            z-index: 1001;
        }

        .brand {
            padding: 0 7px 28px;
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: bold;
        }

        .brand small {
            display: block;
            margin-top: 5px;
            font-family: Arial, sans-serif;
            font-size: 10px;
            letter-spacing: 2px;
            color: #b8d1c2;
            font-weight: normal;
        }

        .nav-title {
            padding: 12px 12px 8px;
            color: #9cb9a8;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        .nav-link, .nav-disabled {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
            color: #e6f0e9;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-link:hover, .nav-link.active {
            background: #176b4b;
            color: white;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-icon svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .nav-count {
            margin-left: auto;
            background: white;
            color: #06432f;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .nav-disabled { opacity: .65; cursor: default; }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 8px 5px;
            border-top: 1px solid #28654b;
            text-align: center;
            color: #c3d6c9;
            font-size: 12px;
            line-height: 1.7;
        }

        .logout-btn {
            width: 100%;
            margin-top: 12px;
            padding: 10px;
            background: #176b4b;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Main and topbar */
        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            min-width: 0;
        }

        .topbar {
            height: 72px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid #e8ece8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .search-box {
            width: 430px;
            max-width: 55%;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e5e0;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .search-box input:focus { border-color: #176b4b; }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            background: #06432f;
            color: white;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-family: Georgia, serif;
            font-size: 20px;
            flex-shrink: 0;
        }

        .profile-name { font-size: 13px; font-weight: bold; }
        .profile-role { margin-top: 4px; font-size: 11px; color: #829087; }

        .mobile-menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            color: #064b36;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .mobile-menu-toggle svg { width: 21px; height: 21px; }

        .sidebar-overlay { display: none; }

        /* Content */
        .content {
            padding: 30px;
            max-width: 1600px;
            margin: auto;
        }

        .welcome-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 27px;
            color: #173f2c;
        }

        .welcome-row p {
            color: #839087;
            margin-top: 7px;
            font-size: 13px;
        }

        .panel {
            background: white;
            border: 1px solid #e8ece8;
            border-radius: 12px;
            padding: 22px;
            min-width: 0;
        }

        .success {
            padding: 12px 15px;
            margin-bottom: 18px;
            background: #e4f3e8;
            color: #26713c;
            border-radius: 7px;
            font-size: 13px;
        }

        /* Filters */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .filters select {
            min-width: 190px;
            padding: 12px 13px;
            border: 1px solid #e0e5e0;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        .filters select:focus { border-color: #176b4b; }

        .filter-btn {
            padding: 12px 20px;
            background: #06432f;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 18px;
            background: #ffffff;
            color: #06432f;
            border: 1px solid #06432f;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: all .2s ease;
        }

        .filter-reset:hover {
            background: #e2f5e9;
            border-color: #176b4b;
        }

        /* Table */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 13px 12px;
            background: #f5f7f5;
            color: #77847a;
            font-size: 11px;
            font-weight: 600;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0ed;
            font-size: 12px;
        }

        .order-number {
            color: #176b4b;
            font-weight: bold;
        }

        .customer-email {
            color: #87938a;
            font-size: 11px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            text-transform: capitalize;
            background: #fff1d9;
            color: #986b16;
            white-space: nowrap;
        }

        .badge.processing,
        .badge.shipped {
            background: #e7efff;
            color: #2865ad;
        }

        .badge.delivered {
            background: #e2f5e9;
            color: #16834a;
        }

        .badge.cancelled {
            background: #fde9e7;
            color: #b23b35;
        }

        .view-link {
            display: inline-block;
            padding: 8px 13px;
            background: #06432f;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .view-link:hover { background: #176b4b; }

        .empty {
            text-align: center;
            padding: 30px;
            color: #87938a;
            font-size: 13px;
        }

        .pagination { margin-top: 22px; }

        @media(max-width: 1150px) {
            .content { padding: 24px; }
        }

        /* Mobile */
        @media(max-width: 750px) {
            .mobile-menu-toggle { display: inline-flex; }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: 220px;
                height: 100vh;
                z-index: 1001;
                transform: translateX(-100%);
                transition: transform .3s ease;
                overflow-y: auto;
                padding: 22px 15px;
            }

            .sidebar.mobile-open { transform: translateX(0); }

            .sidebar .brand {
                font-size: 20px;
                text-align: left;
                padding: 0 0 25px;
            }

            .sidebar .brand small,
            .sidebar .nav-title,
            .sidebar .nav-text,
            .sidebar .nav-count,
            .sidebar .sidebar-footer {
                display: block;
            }

            .sidebar .nav-link,
            .sidebar .nav-disabled {
                justify-content: flex-start;
                padding: 13px 14px;
            }

            .sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1000;
                background: rgba(0,0,0,.45);
            }

            .main { margin-left: 0; width: 100%; }

            .topbar {
                height: auto;
                min-height: 65px;
                padding: 12px;
                gap: 10px;
            }

            .search-box { max-width: none; width: 100%; }
            .profile-details { display: none; }
            .content { padding: 20px 12px; }

            .welcome-row { margin-bottom: 18px; }

            h1 { font-size: 25px; }

            .panel { padding: 15px; }

            .filters {
                display: grid;
                grid-template-columns: 1fr;
            }

            .filters select,
            .filter-btn,
            .filter-reset {
                width: 100%;
            }

            .filter-reset { justify-content: center; }
        }

        body.sidebar-open { overflow: hidden; }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            SABHORA MART
            <small>ADMIN PANEL</small>
        </div>

        <div class="nav-title">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                </svg>
            </span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link active">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </span>
            <span class="nav-text">Orders</span>
            <span class="nav-count">{{ $orders->total() }}</span>
        </a>

        <div class="nav-title">STORE MANAGEMENT</div>

        <div class="nav-disabled">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
                    <path d="M3 8v8l9 5 9-5V8"/>
                    <path d="M12 13v8"/>
                </svg>
            </span>
            <span class="nav-text">Products · Soon</span>
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a1 1 0 0 0-1 1v5.59A2 2 0 0 0 3.59 11l9.58 9.59a2 2 0 0 0 2.83 0l4.59-4.59a2 2 0 0 0 0-2.59Z"/>
                    <circle cx="7.5" cy="7.5" r="1"/>
                </svg>
            </span>
            <span class="nav-text">Categories · Soon</span>
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <span class="nav-text">Customers · Soon</span>
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <path d="M2 10h20"/>
                    <path d="M6 15h3"/>
                </svg>
            </span>
            <span class="nav-text">Payments · Soon</span>
        </div>

        <div class="nav-title">ANALYTICS</div>

        <div class="nav-disabled">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/>
                    <rect x="7" y="10" width="3" height="8" rx="1"/>
                    <rect x="13" y="6" width="3" height="12" rx="1"/>
                    <rect x="19" y="3" width="3" height="15" rx="1"/>
                </svg>
            </span>
            <span class="nav-text">Reports · Soon</span>
        </div>

        <div class="sidebar-footer">
            <strong>SABHORA MART</strong><br>
            Store Administration

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main">

        <header class="topbar">

            <button type="button"
                    class="mobile-menu-toggle"
                    id="mobileMenuToggle"
                    aria-label="Open navigation menu"
                    aria-expanded="false">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="8" x2="20" y2="8"/>
                    <line x1="4" y1="15" x2="14" y2="15"/>
                </svg>
            </button>

            <form class="search-box"
                  method="GET"
                  action="{{ route('admin.orders.index') }}">

                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search orders or customers...">

                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>

            <div class="admin-profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-details">
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-role">Administrator</div>
                </div>
            </div>

        </header>

        <main class="content">

            <div class="welcome-row">
                <div>
                    <h1>Manage Orders</h1>
                    <p>View, search and manage customer orders.</p>
                </div>
            </div>

            <section class="panel">

                @if(session('success'))
                    <div class="success">{{ session('success') }}</div>
                @endif

                <form method="GET"
                      action="{{ route('admin.orders.index') }}"
                      class="filters">

                    <input type="hidden"
                           name="search"
                           value="{{ request('search') }}">

                    <select name="status">
                        <option value="">All Statuses</option>

                        @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="filter-btn">
                        Apply Filters
                    </button>

                    <a class="filter-reset"
                        href="{{ route('admin.orders.index') }}">
                        <svg width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        Reset Filters
                    </a>

                </form>

                <div class="table-wrap">

                    <table>
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($orders as $order)
                                <tr>
                                    <td class="order-number">
                                        {{ $order->order_number }}
                                    </td>

                                    <td>
                                        {{ $order->customer_name }}
                                        <br>
                                        <small class="customer-email">
                                            {{ $order->customer_email }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        ₹{{ number_format($order->total, 2) }}
                                    </td>

                                    <td>
                                        {{ strtoupper($order->payment_method) }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $order->order_status }}">
                                            {{ $order->order_status }}
                                        </span>
                                    </td>

                                    <td>
                                        <a class="view-link"
                                           href="{{ route('admin.orders.show', $order) }}">
                                            View Order
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>

                <div class="pagination">
                    {{ $orders->links() }}
                </div>

            </section>

        </main>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuButton = document.getElementById('mobileMenuToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!menuButton || !sidebar || !overlay) return;

    function openMenu() {
        sidebar.classList.add('mobile-open');
        overlay.classList.add('active');
        document.body.classList.add('sidebar-open');
        menuButton.setAttribute('aria-expanded', 'true');
        menuButton.setAttribute('aria-label', 'Close navigation menu');
    }

    function closeMenu() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Open navigation menu');
    }

    menuButton.addEventListener('click', function () {
        if (sidebar.classList.contains('mobile-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    overlay.addEventListener('click', closeMenu);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    sidebar.querySelectorAll('a.nav-link').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 750) {
            closeMenu();
        }
    });

});
</script>

</body>
</html>
