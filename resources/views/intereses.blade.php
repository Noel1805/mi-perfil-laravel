<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pasatiempos y Pasiones - Noel.design</title>
    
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
                        "2xl": "1rem", 
                        "full": "9999px" 
                    },
                },
            },
        }
    </script>
    
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="{{ asset('css/stylesIntereses.css') }}">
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
                    
                    <a class="text-sm font-medium text-primary cursor-default transition-colors duration-200" 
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

    <!-- Contenido Principal -->
    <main class="pt-28 pb-24 px-6 max-w-7xl mx-auto">
        <!-- Header de la página -->
        <header class="mb-16 md:mb-24 animate-fade-in-up">
            <span class="text-primary font-semibold tracking-wider text-sm uppercase mb-3 block">Más allá de la pantalla</span>
            <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-6 text-slate-900 dark:text-white">
                Pasiones <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-400">Curadas.</span>
            </h1>
            <p class="text-xl text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                La vida no es solo código. Aquí hay un vistazo a los mundos que exploro cuando me alejo del teclado. Una colección de momentos, artesanías y aventuras.
            </p>
        </header>

        <!-- Grid Bento de Intereses -->
        <section class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 auto-rows-[300px] md:auto-rows-[280px]">
            
            <!-- Tarjeta: Fotografía (Grande) -->
            <div class="bento-card group relative col-span-1 md:col-span-2 md:row-span-2 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-20">
                    <svg class="w-full h-full text-amber-800/30 dark:text-amber-500/30" fill="none" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <rect height="100" rx="4" stroke="currentColor" stroke-width="2" transform="rotate(-5 100 100)" width="140" x="30" y="50"></rect>
                        <rect fill="currentColor" fill-opacity="0.1" height="80" rx="2" transform="rotate(-5 100 100)" width="120" x="40" y="60"></rect>
                        <circle cx="100" cy="100" r="25" stroke="currentColor" stroke-width="2"></circle>
                        <circle cx="100" cy="100" fill="#d97706" r="12"></circle>
                        <path d="M140 65 L150 65" stroke="currentColor" stroke-width="3" transform="rotate(-5 100 100)"></path>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full">
                    <div class="flex items-center gap-2 mb-2 text-slate-500 dark:text-slate-400 text-sm font-medium uppercase tracking-wider">
                        <span class="material-icons text-base">camera_alt</span> Fotografía
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Memorias Análogas</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-lg leading-snug max-w-md">
                        Me gusta captar momentos y espacios únicos que perduran en el tiempo.
                    </p>
                </div>
            </div>

            <!-- Tarjeta: Entrenamiento (Vertical) -->
            <div class="bento-card group relative col-span-1 md:row-span-2 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-12">
                    <svg class="w-full h-full text-slate-400 dark:text-slate-600" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 50 L80 50" stroke="currentColor" stroke-linecap="round" stroke-width="4"></path>
                        <rect fill="#3b82f6" height="30" rx="2" width="10" x="15" y="35"></rect>
                        <rect fill="#3b82f6" height="30" rx="2" width="10" x="75" y="35"></rect>
                        <rect fill="#1e40af" height="40" rx="2" width="6" x="8" y="30"></rect>
                        <rect fill="#1e40af" height="40" rx="2" width="6" x="86" y="30"></rect>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <div class="flex items-center gap-2 mb-2 text-slate-500 dark:text-slate-400 text-sm font-medium uppercase tracking-wider">
                        <span class="material-icons text-base">fitness_center</span> Deporte
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">Entrenamiento</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-sm">
                        Disciplina y constancia. Me gusta trabajar mi cuerpo y superar mis límites físicos cada día.
                    </p>
                </div>
            </div>

            <!-- Tarjeta: Arquitectura -->
            <div class="bento-card group relative col-span-1 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-10">
                    <svg class="w-full h-full text-slate-400 dark:text-slate-600" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 80 L20 40 L50 20 L80 40 L80 80 Z" stroke="currentColor" stroke-width="2"></path>
                        <path d="M50 20 L50 80" stroke="currentColor" stroke-width="1"></path>
                        <rect fill="#c2410c" height="15" rx="1" width="10" x="28" y="55"></rect>
                        <rect fill="#c2410c" height="15" rx="1" width="10" x="62" y="55"></rect>
                        <path d="M10 80 H90" stroke="currentColor" stroke-width="2"></path>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Arquitectura</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-xs mt-1">Me gusta estudiar diseños y estructuras famosas.</p>
                </div>
            </div>

            <!-- Tarjeta: Café -->
            <div class="bento-card group relative col-span-1 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-12">
                    <svg class="w-full h-full text-amber-900/40 dark:text-amber-700/40" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 40 H70 V65 C70 76 61 85 50 85 C39 85 30 76 30 65 V40 Z" fill="#fffbeb" stroke="#78350f" stroke-width="3"></path>
                        <path d="M70 45 H75 C80 45 82 50 82 55 C82 60 80 65 75 65 H70" stroke="#78350f" stroke-width="3"></path>
                        <path d="M40 25 Q45 15 50 25 T60 25" stroke="#92400e" stroke-linecap="round" stroke-width="2"></path>
                        <path d="M35 30 Q40 20 45 30 T55 30" opacity="0.7" stroke="#92400e" stroke-linecap="round" stroke-width="2"></path>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Café</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-xs mt-1">Es mi bebida favorita.</p>
                </div>
            </div>

            <!-- Tarjeta: Tecnología (Horizontal Ancha) -->
            <div class="bento-card group relative col-span-1 md:col-span-2 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-12">
                    <svg class="w-full h-full text-slate-300 dark:text-slate-700" fill="none" viewBox="0 0 200 100" xmlns="http://www.w3.org/2000/svg">
                        <rect height="80" rx="6" stroke="currentColor" stroke-width="2" width="45" x="78" y="10"></rect>
                        <path d="M85 20 H115" stroke="#06b6d4" stroke-linecap="round" stroke-width="2"></path>
                        <path d="M85 30 H105" stroke="#06b6d4" stroke-linecap="round" stroke-width="2"></path>
                        <circle cx="100" cy="80" fill="#22d3ee" r="3"></circle>
                        <path d="M140 30 L150 40 L165 20" opacity="0.5" stroke="#0ea5e9" stroke-width="2"></path>
                        <circle cx="60" cy="30" r="4" stroke="#0ea5e9" stroke-width="2"></circle>
                        <path d="M60 34 V50" stroke="#0ea5e9" stroke-dasharray="2 2" stroke-width="1"></path>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full flex justify-between items-end">
                    <div>
                        <div class="flex items-center gap-2 mb-2 text-slate-500 dark:text-slate-400 text-sm font-medium uppercase tracking-wider">
                            <span class="material-icons text-base">devices</span> Tecnología
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Tecnología</h2>
                        <p class="reveal-content text-slate-500 dark:text-slate-400 text-sm mt-1 max-w-xs">
                            Me gusta estar al tanto de los avances mundiales e innovaciones digitales.
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <span class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-icons text-sm">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Lectura -->
            <div class="bento-card group relative col-span-1 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-12">
                    <svg class="w-full h-full text-stone-300 dark:text-stone-600" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 30 H 45 C 45 30 50 35 50 40 V 85 C 50 80 45 75 45 75 H 20 V 30 Z" stroke="currentColor" stroke-width="2"></path>
                        <path d="M80 30 H 55 C 55 30 50 35 50 40 V 85 C 50 80 55 75 55 75 H 80 V 30 Z" stroke="currentColor" stroke-width="2"></path>
                        <path d="M25 45 H 42" stroke="#84cc16" stroke-linecap="round" stroke-width="2"></path>
                        <path d="M25 55 H 42" stroke="#84cc16" stroke-linecap="round" stroke-width="2"></path>
                        <path d="M58 45 H 75" stroke="#84cc16" stroke-linecap="round" stroke-width="2"></path>
                        <path d="M58 55 H 75" stroke="#84cc16" stroke-linecap="round" stroke-width="2"></path>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Lectura</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-xs mt-1">Ciencia Ficción y crecimiento personal.</p>
                </div>
            </div>

            <!-- Tarjeta: Viajes -->
            <div class="bento-card group relative col-span-1 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 cursor-pointer border border-slate-200 dark:border-slate-800">
                <div class="illustration-container absolute inset-0 flex items-center justify-center p-12">
                    <svg class="w-full h-full text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 70 Q 50 60 80 70" stroke="currentColor" stroke-dasharray="3 3" stroke-width="1"></path>
                        <circle cx="20" cy="70" fill="currentColor" r="2"></circle>
                        <circle cx="80" cy="70" fill="currentColor" r="2"></circle>
                        <path d="M50 40 L 55 35 L 65 37 L 58 45 L 62 55 L 53 48 L 47 45 Z" fill="#38bdf8" stroke="#0ea5e9" stroke-linejoin="round" stroke-width="1" transform="rotate(30 55 45)"></path>
                        <circle cx="50" cy="50" opacity="0.3" r="35" stroke="#7dd3fc" stroke-width="1"></circle>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-light dark:from-background-dark via-transparent to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Viajes</h2>
                    <p class="reveal-content text-slate-500 dark:text-slate-400 text-xs mt-1">Explorando nuevos países y culturas en avión.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-[#101922] py-12 border-t border-slate-200 dark:border-slate-800 mt-auto">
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