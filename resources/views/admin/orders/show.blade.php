
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details | SABHORA MART</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f7f5;
            color: #26372e;
            font-family: Arial, sans-serif;
        }

        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 225px;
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
            font-family: Arial, sans-serif;
            font-size: 21px;
            font-weight: bold;
        }

        .brand small {
            display: block;
            margin-top: 5px;
            font-size: 10px;
            letter-spacing: 2px;
            color: #b8d1c2;
            font-weight: normal;
        }

        .nav-title {
            padding: 12px;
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
        }

        .nav-disabled { opacity: .65; }

        .nav-count {
            margin-left: auto;
            background: white;
            color: #06432f;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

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

        /* MAIN AND TOPBAR */
        .main {
            margin-left: 225px;
            width: calc(100% - 225px);
            min-width: 0;
        }

        .topbar {
            min-height: 72px;
            padding: 0 28px;
            background: white;
            border-bottom: 1px solid #e8ece8;
            display: flex;
            align-items: center;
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
            margin-left: auto;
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

        /* CONTENT */
        .content {
            padding: 28px;
            max-width: 1600px;
            margin: auto;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: #7b867e;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #176b4b;
            text-decoration: none;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .heading-icon {
            width: 54px;
            height: 54px;
            color: #087447;
            flex-shrink: 0;
        }

        h1 {
            color: #06432f;
            font-size: 28px;
            font-family: Arial, sans-serif;
        }

        .order-reference {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 7px;
            color: #68756c;
            font-size: 13px;
        }

        .copy-btn {
            border: 0;
            background: transparent;
            color: #176b4b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .heading-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 15px;
            background: white;
            color: #173f2c;
            border: 1px solid #e0e5e0;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .action-btn:hover { background: #eaf4ed; }

        /* STATUS STRIP */
        .summary-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: #e8f5ec;
            border: 1px solid #d5e9db;
            border-radius: 12px;
            padding: 18px 10px;
            margin-bottom: 20px;
        }

        .strip-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            min-width: 0;
            border-right: 1px solid #d5e5d9;
        }

        .strip-item:last-child { border-right: 0; }

        .strip-icon {
            width: 25px;
            height: 25px;
            color: #087447;
            flex-shrink: 0;
        }

        .strip-label {
            color: #62776a;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .strip-value {
            color: #173f2c;
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 8px;
            background: #e7efff;
            color: #2459b5;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-badge.pending {
            background: #fff1d9;
            color: #986b16;
        }

        .status-badge.shipped {
            background: #e7efff;
            color: #2459b5;
        }

        .status-badge.delivered {
            background: #e2f5e9;
            color: #16834a;
        }

        .status-badge.cancelled {
            background: #fde9e7;
            color: #b23b35;
        }

        /* CARDS */
        .details-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 18px;
            align-items: start;
        }

        .column { min-width: 0; }

        .panel {
            background: white;
            border: 1px solid #e5e9e5;
            border-radius: 12px;
            padding: 21px;
            margin-bottom: 16px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 17px;
            color: #06432f;
            font-size: 19px;
            font-weight: bold;
        }

        .panel-heading svg {
            width: 23px;
            height: 23px;
            flex-shrink: 0;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }

        .detail:last-child { border-bottom: 0; }

        .detail span:first-child { color: #77847a; }

        .detail strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* STATUS FORM */
        .status-form label {
            display: block;
            margin-bottom: 9px;
            color: #68756c;
            font-size: 13px;
        }

        .status-form select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2dc;
            border-radius: 8px;
            background: white;
            margin-bottom: 14px;
            outline: none;
            font-size: 13px;
        }

        .status-form select:focus { border-color: #176b4b; }

        .update-btn {
            width: 100%;
            padding: 13px;
            background: #06432f;
            color: white;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .update-btn:hover { background: #176b4b; }

        /* ORDER SUMMARY */
        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            font-size: 13px;
        }

        .total-row span:first-child { color: #77847a; }

        .grand-total {
            margin-top: 7px;
            padding: 15px;
            background: #e5f5e9;
            border-radius: 9px;
            color: #06432f;
            font-size: 18px;
            font-weight: bold;
        }

        .payment-note {
            padding: 12px;
            margin-top: 13px;
            border-radius: 7px;
            background: #f7f5ef;
            color: #68756c;
            font-size: 12px;
            line-height: 1.6;
        }

        /* ORDER ITEMS */
        .items-panel { margin-top: 2px; }

        .items-table-wrap { overflow-x: auto; }

        .items-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            text-align: left;
        }

        .items-table th {
            padding: 12px;
            background: #f5f7f5;
            color: #68756c;
            font-size: 12px;
        }

        .items-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }

        .items-table td:last-child,
        .items-table th:last-child { text-align: right; }

        .items-table td:nth-child(3),
        .items-table td:nth-child(4),
        .items-table th:nth-child(3),
        .items-table th:nth-child(4) { text-align: center; }

        .item-name { color: #173f2c; font-weight: bold; }

        .item-price {
            display: block;
            margin-top: 5px;
            color: #879087;
            font-size: 11px;
        }

        .item-number { color: #68756c; }

        .success {
            padding: 13px 15px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #e4f3e8;
            color: #26713c;
            font-size: 13px;
        }

        .error {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #fde9e7;
            color: #b23b35;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .content { padding: 22px; }
            .summary-strip { grid-template-columns: repeat(2, 1fr); }
            .strip-item:nth-child(2) { border-right: 0; }
            .strip-item:nth-child(-n+2) { padding-bottom: 15px; }
            .strip-item:nth-child(n+3) { padding-top: 15px; }
        }

        @media(max-width: 750px) {
            .mobile-menu-toggle { display: inline-flex; }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: 220px;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform .3s ease;
                overflow-y: auto;
            }

            .sidebar.mobile-open { transform: translateX(0); }

            .sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1000;
                background: rgba(0,0,0,.45);
            }

            .main { margin-left: 0; width: 100%; }

            .topbar {
                min-height: 65px;
                padding: 12px;
                gap: 10px;
            }

            .search-box { width: 100%; max-width: none; }
            .profile-details { display: none; }

            .content { padding: 18px 12px; }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .heading-actions { width: 100%; }

            .heading-actions .action-btn {
                flex: 1;
            }

            .heading-icon { width: 42px; height: 42px; }
            h1 { font-size: 23px; }

            .summary-strip { grid-template-columns: 1fr 1fr; }
            .strip-item { padding: 10px !important; }
            .strip-item:nth-child(odd) { border-right: 1px solid #d5e5d9; }
            .strip-item:nth-child(even) { border-right: 0; }

            .details-grid { grid-template-columns: 1fr; }
            .panel { padding: 17px; }
        }

        @media(max-width: 420px) {
            .summary-strip { grid-template-columns: 1fr; }
            .strip-item,
            .strip-item:nth-child(odd) {
                border-right: 0;
                border-bottom: 1px solid #d5e5d9;
                padding: 12px !important;
            }
            .strip-item:last-child { border-bottom: 0; }
            .heading-actions { flex-direction: column; }
        }

        body.sidebar-open { overflow: hidden; }

        /* SHIPPING LABEL AND INVOICE PRINT */
        .shipping-label,
        .invoice-document {
            display: none;
        }

        /* SHIPPING LABEL DESIGN */
        .shipping-label {
            width: 4in;
            height: 6in;
            padding: 0.22in;
            background: white;
            color: #111;
            font-family: Arial, sans-serif;
            border: 1px solid #222;
            overflow: hidden;
        }

        .label-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
            border-bottom: 2px solid #111;
        }

        .label-header h2 { font-size: 19px; font-weight: 800; }
        .label-header span { font-size: 10px; font-weight: bold; }
        .label-section { padding: 12px 0; border-bottom: 1px solid #777; }
        .label-section small {
            display: block;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 7px;
        }
        .label-section h3 { font-size: 15px; margin-bottom: 6px; }
        .label-section p { font-size: 11px; line-height: 1.5; }
        .label-section h2 { font-size: 16px; margin-top: 7px; }
        .label-footer {
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            font-weight: bold;
        }

        /* INVOICE SCREEN/PAPER DESIGN */
        .invoice-document {
            width: 100%;
            max-width: 800px;
            margin: 24px auto;
            padding: 34px;
            background: #fff;
            color: #202820;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }

        .invoice-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 22px;
            border-bottom: 3px solid #06432f;
        }
        .invoice-brand h2 {
            color: #06432f;
            font-size: 26px;
            letter-spacing: .3px;
        }
        .invoice-brand p,
        .invoice-meta p { margin-top: 4px; color: #667168; }
        .invoice-meta { text-align: right; }
        .invoice-meta h1 {
            color: #06432f;
            font-size: 25px;
            letter-spacing: 1px;
        }
        .invoice-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin: 25px 0;
        }
        .invoice-info h3 {
            margin-bottom: 9px;
            color: #06432f;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }
        .invoice-info p { margin: 3px 0; overflow-wrap: anywhere; }
        .invoice-items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .invoice-items th {
            padding: 11px 9px;
            background: #edf4ef;
            color: #06432f;
            text-align: left;
            font-size: 11px;
        }
        .invoice-items td {
            padding: 11px 9px;
            border-bottom: 1px solid #e5eae6;
            vertical-align: top;
        }
        .invoice-items th:nth-child(1),
        .invoice-items td:nth-child(1) { width: 7%; text-align: center; }
        .invoice-items th:nth-child(3),
        .invoice-items th:nth-child(4),
        .invoice-items th:nth-child(5),
        .invoice-items td:nth-child(3),
        .invoice-items td:nth-child(4),
        .invoice-items td:nth-child(5) { text-align: right; white-space: nowrap; }
        .invoice-totals {
            width: 280px;
            max-width: 100%;
            margin: 18px 0 0 auto;
        }
        .invoice-total-row {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 7px 0;
        }
        .invoice-grand-total {
            margin-top: 6px;
            padding: 12px;
            background: #eaf4ed;
            color: #06432f;
            font-size: 17px;
            font-weight: bold;
        }
        .invoice-payment {
            margin-top: 24px;
            padding: 13px 15px;
            border: 1px solid #dce8df;
            background: #f7faf7;
        }
        .invoice-footer {
            margin-top: 35px;
            padding-top: 13px;
            border-top: 1px solid #dfe5e0;
            color: #68756c;
            text-align: center;
            font-size: 11px;
        }

        @media print {
            @page invoice-page {
                size: A4 portrait;
                margin: 12mm;
            }
            @page shipping-label-page {
                size: 4in 6in;
                margin: 0;
            }

            body {
                margin: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            body.print-invoice { page: invoice-page; }
            body.print-shipping-label { page: shipping-label-page; }

            body.print-invoice .layout,
            body.print-shipping-label .layout {
                display: none !important;
            }

            body.print-invoice .invoice-document {
                display: block !important;
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
            }

            body.print-shipping-label .shipping-label {
                display: block !important;
                width: 4in;
                height: 6in;
                margin: 0;
                border: none;
            }

            .invoice-items tr,
            .invoice-info-grid,
            .invoice-totals,
            .invoice-payment {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

        @media(max-width: 600px) {
            .invoice-document { padding: 20px; }
            .invoice-top { flex-direction: column; }
            .invoice-meta { text-align: left; }
            .invoice-info-grid { grid-template-columns: 1fr; gap: 18px; }
            .invoice-items { font-size: 11px; }
            .invoice-items th, .invoice-items td { padding: 8px 5px; }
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

        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                </svg>
            </span>
            Dashboard
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link active">
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </span>
            Orders
        </a>

        <div class="nav-title">STORE MANAGEMENT</div>

        <div class="nav-disabled">
            <span class="nav-icon">□</span> Products · Soon
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">◇</span> Categories · Soon
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">♙</span> Customers · Soon
        </div>

        <div class="nav-disabled">
            <span class="nav-icon">▣</span> Payments · Soon
        </div>

        <div class="nav-title">ANALYTICS</div>

        <div class="nav-disabled">
            <span class="nav-icon">▥</span> Reports · Soon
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
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="8" x2="20" y2="8"/>
                    <line x1="4" y1="15" x2="14" y2="15"/>
                </svg>
            </button>

            <form class="search-box"
                  method="GET"
                  action="{{ route('admin.orders.index') }}">
                <input type="search"
                       name="search"
                       placeholder="Search orders or customers...">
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

            <div class="breadcrumb">
                <a href="{{ route('admin.orders.index') }}">Orders</a>
                <span>›</span>
                <strong>Order Details</strong>
            </div>

            <div class="page-heading">

                <div class="heading-left">
                    <svg class="heading-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.6"
                         stroke-linejoin="round">
                        <path d="m12 2 9 5v10l-9 5-9-5V7z"/>
                        <path d="m3 7 9 5 9-5"/>
                        <path d="M12 12v10"/>
                        <path d="M12 2v10"/>
                    </svg>

                    <div>
                        <h1>Order Details</h1>
                        <div class="order-reference">
                            Order #{{ $order->order_number }}

                            <button type="button"
                                    class="copy-btn"
                                    onclick="copyOrderNumber()"
                                    title="Copy order number">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="2">
                                    <rect x="8" y="8" width="13" height="13" rx="2"/>
                                    <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="heading-actions">
                    <a href="{{ route('admin.orders.index') }}" class="action-btn">
                        ← Back to Orders
                    </a>

                    
                    <button type="button"
                            class="action-btn"
                            onclick="printShippingLabel()">
                        Print Shipping Label
                    </button>

                    <button type="button" class="action-btn" onclick="printInvoice()">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9V2h12v7"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v8H6z"/>
                        </svg>
                        Print Invoice
                    </button>
                </div>

            </div>

            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <!-- ORDER SUMMARY STRIP -->
            <section class="summary-strip">

                <div class="strip-item">
                    <svg class="strip-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <div>
                        <div class="strip-label">Order Date</div>
                        <div class="strip-value">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>
                </div>

                <div class="strip-item">
                    <svg class="strip-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <path d="M2 10h20M6 15h3"/>
                    </svg>
                    <div>
                        <div class="strip-label">Payment Method</div>
                        <div class="strip-value">
                            {{ strtoupper($order->payment_method) }}
                        </div>
                    </div>
                </div>

                <div class="strip-item">
                    <svg class="strip-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <ellipse cx="12" cy="5" rx="8" ry="3"/>
                        <path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/>
                        <path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>
                    </svg>
                    <div>
                        <div class="strip-label">Total Amount</div>
                        <div class="strip-value">
                            ₹{{ number_format($order->total, 2) }}
                        </div>
                    </div>
                </div>

                <div class="strip-item">
                    <svg class="strip-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m12 2 8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <div>
                        <div class="strip-label">Order Status</div>
                        <div class="strip-value">
                            <span class="status-badge {{ $order->order_status }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                    </div>
                </div>

            </section>

            <!-- DETAILS GRID -->
            <div class="details-grid">

                <div class="column">

                    <!-- CUSTOMER INFORMATION -->
                    <section class="panel">
                        <h2 class="panel-heading">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                            </svg>
                            Customer Information
                        </h2>

                        <div class="detail">
                            <span>Full Name</span>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>

                        <div class="detail">
                            <span>Email</span>
                            <strong>{{ $order->customer_email }}</strong>
                        </div>

                        <div class="detail">
                            <span>Mobile</span>
                            <strong>{{ $order->customer_phone }}</strong>
                        </div>
                    </section>

                    <!-- DELIVERY ADDRESS -->
                    <section class="panel status-panel">
                        <h2 class="panel-heading">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            Delivery Address
                        </h2>

                        <div class="detail">
                            <span>Address</span>
                            <strong>{{ $order->address }}</strong>
                        </div>

                        <div class="detail">
                            <span>City</span>
                            <strong>{{ $order->city }}</strong>
                        </div>

                        <div class="detail">
                            <span>State</span>
                            <strong>{{ $order->state }}</strong>
                        </div>

                        <div class="detail">
                            <span>PIN Code</span>
                            <strong>{{ $order->pincode }}</strong>
                        </div>

                        <div class="detail">
                            <span>Landmark</span>
                            <strong>{{ $order->landmark ?: 'Not provided' }}</strong>
                        </div>
                    </section>

                </div>

                <div class="column">

                    <!-- UPDATE STATUS -->
                    <section class="panel">
                        <h2 class="panel-heading">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="M20 7v5h-5"/>
                                <path d="M4 17v-5h5"/>
                                <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12"/>
                                <path d="M4 12l2.8 5a7 7 0 0 0 11.6-2"/>
                            </svg>
                            Update Order Status
                        </h2>

                        <form class="status-form"
                              method="POST"
                              action="{{ route('admin.orders.updateStatus', $order) }}">

                            @csrf
                            @method('PATCH')

                            <label for="order_status">Order Status</label>

                            <select id="order_status" name="order_status" required>
                                @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                    <option value="{{ $status }}"
                                        @selected($order->order_status === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="update-btn">
                                ✓ &nbsp; Update Status
                            </button>

                        </form>
                    </section>

                    <!-- ORDER SUMMARY -->
                    <section class="panel">
                        <h2 class="panel-heading">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="M3 3h2l2.5 12h11l3-9H6"/>
                                <circle cx="10" cy="20" r="1"/>
                                <circle cx="18" cy="20" r="1"/>
                            </svg>
                            Order Summary
                        </h2>

                        <div class="total-row">
                            <span>Subtotal</span>
                            <strong>₹{{ number_format($order->subtotal, 2) }}</strong>
                        </div>

                        <div class="total-row">
                            <span>Shipping</span>
                            <strong>
                                {{ $order->shipping == 0 ? 'FREE' : '₹' . number_format($order->shipping, 2) }}
                            </strong>
                        </div>

                        <div class="total-row grand-total">
                            <span>Total</span>
                            <span>₹{{ number_format($order->total, 2) }}</span>
                        </div>

                        <div class="payment-note">
                            <strong>Payment Status:</strong>
                            {{ ucfirst($order->payment_status) }}

                            @if($order->payment_method === 'cod')
                                <br><br>
                                Cash on Delivery: payment is pending until collected.
                            @endif
                        </div>
                    </section>

                </div>

            </div>

            <!-- ORDER ITEMS -->
            <section class="panel items-panel">

                <h2 class="panel-heading">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="m12 2 9 5-9 5-9-5z"/>
                        <path d="M3 7v10l9 5 9-5V7"/>
                        <path d="M12 12v10"/>
                    </svg>
                    Order Items ({{ $order->items->count() }})
                </h2>

                <div class="items-table-wrap">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $index => $item)
                                <tr>
                                    <td class="item-number">{{ $index + 1 }}</td>

                                    <td>
                                        <span class="item-name">
                                            {{ $item->product_name }}
                                        </span>
                                    </td>

                                    <td>
                                        ₹{{ number_format($item->price, 2) }}
                                    </td>

                                    <td>{{ $item->quantity }}</td>

                                    <td>
                                        <strong>
                                            ₹{{ number_format($item->line_total, 2) }}
                                        </strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </section>

        </main>

    </div>
</div>

<!-- SHIPPING LABEL -->
<div class="shipping-label">
    <div class="label-header">
        <h2>SABHORA MART</h2>
        <span>SHIPMENT</span>
    </div>

    <div class="label-section">
        <small>SHIP TO</small>
        <h3>{{ $order->customer_name }}</h3>
        <p>{{ $order->address }}</p>
        <p>
            {{ $order->city }}, {{ $order->state }}
        </p>
        <h2>PIN: {{ $order->pincode }}</h2>
        <p>Mobile: {{ $order->customer_phone }}</p>
    </div>

    <div class="label-section">
        <small>ORDER DETAILS</small>
        <p>Order: {{ $order->order_number }}</p>
        <h3>
            {{ strtoupper($order->payment_method) }}
        </h3>

        @if($order->payment_method === 'cod')
            <h2>COLLECT: ₹{{ number_format($order->total, 2) }}</h2>
        @else
            <h2>PAID</h2>
        @endif
    </div>

    <div class="label-footer">
        SABHORA MART · HANDLE WITH CARE
    </div>
</div>


<!-- PRINT-ONLY INVOICE -->
<section class="invoice-document" aria-label="SABHORA MART order invoice">
    <div class="invoice-top">
        <div class="invoice-brand">
            <h2>SABHORA MART</h2>
            <p>Order invoice / payment summary</p>
        </div>
        <div class="invoice-meta">
            <h1>INVOICE</h1>
            <p><strong>Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <div class="invoice-info-grid">
        <div class="invoice-info">
            <h3>Bill To</h3>
            <p><strong>{{ $order->customer_name }}</strong></p>
            <p>{{ $order->customer_email }}</p>
            <p>{{ $order->customer_phone }}</p>
        </div>
        <div class="invoice-info">
            <h3>Delivery Address</h3>
            <p><strong>{{ $order->customer_name }}</strong></p>
            <p>{{ $order->address }}</p>
            <p>{{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</p>
            @if($order->landmark)
                <p>Landmark: {{ $order->landmark }}</p>
            @endif
        </div>
    </div>

    <table class="invoice-items">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>₹{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="invoice-totals">
        <div class="invoice-total-row">
            <span>Subtotal</span>
            <strong>₹{{ number_format($order->subtotal, 2) }}</strong>
        </div>
        <div class="invoice-total-row">
            <span>Shipping</span>
            <strong>{{ $order->shipping == 0 ? 'FREE' : '₹' . number_format($order->shipping, 2) }}</strong>
        </div>
        <div class="invoice-total-row invoice-grand-total">
            <span>Order Total</span>
            <span>₹{{ number_format($order->total, 2) }}</span>
        </div>
    </div>

    <div class="invoice-payment">
        <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
        <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
        @if($order->payment_method === 'cod')
            <p>Cash on Delivery — collect ₹{{ number_format($order->total, 2) }} from the customer.</p>
        @endif
    </div>

    <div class="invoice-footer">
        Thank you for shopping with SABHORA MART.<br>
        Generated from your SABHORA MART order record.
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuButton = document.getElementById('mobileMenuToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (menuButton && sidebar && overlay) {

        function openMenu() {
            sidebar.classList.add('mobile-open');
            overlay.classList.add('active');
            document.body.classList.add('sidebar-open');
            menuButton.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            document.body.classList.remove('sidebar-open');
            menuButton.setAttribute('aria-expanded', 'false');
        }

        menuButton.addEventListener('click', function () {
            sidebar.classList.contains('mobile-open') ? closeMenu() : openMenu();
        });

        overlay.addEventListener('click', closeMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeMenu();
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 750) closeMenu();
        });
    }

});

function copyOrderNumber() {
    const orderNumber = @json($order->order_number);

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(orderNumber)
            .then(() => alert('Order number copied!'))
            .catch(() => alert('Could not copy order number.'));
    } else {
        const textArea = document.createElement('textarea');
        textArea.value = orderNumber;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        textArea.remove();
        alert('Order number copied!');
    }
}




function printInvoice() {
    document.body.classList.remove('print-shipping-label');
    document.body.classList.add('print-invoice');

    window.addEventListener('afterprint', function () {
        document.body.classList.remove('print-invoice');
    }, { once: true });

    window.print();
}

function printShippingLabel() {
    document.body.classList.add('print-shipping-label');

    window.addEventListener('afterprint', function () {
        document.body.classList.remove('print-shipping-label');
    }, { once: true });

    window.print();
}
</script>

</body>
</html>
