            </main>
        </div>
    </div>

    <script>
        // Toggle Sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });

        // Initialize DataTables
        $(document).ready(function () {
            if ($.fn.DataTable) {
                $('.datatable').DataTable({
                    responsive: true,
                    language: {
                        url: '/admin/public/assets/js/i18n/es-ES.json'
                    }
                });
            }
        });

        // Global AJAX error handler
        $(document).ajaxError(function(event, xhr, settings, thrownError) {
            console.error('AJAX Error:', thrownError);
            // No mostrar alerta al usuario
        });

        // Global success message function
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Global info message function
        function showInfo(message) {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: message,
                confirmButtonColor: '#3b82f6'
            });
        }

        // Global confirmation function
        function confirmAction(message, callback) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                }
            });
        }
    </script>
</body>
</html> 