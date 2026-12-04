<?php 
include __DIR__ . '/../../includes/admin_check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> MERVZ Place Beach Resort | Admin </title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }
        body {
            color: #666b60; font-family: 'Nunito', sans-serif;
            background: #f7f7f2;
        }
        h1, h2, h3, h4, h5 {
            font-family: 'Fraunces', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            color: white;
            background: #303b2a;
            height: 100vh; width: 255px;
            position: fixed; top: 0; left: 0; z-index: 1000;
            display: flex; flex-direction: column;
            transition: 0.3s;
        }
        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px 22px;
        }
        .sidebar-header h4 {
            font-size: 23px;  
            margin-bottom: 3px;
        }
        .sidebar-header h4 span {
            color: #c3d193;
        }
        .sidebar-header small {
            color: #aeb7a2; font-size: 10px; 
            text-transform: uppercase; letter-spacing: 2px; 
        }
        .sidebar-menu {
            padding: 20px 12px;
            flex: 1; overflow-y: auto;
        }
        .menu-label {
            color: #a8b197;
            font-size: 10px; font-weight: 800;
            letter-spacing: 2px;
            padding: 10px 13px; margin-top: 8px;
        }
        .sidebar-link {
            color: #d0d6c8;
            text-decoration: none; font-size: 14px;  font-weight: 700;
            display: flex; align-items: center;
            gap: 13px; padding: 12px 14px; margin-bottom: 5px;
            transition: 0.2s;
        }
        .sidebar-link i {
            font-size: 18px;
        }
        .sidebar-link:hover, 
        .sidebar-link.active {
            background: #a9b879;
            color: white;
        }
        .sidebar-footer {
            padding: 18px 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-footer a {
            color: #e5e9de;
            text-decoration: none; font-size: 14px;
            text-align: center;
        }

        /* Main */
        .main-content {
            margin-left: 255px;
        }

        /* Top navigation bar */
        .top-navbar {
            height: 75px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            padding: 0 30px;
            display: flex; align-items: center; justify-content: space-between;
            top: 0; z-index: 100;
        }
        .tap-navbar-title {
            color: #303b2a; font-size: 18px; font-weight: 800;
        }
        .admin-profile {
            display: flex;
            gap: 12px;
        }
        .admin-pic {
            font-size: 20px;
            width: 40px; height: 40px;
            border-radius: 50%;
            background: #e9eddc; color: #829354;
            display: flex; align-items: center; justify-content: center;
        }
        .admin-info h6 {
            color: #303b2a; font-size: 13px; font-weight: 800;
            margin: 0;
        }
        .admin-info small {
            color: #999; font-size: 11px;
        }
        .menu-toggle {
            color: #303b2a; font-size: 24px;
            background: transparent; border: none; 
            display: none;   
        }

        .page-content {
            padding: 30px;
        }
        .welcome-section {
            display: flex; align-items: center; justify-content: space-between;
            gap: 15px; margin-bottom: 30px;
        }
        .welcome-section h2 {
            color: #303b2a; font-size: 30px;
            margin-bottom: 7px;
        }
        .welcome-section p {
            font-size: 14px;
            margin: 0;
        }
        .date-display {
            background: white; border-radius: 7px; border: 1px solid #eeeeea;
            font-size: 13px; font-weight: 700;
            padding: 12px 18px;
        }

        .stat-card, 
        .content-card {
            background: white;
            border: 1px solid #eeeeea; border-radius: 7px;
            height: 100%;
            padding: 22px;
            transition: 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }
        .stat-top {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 18px;
        }
        .stat-icon {
            width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 6px;
            font-size: 21px;
        }
        .stat-card h3 {
            color: #303b2a;
            font-size: 30px; font-weight: 800; font-family: 'Nunito', sans-serif;
            margin-bottom: 3px;
        }
        .stat-card p {
            font-size: 13px;
            margin: 0;
        }
        .stat-label {
            color: #92978d;
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .content-card h5 {
            color: #303b2a;
            font-size: 17px; font-family: 'Nunito', sans-serif; font-weight: 800;
        }
        .content-card .subheading {
            color: #999;
            font-size: 12px;
        }
        .content-card .nav-link {
            color: #92978d;
        }

        .table {
            font-size: 13px;
        }
        .table thead th {
            color: #73796b;
            background: #f8f8f4;
            font-size: 11px;  font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.5px; padding: 15px 12px;
        }
        .primary-btn {
            color: white;
            font-size: 13px; font-weight: 800;
            background: #a9b879;
            border: none; border-radius: 4px;
            padding: 10px 18px;
        }
        .primary-btn:hover {
            background: #829354;
        }

        .section-heading {
            color: #303b2a;
            font-size: 28px;
        }
        .customer-name {
            color: #303b2a;
            font-weight: 800;
        }
        .status {
            display: inline-block;
            font-size: 11px; font-weight: 800;
            padding: 5px 12px;
            border-radius: 20px;
        }
        .status-pending {
            color: #d69751;
            background: #fff0df;
        }
        .status-confirmed {
            color: #829354;
            background: #e9eddc;
        }
        .status-cancelled {
            color: #b5534a;
            background: #f5d5d0;
        }
        .action-btn {
            color: #829354;
            background: white;
            border: 1px solid #d9dfc9; border-radius: 5px;
            width: 34px; height: 34px;
            margin-right: 4px;
            transition: 0.2s;
        }
        .action-btn:hover {
            color: white;
            background: #a9b879;
        }
        .action-btn:disabled {
            color: #bbbbbb;
            background: #f4f4f4;
            border-color: #eeeeee;
            cursor: not-allowed;
        }
        
        /* Setting right column */
        .profile-page {
            background: #f4f5f3;
            border-radius: 3px;
        }
        .profile-sidebar, .profile-content-card, .profile-summary-card {
            background: #ffffff;
            border-radius: 15px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        }
        .profile-sidebar {
            padding: 25px;
            min-height: 55%;
        }
        .profile-avatar {
            color: #829354;
            background: #e9eddc;
            width: 95px; height: 95px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 38px; font-weight: 600;
            margin: 0 auto 15px;
        }
        .profile-sidebar h5 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .profile-sidebar .profile-email {
            color: #888;
            text-align: center;
            font-size: 13px;
            margin-bottom: 25px;
            word-break: break-word;
        }
        .profile-menu {
            color: #666;
            display: block;
            text-decoration: none;
            border-radius: 7px;
            padding: 13px 15px; margin-bottom: 8px;
            transition: 0.3s;
        }

        .profile-menu:hover,
        .profile-menu.active {
            color: #303b2a;
            background: #f7f7f2;
        }
        .profile-menu i {
            margin-right: 10px;
        }
        .profile-menu.logout:hover {
            color: #303b2a;
            background: #f7f7f2;
        }
        .profile-summary-card {
            padding: 20px; gap: 15px;
            height: 100%;
            display: flex; align-items: center;
        }

        .profile-content-card {
            padding: 25px; margin-bottom: 30px;
        }
        .profile-content-card h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* Setting buttons */
        .edit-btn, .save-btn, .cancel-btn, .change-btn {
            border: none; border-radius: 8px;
            padding: 10px 18px;
            font-size: 14px; font-weight: 700;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        /* Edit */
        .edit-btn, .change-btn {
            color: #fff;
            background: #a9b879;
        }
        .edit-btn:hover,
        .change-btn:hover {
            background: #829354;
            transform: translateY(-2px);
        }
        /* Save */
        .save-btn {
            color: #fff;
            background: #303b2a;
        }
        .save-btn:hover {
            background: #3f4d37;
            transform: translateY(-2px);
        }
        /* Cancel */
        .cancel-btn {
            color: #666b60;
            background: #f8f7f2;
            border: 1px solid #d9dccf;
            margin-right: 8px;
        }
        .cancel-btn:hover {
            color: #303b2a;
            background: #ece9df; 
        }

        .profile-label {
            color: #888;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .profile-value {
            color: #303b3b;
            font-weight: 500;
            margin-bottom: 20px;
            word-break: break-word;
        }
        .profile-input {
            border: 1px solid #e1e5e3; border-radius: 8px;
            padding: 11px 13px;
        }
        .profile-input:focus {
            border-color: #279b9e; box-shadow: 0 0 0 0.15rem rgba(39, 155, 158, 0.15);
        }

        .profile-section {
            scroll-margin-top: 100px;
        }

        /* Avatar dropdown (top right) */
        .profile-toggle {
            color: #666b60;
            background: none;
            border: none; padding: 0;
            align-items: center;
            text-align: left;
        }
        .profile-toggle:hover .admin-pic {
            background: #a9b879; color: white;
        }
        .dropdown-menu {
            font-size: 14px; font-weight: 700;
            border: 1px solid #eeeeea; border-radius: 7px;
            padding: 8px;
        }
        .dropdown-item {
            color: #555b50;
            border-radius: 5px;
            padding: 9px 14px;
        }
        .dropdown-item:hover,
        .dropdown-item:active {
            color: #303b2a;
            background: #e9eddc;
        }

        /* Resort facilities cards */
        .unit-card {
            background: white;
            border: 1px solid #eeeeea; border-radius: 5px;
            height: 100%;
            overflow: hidden;
            transition: 0.3s;
        }
        .unit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.09);
        }
        .unit-img {
            width: 100%; height: 200px;
            object-fit: cover;
        }
        .unit-body {
            padding: 20px;
        }
        .unit-id {
            color: #829354;
            font-size: 11px; font-weight: 800;
            letter-spacing: 2px;
        }
        .unit-name {
            color: #303b2a;
            font-size: 22px;
            margin: 5px 0 10px;
        }
        .unit-body p {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .unit-price {
            color: #829354;
            font-size: 20px; font-weight: 800;
        }
        .status-available {
            display: inline-block;
            color: #829354;
            background: #e9eddc;
            font-size: 11px; font-weight: 800;
            padding: 5px 14px;
            border-radius: 20px;
        }
        .status-unavailable {
            display: inline-block;
            color: #999;
            background: #f1f1f1;
            font-size: 11px; font-weight: 800;
            padding: 5px 14px;
            border-radius: 20px;
        }

        /* Customer information (modal) */
        .customer-avatar {
            color: #829354;
            background: #e9eddc;
            width: 65px; height: 65px; min-width: 65px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            font-size: 26px; font-weight: 800;
        }
        .detail-box {
            background: #f8f7f2;
            border-radius: 6px;
            height: 100%;
            padding: 14px 16px;
        }
        .detail-box .detail-label {
            color: #92978d;
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .detail-box .detail-value {
            color: #303b2a;
            font-size: 17px; font-weight: 800;
            margin: 0;
        }
        .detail-box small {
            color: #888;
            font-size: 12px;
        }

        @media (max-width: 991px) {
            .sidebar { left: -255px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; } 
            .menu-toggle { display:block; }
        }

        @media (max-width: 576px) {
            .topbar { padding: 0 15px; }
            .page-content { padding: 20px 15px; }
            .welcome-section { align-items: flex-start; flex-direction: column; }
            .welcome-section h2 { font-size: 25px; }
            .admin-info { display: none; }
            .content-card { padding: 16px; }
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>

                <span class="top-navbar-title fw-bold" id="title">
                    <?= $pageTitle; ?>
                </span>
            </div>

            <div class="dropdown">
                <button type="button" class="admin-profile profile-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="admin-pic">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="admin-info">
                        <h6>
                            <?= htmlspecialchars($_SESSION['full_name']); ?> 
                        </h6>
                        <small> Resort Management </small>
                    </div>

                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="../index.php">
                            <i class="bi bi-house-door me-2"></i>
                            View Homepage
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="settings.php">
                            <i class="bi bi-gear me-2"></i>
                            Settings
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
     

