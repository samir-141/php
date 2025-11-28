<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Panel de Administración'; ?> - Barbería Elite Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#111827",
                        secondary: "#d97706",
                        accent: "#1f2937",
                        success: "#10b981",
                        danger: "#ef4444",
                        info: "#3b82f6"
                    },
                    fontFamily: {
                        sans: ['"Inter"', 'sans-serif'],
                        serif: ['"DM Serif Display"', 'serif']
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=DM+Serif+Display&display=swap');

        .sidebar {
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .sidebar-text {
            display: none;
        }

        .sidebar.collapsed .logo-text {
            display: none;
        }

        .sidebar.collapsed .expand-icon {
            transform: rotate(180deg);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .tab-button.active {
            border-bottom: 2px solid #d97706;
            color: #d97706;
        }

        .report-content {
            display: none;
        }

        .report-content.active {
            display: block;
        }

        .tab-button {
            padding: 0.5rem 1rem;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .tab-button:hover {
            color: #d97706;
            border-bottom-color: #d97706;
        }

        .tab-button.active {
            color: #d97706;
            border-bottom-color: #d97706;
            background-color: rgba(217, 119, 6, 0.1);
        }

        /* DataTables customization */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.3em 0.8em;
            margin-left: 2px;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #d97706;
            color: white !important;
            border: 1px solid #d97706;
        }

        /* Chart animations */
        .chart-container {
            position: relative;
            transition: all 0.3s ease;
        }

        .chart-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Report cards */
        .report-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }

        .report-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <!-- Admin Layout -->
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-primary text-white w-64 flex flex-col">
            <div class="p-4 flex items-center justify-between border-b border-gray-700">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-cut text-secondary text-2xl"></i>
                    <span class="logo-text text-xl font-bold font-serif">BARBERÍA MENSPIRE</span>
                </div>
                <button id="toggleSidebar" class="text-gray-300 hover:text-white" title="Colapsar menú">
                    <i class="fas fa-chevron-left expand-icon"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto py-4">
                <nav>
                    <div class="px-4 mb-6">
                        <p class="text-gray-400 uppercase text-xs font-bold sidebar-text">Principal</p>
                    </div>
                    <ul>
                        <li>
                            <a href="dashboard.php" class="flex items-center px-4 py-3 text-white bg-gray-800 tab-link"
                                data-tab="dashboard">
                                <i class="fas fa-tachometer-alt mr-3"></i>
                                <span class="sidebar-text">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="reservas.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="reservations">
                                <i class="fas fa-calendar-check mr-3"></i>
                                <span class="sidebar-text">Reservaciones</span>
                                <span
                                    class="ml-auto bg-secondary text-xs font-bold px-2 py-1 rounded-full sidebar-text"><?php echo $reservasCount ?? 0; ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="servicios.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="services">
                                <i class="fas fa-cut mr-3"></i>
                                <span class="sidebar-text">Servicios</span>
                            </a>
                        </li>
                        <li>
                            <a href="promociones.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="promotions">
                                <i class="fas fa-tag mr-3"></i>
                                <span class="sidebar-text">Promociones</span>
                            </a>
                        </li>
                        <li>
                            <a href="barberos.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="barbers">
                                <i class="fas fa-user-tie mr-3"></i>
                                <span class="sidebar-text">Barberos</span>
                            </a>
                        </li>
                        <li>
                            <a href="reportes.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="reports">
                                <i class="fas fa-chart-bar mr-3"></i>
                                <span class="sidebar-text">Reportes</span>
                            </a>
                        </li>
                    </ul>

                    <div class="px-4 mt-8 mb-6">
                        <p class="text-gray-400 uppercase text-xs font-bold sidebar-text">Configuración</p>
                    </div>
                    <ul>
                        <li>
                            <a href="horarios.php"
                                class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                                data-tab="business-hours">
                                <i class="fas fa-clock mr-3"></i>
                                <span class="sidebar-text">Horario</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center">
                    <img src="https://picsum.photos/200?random=admin" alt="Admin profile"
                        class="w-10 h-10 rounded-full">
                    <div class="ml-3 sidebar-text">
                        <p class="text-white font-medium"><?php echo $admin['nombre'] ?? 'Admin'; ?></p>
                        <p class="text-gray-400 text-sm">Administrador</p>
                    </div>
                    <a href="auth.php?action=logout" class="ml-auto text-gray-400 hover:text-white sidebar-text"
                        title="Cerrar sesión">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 id="pageTitle" class="text-2xl font-bold text-gray-800">
                        <?php echo $pageTitle ?? 'Panel de Administración'; ?>
                    </h1>
                    <div class="flex items-center space-x-4">
                        <button class="text-gray-600 hover:text-gray-900" title="Notificaciones">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-3 right-3 h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                        <div class="relative">
                            <input type="text" placeholder="Buscar..."
                                class="pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-6">