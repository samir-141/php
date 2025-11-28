// Funcionalidades específicas para reportes
class ReportesManager {
    constructor() {
        this.charts = {};
        this.currentReport = 'financial';
        this.init();
    }

    init() {
        this.initializeReportTabs();
        this.loadInitialData();
        this.setupEventListeners();
    }

    initializeReportTabs() {
        const reportButtons = document.querySelectorAll('[data-report]');
        const reportContents = document.querySelectorAll('.report-content');

        reportButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const reportType = button.getAttribute('data-report');
                this.switchReport(reportType);
            });
        });
    }

    switchReport(reportType) {
        // Remover clase active de todos los botones y contenidos
        document.querySelectorAll('[data-report]').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.report-content').forEach(content => content.classList.remove('active'));
        
        // Agregar clase active al botón clickeado
        document.querySelector(`[data-report="${reportType}"]`).classList.add('active');
        
        // Mostrar el contenido correspondiente
        document.getElementById(reportType + 'Report').classList.add('active');
        
        // Cargar datos específicos del reporte
        this.loadReportData(reportType);
    }

    async loadReportData(reportType) {
        try {
            this.showLoading(reportType);
            
            const response = await fetch(`api/reportes.php?tipo=${reportType}`);
            const data = await response.json();
            
            if (data.success) {
                this.updateCharts(reportType, data.data);
                this.updateTables(reportType, data.data);
            } else {
                console.error('Error cargando datos:', data.error);
                this.showError('Error al cargar los datos del reporte');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error de conexión');
        } finally {
            this.hideLoading(reportType);
        }
    }

    updateCharts(reportType, data) {
        switch (reportType) {
            case 'financial':
                this.updateFinancialCharts(data);
                break;
            case 'services':
                this.updateServicesCharts(data);
                break;
            case 'clients':
                this.updateClientsCharts(data);
                break;
            case 'barbers':
                this.updateBarbersCharts(data);
                break;
        }
    }

    updateFinancialCharts(data) {
        // Gráfica de Ingresos Mensuales
        this.createOrUpdateChart('monthlyRevenueChart', {
            type: 'line',
            data: {
                labels: data.tendencias?.labels || ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ingresos ($)',
                    data: data.tendencias?.data || [1200, 1900, 3000, 5000, 2000, 3000],
                    borderColor: '#d97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Gráfica de Tipos de Pago
        this.createOrUpdateChart('paymentMethodsChart', {
            type: 'doughnut',
            data: {
                labels: data.tipos_pago?.labels || ['Efectivo', 'Tarjeta', 'Transferencia'],
                datasets: [{
                    data: data.tipos_pago?.data || [60, 30, 10],
                    backgroundColor: ['#d97706', '#10b981', '#3b82f6', '#ef4444', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    updateServicesCharts(data) {
        // Gráfica de Servicios Populares
        this.createOrUpdateChart('popularServicesChart', {
            type: 'bar',
            data: {
                labels: data.servicios_populares?.labels || ['Corte', 'Barba', 'Tratamiento'],
                datasets: [{
                    label: 'Reservas',
                    data: data.servicios_populares?.data || [45, 30, 25],
                    backgroundColor: '#d97706',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // Gráfica de Distribución de Servicios
        this.createOrUpdateChart('servicesDistributionChart', {
            type: 'pie',
            data: {
                labels: data.servicios_populares?.labels || ['Corte', 'Barba', 'Tratamiento'],
                datasets: [{
                    data: data.servicios_populares?.data || [45, 30, 25],
                    backgroundColor: ['#d97706', '#10b981', '#3b82f6', '#ef4444', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    updateClientsCharts(data) {
        // Gráfica de Clientes Nuevos
        this.createOrUpdateChart('newClientsChart', {
            type: 'line',
            data: {
                labels: data.clientes_nuevos?.labels || ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
                datasets: [{
                    label: 'Clientes Nuevos',
                    data: data.clientes_nuevos?.data || [12, 19, 8, 15],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // Gráfica de Actividad de Clientes
        this.createOrUpdateChart('clientsActivityChart', {
            type: 'doughnut',
            data: {
                labels: ['Activos', 'Inactivos', 'Nuevos'],
                datasets: [{
                    data: [70, 20, 10],
                    backgroundColor: ['#10b981', '#ef4444', '#3b82f6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    updateBarbersCharts(data) {
        // Gráfica de Rendimiento de Barberos
        this.createOrUpdateChart('barbersPerformanceChart', {
            type: 'bar',
            data: {
                labels: data.rendimiento_barberos?.labels || ['Juan', 'Carlos', 'Miguel'],
                datasets: [{
                    label: 'Ingresos Generados ($)',
                    data: data.rendimiento_barberos?.data || [2500, 3000, 2000],
                    backgroundColor: '#d97706',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Gráfica de Horarios Populares
        this.createOrUpdateChart('popularHoursChart', {
            type: 'bar',
            data: {
                labels: ['9:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'],
                datasets: [{
                    label: 'Reservas',
                    data: [5, 8, 12, 15, 10, 8, 6, 4, 3],
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    createOrUpdateChart(canvasId, config) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        // Destruir gráfica existente si existe
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }

        // Crear nueva gráfica
        this.charts[canvasId] = new Chart(canvas.getContext('2d'), config);
    }

    updateTables(reportType, data) {
        // Aquí se pueden actualizar las tablas con datos dinámicos
        console.log('Actualizando tablas para:', reportType, data);
    }

    showLoading(reportType) {
        const reportContent = document.getElementById(reportType + 'Report');
        if (reportContent) {
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'loading-overlay';
            loadingDiv.innerHTML = '<div class="loading"></div><p>Cargando datos...</p>';
            loadingDiv.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255,255,255,0.9);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 1000;
            `;
            reportContent.style.position = 'relative';
            reportContent.appendChild(loadingDiv);
        }
    }

    hideLoading(reportType) {
        const reportContent = document.getElementById(reportType + 'Report');
        if (reportContent) {
            const loadingDiv = reportContent.querySelector('.loading-overlay');
            if (loadingDiv) {
                loadingDiv.remove();
            }
        }
    }

    showError(message) {
        // Mensaje de error desactivado
    }

    loadInitialData() {
        // Cargar datos iniciales del reporte financiero
        this.loadReportData('financial');
    }

    setupEventListeners() {
        // Configurar listeners adicionales si es necesario
        document.addEventListener('DOMContentLoaded', () => {
            // Inicializar funcionalidades adicionales
        });
    }

    // Método para exportar reportes
    exportReport(reportType, format = 'csv') {
        const url = `api/reportes.php?tipo=export&reporte_tipo=${reportType}&formato=${format}`;
        window.open(url, '_blank');
    }
}

// Inicializar el manager de reportes cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('[data-report]')) {
        window.reportesManager = new ReportesManager();
    }
});

// Funciones de utilidad
function confirmAction(message, callback) {
    // Swal.fire({
    //     title: 'Confirmar',
    //     text: message,
    //     icon: 'question',
    //     showCancelButton: true,
    //     confirmButtonColor: '#d97706',
    //     cancelButtonColor: '#6b7280',
    //     confirmButtonText: 'Sí, continuar',
    //     cancelButtonText: 'Cancelar'
    // }).then((result) => {
    //     if (result.isConfirmed) {
    //         callback();
    //     }
    // });
}

function showSuccess(message) {
    // Mensaje de éxito desactivado
}

function showError(message) {
    // Mensaje de error desactivado
} 