<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VerdeVivo - Iniciativa de Reforestación</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js para pestañas interactivas -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-emerald-50 text-emerald-950 font-sans antialiased">

    <!-- Barra de navegación -->
    <nav class="bg-emerald-900 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🌱</span>
                <span class="font-bold text-xl tracking-wide">VerdeVivo</span>
            </div>
            <div class="space-x-6 text-sm font-medium">
                <a href="#informacion" class="hover:text-emerald-300 transition">Información</a>
                <a href="#galeria" class="hover:text-emerald-300 transition">Galería</a>
            </div>
        </div>
    </nav>

    <!-- Sección Principal (Hero) -->
    <header class="relative bg-emerald-800 text-white">
        <div class="absolute inset-0 overflow-hidden opacity-35">
            <img src="https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80" 
                 alt="Bosque verde" class="w-full h-full object-cover">
        </div>
        <div class="relative max-w-6xl mx-auto px-4 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                Sembremos Hoy el Bosque del Mañana
            </h1>
            <p class="text-lg md:text-xl text-emerald-100 max-w-2xl mx-auto mb-8">
                Únete a nuestra misión para restaurar ecosistemas, proteger la biodiversidad y combatir el cambio climático árbol por árbol.
            </p>
            <a href="#informacion" class="inline-block bg-emerald-500 hover:bg-emerald-400 text-emerald-950 font-bold px-8 py-3 rounded-full shadow-lg transition">
                Explorar Guía de Reforestación
            </a>
        </div>
    </header>

    <!-- Sección de Pestañas Informativas -->
    <section id="informacion" class="max-w-6xl mx-auto px-4 py-16" x-data="{ tabActiva: '{{ $pestanas[0]['id'] }}' }">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-emerald-900">Conoce Nuestro Impacto</h2>
            <p class="text-emerald-700 mt-2">Selecciona una pestaña para descubrir más información</p>
        </div>

        <!-- Botones de las Pestañas -->
        <div class="flex flex-wrap justify-center gap-3 mb-8">
            @foreach($pestanas as $pestana)
                <button 
                    @click="tabActiva = '{{ $pestana['id'] }}'"
                    :class="tabActiva === '{{ $pestana['id'] }}' 
                        ? 'bg-emerald-700 text-white shadow-md ring-2 ring-emerald-500' 
                        : 'bg-white text-emerald-800 hover:bg-emerald-100'"
                    class="px-6 py-3 rounded-full font-semibold transition duration-200">
                    {{ $pestana['titulo'] }}
                </button>
            @endforeach
        </div>

        <!-- Contenido de las Pestañas -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-emerald-100">
            @foreach($pestanas as $pestana)
                <div x-show="tabActiva === '{{ $pestana['id'] }}'" x-transition.opacity.duration.300ms class="grid md:grid-cols-2">
                    <div class="p-8 md:p-12 flex flex-col justify-center">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 mb-2">
                            {{ $pestana['subtitulo'] }}
                        </span>
                        <h3 class="text-2xl font-bold text-emerald-950 mb-4">
                            {{ $pestana['titulo'] }}
                        </h3>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            {{ $pestana['contenido'] }}
                        </p>
                        <ul class="space-y-3">
                            @foreach($pestana['datos'] as $dato)
                                <li class="flex items-start space-x-2 text-emerald-900">
                                    <span class="text-emerald-600 font-bold">✓</span>
                                    <span>{{ $dato }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="h-64 md:h-auto">
                        <img src="{{ $pestana['imagen'] }}" alt="{{ $pestana['titulo'] }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Sección Galería de Imágenes -->
    <section id="galeria" class="bg-emerald-900 text-white py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">Nuestros Proyectos en Imágenes</h2>
                <p class="text-emerald-200 mt-2">Resultados reales del trabajo comunitario</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($galeria as $foto)
                    <div class="bg-emerald-800 rounded-xl overflow-hidden shadow-lg hover:-translate-y-1 transition duration-300">
                        <img src="{{ $foto['url'] }}" alt="{{ $foto['titulo'] }}" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-2 text-emerald-100">{{ $foto['titulo'] }}</h3>
                            <p class="text-emerald-200 text-sm">{{ $foto['descripcion'] }}</p>
                        </div>
                                     </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pie de página -->
    <footer class="bg-emerald-950 text-emerald-300 py-8 text-center text-sm">
        <p>&copy; {{ date('Y') }} VerdeVivo Reforestación. Todos los derechos reservados.</p>
    </footer>

</body>
</html>