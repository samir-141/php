
<section id="promociones" class="py-12 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-full mb-3 shadow-lg">
                <i class="fas fa-tags text-white text-lg"></i>
            </div>
            <h2 class="text-3xl md:text-4xl font-serif font-bold mb-2 text-gray-800">PROMOCIONES ESPECIALES</h2>
            <p class="text-gray-600 max-w-xl mx-auto text-base">
                Descubre nuestras ofertas exclusivas y ahorra en tus servicios favoritos
            </p>
            <div class="w-16 h-0.5 bg-gradient-to-r from-red-500 to-pink-600 mx-auto mt-2 rounded-full"></div>
        </div>

        <!-- Grid de Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($promociones as $index => $promo): ?>
            <div class="group relative bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden">
                
                <!-- Descuento-->
                <div class="absolute top-4 right-4 z-20">
                    <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white text-lg font-bold px-5 py-3 rounded-full shadow-lg animate-pulse">
                        -<?= $promo['descuento_porcentaje'] ?>%
                    </span>
                </div>

                <!-- Imagen de la Promoción -->
                <div class="relative h-32 bg-gradient-to-br from-red-400 via-pink-500 to-red-600 overflow-hidden">
                    <?php 
                    $imagen_url = APP_URL . '/public/assets/img/promo-default.jpg';
                    if (!empty($promo['imagen_url'])) {
                        $img = ltrim($promo['imagen_url'], './');
                        $imagen_url = strpos($img, 'http') === 0 ? $img : APP_URL . '/' . $img;
                    }
                    ?>
                    <img src="<?= htmlspecialchars($imagen_url) ?>" 
                        alt="<?= htmlspecialchars($promo['titulo']) ?>"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    
                    <!--  icono si no hay imagen -->
                    <div class="absolute inset-0 bg-gradient-to-br from-red-400 via-pink-500 to-red-600 flex items-center justify-center" style="display: none;">
                        <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-percent text-white text-3xl"></i>
                        </div>
                    </div>
                    
                    <!--  gradiente -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    
              
                    <div class="absolute top-0 left-0 w-16 h-16 bg-white bg-opacity-10 rounded-full -translate-y-8 -translate-x-8"></div>
                    <div class="absolute bottom-0 right-0 w-12 h-12 bg-white bg-opacity-10 rounded-full translate-y-6 translate-x-6"></div>
                </div>

      
                <div class="p-4">
                    <!-- Precios Destacados -->
                    <div class="text-center mb-3">
                        <div class="flex items-center justify-center space-x-3 mb-1">
                            <span class="text-4xl font-bold text-gray-800">S/<?= number_format($promo['precio'], 0) ?></span>
                            <span class="text-gray-400 line-through text-xl">
                                S/<?= number_format($promo['precio'] / (1 - $promo['descuento_porcentaje']/100), 0) ?>
                            </span>
                        </div>
                        <p class="text-green-600 text-base font-bold bg-green-50 px-3 py-1 rounded-full inline-block">
                            ¡Ahorras S/<?= number_format(($promo['precio'] / (1 - $promo['descuento_porcentaje']/100)) - $promo['precio'], 0) ?>!
                        </p>
                    </div>
                    
                    <!-- Título -->
                    <h3 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-red-600 transition-colors duration-300 text-center">
                        <?= htmlspecialchars($promo['titulo']) ?>
                    </h3>
                    
                    <!-- Descripción  -->
                    <p class="text-gray-600 text-base mb-3 leading-relaxed text-center line-clamp-2">
                        <?= htmlspecialchars($promo['descripcion']) ?>
                    </p>
                    
                    <!-- Información de Validez-->
                    <div class="flex items-center justify-center space-x-4 mb-3 text-sm">
                        <div class="flex items-center text-red-600 font-semibold">
                            <i class="fas fa-calendar mr-1 text-red-500"></i>
                            <span>Hasta <?= date('d/m', strtotime($promo['fecha_fin'])) ?></span>
                        </div>
                        <div class="flex items-center text-orange-600 font-semibold">
                            <i class="fas fa-fire mr-1 text-orange-500"></i>
                            <span>Limitada</span>
                        </div>
                    </div>
                    
                    <!-- Botón Llamativo -->
                    <button onclick="seleccionarPromocion(<?= $promo['id'] ?>)"
                        class="w-full bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl text-lg">
                        <i class="fas fa-gift mr-2"></i>
                        Aprovechar Oferta
                    </button>
                </div>

                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent opacity-0 group-hover:opacity-15 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-all duration-700"></div>
                
                <div class="absolute bottom-0 left-0 right-0 h-2 bg-gradient-to-r from-red-500 to-pink-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
/* promociones */
@keyframes float-promo {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
}

.group:hover {
    animation: float-promo 2s ease-in-out infinite;
}

/* Truncar texto  */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Efecto */
@keyframes pulse-promo {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.animate-pulse {
    animation: pulse-promo 2s ease-in-out infinite;
}

/* Efecto  */
.price-highlight {
    background: linear-gradient(45deg, #ef4444, #ec4899);
    background-size: 200% 200%;
    animation: gradient-shift 3s ease infinite;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

@keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Efecto de resplandor  */
.group:hover .shadow-lg {
    box-shadow: 0 25px 50px -12px rgba(239, 68, 68, 0.25);
}
</style> 