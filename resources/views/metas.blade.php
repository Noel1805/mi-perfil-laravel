<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Objetivos y Hoja de Ruta</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <script id="tailwind-config">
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
                    backgroundImage: {
                        'subtle-mesh': "radial-gradient(at 0% 0%, hsla(210,100%,96%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(210,100%,94%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(210,100%,96%,1) 0, transparent 50%), radial-gradient(at 0% 100%, hsla(210,100%,94%,1) 0, transparent 50%)",
                        'subtle-mesh-dark': "radial-gradient(at 0% 0%, hsla(210,30%,15%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(210,30%,12%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(210,30%,15%,1) 0, transparent 50%), radial-gradient(at 0% 100%, hsla(210,30%,12%,1) 0, transparent 50%)"
                    }
                },
            },
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.5);
            border-radius: 20px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass-card {
            background: rgba(16, 25, 34, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .timeline-line {
            background: linear-gradient(to bottom, transparent, #2b8cee 20%, #2b8cee 80%, transparent);
        }
        .animate-spin-slow {
            animation: spin 3s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-white antialiased selection:bg-primary/30 selection:text-primary flex flex-col min-h-screen">

    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white/70 dark:bg-[#101922]/70 backdrop-blur-md border-b border-slate-200/50 dark:border-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center cursor-pointer group">
                    <span class="text-xl font-bold tracking-tight group-hover:text-primary transition-colors duration-300">noel.design</span>
                </div>
                
                <div class="hidden md:flex space-x-8 items-center">
                    <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" href="#">Inicio</a>
                    <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" href="#">Pasatiempos</a>
                    <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors duration-200" href="#">Habilidades</a>
                    <a class="text-sm font-medium text-primary cursor-default transition-colors duration-200" href="#">Metas</a>
                </div>

                <div class="hidden md:flex items-center space-x-4">
                    <button class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-600 dark:text-slate-300">
                        <span class="material-icons text-[20px]">search</span>
                    </button>
                    <a class="bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-4 py-2 rounded-full text-xs font-semibold hover:bg-primary dark:hover:bg-primary hover:text-white transition-all duration-300 shadow-lg shadow-slate-200 dark:shadow-none" href="#">
                        Currículum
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

    <main class="relative min-h-screen bg-subtle-mesh dark:bg-subtle-mesh-dark pt-24">
        
        <section class="min-h-[80vh] flex flex-col justify-center items-center text-center px-4 relative overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-primary/20 rounded-full blur-[100px] -z-10 animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-400/10 rounded-full blur-[120px] -z-10"></div>
            
            <div class="max-w-4xl mx-auto space-y-8 z-10">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary text-xs font-semibold tracking-wider uppercase mb-4 border border-primary/20">Mi Desarrollo 2024-2028</span>
                <h1 class="text-6xl md:text-8xl font-black tracking-tighter leading-[1.1] bg-clip-text text-transparent bg-gradient-to-br from-slate-900 via-slate-700 to-slate-900 dark:from-white dark:via-slate-200 dark:to-slate-400">
                    Iniciando mi <br/><span class="text-primary">Camino.</span>
                </h1>
                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-300 max-w-2xl mx-auto font-light leading-relaxed">
                    Estoy construyendo los cimientos de mi carrera. Aprender, practicar y transformar código en soluciones reales es mi prioridad actual.
                </p>
                <div class="pt-10">
                    <span class="material-icons animate-bounce text-slate-400 dark:text-slate-600 text-4xl">keyboard_arrow_down</span>
                </div>
            </div>
        </section>

        <div class="relative max-w-6xl mx-auto px-4 py-20 md:py-32">
            <div class="absolute left-1/2 transform -translate-x-1/2 top-0 bottom-0 w-px timeline-line hidden md:block opacity-30"></div>

            <div class="relative grid md:grid-cols-2 gap-8 md:gap-24 mb-32 items-center group">
                <div class="md:text-right order-2 md:order-1 relative">
                    <div class="glass-card p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-1 relative z-10 border-l-4 border-l-primary md:border-l-0 md:border-r-4 md:border-r-primary">
                        <h3 class="text-primary text-sm font-bold tracking-widest uppercase mb-2">Actualidad - Estudio</h3>
                        <h2 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white tracking-tight">Fundamentos Sólidos</h2>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                            Mi enfoque principal está en dominar la lógica de programación y entender cómo funcionan las cosas por dentro. Estoy fortaleciendo mis conocimientos en algoritmos, estructuras de datos y bases de datos.
                        </p>
                        <ul class="inline-flex flex-wrap gap-2 md:justify-end">
                            <li class="px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-full text-xs font-medium text-slate-600 dark:text-slate-300">Lógica & Algoritmia</li>
                            <li class="px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-full text-xs font-medium text-slate-600 dark:text-slate-300">Bases de Datos</li>
                        </ul>
                    </div>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 hidden md:flex items-center justify-center z-20">
                    <div class="w-4 h-4 rounded-full bg-primary ring-8 ring-primary/20 group-hover:ring-primary/40 transition-all duration-500"></div>
                </div>
                <div class="order-1 md:order-2">
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] group-hover:scale-[1.02] transition-transform duration-700 shadow-2xl">
                        <img alt="Estudiante programando concentrado" class="object-cover w-full h-full opacity-90 hover:opacity-100 transition-opacity" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWWZPbnX-xQtOEjwCwpFEdJ-JOeHCNUArgi8eNz0hOt02YUFGIvZDh3UEnjCUb7CJrVX5NIqk95kfbiRTGXfJ5H1cz5N9DC2x_mNUN6KvdVbZECr-iMzdOibLsJEHKog7dzWb_Fdu8kv8q2uQZ9aqf72zsw4MJiBXG1twcLtCFxYu86tLPOXvG6gsk_mzU9fVX95ggszN4AiTWKOgJfpY4ADSyl4yYUy5MWdJT5wh__tFmySHQ34SaIuClBm-Njod5O_KDIJjlvHw"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/20 to-transparent mix-blend-overlay"></div>
                    </div>
                </div>
            </div>

            <div class="relative grid md:grid-cols-2 gap-8 md:gap-24 mb-32 items-center group">
                <div class="order-1">
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] group-hover:scale-[1.02] transition-transform duration-700 shadow-2xl">
                        <img alt="Trabajo en equipo y código en pantalla" class="object-cover w-full h-full opacity-90 hover:opacity-100 transition-opacity" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAgKW7RPaJFNozSA2EXAl9IWz1YJAjD-c3GSUPf_v1ObAEAHenehzU8uF_MjoH0FOlXmT6CYxFw_imRm6igj3Ogoi2ARgMHX2QU7dyUVXuo48TOMtzeA9uGJHT-Z2TcFOkAdgrGQ4cwI_81vS_OEkmebpQ5A6RUVzyfamiI8B1T1LtI2ADSeeXY93YiaB5upvlxB37OiDRhQX-dmVNwzZL-qf_ycdCzypsavKU7bZ6EUB9cy3m3PB38_5l9avyTuRp0xx_IYE5fUs"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/20 to-transparent mix-blend-overlay"></div>
                    </div>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 hidden md:flex items-center justify-center z-20">
                    <div class="w-12 h-12 rounded-full bg-background-light dark:bg-background-dark border-2 border-primary flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <span class="material-icons text-primary text-xl">code</span>
                    </div>
                </div>
                <div class="md:text-left order-2 relative">
                    <div class="glass-card p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-1 relative z-10 border-l-4 border-l-primary">
                        <h3 class="text-primary text-sm font-bold tracking-widest uppercase mb-2">Corto Plazo</h3>
                        <h2 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white tracking-tight">De la Teoría a la Práctica</h2>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                            El objetivo es lanzar mi primera aplicación web completa y funcional. Aprender a trabajar con frameworks modernos, conectar el Frontend con el Backend y entender el flujo real del desarrollo de software.
                        </p>
                        <div class="flex items-center gap-4 text-sm font-medium text-slate-500 dark:text-slate-400">
                            <span class="flex items-center gap-1"><span class="material-icons text-base">layers</span> Primer Proyecto Fullstack</span>
                            <span class="flex items-center gap-1"><span class="material-icons text-base">school</span> Aprendizaje Continuo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative grid md:grid-cols-2 gap-8 md:gap-24 mb-20 items-center group">
                <div class="md:text-right order-2 md:order-1 relative">
                    <div class="glass-card p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-1 relative z-10 border-l-4 border-l-primary md:border-l-0 md:border-r-4 md:border-r-primary">
                        <h3 class="text-primary text-sm font-bold tracking-widest uppercase mb-2">Futuro</h3>
                        <h2 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white tracking-tight">Adaptación Profesional</h2>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                            Integrarme al mundo laboral. Mi meta es conseguir experiencia real en equipos de trabajo, aprender buenas prácticas de la industria y ser un desarrollador capaz de adaptarse a cualquier tecnología nueva que surja.
                        </p>
                        <button class="bg-primary/10 hover:bg-primary text-primary hover:text-white px-6 py-2 rounded-lg transition-all duration-300 text-sm font-semibold inline-flex items-center gap-2">
                            Ver Mis Proyectos <span class="material-icons text-sm">arrow_forward</span>
                        </button>
                    </div>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 hidden md:flex items-center justify-center z-20">
                    <div class="w-4 h-4 rounded-full bg-slate-300 dark:bg-slate-700 ring-8 ring-slate-200 dark:ring-slate-800 group-hover:ring-primary/20 group-hover:bg-primary transition-all duration-500"></div>
                </div>
                <div class="order-1 md:order-2">
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] group-hover:scale-[1.02] transition-transform duration-700 shadow-2xl">
                        <img alt="Espacio de trabajo colaborativo" class="object-cover w-full h-full opacity-90 hover:opacity-100 transition-opacity" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA3Zho5ewWWE6v6kI5OGHlvGNamc1IRtRnJj2GlktroFTqjn8e1eWyJ8bpZ4YGT5tAj-pVOAcxzpfhgPbKqA3CBISnvIB8--hBvszl8hPLI0NJAmaHxd42JbvM8Y6AC51e69xyCxdEeJD0Dc6gzQoCL0ePu9CA2TbzCgSFQaJ76Ud41E_-YAKL40qDCwG77e61PW-IIqnkKYNOPi7m53_E6vwFJZlxiqr-dorCKdw0CuWFS5yiHmsHv5SiaIJbRxglGtfTrU7W3Rok"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/20 to-transparent mix-blend-overlay"></div>
                    </div>
                </div>
            </div>

            <div class="text-center py-20 relative z-10">
                <div class="inline-flex items-center justify-center p-3 bg-white dark:bg-slate-800 rounded-full shadow-lg mb-8">
                    <span class="material-icons text-primary animate-spin-slow">stars</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-slate-900 dark:text-white">Preparándome para lo que viene.</h2>
                <p class="text-slate-600 dark:text-slate-400 mb-10 max-w-xl mx-auto">
                    Con muchas ganas de aprender, mejorar cada día y aportar valor en futuros proyectos.
                </p>
                </div>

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
    </main>
</body>
</html>