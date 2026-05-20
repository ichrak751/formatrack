<?php
include_once(__DIR__ . '/config.php');
if (!isset($page_title)) {
    $page_title = "FormaTrack";
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1e40af;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --light-bg: #f8fafc;
            --card-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            --card-shadow-hover: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: #1f2937;
            background: linear-gradient(135deg, var(--light-bg) 0%, #f0f9ff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand::before {
            content: '📚';
            font-size: 1.8rem;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.85) !important;
            margin: 0 0.3rem;
            border-radius: 0.5rem;
            padding: 0.5rem 1rem !important;
        }

        .nav-link:hover {
            color: #fff !important;
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.5rem;
            font-weight: 500;
            box-shadow: var(--card-shadow);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #065f46;
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: #7f1d1d;
            border-left: 4px solid var(--danger-color);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%);
            color: #78350f;
            border-left: 4px solid var(--warning-color);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 0.875rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-4px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: #fff;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .card-body {
            padding: 2rem;
        }

        /* Buttons */
        .btn {
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.65rem 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        .btn:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1e3a8a 100%);
            color: #fff;
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #6d28d9 100%);
            color: #fff;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #6d28d9 0%, #5b21b6 100%);
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
            color: #fff;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #fff;
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: #fff;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-icon {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .input-group-text {
            border: 2px solid #e5e7eb;
            background-color: #f9fafb;
            border-radius: 0.75rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Tables */
        .table {
            border-collapse: separate;
            border-spacing: 0 0.75rem;
            font-size: 0.95rem;
        }

        .table thead th {
            background-color: #f3f4f6;
            color: #1f2937;
            font-weight: 700;
            border: none;
            padding: 1rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        .table tbody tr:first-child td:first-child {
            border-radius: 0.75rem 0 0 0.75rem;
        }

        .table tbody tr:first-child td:last-child {
            border-radius: 0 0.75rem 0.75rem 0;
        }

        /* Dashboard Cards */
        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f9fafb 100%);
            border: 1px solid #e5e7eb;
            border-radius: 0.875rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
        }

        .stat-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-4px);
            border-color: var(--primary-color);
        }

        .stat-card-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .stat-card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0.5rem 0;
        }

        .stat-card-label {
            font-size: 0.95rem;
            color: #6b7280;
            font-weight: 500;
        }

        /* Feature Cards */
        .hero-card {
            background: linear-gradient(135deg, #fff 0%, #f9fafb 100%);
            border: 2px solid #e5e7eb;
            border-radius: 1rem;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .hero-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-4px);
        }

        .hero-card-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .feature-card {
            background: linear-gradient(135deg, #fff 0%, #f9fafb 100%);
            border: 1px solid #e5e7eb;
            border-radius: 0.875rem;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
            border-color: var(--primary-color);
        }

        .feature-card-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
        }

        .feature-card h5 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Auth Card */
        .auth-card {
            background: #fff;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 3rem;
        }

        .auth-card-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .auth-card-header h2 {
            color: #1f2937;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .auth-card-header p {
            color: #6b7280;
            font-size: 0.95rem;
        }

        /* Progress Bar */
        .progress {
            background-color: #e5e7eb;
            border-radius: 0.5rem;
            height: 0.5rem;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 0.5rem;
            transition: width 0.4s ease;
        }

        /* Badges */
        .badge {
            border-radius: 0.5rem;
            padding: 0.5rem 0.875rem;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-primary {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.2) 0%, rgba(37, 99, 235, 0.1) 100%);
            color: var(--primary-color);
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .badge-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.1) 100%);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(245, 158, 11, 0.1) 100%);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .badge-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(239, 68, 68, 0.1) 100%);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Spacing Utilities */
        .mt-5 { margin-top: 3rem !important; }
        .mb-5 { margin-bottom: 3rem !important; }
        .py-6 { padding-top: 3.5rem !important; padding-bottom: 3.5rem !important; }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.25rem;
            }

            .auth-card {
                padding: 1.5rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }

            .table {
                font-size: 0.85rem;
            }

            .btn {
                padding: 0.55rem 1.25rem;
                font-size: 0.85rem;
            }
        }

        /* Footer Link */
        footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: rgba(255, 255, 255, 0.8);
            text-align: center;
            padding: 2rem;
            margin-top: auto;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer a {
            color: #60a5fa;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #fff;
        }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo base_url('index.php'); ?>">FormaTrack</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['id'])) { ?>
                    <?php if ($_SESSION['role'] === 'apprenant') { ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('apprenant/dashboard.php'); ?>"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('apprenant/historique.php'); ?>"><i class="fas fa-history me-2"></i>Historique</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('apprenant/profil.php'); ?>"><i class="fas fa-user me-2"></i>Profil</a></li>
                    <?php } elseif ($_SESSION['role'] === 'formateur') { ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('formateur/sessions.php'); ?>"><i class="fas fa-chalkboard me-2"></i>Mes sessions</a></li>
                    <?php } elseif ($_SESSION['role'] === 'admin') { ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('admin/users/list.php'); ?>"><i class="fas fa-cogs me-2"></i>Administration</a></li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('logout.php'); ?>"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('index.php'); ?>"><i class="fas fa-home me-2"></i>Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('register.php'); ?>"><i class="fas fa-user-plus me-2"></i>Inscription</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo base_url('login.php'); ?>"><i class="fas fa-sign-in-alt me-2"></i>Connexion</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-5">
<?php if (isset($_SESSION['success_message']) && $_SESSION['success_message'] !== '') { ?>
    <div class="alert alert-success auto-hide-alert"><i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; ?></div>
    <?php $_SESSION['success_message'] = ''; ?>
<?php } ?>
<?php if (isset($_SESSION['error_message']) && $_SESSION['error_message'] !== '') { ?>
    <div class="alert alert-danger auto-hide-alert"><i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; ?></div>
    <?php $_SESSION['error_message'] = ''; ?>
<?php } ?>
