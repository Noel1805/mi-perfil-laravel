<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Información Personal (Español)</title>
    
    <!-- Tailwind CSS CDN con plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Configuración de Tailwind -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#2b8cee",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem", 
                        "lg": "0.5rem", 
                        "xl": "0.75rem", 
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="{{ asset('css/stylesPerfil.css') }}">
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white font-display antialiased selection:bg-primary/20 selection:text-primary">

<!-- Navegación -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white/70 dark:bg-[#101922]/70 backdrop-blur-md border-b border-slate-200/50 dark:border-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex-shrink-0 flex items-center cursor-pointer group">
                <span class="text-xl font-bold tracking-tight group-hover:text-primary transition-colors duration-300">noel.design</span>
            </div>

            <div class="hidden md:flex space-x-8 items-center">
                <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" 
                   href="{{ url('/perfil') }}">
                   Inicio
                </a>
                
                <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" 
                   href="{{ url('/perfil/intereses') }}">
                   Pasatiempos
                </a>
                
                <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" 
                   href="{{ url('/perfil/habilidades') }}">
                   Habilidades
                </a>
                
                <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" 
                   href="{{ url('/perfil/metas') }}">
                   Metas
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white focus:outline-none">
                    <span class="material-icons">menu</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Header Hero -->
<header class="relative pt-32 pb-16 md:pt-48 md:pb-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col justify-center text-center lg:text-left order-2 lg:order-1">
                <span class="animate-fade-in-up text-primary font-semibold tracking-wider uppercase text-xs mb-4 block">Estudiante de Ing. Sistemas </span>
                <h1 class="animate-fade-in-up delay-100 text-5xl md:text-7xl lg:text-8xl font-bold tracking-tighter text-slate-900 dark:text-white mb-6 leading-[0.95]">
                    Hola, soy Noel <br/>
                    <span class="bg-gradient-to-r from-slate-400 to-slate-800 dark:from-slate-500 dark:to-slate-200 text-gradient">Creo el futuro</span>
                </h1>
                <p class="animate-fade-in-up delay-200 text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto lg:mx-0 font-light leading-relaxed mb-10">
                    Estudiante de Ingeniería de Sistemas apasionado por construir soluciones integrales. Me enfoco en el aprendizaje constante de nuevas tecnologías para diseñar sistemas donde la lógica y la eficiencia crean experiencias que impactan.
                </p>
                <div class="animate-fade-in-up delay-300 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a class="px-8 py-4 bg-primary text-white rounded-full font-medium hover:bg-primary/90 transition-all duration-300 shadow-lg shadow-primary/25 flex items-center justify-center gap-2 group" href="#work">
                        Ver Mi Trabajo
                        <span class="material-icons text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
            
            <div class="lg:col-span-5 relative order-1 lg:order-2">
                <div class="relative rounded-2xl overflow-hidden aspect-[4/5] shadow-2xl shadow-slate-200/50 dark:shadow-black/50 animate-fade-in-up delay-200 group">
                    <div class="absolute inset-0 bg-gradient-to-tr from-slate-200 to-transparent dark:from-slate-800 mix-blend-multiply pointer-events-none z-10"></div>
                    <img alt="Retrato de Noel" class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105" src="{{ asset('FotoNoel.png') }}"/>
                    <div class="absolute bottom-6 left-6 right-6 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md p-4 rounded-xl border border-white/20 shadow-lg z-20 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Estado Actual</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                </span>
                                <p class="text-sm font-medium text-slate-900 dark:text-white">Disponible para proyectos</p>
                            </div>
                        </div>
                        <span class="material-icons text-slate-400">fingerprint</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex flex-col items-center animate-bounce opacity-50">
        <span class="text-xs font-medium text-slate-400 mb-2 tracking-widest uppercase">Desplazar</span>
        <span class="material-icons text-slate-400 text-lg">keyboard_arrow_down</span>
    </div>
</header>

<!-- Sección Biografía -->
<section class="py-24 bg-white dark:bg-[#101922] relative">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold tracking-wider uppercase text-xs">Biografía</span>
            <h2 class="mt-4 text-3xl md:text-4xl font-bold text-slate-900 dark:text-white tracking-tight">La persona detrás de los píxeles</h2>
        </div>
        
        <div class="prose prose-lg prose-slate dark:prose-invert mx-auto">
            <p class="text-xl md:text-2xl font-light leading-relaxed text-slate-600 dark:text-slate-300">
                Estudiante de <span class="text-slate-900 dark:text-white font-medium">Ingeniería de Sistemas de 5 semestre,</span> especializado en convertir lógica compleja en interfaces visualmente impecables. Combino mis conocimientos en bases de datos e IA con una destreza natural para el diseño, creando aplicaciones (Web y Android) donde la tecnología se siente invisible y el usuario es el protagonista.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-16">
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="bg-primary/10 text-primary p-2 rounded-lg material-icons text-sm">school</span>
                        Educación
                    </h3>
                    <div class="space-y-4">
                        <div class="border-l-2 border-slate-100 dark:border-slate-800 pl-4 py-1 hover:border-primary transition-colors duration-300">
                            <h4 class="font-medium text-slate-900 dark:text-white">Universidad Autónoma de Bucaramanga</h4>
                            <p class="text-sm text-slate-500">2024 - 2028</p>
                        </div>
                        <div class="border-l-2 border-slate-100 dark:border-slate-800 pl-4 py-1 hover:border-primary transition-colors duration-300">
                            <h4 class="font-medium text-slate-900 dark:text-white">Institución Educativa las Americas</h4>
                            <p class="text-sm text-slate-500">2023</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="bg-primary/10 text-primary p-2 rounded-lg material-icons text-sm">work</span>
                        Experiencia
                    </h3>
                    <div class="space-y-4">
                        <div class="border-l-2 border-slate-100 dark:border-slate-800 pl-4 py-1 hover:border-primary transition-colors duration-300">
                            <h4 class="font-medium text-slate-900 dark:text-white">Líder de desarrollo </h4>
                            <p class="text-sm text-slate-500">Veezy (2025 - Presente)</p>
                        </div>
                        <div class="border-l-2 border-slate-100 dark:border-slate-800 pl-4 py-1 hover:border-primary transition-colors duration-300">
                            <h4 class="font-medium text-slate-900 dark:text-white">Diseñador de app</h4>
                            <p class="text-sm text-slate-500">Veezy (2025 - Presente)</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-16 pt-8 border-t border-slate-100 dark:border-slate-800">
                <p class="text-base text-slate-500 dark:text-slate-400 italic">
                    "El buen diseño es obvio. El gran diseño es transparente." — Joe Sparano
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Sección Skills -->
<section class="py-16 bg-background-light dark:bg-background-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
            <div class="bg-white dark:bg-[#151f2b] p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col items-center justify-center text-center group">
                <div class="w-12 h-12 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center mb-4 text-primary group-hover:scale-110 transition-transform">
                    <span class="material-icons">palette</span>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Diseño UI</h3>
                <p class="text-xs text-slate-500">Píxel Perfecto</p>
            </div>
            
            <div class="bg-white dark:bg-[#151f2b] p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col items-center justify-center text-center group">
                <div class="w-12 h-12 rounded-full bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center mb-4 text-purple-600 group-hover:scale-110 transition-transform">
                    <span class="material-icons">psychology</span>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Investigación UX</h3>
                <p class="text-xs text-slate-500">Basado en Datos</p>
            </div>
            
            <div class="bg-white dark:bg-[#151f2b] p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col items-center justify-center text-center group">
                <div class="w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center mb-4 text-emerald-600 group-hover:scale-110 transition-transform">
                    <span class="material-icons">code</span>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Desarrollo</h3>
                <p class="text-xs text-slate-500">HTML/CSS/React</p>
            </div>
            
            <div class="bg-white dark:bg-[#151f2b] p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col items-center justify-center text-center group">
                <div class="w-12 h-12 rounded-full bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center mb-4 text-orange-600 group-hover:scale-110 transition-transform">
                    <span class="material-icons">rocket_launch</span>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Estrategia</h3>
                <p class="text-xs text-slate-500">Visión de Producto</p>
            </div>
        </div>
    </div>
</section>

<!-- Sección Trabajos -->
<section class="py-24 bg-white dark:bg-[#101922] overflow-hidden" id="work">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Trabajos Seleccionados</h2>
                <p class="mt-2 text-slate-500 dark:text-slate-400">Una curaduría de proyectos recientes.</p>
            </div>
            <a class="text-primary hover:text-primary/80 font-medium text-sm flex items-center gap-1 group" href="#">
                Ver Archivo
                <span class="material-icons text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-4 bg-slate-100 dark:bg-slate-800">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 dark:group-hover:bg-white/5 transition-colors z-10"></div>
                    <img alt="Interfaz Veezy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" src="{{ asset('Veezy.png') }}"/>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">Veezy Burger Master</h3>
                <p class="text-sm text-slate-500">Diseño & Desarrollo • 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-background-light dark:bg-background-dark py-12 border-t border-slate-200 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">noel.design</span>
                <p class="text-sm text-slate-500 mt-1">© 2026 Noel Mendez. Todos los derechos reservados.</p>
            </div>
            <div class="flex space-x-6">
                <a class="text-slate-500 hover:text-primary transition-colors" href="#">Twitter</a>
                <a class="text-slate-500 hover:text-primary transition-colors" href="#">LinkedIn</a>
                <a class="text-slate-500 hover:text-primary transition-colors" href="#">Dribbble</a>
                <a class="text-slate-500 hover:text-primary transition-colors" href="#">Email</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>