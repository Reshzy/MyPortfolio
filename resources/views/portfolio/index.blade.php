@extends('layouts.portfolio')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center relative overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                 alt="Hero Background" 
                 class="w-full h-full object-cover opacity-10 dark:opacity-5">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-50/90 via-white/95 to-beige-50/90 dark:from-dark-900/95 dark:via-dark-800/98 dark:to-dark-900/95"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-20 h-20 bg-primary-200/20 rounded-full floating-element animate-pulse-glow"></div>
            <div class="absolute top-40 right-20 w-32 h-32 bg-beige-200/20 rounded-full floating-element animate-pulse-glow" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-40 left-1/4 w-16 h-16 bg-primary-300/20 rounded-full floating-element animate-pulse-glow" style="animation-delay: 4s;"></div>
            <div class="absolute top-1/2 right-1/4 w-12 h-12 bg-primary-400/30 rounded-full floating-element animate-pulse-glow" style="animation-delay: 6s;"></div>
            <div class="absolute bottom-20 right-10 w-24 h-24 bg-beige-300/25 rounded-full floating-element animate-pulse-glow" style="animation-delay: 8s;"></div>
        </div>
        
        <div class="container-custom relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="space-y-8 hero-content" data-aos="fade-right">
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-7xl font-bold leading-tight glitch-effect" data-text="Laravel & MySQL Full-Stack Developer">
                            <span class="text-gray-900 dark:text-white">Laravel &</span>
                            <span class="text-gradient block">MySQL</span>
                            <span class="text-gray-900 dark:text-white">Full-Stack</span>
                            <span class="text-gradient">Developer</span>
                        </h1>
                        <p class="text-xl lg:text-2xl text-gray-600 dark:text-gray-300 max-w-2xl">
                            I build scalable web applications with Laravel 12 and MySQL.
                        </p>
                    </div>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#projects" class="btn-primary magnetic-button inline-flex items-center justify-center group">
                            <span>View My Work</span>
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="#contact" class="btn-secondary magnetic-button inline-flex items-center justify-center group">
                            <span>Contact Me</span>
                            <svg class="ml-2 w-5 h-5 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-8 pt-8 border-t border-gray-200 dark:border-dark-700">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gradient">4+</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gradient">15+</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Projects Completed</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gradient">100%</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Client Satisfaction</div>
                        </div>
                    </div>
                </div>
                
                <!-- Profile Image -->
                <div class="relative parallax-bg" data-aos="fade-left">
                    <div class="relative w-full max-w-lg mx-auto">
                        <!-- Glow Effect -->
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500/20 to-beige-500/20 rounded-full blur-3xl animate-pulse-glow"></div>
                        
                        <!-- Floating Ring -->
                        <div class="absolute inset-0 rounded-full border-2 border-primary-500/30 animate-spin" style="animation-duration: 20s;"></div>
                        <div class="absolute inset-4 rounded-full border border-primary-300/20 animate-spin" style="animation-duration: 15s; animation-direction: reverse;"></div>
                        
                        <!-- Profile Image -->
                        <div class="gradient-border shadow-2xl">
                            <div class="relative rounded-full overflow-hidden border-4 border-white dark:border-dark-800">
                                <img src="{{ asset('storage/profile/NewAccount.png') }}" 
                                     alt="Profile Picture" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                            </div>
                        </div>
                        
                        <!-- Floating Badge -->
                        <div class="absolute -bottom-4 -right-4 bg-white dark:bg-dark-800 rounded-full p-4 shadow-lg border border-gray-200 dark:border-dark-700 animate-bounce-in floating-element">
                            <svg class="w-8 h-8 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        
                        <!-- Floating Tech Icons -->
                        <div class="absolute -top-8 -left-8 w-12 h-12 bg-red-500/20 rounded-full flex items-center justify-center floating-element">
                            <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 256 264">
                                <path d="M255.856 59.62c.095.351.144.713.144 1.077v56.568c0 1.478-.79 2.843-2.073 3.578L206.45 148.18v54.18c0 1.478-.79 2.843-2.074 3.578l-98.304 56.807c-.676.39-1.435.585-2.193.585-.758 0-1.517-.195-2.194-.585L2.073 205.938A4.022 4.022 0 0 1 0 202.36V32.656c0-.372.052-.733.144-1.083.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.859-.639L50.144 4.241a4.014 4.014 0 0 1 4.093-.001L102.32 29.07c.314.169.603.383.858.639.255.256.475.544.652.859.178.314.312.654.402 1.005.092.35.144.711.144 1.083v109.35l41.186-23.79V59.62c0-.372.052-.733.144-1.077.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.858-.639l48.085-24.829a4.014 4.014 0 0 1 4.093-.001l48.085 24.829c.315.169.604.383.859.639.255.256.474.544.652.859.177.314.311.654.402 1.005Z"/>
                            </svg>
                        </div>
                        
                        <div class="absolute -top-4 -right-12 w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center floating-element" style="animation-delay: 2s;">
                            <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 256 252">
                                <path d="M235.648 194.212c-13.918-.347-24.705 1.045-33.752 4.872-2.61 1.043-6.786 1.044-7.134 4.35 1.392 1.392 1.566 3.654 2.784 5.567 2.09 3.479 5.741 8.177 9.047 10.614 3.653 2.783 7.308 5.566 11.134 8.002 6.786 4.176 14.442 6.786 21.054 11.134 3.829 2.434 7.654 5.568 11.482 8.177 1.914 1.39 3.131 3.654 5.568 4.523v-.521c-1.219-1.567-1.567-3.828-2.784-5.568-1.738-1.74-3.48-3.306-5.22-5.045-5.045-6.786-11.308-12.527-18.617-17.05-5.91-3.306-17.571-7.654-19.834-13.395-.174-.175-.348-.522-.348-.697 3.827-.348 8.35-1.740 12.005-2.784 5.915-1.567 11.308-1.218 17.398-2.784 2.783-.696 5.567-1.566 8.35-2.436v-1.565c-3.131-3.132-5.392-7.307-8.698-10.265-9.047-8.35-18.966-16.877-29.585-24.01-5.915-3.827-13.396-6.261-19.834-9.569-2.434-1.218-6.785-1.913-8.871-3.828-4.698-4.351-7.307-9.918-10.787-15.136-7.482-11.308-14.791-23.665-21.402-35.843-4.698-8.525-7.829-17.05-13.571-24.532-26.99-35.148-56.049-56.4-100.903-77.282-9.396-4.35-20.188-6.09-31.148-8.698-6.613-.348-13.048-.348-19.661-1.044C17.925 1.218 8.007-2.088.525 4.698c-5.22 4.872-7.83 12.354-10.614 18.617C-16.226 39.101-18.312 52.671-16.4 71.113c1.393 8.698 4.176 18.095 7.482 26.27 2.783 6.784 5.567 13.570 9.221 19.835 1.914 3.306 4.001 6.786 6.264 9.744 1.217 1.567 3.306 2.088 4.176 4.35-2.435 3.306-2.61 8.35-4.001 12.528-6.263 19.66-3.826 44.017 5.046 58.458 2.783 4.698 9.395 14.617 18.268 10.787 7.654-3.133 5.915-13.049 8.178-21.751 1.043-4.001.174-7.829 1.565-11.308v.522c3.132 6.09 6.263 12.005 9.221 18.095 6.785 9.743 18.617 19.834 28.708 26.794 5.394 3.654 9.743 9.917 16.18 12.875v-.697h-.348c-1.218-1.914-3.132-2.784-4.698-4.35-3.654-3.133-7.656-7.31-10.787-11.135-8.873-10.787-16.702-22.794-23.314-35.495-3.132-5.915-5.915-12.353-8.35-18.617-.695-1.565-0.695-4.176-2.262-5.046-2.088 3.132-5.22 5.915-6.785 9.569-2.61 6.613-2.958 14.791-3.827 23.314-0.522.174-0.348 0-0.697.348-5.741-1.391-7.656-7.481-9.744-12.701-5.22-13.744-6.09-35.843-1.565-51.327 1.218-4.001 6.613-16.529 4.35-20.357-1.044-3.306-4.525-5.22-6.438-7.829-2.262-3.306-4.35-7.482-5.915-11.308-4.001-9.569-5.915-20.531-10.265-29.927C5.747 23.321-0.439 14.275.177 2.967c.348-4.001 2.61-5.915 5.915-7.133C12.267-5.557 18.532-4.34 24.968-2.775c4.524 1.043 9.569 2.435 13.396 4.35 3.827 1.913 7.482 4.35 10.613 7.133 1.565 1.565 0.522 0 1.566 1.565 3.653-.522 7.829-.348 11.656 0 6.786 1.043 14.094 3.306 20.531 5.567 14.269 5.394 27.143 13.049 37.408 22.618 3.306 3.132 6.438 6.438 9.221 9.744 1.913 2.262 4.176 5.916 5.22 8.699 2.435 6.263 3.654 13.049 5.915 19.486 2.435 7.134 5.22 14.442 8.178 21.054 2.784 6.437 5.915 12.528 9.569 18.095 1.914 2.958 9.569 4.524 13.049 6.09 2.435 1.218 6.438 2.435 8.699 4.176 4.35 3.306 8.699 7.482 12.528 11.308 1.913 1.913 7.656 6.09 8.004 8.699Z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#about" class="text-primary-500 hover:text-primary-600 transition-colors duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-50 dark:bg-dark-800">
        <div class="container-custom">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    About <span class="text-gradient">Me</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                    4th year IT student in the Philippines specializing in Laravel 12 and MySQL development.
                </p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Content -->
                <div class="space-y-8" data-aos="fade-right">
                    <div class="prose prose-lg dark:prose-invert">
                        <p class="text-gray-600 dark:text-gray-300">
                            As a dedicated full-stack developer, I specialize in creating robust, scalable web applications using modern technologies. My journey in programming has evolved through various languages and frameworks, ultimately finding my passion in Laravel development.
                        </p>
                        <p class="text-gray-600 dark:text-gray-300">
                            I focus on writing clean, maintainable code and delivering exceptional user experiences. My approach combines technical expertise with creative problem-solving to build applications that not only function flawlessly but also provide intuitive user interfaces.
                        </p>
                    </div>
                    
                    <!-- Programming Journey Timeline -->
                    <div class="space-y-6">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Programming Journey</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4 group">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm group-hover:scale-110 transition-transform duration-300">
                                    C#
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Started with C#</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Desktop application development</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 group">
                                <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-sm group-hover:scale-110 transition-transform duration-300">
                                    Java
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Advanced to Java</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Object-oriented programming mastery</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 group">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-sm group-hover:scale-110 transition-transform duration-300">
                                    Py
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Explored Python</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Data analysis and automation</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 group">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white font-bold text-sm group-hover:scale-110 transition-transform duration-300 shadow-glow">
                                    L
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Specialized in Laravel & MySQL</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Current focus - Full-stack web development</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Skills Visualization -->
                <div class="space-y-8" data-aos="fade-left">
                    <div class="card p-8">
                        <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Core Competencies</h3>
                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">Laravel Development</span>
                                    <span class="text-primary-500 font-bold">95%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-3 rounded-full animate-pulse-slow progress-bar" style="width: 95%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">MySQL Database</span>
                                    <span class="text-primary-500 font-bold">90%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-3 rounded-full animate-pulse-slow progress-bar" style="width: 90%; animation-delay: 0.5s;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">Frontend Development</span>
                                    <span class="text-primary-500 font-bold">85%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-3 rounded-full animate-pulse-slow progress-bar" style="width: 85%; animation-delay: 1s;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">Problem Solving</span>
                                    <span class="text-primary-500 font-bold">92%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-3 rounded-full animate-pulse-slow progress-bar" style="width: 92%; animation-delay: 1.5s;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialization Section -->
    <section id="specialization" class="section-padding">
        <div class="container-custom">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    My <span class="text-gradient">Specialization</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                    Focused expertise in modern web development technologies with Laravel 12 and MySQL at the core.
                </p>
            </div>
            
            <!-- Core Skills -->
            <div class="mb-16" data-aos="fade-up">
                <h3 class="text-2xl font-bold text-center mb-8 text-gray-900 dark:text-white">Core Strengths</h3>
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="card p-8 text-center group hover:shadow-glow">
                        <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            L
                        </div>
                        <h4 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Laravel 12</h4>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            Expert in Laravel's ecosystem including Eloquent ORM, Blade templating, Artisan commands, and advanced features like queues, events, and API development.
                        </p>
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="skill-tag">Eloquent ORM</span>
                            <span class="skill-tag">Blade Templates</span>
                            <span class="skill-tag">API Development</span>
                            <span class="skill-tag">Authentication</span>
                        </div>
                    </div>
                    
                    <div class="card p-8 text-center group hover:shadow-glow">
                        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            M
                        </div>
                        <h4 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">MySQL</h4>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            Proficient in database design, optimization, complex queries, stored procedures, and performance tuning for high-traffic applications.
                        </p>
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="skill-tag">Database Design</span>
                            <span class="skill-tag">Query Optimization</span>
                            <span class="skill-tag">Indexing</span>
                            <span class="skill-tag">Performance Tuning</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Technology Carousel -->
            <div data-aos="fade-up">
                <h3 class="text-2xl font-bold text-center mb-8 text-gray-900 dark:text-white">Technology Stack</h3>
                
                <!-- Infinite Carousel -->
                <div class="overflow-hidden relative">
                    <div class="tech-carousel flex space-x-8 py-8">
                        <!-- Laravel -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 264" class="w-full h-full">
                                    <path fill="#FF2D20" d="M255.856 59.62c.095.351.144.713.144 1.077v56.568c0 1.478-.79 2.843-2.073 3.578L206.45 148.18v54.18c0 1.478-.79 2.843-2.074 3.578l-98.304 56.807c-.676.39-1.435.585-2.193.585-.758 0-1.517-.195-2.194-.585L2.073 205.938A4.022 4.022 0 0 1 0 202.36V32.656c0-.372.052-.733.144-1.083.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.859-.639L50.144 4.241a4.014 4.014 0 0 1 4.093-.001L102.32 29.07c.314.169.603.383.858.639.255.256.475.544.652.859.178.314.312.654.402 1.005.092.35.144.711.144 1.083v109.35l41.186-23.79V59.62c0-.372.052-.733.144-1.077.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.858-.639l48.085-24.829a4.014 4.014 0 0 1 4.093-.001l48.085 24.829c.315.169.604.383.859.639.255.256.474.544.652.859.177.314.311.654.402 1.005Z"/>
                                    <path fill="#FF2D20" d="M206.45 148.18v54.18c0 1.478-.79 2.843-2.074 3.578l-98.304 56.807c-.676.39-1.435.585-2.193.585-.758 0-1.517-.195-2.194-.585L2.073 205.938A4.022 4.022 0 0 1 0 202.36V32.656c0-.372.052-.733.144-1.083.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.859-.639L50.144 4.241a4.014 4.014 0 0 1 4.093-.001L102.32 29.07c.314.169.603.383.858.639.255.256.475.544.652.859.178.314.312.654.402 1.005.092.35.144.711.144 1.083v109.35l41.186-23.79V59.62c0-.372.052-.733.144-1.077.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.858-.639l48.085-24.829a4.014 4.014 0 0 1 4.093-.001l48.085 24.829c.315.169.604.383.859.639.255.256.474.544.652.859.177.314.311.654.402 1.005Z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Laravel</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">PHP Framework</p>
                        </div>

                        <!-- MySQL -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 252" class="w-full h-full">
                                    <path fill="#00758F" d="M235.648 194.212c-13.918-.347-24.705 1.045-33.752 4.872-2.61 1.043-6.786 1.044-7.134 4.35 1.392 1.392 1.566 3.654 2.784 5.567 2.09 3.479 5.741 8.177 9.047 10.614 3.653 2.783 7.308 5.566 11.134 8.002 6.786 4.176 14.442 6.786 21.054 11.134 3.829 2.434 7.654 5.568 11.482 8.177 1.914 1.39 3.131 3.654 5.568 4.523v-.521c-1.219-1.567-1.567-3.828-2.784-5.568-1.738-1.74-3.48-3.306-5.22-5.045-5.045-6.786-11.308-12.527-18.617-17.05-5.91-3.306-17.571-7.654-19.834-13.395-.174-.175-.348-.522-.348-.697 3.827-.348 8.35-1.740 12.005-2.784 5.915-1.567 11.308-1.218 17.398-2.784 2.783-.696 5.567-1.566 8.35-2.436v-1.565c-3.131-3.132-5.392-7.307-8.698-10.265-9.047-8.35-18.966-16.877-29.585-24.01-5.915-3.827-13.396-6.261-19.834-9.569-2.434-1.218-6.785-1.913-8.871-3.828-4.698-4.351-7.307-9.918-10.787-15.136-7.482-11.308-14.791-23.665-21.402-35.843-4.698-8.525-7.829-17.05-13.571-24.532-26.99-35.148-56.049-56.4-100.903-77.282-9.396-4.35-20.188-6.09-31.148-8.698-6.613-.348-13.048-.348-19.661-1.044C17.925 1.218 8.007-2.088.525 4.698c-5.22 4.872-7.83 12.354-10.614 18.617C-16.226 39.101-18.312 52.671-16.4 71.113c1.393 8.698 4.176 18.095 7.482 26.27 2.783 6.784 5.567 13.570 9.221 19.835 1.914 3.306 4.001 6.786 6.264 9.744 1.217 1.567 3.306 2.088 4.176 4.35-2.435 3.306-2.61 8.35-4.001 12.528-6.263 19.66-3.826 44.017 5.046 58.458 2.783 4.698 9.395 14.617 18.268 10.787 7.654-3.133 5.915-13.049 8.178-21.751 1.043-4.001.174-7.829 1.565-11.308v.522c3.132 6.09 6.263 12.005 9.221 18.095 6.785 9.743 18.617 19.834 28.708 26.794 5.394 3.654 9.743 9.917 16.18 12.875v-.697h-.348c-1.218-1.914-3.132-2.784-4.698-4.35-3.654-3.133-7.656-7.31-10.787-11.135-8.873-10.787-16.702-22.794-23.314-35.495-3.132-5.915-5.915-12.353-8.35-18.617-.695-1.565-0.695-4.176-2.262-5.046-2.088 3.132-5.22 5.915-6.785 9.569-2.61 6.613-2.958 14.791-3.827 23.314-0.522.174-0.348 0-0.697.348-5.741-1.391-7.656-7.481-9.744-12.701-5.22-13.744-6.09-35.843-1.565-51.327 1.218-4.001 6.613-16.529 4.35-20.357-1.044-3.306-4.525-5.22-6.438-7.829-2.262-3.306-4.35-7.482-5.915-11.308-4.001-9.569-5.915-20.531-10.265-29.927C5.747 23.321-0.439 14.275.177 2.967c.348-4.001 2.61-5.915 5.915-7.133C12.267-5.557 18.532-4.34 24.968-2.775c4.524 1.043 9.569 2.435 13.396 4.35 3.827 1.913 7.482 4.35 10.613 7.133 1.565 1.565 0.522 0 1.566 1.565 3.653-.522 7.829-.348 11.656 0 6.786 1.043 14.094 3.306 20.531 5.567 14.269 5.394 27.143 13.049 37.408 22.618 3.306 3.132 6.438 6.438 9.221 9.744 1.913 2.262 4.176 5.916 5.22 8.699 2.435 6.263 3.654 13.049 5.915 19.486 2.435 7.134 5.22 14.442 8.178 21.054 2.784 6.437 5.915 12.528 9.569 18.095 1.914 2.958 9.569 4.524 13.049 6.09 2.435 1.218 6.438 2.435 8.699 4.176 4.35 3.306 8.699 7.482 12.528 11.308 1.913 1.913 7.656 6.09 8.004 8.699Z"/>
                                    <path fill="#CE8B2C" d="M58.186 43.022c-2.957 0-5.044.348-7.133.697v.348h.348c1.391 2.784 3.827 4.698 5.566 7.133 1.391 2.784 2.784 5.567 4.176 8.35l.348-.348c2.61-1.913 3.827-4.873 3.827-8.699-1.043-1.218-1.218-2.61-2.088-3.827-1.043-1.566-3.132-2.435-4.35-4.001-.348-.348-.348-.697-.697-.697L58.186 43.022Z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">MySQL</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Database</p>
                        </div>

                        <!-- PHP -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 135" class="w-full h-full">
                                    <path fill="#6181B6" d="M127.624 0C93.816 0 72.128 5.898 72.128 16.973v101.054C72.128 129.102 93.816 135 127.624 135s55.496-5.898 55.496-16.973V16.973C183.12 5.898 161.432 0 127.624 0z"/>
                                    <ellipse cx="127.624" cy="16.973" fill="#8892BF" rx="55.496" ry="16.973"/>
                                    <path fill="#6181B6" d="M183.12 33.946c0 9.37-24.867 16.973-55.496 16.973S72.128 43.316 72.128 33.946"/>
                                    <path fill="#6181B6" d="M183.12 50.919c0 9.37-24.867 16.973-55.496 16.973S72.128 60.289 72.128 50.919"/>
                                    <path fill="#6181B6" d="M183.12 67.892c0 9.37-24.867 16.973-55.496 16.973S72.128 77.262 72.128 67.892"/>
                                    <path fill="#6181B6" d="M183.12 84.865c0 9.37-24.867 16.973-55.496 16.973S72.128 94.235 72.128 84.865"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">PHP</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Server-side Language</p>
                        </div>

                        <!-- Tailwind CSS -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 154" class="w-full h-full">
                                    <defs>
                                        <linearGradient x1="-2.778%" y1="32%" x2="100%" y2="67.556%" id="gradient">
                                            <stop stop-color="#2298BD" offset="0%"/>
                                            <stop stop-color="#0ED7B5" offset="100%"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M128 0C93.867 0 72.533 17.067 64 51.2 76.8 34.133 91.733 27.733 108.8 32c9.737 2.434 16.697 9.499 24.401 17.318C145.751 62.057 160.275 76.8 192 76.8c34.133 0 55.467-17.067 64-51.2-12.8 17.067-27.733 23.467-44.8 19.2-9.737-2.434-16.697-9.499-24.401-17.318C174.249 14.743 159.725 0 128 0ZM64 76.8C29.867 76.8 8.533 93.867 0 128c12.8-17.067 27.733-23.467 44.8-19.2 9.737 2.434 16.697 9.499 24.401 17.318C81.751 138.857 96.275 153.6 128 153.6c34.133 0 55.467-17.067 64-51.2-12.8 17.067-27.733 23.467-44.8 19.2-9.737-2.434-16.697-9.499-24.401-17.318C110.249 91.543 95.725 76.8 64 76.8Z" fill="url(#gradient)"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Tailwind CSS</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">CSS Framework</p>
                        </div>

                        <!-- Alpine.js -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 256" class="w-full h-full">
                                    <path fill="#77C1D2" d="M128 0L0 128l128 128 128-128L128 0z"/>
                                    <path fill="#2D3748" d="M128 85.333L85.333 128 128 170.667 170.667 128 128 85.333z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Alpine.js</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">JavaScript Framework</p>
                        </div>

                        <!-- Node.js -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 289" class="w-full h-full">
                                    <path fill="#539E43" d="M128 288.464c-3.975 0-7.685-1.06-11.061-2.918l-35.098-20.767c-5.29-2.918-2.65-3.975-1.061-4.505 7.685-2.653 9.277-3.18 17.489-7.685 0.795-0.53 1.856-0.265 2.653 0.265l26.886 15.927c0.795 0.53 2.12 0.53 2.918 0l105.205-60.773c0.795-0.53 1.326-1.326 1.326-2.385V84.388c0-1.06-0.53-2.12-1.326-2.65L129.326 21.23c-0.795-0.53-2.12-0.53-2.918 0L21.467 81.735c-0.795 0.53-1.326 1.59-1.326 2.65v121.396c0 1.06 0.53 2.12 1.326 2.65l28.742 16.457c15.927 7.95 25.56-1.326 25.56-10.6V92.603c0-1.59 1.326-2.918 2.918-2.918h12.72c1.59 0 2.918 1.326 2.918 2.918v121.132c0 21.203-11.326 33.127-31.125 33.127-6.095 0-10.865 0-24.256-6.625L12.463 224.15c-6.89-3.975-11.061-11.326-11.061-19.279V84.388c0-7.95 4.24-15.397 11.061-19.279L117.674 4.24c6.625-3.71 15.397-3.71 22.022 0L244.772 65.109c6.89 3.975 11.061 11.326 11.061 19.279v121.132c0 7.95-4.24 15.397-11.061 19.279L139.596 285.546c-3.18 1.858-6.89 2.918-11.596 2.918z"/>
                                    <path fill="#539E43" d="M161.253 197.532c-46.471 0-56.104-21.203-56.104-39.221 0-1.59 1.326-2.918 2.918-2.918h13.249c1.459 0 2.653 1.06 2.653 2.385 1.856 12.454 7.155 18.814 37.284 18.814 22.818 0 32.715-5.164 32.715-17.224 0-6.89-2.653-12.189-38.345-15.662-29.864-2.918-48.416-9.543-48.416-33.392 0-22.023 18.549-35.098 49.741-35.098 35.098 0 52.393 12.189 54.514 38.345 0 0.795-0.265 1.59-0.795 2.12-0.53 0.53-1.326 0.795-2.12 0.795H194.35c-1.326 0-2.518-0.795-2.653-2.12-2.918-13.249-10.336-17.489-31.125-17.489-22.818 0-25.56 8.215-25.56 14.309 0 7.685 3.18 10.07 37.284 14.574 33.657 4.505 49.476 10.865 49.476 34.186 0.265 23.613-19.544 37.549-53.731 37.549l0.265-0.265z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Node.js</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">JavaScript Runtime</p>
                        </div>

                        <!-- Git -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 256" class="w-full h-full">
                                    <path fill="#DE4C36" d="M251.172 116.594L139.4 4.828c-6.433-6.437-16.873-6.437-23.314 0l-23.21 23.21 29.443 29.443c6.842-2.312 14.688-.761 20.142 4.693 5.48 5.489 7.02 13.402 4.652 20.266l28.375 28.376c6.865-2.365 14.786-.835 20.269 4.657 7.663 7.659 7.663 20.075 0 27.734-7.665 7.666-20.08 7.666-27.749 0-5.764-5.77-7.188-14.235-4.27-21.336l-26.462-26.462-.003 69.637a19.82 19.82 0 0 1 5.188 3.71c7.663 7.66 7.663 20.076 0 27.747-7.665 7.651-20.08 7.651-27.749 0-7.663-7.671-7.663-20.086 0-27.746a19.654 19.654 0 0 1 6.421-4.281V94.196a19.378 19.378 0 0 1-6.421-4.281c-5.806-5.798-7.202-14.317-4.227-21.446L81.47 39.442l-76.64 76.635c-6.44 6.443-6.44 16.884 0 23.322l111.774 111.768c6.435 6.438 16.873 6.438 23.316 0l111.251-111.249c6.438-6.44 6.438-16.887 0-23.324"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Git</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Version Control</p>
                        </div>

                        <!-- Duplicate items for infinite scroll -->
                        <div class="flex-shrink-0 card p-6 text-center group min-w-[200px]">
                            <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                                <svg viewBox="0 0 256 264" class="w-full h-full">
                                    <path fill="#FF2D20" d="M255.856 59.62c.095.351.144.713.144 1.077v56.568c0 1.478-.79 2.843-2.073 3.578L206.45 148.18v54.18c0 1.478-.79 2.843-2.074 3.578l-98.304 56.807c-.676.39-1.435.585-2.193.585-.758 0-1.517-.195-2.194-.585L2.073 205.938A4.022 4.022 0 0 1 0 202.36V32.656c0-.372.052-.733.144-1.083.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.859-.639L50.144 4.241a4.014 4.014 0 0 1 4.093-.001L102.32 29.07c.314.169.603.383.858.639.255.256.475.544.652.859.178.314.312.654.402 1.005.092.35.144.711.144 1.083v109.35l41.186-23.79V59.62c0-.372.052-.733.144-1.077.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.858-.639l48.085-24.829a4.014 4.014 0 0 1 4.093-.001l48.085 24.829c.315.169.604.383.859.639.255.256.474.544.652.859.177.314.311.654.402 1.005Z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Laravel</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">PHP Framework</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section-padding bg-gray-50 dark:bg-dark-800">
        <div class="container-custom">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Featured <span class="text-gradient">Projects</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                    Showcasing my latest work in Laravel development and full-stack web applications.
                </p>
            </div>
            
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Project 1: QR Code Attendance System -->
                <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1586281380349-632531db7ed4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="QR Code Attendance System" 
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <div class="flex space-x-2">
                                <span class="project-tech-tag">Laravel</span>
                                <span class="project-tech-tag">MySQL</span>
                                <span class="project-tech-tag">PHP</span>
                                <span class="project-tech-tag">Tailwind</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">QR Code Attendance System</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            A school event attendance tracker with student logins, unique QR codes, and time-in system for efficient event management.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"></path>
                                    <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"></path>
                                </svg>
                                Live Demo
                            </a>
                            <a href="#" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"></path>
                                </svg>
                                GitHub
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 2: The Touchstone CMS -->
                <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="The Touchstone CMS" 
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <div class="flex space-x-2">
                                <span class="project-tech-tag">Laravel 12</span>
                                <span class="project-tech-tag">MySQL</span>
                                <span class="project-tech-tag">Tailwind</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">The Touchstone CMS</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            A campus publication content management system featuring student journalism, creative writing, and campus updates with role-based access control.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"></path>
                                    <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"></path>
                                </svg>
                                Live Demo
                            </a>
                            <a href="https://github.com/Reshzy/TheTouchstone" target="_blank" rel="noopener noreferrer" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"></path>
                                </svg>
                                GitHub
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 3: Paste Prime -->
                <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="Paste Prime Python App" 
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-4 left-4 right-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <div class="flex space-x-2">
                                <span class="project-tech-tag">Python</span>
                                <span class="project-tech-tag">PyInstaller</span>
                                <span class="project-tech-tag">Tkinter</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">Paste Prime</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            Fixed Warframe's chat copy-paste bug with a lightweight clipboard cleaner that removes problematic Unicode characters.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"></path>
                                </svg>
                                Download
                            </a>
                            <a href="https://github.com/Reshzy/PastePrime" target="_blank" rel="noopener noreferrer" class="project-link magnetic-button">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"></path>
                                </svg>
                                GitHub
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding">
        <div class="container-custom">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Let's <span class="text-gradient">Connect</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                    Ready to start your next project? Let's discuss how I can help bring your ideas to life.
                </p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <!-- Contact Form -->
                <div class="card p-8" data-aos="fade-right">
                    <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Send Message</h3>
                    <form class="space-y-6" x-data="contactForm()" @submit.prevent="submitForm()" action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   x-model="form.name"
                                   required 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-dark-700 text-gray-900 dark:text-white transition-colors duration-300">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   x-model="form.email"
                                   required 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-dark-700 text-gray-900 dark:text-white transition-colors duration-300">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message</label>
                            <textarea id="message" 
                                      name="message" 
                                      rows="5" 
                                      x-model="form.message"
                                      required 
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-dark-700 text-gray-900 dark:text-white transition-colors duration-300"></textarea>
                        </div>
                        <button type="submit" 
                                class="btn-primary w-full" 
                                :disabled="loading"
                                :class="{ 'opacity-50 cursor-not-allowed': loading }">
                            <span x-show="!loading">Send Message</span>
                            <span x-show="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Sending...
                            </span>
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="space-y-8" data-aos="fade-left">
                    <div class="card p-8">
                        <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Get in Touch</h3>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-primary-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Email</h4>
                                    <p class="text-gray-600 dark:text-gray-300">your.email@example.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-primary-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">GitHub</h4>
                                    <p class="text-gray-600 dark:text-gray-300">github.com/yourusername</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-primary-500 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">LinkedIn</h4>
                                    <p class="text-gray-600 dark:text-gray-300">linkedin.com/in/yourusername</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card p-8">
                        <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Let's Work Together</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            I'm always interested in new opportunities and exciting projects. Whether you need a full-stack developer or want to collaborate on something amazing, let's connect!
                        </p>
                        <div class="flex space-x-4">
                            <a href="mailto:your.email@example.com" class="btn-primary">
                                Start a Project
                            </a>
                            <a href="#" class="btn-secondary">
                                Download CV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom Styles for Components -->
    <style>
        .skill-tag {
            @apply bg-primary-100 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300 px-3 py-1 rounded-full text-sm font-medium;
        }
        
        .project-tech-tag {
            @apply bg-white/90 text-gray-800 px-2 py-1 rounded text-xs font-medium;
        }
        
        .project-link {
            @apply inline-flex items-center space-x-2 text-primary-500 hover:text-primary-600 font-medium transition-colors duration-300;
        }
        
        .project-link:hover {
            transform: translateY(-2px);
        }
    </style>

    <!-- Alpine.js Contact Form -->
    <script>
        function contactForm() {
            return {
                form: {
                    name: '',
                    email: '',
                    message: ''
                },
                loading: false,
                
                async submitForm() {
                    this.loading = true;
                    
                    try {
                        const formData = new FormData();
                        formData.append('name', this.form.name);
                        formData.append('email', this.form.email);
                        formData.append('message', this.form.message);
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                        
                        const response = await fetch('{{ route("contact.store") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // Show success message
                            alert(data.message);
                            
                            // Reset form
                            this.form = {
                                name: '',
                                email: '',
                                message: ''
                            };
                        } else {
                            // Show error message
                            let errorMessage = data.message || 'Please check your input and try again.';
                            if (data.errors) {
                                errorMessage = Object.values(data.errors).flat().join('\n');
                            }
                            alert(errorMessage);
                        }
                    } catch (error) {
                        console.error('Contact form error:', error);
                        alert('There was an error sending your message. Please try again.');
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
@endsection
