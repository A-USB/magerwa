<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle ?? 'Dashboard') ?> &mdash; MAGERWA VTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --magerwa-navy:  #0d2137;
            --magerwa-blue:  #1a3a5c;
            --magerwa-green: #1e8449;
            --magerwa-light: #d5f5e3;
            --sidebar-w:     260px;
        }
        body { background: #f0f2f5; font-family: 'Segoe UI', system-ui, sans-serif; }

        /* ---- Sidebar ---- */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--magerwa-navy);
            position: fixed;
            top: 0; left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
        }
        .sidebar-brand-icon {
            width: 40px; height: 40px;
            background: var(--magerwa-green);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: #fff; flex-shrink: 0;
        }
        .sidebar-brand-text h6 { color: #fff; margin: 0; font-weight: 700; font-size: .95rem; }
        .sidebar-brand-text small { color: rgba(255,255,255,.5); font-size: .72rem; }
        .nav-section {
            padding: 16px 12px 4px;
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255,255,255,.35);
            font-weight: 600;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px;
            color: rgba(255,255,255,.68);
            text-decoration: none;
            border-radius: 8px;
            margin: 1px 8px;
            font-size: .875rem;
            transition: all .18s;
        }
        .sidebar-link i { width: 20px; text-align: center; font-size: .85rem; }
        .sidebar-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar-link.active { background: var(--magerwa-green); color: #fff; }
        .sidebar-footer {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        /* ---- Main ---- */
        #main-content { margin-left: var(--sidebar-w); min-height: 100vh; }

        #topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: sticky; top: 0; z-index: 999;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        #topbar .page-heading { font-weight: 600; font-size: 1rem; color: #1a2f45; margin: 0; flex: 1; }
        .admin-badge {
            background: var(--magerwa-light);
            color: var(--magerwa-green);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 600;
        }

        .page-content { padding: 24px; }

        /* ---- Cards ---- */
        .stat-card {
            border: none; border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }
        .table-card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden; }
        .table-card .card-header { background: #fff; border-bottom: 1px solid #f0f2f5; font-weight: 600; }
        .table thead th {
            background: #f8f9fa;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6c757d;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .badge-plate {
            background: var(--magerwa-green);
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .btn-magerwa { background: var(--magerwa-green); color: #fff; border: none; }
        .btn-magerwa:hover { background: #196f3d; color: #fff; }

        /* ---- Flash ---- */
        .flash-alert { border-radius: 10px; }

        /* ---- Auth pages ---- */
        .auth-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--magerwa-navy) 0%, #0b5a37 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .auth-card { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .auth-logo {
            width: 60px; height: 60px;
            background: var(--magerwa-green);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #fff; margin: 0 auto 16px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--magerwa-green);
            box-shadow: 0 0 0 .2rem rgba(30,132,73,.2);
        }

        @media (max-width: 991px) {
            #sidebar { transform: translateX(calc(-1 * var(--sidebar-w))); }
            #sidebar.open { transform: translateX(0); }
            #main-content { margin-left: 0; }
            #sidebar-overlay { display: block !important; }
        }
    </style>
</head>
<body>

<?php
$admin = currentAdmin();
$activePage = $activePage ?? '';
?>

<!-- Sidebar overlay (mobile) -->
<div id="sidebar-overlay" class="d-none position-fixed top-0 start-0 w-100 h-100"
     style="background:rgba(0,0,0,.5);z-index:1039;" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<nav id="sidebar">
    <a class="sidebar-brand" href="<?= BASE ?>/dashboard.php">
        <div class="sidebar-brand-icon"><i class="fas fa-warehouse"></i></div>
        <div class="sidebar-brand-text">
            <h6>MAGERWA</h6>
            <small>Vehicle Tracking System</small>
        </div>
    </a>

    <div class="py-2">
        <div class="nav-section">Main</div>
        <a href="<?= BASE ?>/dashboard.php" class="sidebar-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="nav-section">Management</div>
        <a href="<?= BASE ?>/clients/index.php" class="sidebar-link <?= $activePage === 'clients' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Clients
        </a>
        <a href="<?= BASE ?>/vehicles/index.php" class="sidebar-link <?= $activePage === 'vehicles' ? 'active' : '' ?>">
            <i class="fas fa-car"></i> Vehicles
        </a>
        <a href="<?= BASE ?>/linkage/index.php" class="sidebar-link <?= $activePage === 'linkage' ? 'active' : '' ?>">
            <i class="fas fa-link"></i> Registrations
        </a>

        <div class="nav-section">Quick Actions</div>
        <a href="<?= BASE ?>/clients/create.php" class="sidebar-link">
            <i class="fas fa-user-plus"></i> Add Client
        </a>
        <a href="<?= BASE ?>/vehicles/create.php" class="sidebar-link">
            <i class="fas fa-plus-circle"></i> Add Vehicle
        </a>
        <a href="<?= BASE ?>/linkage/create.php" class="sidebar-link">
            <i class="fas fa-file-contract"></i> New Registration
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2 px-2">
            <div style="width:32px;height:32px;background:var(--magerwa-green);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-user text-white" style="font-size:.75rem;"></i>
            </div>
            <div style="overflow:hidden;">
                <div class="text-white" style="font-size:.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?= h($admin['names']) ?>
                </div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.45);">Administrator</div>
            </div>
        </div>
        <a href="<?= BASE ?>/logout.php" class="sidebar-link text-danger" style="color:#e74c3c !important;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<!-- Main content -->
<div id="main-content">
    <!-- Top bar -->
    <div id="topbar">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h6 class="page-heading"><?= h($pageTitle ?? 'Dashboard') ?></h6>
        <span class="admin-badge"><i class="fas fa-shield-alt me-1"></i><?= h($admin['names']) ?></span>
    </div>

    <div class="page-content">
        <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'danger' : $flash['type']) ?> alert-dismissible fade show flash-alert" role="alert">
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= h($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
