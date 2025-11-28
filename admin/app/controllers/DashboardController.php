<?php
require_once __DIR__ . '/../models/Dashboard.php';
require_once __DIR__ . '/AuthController.php';

class DashboardController {
    private $dashboardModel;
    private $authController;

    public function __construct() {
        $this->dashboardModel = new Dashboard();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    public function getDashboardModel() {
        return $this->dashboardModel;
    }

    public function index() {
        $data = [
            'admin' => $this->authController->getCurrentAdmin(),
            'stats' => [
                'reservas_hoy' => $this->dashboardModel->getReservasHoy(),
                'ingresos_hoy' => $this->dashboardModel->getIngresosHoy(),
                'ingresos_mes' => $this->dashboardModel->getIngresosMes(),
                'clientes_nuevos' => $this->dashboardModel->getClientesNuevos(),
                'servicios_activos' => $this->dashboardModel->getServiciosActivos()
            ],
            'reservas_semana' => $this->dashboardModel->getReservasPorSemana(),
            'distribucion_servicios' => $this->dashboardModel->getDistribucionServicios(),
            'proximas_reservas' => $this->dashboardModel->getProximasReservas(),
            'actividad_reciente' => $this->dashboardModel->getActividadReciente()
        ];

        return $data;
    }

    public function getChartData() {
        $reservasSemana = $this->dashboardModel->getReservasPorSemana();
        $distribucionServicios = $this->dashboardModel->getDistribucionServicios();

        // Preparar datos para las gráficas
        $chartData = [
            'reservas_semana' => [
                'labels' => [],
                'data' => []
            ],
            'servicios' => [
                'labels' => [],
                'data' => []
            ]
        ];

        // Datos para gráfica de reservas por semana
        foreach ($reservasSemana as $reserva) {
            $chartData['reservas_semana']['labels'][] = $reserva['dia'];
            $chartData['reservas_semana']['data'][] = $reserva['total'];
        }

        // Datos para gráfica de distribución de servicios
        foreach ($distribucionServicios as $servicio) {
            $chartData['servicios']['labels'][] = $servicio['nombre'];
            $chartData['servicios']['data'][] = $servicio['total'];
        }

        return $chartData;
    }
}
?> 