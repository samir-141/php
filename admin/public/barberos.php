<?php
require_once __DIR__ . '/../app/controllers/BarberoController.php';

$controller = new BarberoController();
$data = $controller->index();

$admin = $data['admin'] ?? null;
$barberos = $data['barberos'];

$pageTitle = 'Gestión de Barberos';
$reservasCount = 0;

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Barbers Management -->
<div class="bg-white rounded-xl shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Gestión de Barberos</h2>
        <button id="addBarberoBtn"
            class="bg-secondary hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg text-sm">
            <i class="fas fa-plus mr-1"></i> Nuevo Barbero
        </button>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($barberos)): ?>
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-user-tie text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-500">No hay barberos registrados</p>
                </div>
            <?php else: ?>
                <?php foreach ($barberos as $barbero): ?>
                    <div class="barbero-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                        <div class="relative h-48">
                            <img src="<?php echo htmlspecialchars($barbero['imagen'] ?: 'public/assets/img/barbero-default.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($barbero['nombre']); ?>" class="w-full h-full object-cover">
                            <div class="absolute top-4 right-4">
                                <?php if ($barbero['disponible']): ?>
                                    <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                        Disponible
                                    </span>
                                <?php else: ?>
                                    <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                        Ocupado
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if (!$barbero['activo']): ?>
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                    <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        Inactivo
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($barbero['nombre']); ?></h3>
                            <p class="text-gray-600 mb-2">
                                <i class="fas fa-star text-yellow-500 mr-1"></i>
                                Especialidad: <?php echo htmlspecialchars($barbero['especialidad'] ?: 'Sin especificar'); ?>
                            </p>

                            <div class="text-sm text-gray-500 mb-4">
                                <p><i
                                        class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars($barbero['email'] ?: 'Sin email'); ?>
                                </p>
                                <p><i
                                        class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($barbero['telefono'] ?: 'Sin teléfono'); ?>
                                </p>
                            </div>

                            <div class="flex justify-between">
                                <button onclick="editBarbero(<?php echo $barbero['id']; ?>)"
                                    class="text-blue-500 hover:text-blue-700 edit-barbero">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button
                                    onclick="toggleBarberoStatus(<?php echo $barbero['id']; ?>, <?php echo $barbero['activo'] ? 'false' : 'true'; ?>)"
                                    class="<?php echo $barbero['activo'] ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700'; ?>">
                                    <i class="fas fa-<?php echo $barbero['activo'] ? 'times' : 'check'; ?>"></i>
                                    <?php echo $barbero['activo'] ? 'Desactivar' : 'Activar'; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Barbero Modal -->
<div id="barberoModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 id="barberoModalTitle" class="text-xl font-bold">Nuevo Barbero</h3>
                <button id="closeBarberoModal" class="text-gray-500 hover:text-gray-700" title="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="barberoForm">
                <input type="hidden" id="barberoId" name="id">
                <div class="space-y-4">
                    <div>
                        <label for="barberoName" class="block text-gray-700 mb-2">Nombre Completo*</label>
                        <input type="text" id="barberoName" name="nombre"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            placeholder="Ej: Juan Pérez" required>
                    </div>

                    <div>
                        <label for="barberoEmail" class="block text-gray-700 mb-2">Email</label>
                        <input type="email" id="barberoEmail" name="email"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            placeholder="juan@barbershop.com">
                    </div>

                    <div>
                        <label for="barberoPhone" class="block text-gray-700 mb-2">Teléfono</label>
                        <input type="tel" id="barberoPhone" name="telefono"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            placeholder="1234567890">
                    </div>

                    <div>
                        <label for="barberoSpecialty" class="block text-gray-700 mb-2">Especialidad</label>
                        <select id="barberoSpecialty" name="especialidad"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            required>
                            <option value="" disabled selected>Selecciona una especialidad</option>
                            <option value="Corte Clásico">Corte Clásico</option>
                            <option value="Corte Moderno">Corte Moderno</option>
                            <option value="Barba y Bigote">Barba y Bigote</option>
                            <option value="Afeitado Tradicional">Afeitado Tradicional</option>
                            <option value="Corte Degradado / Fade">Corte Degradado / Fade</option>
                            <option value="Corte Infantil">Corte Infantil</option>
                            <option value="Peinados Especiales">Peinados Especiales</option>
                            <option value="Tratamientos Capilares">Tratamientos Capilares</option>
                            <option value="Diseño de Barba">Diseño de Barba</option>
                            <option value="Corte de Cabello y Barba">Corte de Cabello y Barba</option>
                        </select>
                    </div>

                    <div>
                        <label for="barberoImage" class="block text-gray-700 mb-2">Imagen</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                            <i class="fas fa-image text-3xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Arrastra una imagen o haz clic para seleccionar</p>
                            <input type="file" id="barberoImage" name="imagen" class="hidden" accept="image/*">
                            <button type="button" id="uploadBarberoImageBtn"
                                class="mt-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm">
                                Seleccionar Imagen
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="barberoDisponible" name="disponible" value="1" checked
                                class="rounded text-secondary focus:ring-secondary">
                            <span class="ml-2 text-gray-700">Disponible</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="barberoActivo" name="activo" value="1" checked
                                class="rounded text-secondary focus:ring-secondary">
                            <span class="ml-2 text-gray-700">Activo</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelBarberoBtn"
                            class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-100">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-amber-700">Guardar
                            Barbero</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    // Barbero Modal Functions
    document.getElementById('addBarberoBtn').addEventListener('click', function () {
        document.getElementById('barberoModalTitle').textContent = 'Nuevo Barbero';
        document.getElementById('barberoForm').reset();
        document.getElementById('barberoId').value = '';
        document.getElementById('barberoModal').classList.remove('hidden');
    });

    document.getElementById('closeBarberoModal').addEventListener('click', function () {
        document.getElementById('barberoModal').classList.add('hidden');
    });

    document.getElementById('cancelBarberoBtn').addEventListener('click', function () {
        document.getElementById('barberoModal').classList.add('hidden');
    });
    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message,
            confirmButtonColor: '#d97706'
        });
    }

    // Edit Barbero
    function editBarbero(id) {
        fetch(`api/barberos.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const barbero = data.barbero;
                    document.getElementById('barberoModalTitle').textContent = 'Editar Barbero';
                    document.getElementById('barberoId').value = barbero.id;
                    document.getElementById('barberoName').value = barbero.nombre;
                    document.getElementById('barberoEmail').value = barbero.email || '';
                    document.getElementById('barberoPhone').value = barbero.telefono || '';
                    document.getElementById('barberoSpecialty').value = barbero.especialidad || '';
                    document.getElementById('barberoDisponible').checked = barbero.disponible == 1;
                    document.getElementById('barberoActivo').checked = barbero.activo == 1;
                    document.getElementById('barberoModal').classList.remove('hidden');
                } else {
                    showSuccess(data.message || 'Error al cargar el barbero');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showSuccess('Error de conexión');
            });
    }

    // Toggle Barbero Status
    function toggleBarberoStatus(id, activo) {
        const action = activo ? 'activar' : 'desactivar';
        confirmAction(`¿Estás seguro de ${action} este barbero?`, function () {
            fetch('api/barberos.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'toggleStatus',
                    id: id,
                    activo: activo
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess(`Barbero ${action} correctamente`);
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showError(data.message || `Error al ${action} el barbero`);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showSuccess('Error de conexión');
                });
        });
    }

    // Form Submit
    document.getElementById('barberoForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const barberoId = document.getElementById('barberoId').value;
        const action = barberoId ? 'update' : 'create';

        if (barberoId) {
            formData.append('id', barberoId);
        }
        formData.append('action', action);

        fetch('api/barberos.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess(data.message);
                    document.getElementById('barberoModal').classList.add('hidden');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showError(data.message || 'Error al guardar el barbero');
                }
            })
            .catch(error => {
                console.error('Error al guardar barbero:', error);
                Swal.fire({
                    title: 'Error',
                    text: error.message || 'No se pudo confirmar el guardado. Intenta nuevamente.',
                    icon: 'error',
                    confirmButtonColor: '#d97706'
                });
            });
    });

    // Image upload functionality
    document.getElementById('uploadBarberoImageBtn').addEventListener('click', function () {
        document.getElementById('barberoImage').click();
    });

    document.getElementById('barberoImage').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Aquí podrías mostrar una vista previa de la imagen
                console.log('Imagen seleccionada:', file.name);
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>