
<section id="inicio" class="relative bg-black text-white h-screen overflow-hidden">
    <!-- Imagen de fondo -->
    <div class="absolute inset-0 z-0">
        <img id="bannerImg" src="<?= $bannerImages[0] ?>" 
             alt="Barbería de lujo con sillón vintage y herramientas profesionales"
             class="w-full h-full object-cover opacity-70 transition-all duration-1000">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/90"></div>
    </div>
    
    <!-- Contenido Principal -->
    <div class="absolute inset-0 flex flex-col justify-center text-center z-10 pb-72 sm:pb-80 md:pb-84 lg:pb-96 pt-20">
        <div class="px-4 max-w-5xl mx-auto">
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-serif font-bold mb-4 tracking-wide">
                EXPERIENCIA BARBERÍA PREMIUM
            </h1>
            <p class="text-lg md:text-xl lg:text-2xl mb-8 text-gray-200 max-w-3xl mx-auto">
                Reserva online en 3 simples pasos y disfruta del mejor servicio de barbería
            </p>
            <!-- Botones  Solo en móviles -->
            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8 lg:hidden">
                <a href="#reservas"
                    class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-bold py-4 px-8 rounded-full transition-all duration-300 inline-flex items-center justify-center text-lg shadow-xl hover:shadow-2xl transform hover:scale-105">
                    <i class="fas fa-calendar-check mr-3"></i>
                    RESERVAR AHORA
                </a>
                <a href="#servicios"
                    class="bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-bold py-4 px-8 rounded-full transition-all duration-300 inline-flex items-center justify-center text-lg border-2 border-white/30 hover:border-white/50">
                    <i class="fas fa-scissors mr-3"></i>
                    VER SERVICIOS
                </a>
            </div>
        </div>
    </div>

        <!-- Slider de Promociones  -->
    <div class="absolute bottom-0 left-0 right-0 z-20 bg-gradient-to-t from-slate-900 via-slate-800 to-transparent py-6">
        <div class="container mx-auto px-4">
            <div class="swiper promoSwiper h-48 sm:h-52 md:h-56 lg:h-60">
                <div class="swiper-wrapper">
                            <?php if (!empty($promociones)): ?>
                                <!-- Mostrar cantidad de promociones -->
                                <script>console.log('Promociones cargadas:', <?= count($promociones) ?>);</script>
                                <?php foreach ($promociones as $promo): ?>
                                <div class="swiper-slide">
                                                                        
                                     <div class="bg-white rounded-2xl shadow-2xl overflow-hidden mx-2 h-full relative">
                                        
                                        <div class="absolute top-2 right-2 z-20">
                                            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-sm sm:text-base font-bold px-2 py-1 sm:px-3 sm:py-2 rounded-full shadow-lg animate-bounce">
                                                -<?= $promo['descuento_porcentaje'] ?>%
                                            </div>
                                        </div>
                                        
                                        <!-- Layout Horizontal Responsivo -->
                                        <div class="flex h-full">
                                            <!-- Imagen de la Promoción -->
                                            <div class="w-2/5 sm:w-2/5 relative bg-gradient-to-br from-red-400 via-pink-500 to-red-600 overflow-hidden">
                                                <?php 
                                                $imagen_url = APP_URL . '/public/assets/img/promo-default.jpg';
                                                if (!empty($promo['imagen_url'])) {
                                                    $img = ltrim($promo['imagen_url'], './');
                                                    $imagen_url = strpos($img, 'http') === 0 ? $img : APP_URL . '/' . $img;
                                                }
                                                ?>
                                                <img src="<?= htmlspecialchars($imagen_url) ?>" 
                                                    alt="<?= htmlspecialchars($promo['titulo']) ?>"
                                                    class="w-full h-full object-cover"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                
                                              
                                                <div class="absolute inset-0 bg-gradient-to-br from-red-400 via-pink-500 to-red-600 flex items-center justify-center" style="display: none;">
                                                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                                        <i class="fas fa-percent text-white text-lg sm:text-2xl"></i>
                                                    </div>
                                                </div>
                                                
                                               
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                                            </div>
                                            
                                  
                                            <div class="w-3/5 sm:w-3/5 p-2 sm:p-3 md:p-4 flex flex-col justify-between bg-gradient-to-br from-white to-gray-50">
                                                <!-- Precios -->
                                                <div class="mb-1">
                                                    <div class="flex items-baseline space-x-1 sm:space-x-2 mb-1">
                                                        <span class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">S/<?= number_format($promo['precio'], 0) ?></span>
                                                        <span class="text-gray-400 line-through text-sm sm:text-base">
                                                            S/<?= number_format($promo['precio'] / (1 - $promo['descuento_porcentaje']/100), 0) ?>
                                                        </span>
                                                    </div>
                                                    <div class="inline-block bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">
                                                        ¡Ahorras S/<?= number_format(($promo['precio'] / (1 - $promo['descuento_porcentaje']/100)) - $promo['precio'], 0) ?>!
                                                    </div>
                                                </div>
                                                
                                                <!-- Título -->
                                                <h4 class="text-xs sm:text-sm md:text-base font-bold text-gray-800 mb-1 line-clamp-1">
                                                    <?= htmlspecialchars($promo['titulo']) ?>
                                                </h4>
                                                
                                                <!-- Descripción -->
                                                <p class="text-gray-600 text-xs mb-1 sm:mb-2 line-clamp-2 leading-relaxed">
                                                    <?= htmlspecialchars($promo['descripcion']) ?>
                                                </p>
                                                
                                                <!-- Info y Botón -->
                                                <div class="space-y-1">
                                                    <div class="flex items-center justify-between text-xs">
                                                        <span class="bg-red-100 text-red-700 px-1 py-0.5 sm:px-2 sm:py-1 rounded-full font-semibold text-xs">
                                                            <i class="fas fa-calendar mr-1"></i>
                                                            <span class="hidden sm:inline">Hasta </span><?= date('d/m', strtotime($promo['fecha_fin'])) ?>
                                                        </span>
                                                        <span class="bg-orange-100 text-orange-700 px-1 py-0.5 sm:px-2 sm:py-1 rounded-full font-semibold text-xs">
                                                            <i class="fas fa-fire mr-1"></i>
                                                            Limitada
                                                        </span>
                                                    </div>
                                                    
                                                    <button onclick="seleccionarPromocion(<?= $promo['id'] ?>)"
                                                        class="w-full bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white font-bold py-1.5 sm:py-2 px-2 sm:px-3 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg text-xs">
                                                        <i class="fas fa-gift mr-1"></i>
                                                        <span class="hidden sm:inline">Aprovechar </span>Oferta
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        

                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                               
                            <?php endif; ?>
                </div>
                
                <!-- Navegación -->
                <div class="swiper-button-next w-8 h-8 sm:w-10 sm:h-10 md:w-11 md:h-11"></div>
                <div class="swiper-button-prev w-8 h-8 sm:w-10 sm:h-10 md:w-11 md:h-11"></div>
                
                <!-- Paginación -->
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
    
    <!-- Flecha para scroll -->
    <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 z-30">
        <a href="#servicios" class="animate-bounce text-white text-xl opacity-75 hover:opacity-100 transition-opacity">
            <i class="fas fa-chevron-down"></i>
        </a>
    </div>
</section>


<script>
// Banner rotation data for the app
window.bannerData = {
    images: <?= json_encode($bannerImages) ?>,
    interval: 5000
};
</script> 