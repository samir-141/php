<?php
require_once __DIR__ . '/../app/controllers/AuthController.php';

// Verificar autenticación
$authController = new AuthController();
$authController->requireAuth();

$admin = $authController->getCurrentAdmin();
$pageTitle = 'Panel de Administración';
$reservasCount = 0; // Se calculará dinámicamente

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Admin Layout -->
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar bg-primary text-white w-64 flex flex-col">
        <div class="p-4 flex items-center justify-between border-b border-gray-700">
            <div class="flex items-center space-x-2">
                <i class="fas fa-cut text-secondary text-2xl"></i>
                <span class="logo-text text-xl font-bold font-serif">ELITE PRO</span>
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
                                class="ml-auto bg-secondary text-xs font-bold px-2 py-1 rounded-full sidebar-text"><?php echo $reservasCount; ?></span>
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
                        <a href="configuracion.php"
                            class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-gray-800 tab-link"
                            data-tab="settings">
                            <i class="fas fa-cog mr-3"></i>
                            <span class="sidebar-text">Ajustes</span>
                        </a>
                    </li>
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
                <img src="https://picsum.photos/200?random=admin" alt="Admin profile" class="w-10 h-10 rounded-full">
                <div class="ml-3 sidebar-text">
                    <p class="text-white font-medium"><?php echo htmlspecialchars($admin['nombre'] ?? 'Admin'); ?></p>
                    <p class="text-gray-400 text-sm">Administrador</p>
                </div>
                <a href="logout.php" class="ml-auto text-gray-400 hover:text-white sidebar-text" title="Cerrar sesión">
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
                <h1 id="pageTitle" class="text-2xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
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

        <!-- Content Area -->
        <main class="p-6">
            <!-- Dashboard Content -->
            <div id="dashboard" class="tab-content active">
                <div class="text-center py-12">
                    <i class="fas fa-tachometer-alt text-6xl text-gray-300 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-600 mb-2">Bienvenido al Panel de Administración</h2>
                    <p class="text-gray-500">Selecciona una opción del menú lateral para comenzar</p>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Toggle Sidebar
    document.getElementById('toggleSidebar').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('collapsed');
    });

    // Tab Navigation
    document.querySelectorAll('.tab-link').forEach(link => {
        link.addEventListener('click', function (e) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-link').forEach(tab => {
                tab.classList.remove('text-white', 'bg-gray-800');
                tab.classList.add('text-gray-300', 'hover:text-white', 'hover:bg-gray-800');
            });

            // Add active class to clicked tab
            this.classList.add('text-white', 'bg-gray-800');
            this.classList.remove('text-gray-300', 'hover:text-white', 'hover:bg-gray-800');
        });
    });

    // Update page title based on current page
    document.addEventListener('DOMContentLoaded', function () {
        const currentPath = window.location.pathname;
        const pageTitle = document.getElementById('pageTitle');

        if (currentPath.includes('dashboard.php')) {
            pageTitle.textContent = 'Dashboard';
        } else if (currentPath.includes('reservas.php')) {
            pageTitle.textContent = 'Gestión de Reservaciones';
        } else if (currentPath.includes('servicios.php')) {
            pageTitle.textContent = 'Gestión de Servicios';
        } else if (currentPath.includes('promociones.php')) {
            pageTitle.textContent = 'Gestión de Promociones';
        } else if (currentPath.includes('barberos.php')) {
            pageTitle.textContent = 'Gestión de Barberos';
        } else if (currentPath.includes('reportes.php')) {
            pageTitle.textContent = 'Reportes y Estadísticas';
        } else if (currentPath.includes('configuracion.php')) {
            pageTitle.textContent = 'Configuración del Sistema';
        } else if (currentPath.includes('horarios.php')) {
            pageTitle.textContent = 'Horario Comercial';
        }
    });
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>