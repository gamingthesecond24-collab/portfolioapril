<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - IT Professional & Travel Enthusiast</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap');
        
        :root {
            --peach: #FFBFA9;
            --light-apricot: #FFDCCB;
            --cream: #FFF4EC;
            --coral: #F08770;
            --brown: #5C4A47;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--brown);
        }
        
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #FFF4EC 0%, #FFDCCB 50%, #FFBFA9 100%);
        }
        
        .hero-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23F08770' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .text-peach { color: var(--peach); }
        .text-coral { color: var(--coral); }
        .text-brown { color: var(--brown); }
        .bg-peach { background-color: var(--peach); }
        .bg-coral { background-color: var(--coral); }
        .bg-cream { background-color: var(--cream); }
        .bg-light-apricot { background-color: var(--light-apricot); }
        .border-coral { border-color: var(--coral); }
        .border-peach { border-color: var(--peach); }
        
        .gradient-peach {
            background: linear-gradient(135deg, var(--coral) 0%, var(--peach) 100%);
        }
        
        .project-showcase {
            perspective: 1500px;
        }
        
        .project-container {
            position: relative;
            transition: transform 0.3s ease;
        }
        
        .project-container:hover {
            transform: scale(1.01);
        }
        
        .project-glass {
            background: rgba(255, 244, 236, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 191, 169, 0.3);
        }
        
        .floating-action {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .fullscreen-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(92, 74, 71, 0.95);
            z-index: 9999;
            overflow: auto;
        }
        
        .fullscreen-overlay.active {
            display: block;
        }
        
        .carousel-container {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .carousel-slide {
            display: none;
            width: 100%;
            height: 100%;
        }
        
        .carousel-slide.active {
            display: block;
        }
        
        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 244, 236, 0.9);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            z-index: 10;
        }
        
        .carousel-nav:hover {
            background: var(--cream);
            transform: translateY(-50%) scale(1.1);
        }
        
        .carousel-prev {
            left: 20px;
        }
        
        .carousel-next {
            right: 20px;
        }
        
        .carousel-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        
        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 244, 236, 0.5);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .carousel-indicator.active {
            background: var(--cream);
            width: 32px;
            border-radius: 6px;
        }
        
        .tech-badge {
            position: relative;
            overflow: hidden;
        }
        
        .tech-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .tech-badge:hover::before {
            left: 100%;
        }

        .form-message {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: none;
        }

        .form-message.success {
            background-color: #FFDCCB;
            color: var(--brown);
            border: 2px solid var(--coral);
        }

        .form-message.error {
            background-color: #FFE5E0;
            color: #8B3A2E;
            border: 2px solid #D4695C;
        }

        .form-message.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .nav-link.active {
            color: var(--coral) !important;
        }

        .skill-bar {
            background: linear-gradient(90deg, var(--coral) 0%, var(--peach) 100%);
        }
    </style>
</head>
<body class="gradient-bg hero-pattern min-h-screen">
    
    <!-- Navigation -->
    <nav class="fixed w-full bg-cream/90 backdrop-blur-md shadow-sm z-50">
        <div class="max-w-6xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold gradient-peach bg-clip-text text-transparent">
                    April Roxas
                </h1>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="nav-link text-brown hover:text-coral transition">Home</a>
                    <a href="#about" class="nav-link text-brown hover:text-coral transition">About</a>
                    <a href="#project" class="nav-link text-brown hover:text-coral transition">Project</a>
                    <a href="#contact" class="nav-link text-brown hover:text-coral transition">Contact</a>
                </div>
                <button id="mobile-menu-btn" class="md:hidden text-brown">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden fixed inset-0 bg-cream z-40 pt-20 px-6">
        <div class="flex flex-col space-y-6">
            <a href="#home" class="text-xl text-brown hover:text-coral">Home</a>
            <a href="#about" class="text-xl text-brown hover:text-coral">About</a>
            <a href="#project" class="text-xl text-brown hover:text-coral">Project</a>
            <a href="#contact" class="text-xl text-brown hover:text-coral">Contact</a>
        </div>
    </div>

    <!-- Hero Section -->
    <section id="home" class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="flex-1 text-center md:text-left">
                    <div class="inline-block mb-4">
                        <span class="bg-light-apricot text-coral px-4 py-2 rounded-full text-sm font-medium">
                            ✨ Tech Learner, Coffee Lover & Travel Enthusiast
                        </span>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold text-brown mb-6">
                        Hello, I'm <span class="gradient-peach bg-clip-text text-transparent">April Roxas</span>
                    </h1>
                    <p class="text-xl text-brown opacity-80 mb-8">
                        Learning to code one day at a time often with a cup of coffee and a new place to explore
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <button onclick="downloadResume()" class="gradient-peach text-white px-8 py-3 rounded-full font-medium hover:shadow-lg transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download Resume
                        </button>
                        <a href="#contact" class="border-2 border-coral text-coral px-8 py-3 rounded-full font-medium hover:bg-light-apricot transition text-center">
                            Get In Touch
                        </a>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <div class="w-80 h-80 bg-peach rounded-full blur-3xl opacity-40 absolute -top-10 -left-10"></div>
                        <img src="images/profile.jpg" alt="Profile" class="relative w-80 h-80 rounded-full object-cover shadow-2xl mx-auto border-8 border-cream">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 px-6 bg-cream">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-4 text-brown">About Me</h2>
            <div class="w-20 h-1 gradient-peach mx-auto mb-12"></div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-brown opacity-90 text-lg leading-relaxed mb-6">
                       Hi! I'm an IT student who's still learning and growing I may not be the best at coding yet, but I enjoy creating simple and functional projects in my own way. Outside of tech, I love hanging out, visiting cafés, and exploring new places whenever I can.
                    </p>
                    <p class="text-brown opacity-90 text-lg leading-relaxed mb-6">
                        Traveling and spending time in relaxing spots helps me clear my mind and stay inspired. Whether it's a quiet coffee shop or a chill destination, those moments give me fresh ideas and motivation to keep improving my skills in tech.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-8">
                        <div class="bg-light-apricot p-4 rounded-lg">
                            <div class="text-3xl font-bold text-coral mb-1">9+</div>
                            <div class="text-brown text-sm">Destinations Explored</div>
                        </div>
                        <div class="bg-light-apricot p-4 rounded-lg">
                            <div class="text-3xl font-bold text-coral mb-1">1</div>
                            <div class="text-brown text-sm">Projects Completed</div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-2xl font-semibold text-brown mb-6">Skills & Technologies</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-brown font-medium">Frontend Development</span>
                                <span class="text-brown opacity-70">53%</span>
                            </div>
                            <div class="w-full bg-white rounded-full h-3">
                                <div class="skill-bar h-3 rounded-full" style="width: 53%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-brown font-medium">Backend Development</span>
                                <span class="text-brown opacity-70">24%</span>
                            </div>
                            <div class="w-full bg-white rounded-full h-3">
                                <div class="skill-bar h-3 rounded-full" style="width: 24%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-brown font-medium">UI/UX Design</span>
                                <span class="text-brown opacity-70">69%</span>
                            </div>
                            <div class="w-full bg-white rounded-full h-3">
                                <div class="skill-bar h-3 rounded-full" style="width: 69%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-brown font-medium">Database Management</span>
                                <span class="text-brown opacity-70">53%</span>
                            </div>
                            <div class="w-full bg-white rounded-full h-3">
                                <div class="skill-bar h-3 rounded-full" style="width: 53%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Project Section -->
    <section id="project" class="py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-4 text-brown">Featured Project</h2>
            <div class="w-20 h-1 gradient-peach mx-auto mb-12"></div>
            
            <div class="project-showcase">
                <div class="project-container">
                    <div class="project-glass rounded-3xl overflow-hidden shadow-2xl">
                        <!-- Project Header with Carousel -->
                        <div class="relative h-96 overflow-hidden group">
                            <div class="carousel-container">
                                <!-- Carousel Slides -->
                                <div class="carousel-slide active">
                                    <img src="images/project/1.png" alt="Project Screenshot 1" class="w-full h-96 object-cover">
                                </div>
                                <div class="carousel-slide">
                                    <img src="images/project/2.png" alt="Project Screenshot 2" class="w-full h-96 object-cover">
                                </div>
                                <div class="carousel-slide">
                                    <img src="images/project/3.png" alt="Project Screenshot 3" class="w-full h-96 object-cover">
                                </div>
                                <div class="carousel-slide">
                                    <img src="images/project/4.png" alt="Project Screenshot 4" class="w-full h-96 object-cover">
                                </div>
                                <div class="carousel-slide">
                                    <img src="images/project/5.png" alt="Project Screenshot 5" class="w-full h-96 object-cover">
                                </div>
                                
                                <!-- Navigation Arrows -->
                                <button class="carousel-nav carousel-prev" onclick="changeSlide(-1)">
                                    <svg class="w-6 h-6 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <button class="carousel-nav carousel-next" onclick="changeSlide(1)">
                                    <svg class="w-6 h-6 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Indicators -->
                                <div class="carousel-indicators">
                                    <span class="carousel-indicator active" onclick="goToSlide(0)"></span>
                                    <span class="carousel-indicator" onclick="goToSlide(1)"></span>
                                    <span class="carousel-indicator" onclick="goToSlide(2)"></span>
                                    <span class="carousel-indicator" onclick="goToSlide(3)"></span>
                                    <span class="carousel-indicator" onclick="goToSlide(4)"></span>
                                </div>
                            </div>
                            
                            <!-- Overlay Actions -->
                            <div class="absolute inset-0 bg-gradient-to-t from-brown/80 via-brown/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-8 gap-4">
                                <button onclick="openFullscreen()" class="floating-action bg-cream text-brown px-6 py-3 rounded-full font-medium hover:scale-110 transition flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                    </svg>
                                    Fullscreen
                                </button>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="absolute top-6 right-6 bg-coral text-white px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2">
                                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                                Live Project
                            </div>
                        </div>
                        
                        <!-- Project Content -->
                        <div class="p-8">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                                <div class="flex-1">
                                    <h3 class="text-3xl font-bold text-brown mb-3">My Blog Travel Story Platform</h3>
                                    <p class="text-brown opacity-90 text-lg leading-relaxed">
                                        Showcasing cozy cafés, peaceful spots, and local hangouts through interactive galleries and personal narratives. Created to share the simple, beautiful moments that make travel special.
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Tech Stack -->
                            <div class="mb-8">
                                <h4 class="text-sm font-semibold text-brown opacity-70 uppercase tracking-wider mb-4">Technologies Used</h4>
                                <div class="flex flex-wrap gap-3">
                                    <span class="tech-badge bg-coral text-white px-5 py-2 rounded-full text-sm font-medium">Html</span>
                                    <span class="tech-badge bg-peach text-white px-5 py-2 rounded-full text-sm font-medium">Javascript</span>
                                    <span class="tech-badge bg-coral text-white px-5 py-2 rounded-full text-sm font-medium">MySQL</span>
                                    <span class="tech-badge bg-peach text-white px-5 py-2 rounded-full text-sm font-medium">Tailwind</span>
                                </div>
                            </div>
                            
                            <!-- Key Features -->
                            <div class="mb-8">
                                <h4 class="text-sm font-semibold text-brown opacity-70 uppercase tracking-wider mb-4">Key Features</h4>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div class="flex items-start gap-3">
                                        <div class="w-6 h-6 bg-light-apricot rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-brown">Beautiful Destinations</div>
                                            <div class="text-sm text-brown opacity-70">Curated chill spots & travel gems</div>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <div class="w-6 h-6 bg-light-apricot rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-brown">Photo Galleries</div>
                                            <div class="text-sm text-brown opacity-70">Fullscreen visual experiences</div>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <div class="w-6 h-6 bg-light-apricot rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-brown">Mobile Friendly</div>
                                            <div class="text-sm text-brown opacity-70">Optimized for all devices</div>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <div class="w-6 h-6 bg-light-apricot rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-brown">Admin Panel</div>
                                            <div class="text-sm text-brown opacity-70">Complete control CRUD</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="https://aprilblog.ct.ws/" target="_blank" class="flex-1 gradient-peach text-white py-4 rounded-xl text-center font-medium hover:shadow-2xl transition flex items-center justify-center gap-2 group">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    View Live Demo
                                </a>
                                <a href="https://github.com/gamingthesecond24-collab/Ar-Blog-Website" target="_blank" class="flex-1 border-2 border-brown text-brown py-4 rounded-xl text-center font-medium hover:bg-brown hover:text-white transition flex items-center justify-center gap-2 group">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                    View Source Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-6 bg-cream">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-4 text-brown">Get In Touch</h2>
            <div class="w-20 h-1 gradient-peach mx-auto mb-12"></div>
            
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-semibold text-brown mb-6">Let's Connect!</h3>
                    <p class="text-brown opacity-90 mb-8">
                        I'm always open to discussing new projects, creative ideas, or opportunities to be part of your vision. Feel free to reach out!
                    </p>
                    
                    <div class="space-y-4">
                        <a href="mailto:Roxasapril149@gmail.com" class="flex items-center gap-4 text-brown hover:text-coral transition">
                            <div class="w-12 h-12 bg-light-apricot rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium">Email</div>
                                <div class="text-sm opacity-70">Roxasapril149@gmail.com</div>
                            </div>
                        </a>
            
                        
                        <a href="#" class="flex items-center gap-4 text-brown hover:text-coral transition">
                            <div class="w-12 h-12 bg-light-apricot rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-coral" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium">GitHub</div>
                                <div class="text-sm opacity-70">https://github.com/gamingthesecond24-collab</div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div>
                    <div id="form-message" class="form-message"></div>
                    <form id="contact-form" class="space-y-4">
                        <div>
                            <label class="block text-brown font-medium mb-2">Name</label>
                            <input type="text" name="name" class="w-full px-4 py-3 border-2 border-light-apricot rounded-lg focus:outline-none focus:border-coral bg-white" placeholder="Your name" required>
                        </div>
                        <div>
                            <label class="block text-brown font-medium mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-3 border-2 border-light-apricot rounded-lg focus:outline-none focus:border-coral bg-white" placeholder="your@email.com" required>
                        </div>
                        <div>
                            <label class="block text-brown font-medium mb-2">Message</label>
                            <textarea name="message" rows="4" class="w-full px-4 py-3 border-2 border-light-apricot rounded-lg focus:outline-none focus:border-coral bg-white" placeholder="Your message..." required></textarea>
                        </div>
                        <button type="submit" id="submit-btn" class="w-full gradient-peach text-white py-3 rounded-lg font-medium hover:shadow-lg transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-brown text-brown py-8 px-6">
        <div class="max-w-6xl mx-auto text-center">
            <p class="opacity-70">© 2025 April Roxas</p>
            <div class="flex justify-center gap-6 mt-4">
                <a href="https://github.com/gamingthesecond24-collab" class="opacity-70 hover:text-peach transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
                <a href="#" class="opacity-70 hover:text-peach transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </a>
            </div>
        </div>
    </footer>

    <!-- Fullscreen Overlay with Carousel -->
    <div id="fullscreen-overlay" class="fullscreen-overlay">
        <div class="relative w-full h-full">
            <button onclick="closeFullscreen()" class="fixed top-6 right-6 z-10 bg-white/90 backdrop-blur-sm text-brown w-12 h-12 rounded-full hover:bg-cream transition flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="max-w-7xl w-full">
                    <div class="carousel-container relative">
                        <!-- Fullscreen Carousel Slides -->
                        <div class="fullscreen-carousel-slide active">
                            <img src="images/project/1.png" alt="Project Fullscreen 1" class="w-full h-auto rounded-2xl shadow-2xl max-h-[80vh] object-contain mx-auto">
                        </div>
                        <div class="fullscreen-carousel-slide">
                            <img src="images/project/2.png" alt="Project Fullscreen 2" class="w-full h-auto rounded-2xl shadow-2xl max-h-[80vh] object-contain mx-auto">
                        </div>
                        <div class="fullscreen-carousel-slide">
                            <img src="images/project/3.png" alt="Project Fullscreen 3" class="w-full h-auto rounded-2xl shadow-2xl max-h-[80vh] object-contain mx-auto">
                        </div>
                        <div class="fullscreen-carousel-slide">
                            <img src="images/project/4.png" alt="Project Fullscreen 4" class="w-full h-auto rounded-2xl shadow-2xl max-h-[80vh] object-contain mx-auto">
                        </div>
                        <div class="fullscreen-carousel-slide">
                            <img src="images/project/5.png" alt="Project Fullscreen 5" class="w-full h-auto rounded-2xl shadow-2xl max-h-[80vh] object-contain mx-auto">
                        </div>
                        
                        <!-- Navigation Arrows -->
                        <button class="carousel-nav carousel-prev" onclick="changeFullscreenSlide(-1)">
                            <svg class="w-6 h-6 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button class="carousel-nav carousel-next" onclick="changeFullscreenSlide(1)">
                            <svg class="w-6 h-6 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <!-- Indicators -->
                        <div class="carousel-indicators">
                            <span class="carousel-indicator active" onclick="goToFullscreenSlide(0)"></span>
                            <span class="carousel-indicator" onclick="goToFullscreenSlide(1)"></span>
                            <span class="carousel-indicator" onclick="goToFullscreenSlide(2)"></span>
                            <span class="carousel-indicator" onclick="goToFullscreenSlide(3)"></span>
                            <span class="carousel-indicator" onclick="goToFullscreenSlide(4)"></span>
                        </div>
                    </div>
                    
                    <div class="mt-8 text-center">
                        <h3 class="text-3xl font-bold text-white mb-4">My Blog Travel Story Platform</h3>
                        <p class="text-white text-lg mb-6 max-w-3xl mx-auto">
                            Showcasing cozy cafés, peaceful spots, and local hangouts through interactive galleries and personal narratives. Created to share the simple, beautiful moments that make travel special.
                        </p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="https://aprilblog.ct.ws/" target="_blank" class="gradient-peach text-white px-8 py-3 rounded-full font-medium hover:shadow-2xl transition inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Visit Live Site
                            </a>
                            <a href="https://github.com/gamingthesecond24-collab" target="_blank" class="bg-cream text-gray px-8 py-3 rounded-full font-medium hover:shadow-2xl transition inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                                View Code
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Carousel functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');

        function showSlide(n) {
            if (n >= slides.length) currentSlide = 0;
            if (n < 0) currentSlide = slides.length - 1;
            
            slides.forEach(slide => slide.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));
            
            slides[currentSlide].classList.add('active');
            indicators[currentSlide].classList.add('active');
        }

        function changeSlide(n) {
            currentSlide += n;
            showSlide(currentSlide);
        }

        function goToSlide(n) {
            currentSlide = n;
            showSlide(currentSlide);
        }

        // Auto-advance carousel every 5 seconds
        setInterval(() => {
            changeSlide(1);
        }, 5000);

        // Fullscreen carousel functionality
        let currentFullscreenSlide = 0;
        const fullscreenSlides = document.querySelectorAll('.fullscreen-carousel-slide');

        function showFullscreenSlide(n) {
            if (n >= fullscreenSlides.length) currentFullscreenSlide = 0;
            if (n < 0) currentFullscreenSlide = fullscreenSlides.length - 1;
            
            fullscreenSlides.forEach(slide => slide.classList.remove('active'));
            document.querySelectorAll('#fullscreen-overlay .carousel-indicator').forEach(indicator => 
                indicator.classList.remove('active')
            );
            
            fullscreenSlides[currentFullscreenSlide].classList.add('active');
            document.querySelectorAll('#fullscreen-overlay .carousel-indicator')[currentFullscreenSlide].classList.add('active');
        }

        function changeFullscreenSlide(n) {
            currentFullscreenSlide += n;
            showFullscreenSlide(currentFullscreenSlide);
        }

        function goToFullscreenSlide(n) {
            currentFullscreenSlide = n;
            showFullscreenSlide(currentFullscreenSlide);
        }

        // Fullscreen functionality
        function openFullscreen() {
            currentFullscreenSlide = currentSlide;
            showFullscreenSlide(currentFullscreenSlide);
            document.getElementById('fullscreen-overlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeFullscreen() {
            document.getElementById('fullscreen-overlay').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close fullscreen with ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeFullscreen();
            }
        });

        // Download resume function
        function downloadResume() {
            const link = document.createElement('a');
            link.href = 'resumeapril.pdf';
            link.download = 'resumeapril.pdf';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Handle contact form submission with backend
        const contactForm = document.getElementById('contact-form');
        const formMessage = document.getElementById('form-message');
        const submitBtn = document.getElementById('submit-btn');

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(contactForm);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                message: formData.get('message')
            };
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            
            try {
                const response = await fetch('contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    formMessage.textContent = result.message || 'Thank you for your message! I will get back to you soon. 💌';
                    formMessage.className = 'form-message success show';
                    contactForm.reset();
                } else {
                    throw new Error(result.message || 'Failed to send message');
                }
            } catch (error) {
                formMessage.textContent = error.message || 'Oops! Something went wrong. Please try again or email me directly.';
                formMessage.className = 'form-message error show';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send Message';
                
                setTimeout(() => {
                    formMessage.classList.remove('show');
                }, 5000);
            }
        });

        // Active navigation highlighting
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>