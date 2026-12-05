
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | SABHORA MART</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f7f5;
            color: #26372e;
            font-family: Arial, sans-serif;
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            background: #06432f;
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            padding: 22px 15px;
            z-index: 10;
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

        .main { margin-left: 245px; width: calc(100% - 245px); }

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
        }

        .profile-name { font-size: 13px; font-weight: bold; }
        .profile-role { margin-top: 4px; font-size: 11px; color: #829087; }

        .content { padding: 30px; max-width: 1600px; margin: auto; }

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

        .view-store {
            display: inline-block;
            padding: 12px 18px;
            background: #06432f;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e8ece8;
            border-radius: 12px;
            padding: 21px;
            min-width: 0;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .green { background: #e2f5e9; color: #16834a; }
        .blue { background: #e6f0ff; color: #2874cc; }
        .orange { background: #fff0d9; color: #d58a19; }
        .purple { background: #f0e9ff; color: #7948c8; }

        .stat-label { color: #77847a; font-size: 12px; }
        .stat-value { margin-top: 15px; font-size: 27px; font-weight: bold; color: #173f2c; overflow-wrap: anywhere; }

        .charts {
            display: grid;
            grid-template-columns: 1.65fr 1fr;
            gap: 18px;
            margin-bottom: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e8ece8;
            border-radius: 12px;
            padding: 22px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        h2 { color: #173f2c; font-family: Georgia, serif; font-size: 19px; }
        .muted { color: #87938a; font-size: 11px; }

        .chart {
            height: 205px;
            display: flex;
            align-items: flex-end;
            gap: 12px;
            padding: 10px 3px 0;
            border-bottom: 1px solid #e9eee9;
        }

        .chart-day {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 9px;
        }

        .bar {
            width: 65%;
            min-height: 3px;
            border-radius: 5px 5px 0 0;
            background: #b9e8c8;
            position: relative;
        }

        .bar:hover { background: #16834a; }

        .chart-label {
            color: #87938a;
            font-size: 10px;
            padding-bottom: 8px;
            white-space: nowrap;
        }

        .chart-legend { display: flex; gap: 15px; font-size: 11px; color: #718078; }
        .dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 5px; }

        .status-content {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 22px;
            min-height: 205px;
        }

        .donut {
            width: 155px;
            height: 155px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            position: relative;
        }

        .donut::after {
            content: "";
            position: absolute;
            width: 105px;
            height: 105px;
            background: white;
            border-radius: 50%;
        }

        .donut-center {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #173f2c;
            font-size: 23px;
            font-weight: bold;
        }

        .donut-center small {
            display: block;
            margin-top: 3px;
            font-size: 11px;
            font-weight: normal;
            color: #87938a;
        }

        .status-list { display: grid; gap: 13px; }
        .status-item { display: flex; align-items: center; gap: 8px; font-size: 12px; }
        .status-item strong { margin-left: auto; }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 18px;
        }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 650px; text-align: left; }

        th {
            padding: 13px 10px;
            background: #f5f7f5;
            color: #77847a;
            font-size: 11px;
            font-weight: 600;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf0ed;
            font-size: 12px;
        }

        .order-link { color: #176b4b; font-weight: bold; text-decoration: none; }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            text-transform: capitalize;
            background: #fff1d9;
            color: #986b16;
        }

        .badge.processing { background: #e7efff; color: #2865ad; }
        .badge.shipped { background: #e7efff; color: #2865ad; }
        .badge.delivered { background: #e2f5e9; color: #16834a; }
        .badge.cancelled { background: #fde9e7; color: #b23b35; }

        .view-all { color: #176b4b; text-decoration: none; font-size: 12px; font-weight: bold; }

        .product-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0ed;
        }

        .product-row:last-child { border-bottom: 0; }
        .product-name { font-size: 13px; font-weight: bold; }
        .product-qty { margin-top: 5px; color: #87938a; font-size: 11px; }

        .sold-badge {
            padding: 6px 9px;
            background: #e2f5e9;
            color: #16834a;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
        }

        .empty { text-align: center; padding: 25px; color: #87938a; font-size: 12px; }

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

        @media(max-width: 1150px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .charts, .bottom-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 750px) {
            .sidebar { width: 65px; padding: 18px 7px; }
            .brand { font-size: 0; text-align: center; padding: 0 0 25px; }
            .brand::before { content: "S"; font-size: 25px; }
            .brand small, .nav-title, .nav-text, .nav-count, .sidebar-footer { display: none; }
            .nav-link, .nav-disabled { justify-content: center; padding: 13px 5px; }
            .nav-icon { width: 20px; height: 20px; }
            .nav-icon svg { width: 18px; height: 18px; }
            .main { margin-left: 65px; width: calc(100% - 65px); }
            .topbar { height: auto; min-height: 65px; padding: 12px; }
            .search-box { max-width: 65%; width: 100%; }
            .profile-details { display: none; }
            .content { padding: 17px 12px; }
            .welcome-row { align-items: flex-start; flex-direction: column; }
            .stats { gap: 10px; }
            .stat-card { padding: 14px; }
            .stat-value { font-size: 22px; }
            .panel { padding: 15px; }
        }

        @media(max-width: 400px) {
            .stats { grid-template-columns: 1fr; }
        }




/* Mobile hamburger button */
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

.mobile-menu-toggle svg {
    width: 21px;
    height: 21px;
}

/* Sidebar overlay */
.sidebar-overlay {
    display: none;
}

@media (max-width: 750px) {
    .mobile-menu-toggle {
        display: inline-flex;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        height: 100vh;
        z-index: 1001;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        overflow-y: auto;
    }

    .sidebar.mobile-open {
        transform: translateX(0);
    }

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
        background: rgba(0, 0, 0, 0.45);
    }

    .main {
        margin-left: 0;
        width: 100%;
    }

    body.sidebar-open {
        overflow: hidden;
    }
}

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

        <a href="{{ route('admin.dashboard') }}" class="nav-link active">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                </svg>
            </span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </span>
            <span class="nav-text">Orders</span>
            <span class="nav-count">{{ $totalOrders }}</span>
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
            <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open navigation menu" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="8" x2="20" y2="8"/>
                    <line x1="4" y1="15" x2="14" y2="15"/>
                </svg>
            </button>

            <form class="search-box" method="GET" action="{{ route('admin.orders.index') }}">
                <input type="search" name="search" placeholder="Search orders or customers...">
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
                    <h1>Welcome Back, {{ auth()->user()->name }}!</h1>
                    <p>Here's what's happening with your store today.</p>
                </div>

                <a href="{{ url('/') }}" target="_blank" class="view-store">
                    View Store ↗
                </a>
            </div>

            <section class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Orders</span>
                        <span class="stat-icon green">▤</span>
                    </div>
                    <div class="stat-value">{{ number_format($totalOrders) }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Order Value</span>
                        <span class="stat-icon blue">₹</span>
                    </div>
                    <div class="stat-value">₹{{ number_format($totalOrderValue, 2) }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Products</span>
                        <span class="stat-icon orange">□</span>
                    </div>
                    <div class="stat-value">{{ number_format($totalProducts) }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Customers</span>
                        <span class="stat-icon purple">♙</span>
                    </div>
                    <div class="stat-value">{{ number_format($totalCustomers) }}</div>
                </div>

            </section>

            <section class="charts">

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Sales Overview</h2>
                        <span class="muted">Last 7 days · Order value</span>
                    </div>

                    <div class="chart">
                        @foreach($salesData as $day)
                            <div class="chart-day">
                                <div
                                    class="bar"
                                    title="{{ $day['orders'] }} orders · ₹{{ number_format($day['revenue'], 2) }}"
                                    style="height: {{ $day['revenue'] > 0 ? max(3, ($day['revenue'] / $maxRevenue) * 100) : 2 }}%;"
                                ></div>
                                <span class="chart-label">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Order Status</h2>
                        <span class="muted">{{ $totalOrders }} total</span>
                    </div>

                    <div class="status-content">
                        <div
                            class="donut"
                            style="background: conic-gradient({!! implode(', ', $gradientParts) !!});"
                        >
                            <div class="donut-center">
                                {{ $totalOrders }}
                                <small>Orders</small>
                            </div>
                        </div>

                        <div class="status-list">
                            @foreach($statuses as $key => $status)
                                <div class="status-item">
                                    <span class="dot" style="background:{{ $status['color'] }}"></span>
                                    <span>{{ $status['label'] }}</span>
                                    <strong>{{ $statusCounts[$key] }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </section>

            <section class="bottom-grid">

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Recent Orders</h2>
                        <a class="view-all" href="{{ route('admin.orders.index') }}">
                            View All Orders →
                        </a>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a class="order-link"
                                               href="{{ route('admin.orders.show', $order) }}">
                                                {{ $order->order_number }}
                                            </a>
                                        </td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                        <td>₹{{ number_format($order->total, 2) }}</td>
                                        <td>{{ strtoupper($order->payment_method) }}</td>
                                        <td>
                                            <span class="badge {{ $order->order_status }}">
                                                {{ $order->order_status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty">No orders found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Top Selling Products</h2>
                        <span class="muted">By units sold</span>
                    </div>

                    @forelse($topProducts as $product)
                        <div class="product-row">
                            <div>
                                <div class="product-name">{{ $product->product_name }}</div>
                                <div class="product-qty">Sold units</div>
                            </div>
                            <span class="sold-badge">{{ $product->units_sold }} sold</span>
                        </div>
                    @empty
                        <div class="empty">No product sales yet.</div>
                    @endforelse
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
