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
                            <path d="M255.856 59.62c.095.351.144.713.144 1.077v56.568c0 1.478-.79 2.843-2.073 3.578L206.45 148.18v54.18c0 1.478-.79 2.843-2.074 3.578l-98.304 56.807c-.676.39-1.435.585-2.193.585-.758 0-1.517-.195-2.194-.585L2.073 205.938A4.022 4.022 0 0 1 0 202.36V32.656c0-.372.052-.733.144-1.083.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.859-.639L50.144 4.241a4.014 4.014 0 0 1 4.093-.001L102.32 29.07c.314.169.603.383.858.639.255.256.475.544.652.859.178.314.312.654.402 1.005.092.35.144.711.144 1.083v109.35l41.186-23.79V59.62c0-.372.052-.733.144-1.077.09-.351.224-.691.402-1.005.177-.315.397-.603.652-.859.255-.256.544-.47.858-.639l48.085-24.829a4.014 4.014 0 0 1 4.093-.001l48.085 24.829c.315.169.604.383.859.639.255.256.474.544.652.859.177.314.311.654.402 1.005Z" />
                        </svg>
                    </div>

                    <div class="absolute -top-4 -right-12 w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center floating-element" style="animation-delay: 2s;">
                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 256 252">
                            <path d="M235.648 194.212c-13.918-.347-24.705 1.045-33.752 4.872-2.61 1.043-6.786 1.044-7.134 4.35 1.392 1.392 1.566 3.654 2.784 5.567 2.09 3.479 5.741 8.177 9.047 10.614 3.653 2.783 7.308 5.566 11.134 8.002 6.786 4.176 14.442 6.786 21.054 11.134 3.829 2.434 7.654 5.568 11.482 8.177 1.914 1.39 3.131 3.654 5.568 4.523v-.521c-1.219-1.567-1.567-3.828-2.784-5.568-1.738-1.74-3.48-3.306-5.22-5.045-5.045-6.786-11.308-12.527-18.617-17.05-5.91-3.306-17.571-7.654-19.834-13.395-.174-.175-.348-.522-.348-.697 3.827-.348 8.35-1.740 12.005-2.784 5.915-1.567 11.308-1.218 17.398-2.784 2.783-.696 5.567-1.566 8.35-2.436v-1.565c-3.131-3.132-5.392-7.307-8.698-10.265-9.047-8.35-18.966-16.877-29.585-24.01-5.915-3.827-13.396-6.261-19.834-9.569-2.434-1.218-6.785-1.913-8.871-3.828-4.698-4.351-7.307-9.918-10.787-15.136-7.482-11.308-14.791-23.665-21.402-35.843-4.698-8.525-7.829-17.05-13.571-24.532-26.99-35.148-56.049-56.4-100.903-77.282-9.396-4.35-20.188-6.09-31.148-8.698-6.613-.348-13.048-.348-19.661-1.044C17.925 1.218 8.007-2.088.525 4.698c-5.22 4.872-7.83 12.354-10.614 18.617C-16.226 39.101-18.312 52.671-16.4 71.113c1.393 8.698 4.176 18.095 7.482 26.27 2.783 6.784 5.567 13.570 9.221 19.835 1.914 3.306 4.001 6.786 6.264 9.744 1.217 1.567 3.306 2.088 4.176 4.35-2.435 3.306-2.61 8.35-4.001 12.528-6.263 19.66-3.826 44.017 5.046 58.458 2.783 4.698 9.395 14.617 18.268 10.787 7.654-3.133 5.915-13.049 8.178-21.751 1.043-4.001.174-7.829 1.565-11.308v.522c3.132 6.09 6.263 12.005 9.221 18.095 6.785 9.743 18.617 19.834 28.708 26.794 5.394 3.654 9.743 9.917 16.18 12.875v-.697h-.348c-1.218-1.914-3.132-2.784-4.698-4.35-3.654-3.133-7.656-7.31-10.787-11.135-8.873-10.787-16.702-22.794-23.314-35.495-3.132-5.915-5.915-12.353-8.35-18.617-.695-1.565-0.695-4.176-2.262-5.046-2.088 3.132-5.22 5.915-6.785 9.569-2.61 6.613-2.958 14.791-3.827 23.314-0.522.174-0.348 0-0.697.348-5.741-1.391-7.656-7.481-9.744-12.701-5.22-13.744-6.09-35.843-1.565-51.327 1.218-4.001 6.613-16.529 4.35-20.357-1.044-3.306-4.525-5.22-6.438-7.829-2.262-3.306-4.35-7.482-5.915-11.308-4.001-9.569-5.915-20.531-10.265-29.927C5.747 23.321-0.439 14.275.177 2.967c.348-4.001 2.61-5.915 5.915-7.133C12.267-5.557 18.532-4.34 24.968-2.775c4.524 1.043 9.569 2.435 13.396 4.35 3.827 1.913 7.482 4.35 10.613 7.133 1.565 1.565 0.522 0 1.566 1.565 3.653-.522 7.829-.348 11.656 0 6.786 1.043 14.094 3.306 20.531 5.567 14.269 5.394 27.143 13.049 37.408 22.618 3.306 3.132 6.438 6.438 9.221 9.744 1.913 2.262 4.176 5.916 5.22 8.699 2.435 6.263 3.654 13.049 5.915 19.486 2.435 7.134 5.22 14.442 8.178 21.054 2.784 6.437 5.915 12.528 9.569 18.095 1.914 2.958 9.569 4.524 13.049 6.09 2.435 1.218 6.438 2.435 8.699 4.176 4.35 3.306 8.699 7.482 12.528 11.308 1.913 1.913 7.656 6.09 8.004 8.699Z" />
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


    </div>
    <!-- Technology Carousel -->
    <div data-aos="fade-up">
        <h3 class="text-2xl font-bold text-center mb-8 text-gray-900 dark:text-white">Technology Stack</h3>

        <!-- Infinite Carousel -->
        <div class="tech-carousel-wrapper relative w-full max-w-full mx-auto overflow-hidden">
            <!-- HTML -->
            <div class="tech-carousel-item tech-item-1">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title>HTML5</title>
                            <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z" fill="#E34F26" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">HTML</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Markup Language</p>
                </div>
            </div>

            <!-- CSS -->
            <div class="tech-carousel-item tech-item-2">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title>CSS3</title>
                            <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm17.09 4.413L5.41 4.41l.213 2.622 10.125.002-.255 2.716h-6.64l.24 2.573h6.182l-.366 3.523-2.91.804-2.956-.81-.188-2.11h-2.61l.29 3.855L12 19.288l5.373-1.53L18.59 4.414z" fill="#1572B6" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">CSS</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Styling Language</p>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="tech-carousel-item tech-item-3">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title>JavaScript</title>
                            <path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z" fill="#F7DF1E" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">JavaScript</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Programming Language</p>
                </div>
            </div>

            <!-- Tailwind CSS -->
            <div class="tech-carousel-item tech-item-4">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg viewBox="0 0 256 154" class="w-full h-full">
                            <defs>
                                <linearGradient x1="-2.778%" y1="32%" x2="100%" y2="67.556%" id="gradient">
                                    <stop stop-color="#2298BD" offset="0%" />
                                    <stop stop-color="#0ED7B5" offset="100%" />
                                </linearGradient>
                            </defs>
                            <path d="M128 0C93.867 0 72.533 17.067 64 51.2 76.8 34.133 91.733 27.733 108.8 32c9.737 2.434 16.697 9.499 24.401 17.318C145.751 62.057 160.275 76.8 192 76.8c34.133 0 55.467-17.067 64-51.2-12.8 17.067-27.733 23.467-44.8 19.2-9.737-2.434-16.697-9.499-24.401-17.318C174.249 14.743 159.725 0 128 0ZM64 76.8C29.867 76.8 8.533 93.867 0 128c12.8-17.067 27.733-23.467 44.8-19.2 9.737 2.434 16.697 9.499 24.401 17.318C81.751 138.857 96.275 153.6 128 153.6c34.133 0 55.467-17.067 64-51.2-12.8 17.067-27.733 23.467-44.8 19.2-9.737-2.434-16.697-9.499-24.401-17.318C110.249 91.543 95.725 76.8 64 76.8Z" fill="url(#gradient)" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Tailwind CSS</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">CSS Framework</p>
                </div>
            </div>

            <!-- Bootstrap -->
            <div class="tech-carousel-item tech-item-5">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title>Bootstrap</title>
                            <path d="M11.77 11.24H9.956V8.202h2.152c1.17 0 1.834.522 1.834 1.466 0 1.008-.773 1.572-2.174 1.572zm.324 1.206H9.957v3.348h2.231c1.459 0 2.232-.585 2.232-1.685s-.795-1.663-2.326-1.663zM24 11.39v1.218c-1.128.108-1.817.944-2.226 2.268-.407 1.319-.463 2.937-.42 4.186.045 1.3-.968 2.5-2.337 2.5H4.985c-1.37 0-2.383-1.2-2.337-2.5.043-1.249-.013-2.867-.42-4.186-.41-1.324-1.1-2.16-2.228-2.268V11.39c1.128-.108 1.819-.944 2.227-2.268.408-1.319.464-2.937.42-4.186-.045-1.3.968-2.5 2.338-2.5h14.032c1.37 0 2.382 1.2 2.337 2.5-.043 1.249.013 2.867.42 4.186.409 1.324 1.098 2.16 2.226 2.268zm-7.927 2.817c0-1.354-.953-2.333-2.368-2.488v-.057c1.04-.169 1.856-1.135 1.856-2.213 0-1.537-1.213-2.538-3.062-2.538h-4.16v10.172h4.181c2.218 0 3.553-1.086 3.553-2.876z" fill="#7952B3" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Bootstrap</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">CSS Framework</p>
                </div>
            </div>

            <!-- Alpine.js -->
            <div class="tech-carousel-item tech-item-6">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title>Alpine.js</title>
                            <path d="m24 12-5.72 5.746-5.724-5.741 5.724-5.75L24 12zM5.72 6.254 0 12l5.72 5.746h11.44L5.72 6.254z" fill="#8BC0D0" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Alpine.js</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">JavaScript Framework</p>
                </div>
            </div>

            <!-- Vite -->
            <div class="tech-carousel-item tech-item-7">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <a title="VoidZero Inc. and Vite contributors, MIT &lt;http://opensource.org/licenses/mit-license.php&gt;, via Wikimedia Commons" href="https://commons.wikimedia.org/wiki/File:Vitejs-logo.svg"><img width="256" alt="The Vite JS is a build tool and dev server and be ready to start working with the latest tools and languages" src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/Vitejs-logo.svg/256px-Vitejs-logo.svg.png?20220412224743"></a>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Vite</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Build Tool</p>
                </div>
            </div>

            <!-- Git -->
            <div class="tech-carousel-item tech-item-8">
                <div class="card p-6 text-center group w-full h-full">
                    <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                        <svg viewBox="0 0 256 256" class="w-full h-full">
                            <path fill="#DE4C36" d="M251.172 116.594L139.4 4.828c-6.433-6.437-16.873-6.437-23.314 0l-23.21 23.21 29.443 29.443c6.842-2.312 14.688-.761 20.142 4.693 5.48 5.489 7.02 13.402 4.652 20.266l28.375 28.376c6.865-2.365 14.786-.835 20.269 4.657 7.663 7.659 7.663 20.075 0 27.734-7.665 7.666-20.08 7.666-27.749 0-5.764-5.77-7.188-14.235-4.27-21.336l-26.462-26.462-.003 69.637a19.82 19.82 0 0 1 5.188 3.71c7.663 7.66 7.663 20.076 0 27.747-7.665 7.651-20.08 7.651-27.749 0-7.663-7.671-7.663-20.086 0-27.746a19.654 19.654 0 0 1 6.421-4.281V94.196a19.378 19.378 0 0 1-6.421-4.281c-5.806-5.798-7.202-14.317-4.227-21.446L81.47 39.442l-76.64 76.635c-6.44 6.443-6.44 16.884 0 23.322l111.774 111.768c6.435 6.438 16.873 6.438 23.316 0l111.251-111.249c6.438-6.44 6.438-16.887 0-23.324" />
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Git</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Version Control</p>
                </div>
            </div>
        </div>

        <!-- Programming Languages Carousel -->
        <div class="mt-4" data-aos="fade-up" data-aos-delay="200">
            <!-- <h3 class="text-2xl font-bold text-center mb-8 text-gray-900 dark:text-white">Programming Languages</h3> -->

            <!-- Infinite Carousel -->
            <div class="lang-carousel-wrapper relative w-full max-w-full mx-auto overflow-hidden">

                <!-- Laravel -->
                <div class="lang-carousel-item lang-item-1">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>Laravel</title>
                                <path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033l.038.027c.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.01.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003H5.04c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.022-.028-.036h-.002c-.008-.014-.013-.031-.02-.047-.006-.016-.014-.027-.018-.043a.49.49 0 01-.008-.057c-.002-.014-.006-.027-.006-.041V5.789l-2.18-1.257zM5.23.81L1.47 2.974l3.76 2.164 3.758-2.164zm1.956 13.505l2.182-1.256V3.624l-1.58.91-2.182 1.255v9.435zm11.581-10.95l-3.76 2.163 3.76 2.163 3.759-2.164zm-.376 4.978L16.21 7.087 14.63 6.18v4.283l2.182 1.256 1.58.908zm-8.65 9.654l5.514-3.148 2.756-1.572-3.757-2.163-4.323 2.489-3.941 2.27z" fill="#FF2D20" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Laravel</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">PHP Framework</p>
                    </div>
                </div>

                <!-- PHP -->
                <div class="lang-carousel-item lang-item-2">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>PHP</title>
                                <path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 0 1-.305.847c-.143.255-.33.49-.561.703zm4.024.715l.543-2.799c.063-.318.039-.536-.068-.651-.107-.116-.336-.174-.687-.174H11.46l-.704 3.625H9.388l1.23-6.327h1.367l-.327 1.682h1.218c.767 0 1.295.134 1.586.401s.378.7.263 1.299l-.572 2.944h-1.389zm7.597-2.265a2.782 2.782 0 0 1-.305.847c-.143.255-.33.49-.561.703a2.44 2.44 0 0 1-.917.551c-.336.108-.765.164-1.286.164h-1.18l-.327 1.682h-1.378l1.23-6.326h2.649c.797 0 1.378.209 1.744.628.366.417.477 1.001.331 1.751zM17.766 10.207h-.943l-.516 2.648h.838c.557 0 .971-.105 1.242-.314.272-.21.455-.559.551-1.049.092-.47.049-.802-.125-.995s-.524-.29-1.047-.29z" fill="#777BB4" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">PHP</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Server-side Language</p>
                    </div>
                </div>

                <!-- Node.js -->
                <div class="lang-carousel-item lang-item-3">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <svg viewBox="0 0 256 289" class="w-full h-full">
                                <path fill="#539E43" d="M128 288.464c-3.975 0-7.685-1.06-11.061-2.918l-35.098-20.767c-5.29-2.918-2.65-3.975-1.061-4.505 7.685-2.653 9.277-3.18 17.489-7.685 0.795-0.53 1.856-0.265 2.653 0.265l26.886 15.927c0.795 0.53 2.12 0.53 2.918 0l105.205-60.773c0.795-0.53 1.326-1.326 1.326-2.385V84.388c0-1.06-0.53-2.12-1.326-2.65L129.326 21.23c-0.795-0.53-2.12-0.53-2.918 0L21.467 81.735c-0.795 0.53-1.326 1.59-1.326 2.65v121.396c0 1.06 0.53 2.12 1.326 2.65l28.742 16.457c15.927 7.95 25.56-1.326 25.56-10.6V92.603c0-1.59 1.326-2.918 2.918-2.918h12.72c1.59 0 2.918 1.326 2.918 2.918v121.132c0 21.203-11.326 33.127-31.125 33.127-6.095 0-10.865 0-24.256-6.625L12.463 224.15c-6.89-3.975-11.061-11.326-11.061-19.279V84.388c0-7.95 4.24-15.397 11.061-19.279L117.674 4.24c6.625-3.71 15.397-3.71 22.022 0L244.772 65.109c6.89 3.975 11.061 11.326 11.061 19.279v121.132c0 7.95-4.24 15.397-11.061 19.279L139.596 285.546c-3.18 1.858-6.89 2.918-11.596 2.918z" />
                                <path fill="#539E43" d="M161.253 197.532c-46.471 0-56.104-21.203-56.104-39.221 0-1.59 1.326-2.918 2.918-2.918h13.249c1.459 0 2.653 1.06 2.653 2.385 1.856 12.454 7.155 18.814 37.284 18.814 22.818 0 32.715-5.164 32.715-17.224 0-6.89-2.653-12.189-38.345-15.662-29.864-2.918-48.416-9.543-48.416-33.392 0-22.023 18.549-35.098 49.741-35.098 35.098 0 52.393 12.189 54.514 38.345 0 0.795-0.265 1.59-0.795 2.12-0.53 0.53-1.326 0.795-2.12 0.795H194.35c-1.326 0-2.518-0.795-2.653-2.12-2.918-13.249-10.336-17.489-31.125-17.489-22.818 0-25.56 8.215-25.56 14.309 0 7.685 3.18 10.07 37.284 14.574 33.657 4.505 49.476 10.865 49.476 34.186 0.265 23.613-19.544 37.549-53.731 37.549l0.265-0.265z" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Node.js</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">JavaScript Runtime</p>
                    </div>
                </div>

                <!-- C# -->
                <div class="lang-carousel-item lang-item-4">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <a title="Andres15alvarez, CC BY-SA 4.0 &lt;https://creativecommons.org/licenses/by-sa/4.0&gt;, via Wikimedia Commons" href="https://commons.wikimedia.org/wiki/File:C-Sharp_Logo.svg"><img width="256" alt="The logo for the C# programming language." src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/C-Sharp_Logo.svg/256px-C-Sharp_Logo.svg.png?20240807050839"></a>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">C Sharp</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Programming Language</p>
                    </div>
                </div>

                <!-- Java -->
                <div class="lang-carousel-item lang-item-5">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <svg role="image" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.0497 8.44062C22.6378 3.32607 19.2566 0 19.2566 0C19.7598 5.28738 13.813 6.53583 12.2189 10.1692C11.1312 12.6485 12.9638 14.8193 16.0475 17.5554C15.7749 16.9494 15.3544 16.3606 14.9288 15.7645C13.4769 13.7313 11.9645 11.6132 16.0497 8.44062Z" fill="#E76F00" />
                                <path d="M17.1015 18.677C17.1015 18.677 19.0835 17.0779 17.5139 15.3008C12.1931 9.27186 23.3333 6.53583 23.3333 6.53583C16.5317 9.8125 17.5471 11.7574 19.2567 14.1202C21.0871 16.6538 17.1015 18.677 17.1015 18.677Z" fill="#E76F00" />
                                <path d="M22.937 23.4456C29.0423 20.3258 26.2195 17.3278 24.2492 17.7317C23.7662 17.8305 23.5509 17.9162 23.5509 17.9162C23.5509 17.9162 23.7302 17.64 24.0726 17.5204C27.9705 16.1729 30.9682 21.4949 22.8143 23.6028C22.8143 23.6029 22.9088 23.5198 22.937 23.4456Z" fill="#5382A1" />
                                <path d="M10.233 19.4969C6.41312 18.9953 12.3275 17.6139 12.3275 17.6139C12.3275 17.6139 10.0307 17.4616 7.20592 18.8043C3.86577 20.3932 15.4681 21.1158 21.474 19.5625C22.0984 19.1432 22.9614 18.7798 22.9614 18.7798C22.9614 18.7798 20.5037 19.2114 18.0561 19.4145C15.0612 19.6612 11.8459 19.7093 10.233 19.4969Z" fill="#5382A1" />
                                <path d="M11.6864 22.4758C9.55624 22.2592 10.951 21.2439 10.951 21.2439C5.43898 23.0429 14.0178 25.083 21.7199 22.8682C20.9012 22.5844 20.3806 22.0653 20.3806 22.0653C16.6163 22.7781 14.441 22.7553 11.6864 22.4758Z" fill="#5382A1" />
                                <path d="M12.6145 25.6991C10.486 25.4585 11.7295 24.7474 11.7295 24.7474C6.72594 26.1222 14.7729 28.9625 21.1433 26.2777C20.0999 25.8787 19.3528 25.4181 19.3528 25.4181C16.5111 25.9469 15.1931 25.9884 12.6145 25.6991Z" fill="#5382A1" />
                                <path d="M25.9387 27.3388C25.9387 27.3388 26.8589 28.0844 24.9252 28.6612C21.2481 29.7566 9.62093 30.0874 6.39094 28.7049C5.22984 28.2082 7.40723 27.5189 8.09215 27.3742C8.80646 27.2219 9.21466 27.2503 9.21466 27.2503C7.9234 26.3558 0.868489 29.0067 5.63111 29.7659C18.6195 31.8372 29.3077 28.8331 25.9387 27.3388Z" fill="#5382A1" />
                                <path d="M28 28.9679C27.7869 31.6947 18.7877 32.2683 12.9274 31.8994C9.10432 31.6583 8.33812 31.0558 8.32691 31.047C11.9859 31.6402 18.1549 31.7482 23.1568 30.8225C27.5903 30.0016 28 28.9679 28 28.9679Z" fill="#5382A1" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Java</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Programming Language</p>
                    </div>
                </div>

                <!-- Python -->
                <div class="lang-carousel-item lang-item-6">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo">
                            <a title="www.python.org, GPL &lt;http://www.gnu.org/licenses/gpl.html&gt;, via Wikimedia Commons" href="https://commons.wikimedia.org/wiki/File:Python-logo-notext.svg"><img width="64" alt="Logo of Python" src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c3/Python-logo-notext.svg/64px-Python-logo-notext.svg.png?20250701090410"></a>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">Python</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Programming Language</p>
                    </div>
                </div>

                <!-- MySQL -->
                <div class="lang-carousel-item lang-item-7">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo flex items-center justify-center">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 391.45 201.3">
                                <defs>
                                    <style>
                                        .cls-1,
                                        .cls-3 {
                                            fill: #00678f;
                                        }

                                        .cls-2,
                                        .cls-4 {
                                            fill: #e48d1a;
                                        }

                                        .cls-3,
                                        .cls-4 {
                                            fill-rule: evenodd;
                                        }

                                        .cls-5 {
                                            font-size: 29.38px;
                                            fill: #999b9e;
                                            font-family: HelveticaNeue-MediumExt, HelveticaNeue MediumExt;
                                            font-weight: 500;
                                        }
                                    </style>
                                </defs>
                                <path class="cls-1" d="M1.65,183.35H14.49V132.64l19.88,44.21c2.35,5.35,5.56,7.25,11.86,7.25s9.38-1.9,11.73-7.25l19.88-44.21v50.71H90.68V132.73c0-4.94-2-7.33-6.05-8.57-9.75-3-16.3-.41-19.26,6.18L45.86,174,27,130.34c-2.84-6.59-9.51-9.22-19.27-6.18-4.07,1.24-6.05,3.63-6.05,8.57v50.62Z" />
                                <path class="cls-1" d="M101.36,142.08H114.2V170c-.12,1.51.49,5.08,7.52,5.19,3.59,0,27.7,0,27.93,0V141.94h12.86c.06,0,0,45.37,0,45.56.07,11.19-13.88,13.62-20.31,13.8H101.64v-8.63h40.62c8.27-.87,7.29-5,7.29-6.36v-3.37h-27.3c-12.7-.12-20.78-5.66-20.88-12,0-.59.27-28.54,0-28.82Z" />
                                <path class="cls-2" d="M172.41,183.35h36.92a28.37,28.37,0,0,0,11.85-2.47c5.56-2.55,8.28-6,8.28-10.53V161c0-3.7-3.09-7.16-9.14-9.46a31.46,31.46,0,0,0-11-1.9H193.77c-5.18,0-7.65-1.56-8.27-5a3.76,3.76,0,0,1-.12-1.15v-5.85a3.51,3.51,0,0,1,.12-1.07c.62-2.63,2-3.37,6.54-3.78.37,0,.87-.09,1.24-.09H230v-8.56h-36c-5.19,0-7.91.33-10.38,1.07-7.65,2.39-11,6.18-11,12.76v7.49c0,5.77,6.55,10.71,17.54,11.86,1.23.08,2.47.16,3.7.16h13.34a7.11,7.11,0,0,1,1.36.08c4.07.33,5.8,1.07,7,2.56a3,3,0,0,1,1,2.3v7.49a4.27,4.27,0,0,1-1.85,3.05,9,9,0,0,1-5.43,1.81c-.5,0-.87.08-1.36.08H172.41v8.56Z" />
                                <path class="cls-2" d="M309.57,168.45c0,8.81,6.54,13.75,19.76,14.74,1.23.08,2.47.16,3.7.16h33.46v-8.56H332.78c-7.53,0-10.37-1.89-10.37-6.42V124.08H309.57v44.37Z" />
                                <path class="cls-2" d="M237.65,168.9V138.38c0-7.75,5.45-12.46,16.21-13.94a23.83,23.83,0,0,1,3.47-.25H281.7a25.38,25.38,0,0,1,3.59.25c10.77,1.48,16.21,6.19,16.21,13.94V168.9c0,6.29-2.31,9.66-7.64,11.85l12.65,11.42H291.6l-10.23-9.23-10.31.65H257.33a28.17,28.17,0,0,1-7.55-1.08c-8.17-2.22-12.13-6.51-12.13-13.61Zm13.86-.74a5.84,5.84,0,0,0,.25,1.32c.74,3.55,4.09,5.53,9.16,5.53h11.67l-10.72-9.68h14.91l9.35,8.44a6.1,6.1,0,0,0,3.25-4.12,4.39,4.39,0,0,0,.12-1.24V139.12a4,4,0,0,0-.12-1.15c-.74-3.3-4.09-5.2-9-5.2H260.92c-5.69,0-9.41,2.48-9.41,6.35v29Z" />
                                <path class="cls-1" d="M377.79,109.88c-7.89-.22-13.92.52-19.08,2.69-1.46.62-3.8.64-4,2.47.81.85.93,2.11,1.57,3.15a24.69,24.69,0,0,0,5.17,6.06c2,1.53,4.11,3.16,6.28,4.49,3.87,2.35,8.18,3.7,11.9,6.06,2.19,1.39,4.37,3.14,6.51,4.71,1,.78,1.77,2,3.14,2.47v-.23c-.72-.92-.91-2.18-1.57-3.14l-2.92-2.92a47.86,47.86,0,0,0-10.32-9.87c-3.07-2.21-9.95-5.18-11.23-8.76l-.22-.22a50,50,0,0,0,6.73-1.57c3.38-.91,6.39-.67,9.88-1.57l4.71-1.35v-.9c-1.76-1.81-3-4.2-4.94-5.83A144,144,0,0,0,363.2,93.49c-3.13-2-7-3.26-10.32-4.93-1.12-.57-3.08-.86-3.82-1.8-1.74-2.22-2.69-5-4-7.63-2.82-5.43-5.58-11.35-8.08-17.06-1.7-3.89-2.81-7.73-4.94-11.22C321.81,34.09,310.84,24,293.84,14c-3.61-2.11-8-2.95-12.57-4l-7.4-.45c-1.51-.63-3.08-2.47-4.49-3.36-5.63-3.56-20.07-11.3-24.24-1.13-2.64,6.42,3.93,12.69,6.28,15.94,1.65,2.28,3.76,4.84,4.94,7.41.77,1.69.91,3.38,1.57,5.16,1.63,4.4,3.05,9.18,5.16,13.25a48.8,48.8,0,0,0,3.59,6.06c.83,1.12,2.25,1.62,2.47,3.36-1.38,1.94-1.46,5-2.24,7.41-3.51,11.06-2.19,24.81,2.92,33,1.56,2.51,5.25,7.9,10.32,5.83,4.44-1.8,3.45-7.4,4.72-12.34.28-1.12.11-1.95.67-2.7v.23l4,8.08c3,4.81,8.3,9.85,12.79,13.24,2.34,1.76,4.17,4.81,7.19,5.84v-.23h-.23c-.58-.91-1.5-1.28-2.24-2a50.86,50.86,0,0,1-5.16-5.83,135.48,135.48,0,0,1-11-18c-1.58-3-2.94-6.35-4.27-9.43-.51-1.18-.5-3-1.57-3.59-1.45,2.25-3.59,4.08-4.71,6.74-1.8,4.25-2,9.43-2.7,14.81-.39.14-.21,0-.45.22-3.12-.75-4.22-4-5.38-6.73-2.94-7-3.49-18.22-.9-26.26.67-2.08,3.69-8.63,2.47-10.55-.59-1.92-2.51-3-3.59-4.49a34.81,34.81,0,0,1-3.59-6.29c-2.41-5.44-3.53-11.55-6.06-17.06a50.75,50.75,0,0,0-4.94-7.63c-1.86-2.59-4-4.5-5.39-7.63-.51-1.11-1.21-2.9-.45-4a1.79,1.79,0,0,1,1.35-1.35c1.3-1,4.93.34,6.28.9a54.67,54.67,0,0,1,9.65,4.94c1.47,1,2.95,2.85,4.72,3.37h2c3.16.72,6.7.22,9.65,1.12a58.21,58.21,0,0,1,14.14,6.73A87.5,87.5,0,0,1,328,56.23c1.17,2.24,1.67,4.37,2.7,6.74,2.06,4.77,4.67,9.69,6.73,14.36s4.06,9.37,7,13.25c1.52,2,7.42,3.13,10.1,4.26,1.88.79,4.95,1.62,6.73,2.69,3.4,2,6.69,4.49,9.88,6.74,1.59,1.12,6.49,3.58,6.73,5.61Z" />
                                <path class="cls-3" d="M277.46,24.36a16,16,0,0,0-4,.45V25h.22c.79,1.62,2.17,2.65,3.15,4q1.11,2.36,2.24,4.72l.22-.23c1.39-1,2-2.54,2-4.94-.55-.58-.63-1.32-1.12-2-.64-.93-1.88-1.46-2.69-2.24Z" />
                                <path class="cls-4" d="M372.52,174.55a9.47,9.47,0,1,0,9.47-9.46,9.34,9.34,0,0,0-9.47,9.46Zm16.81,0a7.35,7.35,0,1,1-7.34-7.5,7.32,7.32,0,0,1,7.34,7.5Zm-4.79,5.4h2.12l-3.11-4.74c1.67-.18,2.93-1,2.93-3,0-2.19-1.39-3.1-4.06-3.1H378.2V180H380v-4.67h1.69l2.83,4.67ZM380,173.77v-3.11h2.09c1.09,0,2.4.21,2.4,1.47,0,1.51-1.18,1.64-2.55,1.64Z" /><text class="cls-5" transform="translate(0 109.5)">Powered by</text>
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">MySQL</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Database</p>
                    </div>
                </div>

                <!-- Sqlite -->
                <div class="lang-carousel-item lang-item-8">
                    <div class="card p-6 text-center group w-full h-full">
                        <div class="w-16 h-16 mx-auto mb-4 tech-logo flex items-center justify-center">
                            <svg viewBox="0 0 256 256" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <rect width="256" height="256" fill="none" />
                                    <path d="M208.5,32.5c-13.5,0-24.5,11-24.5,24.5,0,6.7,2.7,12.8,7.1,17.2l-99.2,99.2c-4.4-4.4-10.5-7.1-17.2-7.1-13.5,0-24.5,11-24.5,24.5s11,24.5,24.5,24.5,24.5-11,24.5-24.5c0-6.7-2.7-12.8-7.1-17.2l99.2-99.2c4.4,4.4,10.5,7.1,17.2,7.1,13.5,0,24.5-11,24.5-24.5S222,32.5,208.5,32.5Zm-134.3,160.5c-7.2,0-13-5.8-13-13s5.8-13,13-13,13,5.8,13,13-5.8,13-13,13Zm134.3-134.3c-7.2,0-13-5.8-13-13s5.8-13,13-13,13,5.8,13,13-5.8,13-13,13Z" fill="#003B57" />
                                    <rect x="60" y="200" width="136" height="12" rx="6" fill="#003B57" />
                                </g>
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2 text-gray-900 dark:text-white">SQLite</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Database</p>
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