<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Habilidades Técnicas - Noel.design</title>
    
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
                        "primary-content": "#ffffff",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1c2631",
                        "subtle-light": "#eaeaec",
                        "subtle-dark": "#2a3441",
                    },
                    fontFamily: {
                        "display": ["Inter", "-apple-system", "BlinkMacSystemFont", "Segoe UI", "Roboto", "Helvetica Neue", "Arial", "sans-serif"]
                    },
                    borderRadius: { 
                        "DEFAULT": "0.25rem", 
                        "lg": "0.5rem", 
                        "xl": "0.75rem", 
                        "2xl": "1rem", 
                        "full": "9999px" 
                    },
                    boxShadow: {
                        'apple': '0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02)',
                        'apple-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025)',
                    }
                },
            },
        }
    </script>
    
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="{{ asset('css/stylesHabilidades.css') }}">
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex flex-col font-display transition-colors duration-300 selection:bg-primary/20 selection:text-primary">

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
                    
                    <a class="text-sm font-bold text-primary dark:text-primary cursor-default" 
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
    <main class="flex-grow pt-28 pb-20 px-6">
        <div class="max-w-5xl mx-auto space-y-16">
            
            <!-- Header de la página -->
            <section class="text-center space-y-4 animate-fade-in-up">
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Habilidades Técnicas
                </h1>
                <p class="text-lg md:text-xl text-slate-500 dark:text-slate-400 max-w-2xl mx-auto font-light leading-relaxed">
                    Como estudiante de Ingeniería de Sistemas, estoy construyendo una base sólida en desarrollo y diseño. Aquí presento las tecnologías que aplico en mis proyectos académicos y personales.
                </p>
            </section>
            
            <!-- Grid de Habilidades -->
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Tarjeta: Lenguajes -->
                <div class="bg-surface-light dark:bg-surface-dark rounded-2xl p-8 border border-slate-200/50 dark:border-slate-700/50 card-hover-effect flex flex-col h-full group">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2.5 bg-primary/10 rounded-xl text-primary">
                            <span class="material-icons text-2xl">code</span>
                        </div>
                        <h2 class="text-xl font-semibold tracking-tight">Lenguajes</h2>
                    </div>
                    <div class="space-y-6 flex-grow">
                        <!-- Python -->
                        <div class="group/skill relative">
                            <div class="flex justify-between items-end mb-2">
                                <span class="font-medium text-sm">Python</span>
                                <span class="text-xs text-slate-400 font-mono">Intermedio</span>
                            </div>
                            <div class="h-2 w-full bg-subtle-light dark:bg-subtle-dark rounded-full overflow-hidden">
                                <div class="h-full bg-primary w-[70%] rounded-full"></div>
                            </div>
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs py-1.5 px-3 rounded-lg opacity-0 group-hover/skill:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap shadow-lg">
                                Automatización • Análisis de Datos
                            </div>
                        </div>
                        
                        <!-- Java -->
                        <div class="group/skill relative">
                            <div class="flex justify-between items-end mb-2">
                                <span class="font-medium text-sm">Java</span>
                                <span class="text-xs text-slate-400 font-mono">Competente</span>
                            </div>
                            <div class="h-2 w-full bg-subtle-light dark:bg-subtle-dark rounded-full overflow-hidden">
                                <div class="h-full bg-primary w-[60%] rounded-full"></div>
                            </div>
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs py-1.5 px-3 rounded-lg opacity-0 group-hover/skill:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap shadow-lg">
                                POO • Estructuras de Datos
                            </div>
                        </div>
                        
                        <!-- JavaScript/TypeScript -->
                        <div class="group/skill relative">
                            <div class="flex justify-between items-end mb-2">
                                <span class="font-medium text-sm">JavaScript / TS</span>
                                <span class="text-xs text-slate-400 font-mono">Intermedio</span>
                            </div>
                            <div class="h-2 w-full bg-subtle-light dark:bg-subtle-dark rounded-full overflow-hidden">
                                <div class="h-full bg-primary w-[65%] rounded-full"></div>
                            </div>
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs py-1.5 px-3 rounded-lg opacity-0 group-hover/skill:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap shadow-lg">
                                Desarrollo Web Dinámico
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta: Datos y Backend -->
                <div class="bg-surface-light dark:bg-surface-dark rounded-2xl p-8 border border-slate-200/50 dark:border-slate-700/50 card-hover-effect flex flex-col h-full md:col-span-2 lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2.5 bg-primary/10 rounded-xl text-primary">
                            <span class="material-icons text-2xl">storage</span>
                        </div>
                        <h2 class="text-xl font-semibold tracking-tight">Datos y Backend</h2>
                    </div>
                    <div class="flex flex-wrap gap-3 content-start">
                        
                        <!-- SQL -->
                        <div class="skill-pill group relative cursor-pointer">
                            <span class="px-4 py-2 rounded-full bg-subtle-light dark:bg-subtle-dark text-sm font-medium text-slate-700 dark:text-slate-300 border border-transparent hover:border-primary/30 hover:bg-primary/5 transition-all inline-block">
                                SQL (MySQL/Postgres)
                            </span>
                            <div class="tooltip-data absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-3 bg-white dark:bg-slate-800 rounded-lg shadow-xl border border-slate-100 dark:border-slate-700 opacity-0 transform translate-y-2 transition-all duration-200 z-10 pointer-events-none text-center">
                                <p class="text-xs font-semibold text-primary mb-1">Fundamentos Sólidos</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Diseño de modelos ER y consultas eficientes.</p>
                            </div>
                        </div>

                        <!-- MongoDB -->
                        <div class="skill-pill group relative cursor-pointer">
                            <span class="px-4 py-2 rounded-full bg-subtle-light dark:bg-subtle-dark text-sm font-medium text-slate-700 dark:text-slate-300 border border-transparent hover:border-primary/30 hover:bg-primary/5 transition-all inline-block">
                                MongoDB
                            </span>
                            <div class="tooltip-data absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-3 bg-white dark:bg-slate-800 rounded-lg shadow-xl border border-slate-100 dark:border-slate-700 opacity-0 transform translate-y-2 transition-all duration-200 z-10 pointer-events-none text-center">
                                <p class="text-xs font-semibold text-primary mb-1">NoSQL</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Manejo de colecciones y documentos JSON.</p>
                            </div>
                        </div>

                        <!-- Node.js -->
                        <div class="skill-pill group relative cursor-pointer">
                            <span class="px-4 py-2 rounded-full bg-subtle-light dark:bg-subtle-dark text-sm font-medium text-slate-700 dark:text-slate-300 border border-transparent hover:border-primary/30 hover:bg-primary/5 transition-all inline-block">
                                Node.js Básico
                            </span>
                            <div class="tooltip-data absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-3 bg-white dark:bg-slate-800 rounded-lg shadow-xl border border-slate-100 dark:border-slate-700 opacity-0 transform translate-y-2 transition-all duration-200 z-10 pointer-events-none text-center">
                                <p class="text-xs font-semibold text-primary mb-1">Entorno JS</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Ejecución de JavaScript en el servidor y gestión de paquetes.</p>
                            </div>
                        </div>

                        <!-- APIs REST -->
                        <div class="skill-pill group relative cursor-pointer">
                            <span class="px-4 py-2 rounded-full bg-subtle-light dark:bg-subtle-dark text-sm font-medium text-slate-700 dark:text-slate-300 border border-transparent hover:border-primary/30 hover:bg-primary/5 transition-all inline-block">
                                APIs REST
                            </span>
                            <div class="tooltip-data absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-3 bg-white dark:bg-slate-800 rounded-lg shadow-xl border border-slate-100 dark:border-slate-700 opacity-0 transform translate-y-2 transition-all duration-200 z-10 pointer-events-none text-center">
                                <p class="text-xs font-semibold text-primary mb-1">Conectividad</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Comunicación cliente-servidor mediante protocolo HTTP.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tarjeta: Herramientas -->
                <div class="bg-surface-light dark:bg-surface-dark rounded-2xl p-8 border border-slate-200/50 dark:border-slate-700/50 card-hover-effect flex flex-col h-full">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2.5 bg-primary/10 rounded-xl text-primary">
                            <span class="material-icons text-2xl">palette</span>
                        </div>
                        <h2 class="text-xl font-semibold tracking-tight">Herramientas</h2>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Figma -->
                        <div class="bg-subtle-light/50 dark:bg-subtle-dark/30 p-4 rounded-xl flex flex-col items-center justify-center text-center gap-2 hover:bg-white dark:hover:bg-slate-800 transition-colors border border-transparent hover:border-slate-100 dark:hover:border-slate-700">
                            <span class="material-icons text-slate-400 dark:text-slate-500">brush</span>
                            <span class="text-sm font-medium">Figma</span>
                        </div>
                        
                        <!-- Git/GitHub -->
                        <div class="bg-subtle-light/50 dark:bg-subtle-dark/30 p-4 rounded-xl flex flex-col items-center justify-center text-center gap-2 hover:bg-white dark:hover:bg-slate-800 transition-colors border border-transparent hover:border-slate-100 dark:hover:border-slate-700">
                            <span class="material-icons text-slate-400 dark:text-slate-500">terminal</span>
                            <span class="text-sm font-medium">Git / GitHub</span>
                        </div>
                        
                        <!-- Android Studio -->
                        <div class="bg-subtle-light/50 dark:bg-subtle-dark/30 p-4 rounded-xl flex flex-col items-center justify-center text-center gap-2 hover:bg-white dark:hover:bg-slate-800 transition-colors border border-transparent hover:border-slate-100 dark:hover:border-slate-700">
                            <span class="material-icons text-slate-400 dark:text-slate-500">smartphone</span>
                            <span class="text-sm font-medium">Android Studio</span>
                        </div>
                        
                        <!-- VS Code -->
                        <div class="bg-subtle-light/50 dark:bg-subtle-dark/30 p-4 rounded-xl flex flex-col items-center justify-center text-center gap-2 hover:bg-white dark:hover:bg-slate-800 transition-colors border border-transparent hover:border-slate-100 dark:hover:border-slate-700">
                            <span class="material-icons text-slate-400 dark:text-slate-500">code</span>
                            <span class="text-sm font-medium">VS Code</span>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta Grande: Aprendizaje Continuo -->
                <div class="md:col-span-2 lg:col-span-3 bg-gradient-to-br from-surface-light to-background-light dark:from-surface-dark dark:to-background-dark rounded-2xl p-8 border border-slate-200/50 dark:border-slate-700/50 card-hover-effect relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                        <div class="space-y-4 max-w-xl">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-primary/10 rounded-xl text-primary">
                                    <span class="material-icons text-2xl">school</span>
                                </div>
                                <h2 class="text-xl font-semibold tracking-tight">Aprendizaje Continuo</h2>
                            </div>
                            <p class="text-slate-500 dark:text-slate-400">
                                La tecnología avanza rápido y yo también. Actualmente estoy expandiendo mis conocimientos más allá del aula, enfocándome en Inteligencia Artificial y metodologías ágiles de desarrollo.
                            </p>
                        </div>
                        <div class="flex gap-4">
                            <!-- Badge IA -->
                            <div class="group relative flex items-center justify-center w-32 h-32 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                                <div class="text-center">
                                    <div class="font-bold text-3xl text-slate-800 dark:text-white mb-1">IA</div>
                                    <div class="text-xs text-slate-400 uppercase tracking-wider">Conceptos</div>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-1 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform duration-300 rounded-b-2xl"></div>
                            </div>
                            
                            <!-- Badge Scrum -->
                            <div class="group relative flex items-center justify-center w-32 h-32 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                                <div class="text-center">
                                    <div class="font-bold text-3xl text-slate-800 dark:text-white mb-1">Scrum</div>
                                    <div class="text-xs text-slate-400 uppercase tracking-wider">Básico</div>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-1 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform duration-300 rounded-b-2xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-surface-light dark:bg-surface-dark border-t border-slate-200 dark:border-slate-800 py-12 px-6">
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