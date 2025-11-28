<?php
require_once __DIR__ . '/../app/controllers/ServicioController.php';

$controller = new ServicioController();
$data = $controller->index();

$admin = $controller->getCurrentAdmin();
$servicios = $data['servicios'];
$categorias = $data['categorias'];

$pageTitle = 'Gestión de Servicios';
$reservasCount = 0; // Esto se puede calcular si es necesario

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Services Management -->
<div class="bg-white rounded-xl shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Gestión de Servicios</h2>
        <button id="addServiceBtn"
            class="bg-secondary hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg text-sm">
            <i class="fas fa-plus mr-1"></i> Nuevo Servicio
        </button>
    </div>
    <div class="p-6">
        <table id="servicesTable" class="w-full datatable">
            <thead>
                <tr class="text-left border-b">
                    <th class="pb-3">Servicio</th>
                    <th class="pb-3">Descripción</th>
                    <th class="pb-3">Categoría</th>
                    <th class="pb-3">Precio</th>
                    <th class="pb-3">Duración</th>
                    <th class="pb-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php if (empty($servicios)): ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">
                            <i class="fas fa-cut text-4xl mb-4 block"></i>
                            <p>No hay servicios registrados</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td class="py-4">
                                <div class="flex items-center">
                                    <div class="bg-amber-100 text-amber-800 p-2 rounded-lg mr-3">
                                        <i class="fas fa-cut"></i>
                                    </div>
                                    <span class="font-medium"><?php echo htmlspecialchars($servicio['nombre']); ?></span>
                                </div>
                            </td>
                            <td class="py-4 text-gray-600">
                                <?php echo htmlspecialchars($servicio['descripcion']); ?>
                            </td>
                            <td class="py-4">
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">
                                    <?php echo htmlspecialchars($servicio['categoria_nombre'] ?? 'Sin categoría'); ?>
                                </span>
                            </td>
                            <td class="py-4 font-bold">
                                S/<?php echo number_format($servicio['precio'], 2); ?>
                            </td>
                            <td class="py-4">
                                <?php echo $servicio['duracion']; ?> min
                            </td>
                            <td class="py-4">
                                <button onclick="editServicio(<?php echo $servicio['id']; ?>)"
                                    class="text-blue-500 hover:text-blue-700 mr-2" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteServicio(<?php echo $servicio['id']; ?>)"
                                    class="text-red-500 hover:text-red-700" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Service Modal -->
<div id="serviceModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 id="serviceModalTitle" class="text-xl font-bold">Nuevo Servicio</h3>
                <button id="closeServiceModal" class="text-gray-500 hover:text-gray-700" title="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="serviceForm">
                <input type="hidden" id="serviceId" name="id">
                <div class="space-y-4">
                    <div>
                        <label for="serviceName" class="block text-gray-700 mb-2">Nombre del Servicio*</label>
                        <select id="serviceName" name="nombre"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            required>
                            <option value="" disabled selected>Selecciona un servicio</option>
                            <option value="Corte Clásico">
                                Arreglo de Barba </option>
                            <option value="Corte Moderno">Corte Moderno</option>
                            <option value="Corte Degradado / Fade">Corte + Barba</option>
                            <option value="Barba y Bigote">Corte Clásico</option>
                            <option value="Afeitado Tradicional">Corte escolar</option>
                            <option value="Peinados Especiales">
                                Corte Moderno </option>
                            <option value="Tratamientos Capilares">
                                PEINADO de novia </option>
                            <option value="Depilado de Ano">Depilado de Ano</option>
                        </select>
                    </div>

                    <div>
                        <label for="serviceDescription" class="block text-gray-700 mb-2">Descripción*</label>
                        <textarea id="serviceDescription" name="descripcion"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            rows="3" placeholder="Describe el servicio en max 400 letras" maxlength="400"
                            required></textarea>
                    </div>

                    <div>
                        <label for="serviceCategory" class="block text-gray-700 mb-2">Categoría</label>
                        <select id="serviceCategory" name="categoria_id"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                            <option value="">Seleccionar categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>">
                                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="servicePrice" class="block text-gray-700 mb-2">Precio (S/)*</label>
                            <input type="number" id="servicePrice" name="precio" step="0.01"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                placeholder="0.00" required>
                        </div>
                        <div>
                            <label for="serviceDuration" class="block text-gray-700 mb-2">Duración (min)*</label>
                            <input type="number" id="serviceDuration" name="duracion"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                placeholder="30" required>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelServiceBtn"
                            class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-100">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-amber-700">Guardar
                            Servicio</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Limitation for users
    const durationInput = document.getElementById('serviceDuration');

    durationInput.addEventListener('input', function () {
        let value = parseInt(this.value);
        if (isNaN(value)) return;

        if (value > 90) this.value = 90;
        if (value < 0) this.value = 0;
    });
    // Service Modal Functions
    document.getElementById('addServiceBtn').addEventListener('click', function () {
        document.getElementById('serviceModalTitle').textContent = 'Nuevo Servicio';
        document.getElementById('serviceForm').reset();
        document.getElementById('serviceId').value = '';
        document.getElementById('serviceModal').classList.remove('hidden');
    });

    document.getElementById('closeServiceModal').addEventListener('click', function () {
        document.getElementById('serviceModal').classList.add('hidden');
    });

    document.getElementById('cancelServiceBtn').addEventListener('click', function () {
        document.getElementById('serviceModal').classList.add('hidden');
    });

    // Edit Service
    function editServicio(id) {
        fetch(`api/servicios.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const servicio = data.servicio;
                    document.getElementById('serviceModalTitle').textContent = 'Editar Servicio';
                    document.getElementById('serviceId').value = servicio.id;
                    document.getElementById('serviceName').value = servicio.nombre;
                    document.getElementById('serviceDescription').value = servicio.descripcion;
                    document.getElementById('serviceCategory').value = servicio.categoria_id || '';
                    document.getElementById('servicePrice').value = servicio.precio;
                    document.getElementById('serviceDuration').value = servicio.duracion;
                    document.getElementById('serviceModal').classList.remove('hidden');
                } else {
                    // showError(data.message || 'Error al cargar el servicio');
                }
            })
            .catch(error => {
                // console.error('Error:', error);
                // showError('Error de conexión');
            });
    }

    // Delete Service
    function deleteServicio(id) {
        confirmAction('¿Estás seguro de eliminar este servicio?', function () {
            fetch('api/servicios.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'delete',
                    id: id
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // showSuccess('Servicio eliminado correctamente');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        // showError(data.message || 'Error al eliminar el servicio');
                    }
                })
                .catch(error => {
                    // console.error('Error:', error);
                    // showError('Error de conexión');
                });
        });
    }

    // Form Submit
    document.getElementById('serviceForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const serviceId = document.getElementById('serviceId').value;
        const action = serviceId ? 'update' : 'create';

        formData.append('action', action);
        if (serviceId) {
            formData.append('id', serviceId);
        }

        fetch('api/servicios.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // showSuccess(data.message);
                    document.getElementById('serviceModal').classList.add('hidden');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    // showError(data.message || 'Error al guardar el servicio');
                }
            })
            .catch(error => {
                // console.error('Error:', error);
                // showError('Error de conexión');
            });
    });
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>