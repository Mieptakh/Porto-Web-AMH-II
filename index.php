<?php
// Koneksi database SQLite
try {
    $db = new PDO('sqlite:database/portfolio.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Ambil data proyek
    $projects = $db->query("SELECT * FROM projects")->fetchAll(PDO::FETCH_ASSOC);
    
    // Ambil data sertifikat
    $certificates = $db->query("SELECT * FROM certificates")->fetchAll(PDO::FETCH_ASSOC);
    
    // Ambil data testimoni
    $testimonials = $db->query("SELECT * FROM testimonials")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Jika database tidak tersedia, gunakan data dummy
    $projects = [
        [
            'title' => 'Aplikasi E-Commerce Premium',
            'description' => 'Platform e-commerce canggih dengan AI recommendation engine, sistem pembayaran multi-channel, dan real-time inventory management.',
            'tags' => 'PHP, Laravel, Vue.js, MySQL, Redis, AWS',
            'image' => ''
        ],
        [
            'title' => 'Sistem Manajemen Konten Enterprise',
            'description' => 'CMS custom dengan fitur drag-and-drop, multi-user support, version control, dan workflow approval system.',
            'tags' => 'React, Node.js, MongoDB, GraphQL, Docker',
            'image' => ''
        ],
        [
            'title' => 'Aplikasi Mobile Fitness AI',
            'description' => 'Aplikasi kebugaran pintar dengan pelacakan AI, integrasi wearable devices, dan personal trainer virtual.',
            'tags' => 'Flutter, Dart, Firebase, TensorFlow Lite, API',
            'image' => ''
        ],
        [
            'title' => 'Platform FinTech',
            'description' => 'Solusi keuangan digital dengan fitur investment tracking, financial planning, dan secure payment gateway.',
            'tags' => 'Python, Django, React, PostgreSQL, Blockchain',
            'image' => ''
        ]
    ];
    
    $certificates = [
        [
            'title' => 'AWS Certified Solutions Architect',
            'issuer' => 'Amazon Web Services',
            'year' => '2024',
            'image' => ''
        ],
        [
            'title' => 'Google Cloud Professional Developer',
            'issuer' => 'Google Cloud',
            'year' => '2023',
            'image' => ''
        ],
        [
            'title' => 'React Advanced Certification',
            'issuer' => 'Meta',
            'year' => '2023',
            'image' => ''
        ],
        [
            'title' => 'Docker Certified Associate',
            'issuer' => 'Docker Inc.',
            'year' => '2022',
            'image' => ''
        ]
    ];
    
    $testimonials = [
        [
            'client_name' => 'Sarah Johnson',
            'company' => 'TechSolutions Inc.',
            'content' => 'Miftakhul menyelesaikan proyek kami tepat waktu dengan kualitas yang luar biasa. Kode yang dihasilkan sangat bersih dan mudah dipelihara.',
            'rating' => 5
        ],
        [
            'client_name' => 'Michael Chen',
            'company' => 'InnovateStartup',
            'content' => 'Dedikasi dan keahlian teknisnya membantu kami membangun produk yang scalable dan robust. Sangat recommended!',
            'rating' => 5
        ],
        [
            'client_name' => 'Emily Rodriguez',
            'company' => 'DigitalAgency Co.',
            'content' => 'Bekerja dengan Miftakhul adalah pengalaman yang menyenangkan. Komunikasi yang jelas dan hasil yang exceed expectations.',
            'rating' => 5
        ]
    ];
}

// Nama pemilik
$name = "Miftakhul Huda";
$title = "Full Stack Developer & AI Enthusiast";
$email = "contact@miftakhul.dev";
$phone = "+62 812 3456 7890";
$location = "Jakarta, Indonesia";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Premium - <?php echo $name; ?></title>
    <link rel="shortcut icon" href="images\20250318_091136.png" type="image/x-icon">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#4f46e5',
                        accent: '#8b5cf6',
                        dark: '#0f172a',
                        light: '#f8fafc',
                        premium: {
                            gold: '#facc15',
                            silver: '#e2e8f0',
                            platinum: '#cbd5e1'
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'spin-slow': 'spin 3s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        glow: {
                            'from': { boxShadow: '0 0 20px -10px #6366f1' },
                            'to': { boxShadow: '0 0 30px -5px #6366f1' }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #6366f1, #4f46e5);
            border-radius: 10px;
        }
        
        /* Premium Gradient Background */
        .premium-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }
        
        /* ================= Hero Section ================= */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 60px 20px;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Background Glow Blur */
        .hero::before, .hero::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            animation: float 15s ease-in-out infinite;
        }
        .hero::before {
            top: -150px; right: -150px;
            width: 400px; height: 400px;
            background: rgba(99,102,241,0.25);
        }
        .hero::after {
            bottom: -150px; left: -150px;
            width: 500px; height: 500px;
            background: rgba(139,92,246,0.25);
            animation-duration: 18s;
            animation-direction: reverse;
        }

        /* ================= Hero Content ================= */
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Title */
        .hero-title {
            font-size: clamp(2rem, 5vw, 3.8rem);
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
            animation: fadeUp 1s ease forwards;
        }

        /* Subtitle */
        .hero-subtitle {
            font-size: clamp(1rem, 3vw, 1.4rem);
            color: #cbd5e1;
            margin-bottom: 30px;
            line-height: 1.6;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeUp 1s ease forwards;
            animation-delay: 0.2s;
        }

        /* ================= Avatar ================= */
        .avatar-container {
            width: clamp(140px, 30vw, 220px);
            height: clamp(140px, 30vw, 220px);
            border-radius: 50%;
            position: relative;
            overflow: hidden;
            margin: 30px auto;
            background: linear-gradient(145deg, #1e293b, #0f172a);
            box-shadow: 0 10px 45px rgba(0,0,0,0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeUp 1s ease forwards;
            animation-delay: 0.4s;
        }

        .avatar-container::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 50%;
            padding: 2px;
            background: linear-gradient(120deg, #6366f1, #8b5cf6);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
                    mask-composite: exclude;
            z-index: 1;
        }

        .avatar-placeholder {
            width: 88%;
            height: 88%;
            border-radius: 50%;
            background: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: clamp(2rem, 6vw, 3rem);
            font-weight: bold;
            color: #fff;
            z-index: 2;
        }

        /* ================= Typing Effect ================= */
        .typing-container {
            margin-top: 20px;
            font-size: clamp(1rem, 3vw, 1.2rem);
            color: #cbd5e1;
            display: inline-block;
            border-right: 3px solid #6366f1;
            white-space: nowrap;
            overflow: hidden;
            animation: blink 0.75s step-end infinite;
            animation-delay: 0.6s;
        }

        @keyframes blink {
            50% { border-color: transparent; }
        }

        /* ================= Animations ================= */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ================= Responsive ================= */
        @media (max-width: 480px) {
            .hero {
                padding: 40px 15px;
            }
            .hero-title {
                font-size: 2rem;
            }
            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 20px;
            }
            .avatar-container {
                margin: 20px auto;
            }
            .typing-container {
                white-space: normal;
                border-right: none;
            }
        }

        
        /* Section Styling */
        section {
            padding: 100px 0;
            position: relative;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            border-radius: 2px;
        }
        
        .section-title p {
            font-size: 1.2rem;
            color: #64748b;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Stats Counter */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }
        
        .stat-box {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.2);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        
        /* Project Cards */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }
        
        .project-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.5s ease;
            position: relative;
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            opacity: 0;
            transition: all 0.5s ease;
            z-index: 1;
        }
        
        .project-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.3);
        }
        
        .project-card:hover::before {
            opacity: 1;
        }
        
        .project-image {
            height: 220px;
            background: linear-gradient(45deg, #6366f1, #4f46e5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .project-image::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% { left: -100%; }
            20% { left: 100%; }
            100% { left: 100%; }
        }
        
        .project-info {
            padding: 25px;
            position: relative;
            z-index: 2;
        }
        
        .project-info h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #0f172a;
        }
        
        .project-info p {
            color: #64748b;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .project-tag {
            background: #e0e7ff;
            color: #4f46e5;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        /* Certificate Cards */
        .certificates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        
        .certificate-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.5s ease;
            position: relative;
        }
        
        .certificate-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.3);
        }
        
        .certificate-image {
            height: 200px;
            background: linear-gradient(45deg, #8b5cf6, #6366f1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
            position: relative;
        }
        
        .certificate-content {
            padding: 25px;
        }
        
        .certificate-content h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #0f172a;
        }
        
        .certificate-content p {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        /* Testimonial Cards */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.5s ease;
            position: relative;
        }
        
        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.3);
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 5rem;
            color: #e0e7ff;
            font-family: serif;
            line-height: 1;
        }
        
        .testimonial-content {
            margin-bottom: 20px;
            color: #64748b;
            line-height: 1.8;
            font-style: italic;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, #6366f1, #4f46e5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .testimonial-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: #0f172a;
        }
        
        .testimonial-info p {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .testimonial-rating {
            color: #facc15;
            margin-top: 5px;
        }
        
        /* Contact Form */
        .contact-form {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #0f172a;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(to right, #6366f1, #4f46e5);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.5s ease;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(to right, #0f172a, #1e293b);
            color: white;
            padding: 80px 0 30px;
            position: relative;
        }
        
        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .footer-logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .social-links {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(145deg, #1e293b, #0f172a);
            color: white;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 5px 5px 15px #0a0e17, -5px -5px 15px #243447;
        }
        
        .social-links a:hover {
            transform: translateY(-5px);
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }
        
        .contact-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .contact-item i {
            font-size: 1.2rem;
            color: #6366f1;
        }
        
        /* Animations */
        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        
        /* Particle Background */
        .particles-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            background: rgba(99, 102, 241, 0.3);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .avatar-container {
                width: 340px;
                height: 340px;
            }
            
            .avatar-placeholder {
                width: 330px;
                height: 330px;
            }
        }
        
        @media (max-width: 992px) {
            .hero {
                text-align: center;
                padding-top: 100px;
            }
            
            .section-title h2 {
                font-size: 2.3rem;
            }
            
            .projects-grid,
            .certificates-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .contact-form {
                padding: 30px;
            }
            
            .avatar-container {
                width: 300px;
                height: 300px;
                margin-top: 40px;
            }
            
            .avatar-placeholder {
                width: 290px;
                height: 290px;
                font-size: 5rem;
            }
        }
        
        @media (max-width: 768px) {
            .section-title h2 {
                font-size: 2rem;
            }
            
            .btn {
                padding: 12px 30px;
            }
            
            .social-links a {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 15px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .contact-form {
                padding: 20px;
            }
            
            .avatar-container {
                width: 250px;
                height: 250px;
            }
            
            .avatar-placeholder {
                width: 240px;
                height: 240px;
                font-size: 4rem;
            }
        }
        
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<header id="navbar" class="fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-md shadow-md transition-all duration-300">
  <div class="container mx-auto flex justify-between items-center h-16 px-6">
    <!-- Logo -->
    <a href="#home" class="text-indigo-600 text-2xl font-bold tracking-wide flex items-center">
      <span class="bg-indigo-600 text-white p-1 rounded mr-2"><i class="fas fa-code"></i></span>
      Portofolio
    </a>

    <!-- Desktop Menu -->
    <ul class="hidden md:flex space-x-8 h-full items-center text-base font-medium">
      <li><a href="#home" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Home <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
      <li><a href="#about" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Tentang <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
      <li><a href="#projects" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Proyek <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
      <li><a href="#certificates" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Sertifikat <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
      <li><a href="#testimonials" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Testimoni <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
      <li><a href="#contact" class="text-gray-700 hover:text-indigo-600 transition-colors relative group py-2">Kontak <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span></a></li>
    </ul>

    <!-- Mobile Menu Button -->
    <div class="md:hidden">
      <button id="menu-btn" class="relative w-8 h-8 flex flex-col justify-center items-center z-50">
        <span class="burger block w-6 h-0.5 bg-gray-800 rounded transition-all duration-300"></span>
        <span class="burger block w-6 h-0.5 bg-gray-800 rounded transition-all duration-300 my-1.5"></span>
        <span class="burger block w-6 h-0.5 bg-gray-800 rounded transition-all duration-300"></span>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" 
     class="fixed top-16 left-0 w-full h-[calc(100vh-4rem)] 
            bg-white/95 backdrop-blur-md shadow-md 
            transform -translate-y-full opacity-0 
            transition-all duration-500 md:hidden z-40 
            overflow-y-auto">
        <ul class="flex flex-col space-y-6 py-8 px-8 text-lg font-medium">
            <li><a href="#home" class="text-gray-700 hover:text-indigo-600 transition-colors block">Home</a></li>
            <li><a href="#about" class="text-gray-700 hover:text-indigo-600 transition-colors block">Tentang</a></li>
            <li><a href="#projects" class="text-gray-700 hover:text-indigo-600 transition-colors block">Proyek</a></li>
            <li><a href="#certificates" class="text-gray-700 hover:text-indigo-600 transition-colors block">Sertifikat</a></li>
            <li><a href="#testimonials" class="text-gray-700 hover:text-indigo-600 transition-colors block">Testimoni</a></li>
            <li><a href="#contact" class="text-gray-700 hover:text-indigo-600 transition-colors block">Kontak</a></li>
        </ul>
    </div>
</header>

<!-- Hero Section -->
<section id="home" class="hero relative min-h-screen flex items-center justify-center overflow-hidden px-4 sm:px-6 lg:px-12">
  <!-- Particles -->
  <div class="particles-container absolute inset-0" id="particles"></div>
  <div class="bg-shape-1"></div>
  <div class="bg-shape-2"></div>
  <div class="bg-shape-3"></div>

  <!-- Content -->
  <div class="container mx-auto flex flex-col md:flex-row items-center justify-between relative z-10">
    
    <!-- Left Content -->
    <div class="hero-content w-full md:w-1/2 mb-10 md:mb-0 text-center md:text-left">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 text-white" data-aos="fade-right">
        Hai, Saya <span class="text-indigo-300"><?php echo $name; ?></span>
      </h1>
      <p class="text-base sm:text-lg md:text-xl text-indigo-100 mb-6 max-w-xl mx-auto md:mx-0" data-aos="fade-right" data-aos-delay="100">
        <?php echo $title; ?>
      </p>
      <div class="typing-animation text-base sm:text-lg md:text-xl text-indigo-200 mb-6 w-full md:w-3/4 mx-auto md:mx-0" data-aos="fade-right" data-aos-delay="200">
        Innovating Ideas, Empowering Creativity.
      </div>

      <!-- Buttons -->
      <div class="flex flex-col sm:flex-row sm:justify-center md:justify-start gap-4" data-aos="fade-up" data-aos-delay="300">
        <a href="#projects" class="btn w-full sm:w-auto">Lihat Proyek Saya</a>
        <a href="#contact" class="btn w-full sm:w-auto bg-transparent border-2 border-indigo-400 text-indigo-100 hover:bg-indigo-500">
          Hubungi Saya
        </a>
      </div>
    </div>

    <!-- Right Content (Avatar) -->
    <div class="hero-image w-full md:w-1/2 flex justify-center" data-aos="fade-left" data-aos-delay="400">
        <div class="avatar-container w-40 h-40 sm:w-52 sm:h-52 lg:w-64 lg:h-64 rounded-full overflow-hidden shadow-xl">
            <img 
            src="images\DSC00773.jpg" 
            alt="<?php echo $name; ?> Profile" 
            class="w-full h-full object-cover"
            >
        </div>
    </div>

  </div>

  <!-- Scroll Down -->
  <a href="#about" class="absolute bottom-6 sm:bottom-10 left-1/2 transform -translate-x-1/2 text-white animate-bounce" data-aos="fade-up" data-aos-delay="500">
    <i class="fas fa-chevron-down text-xl sm:text-2xl"></i>
  </a>
</section>

<!-- About Section -->
<section id="about" class="bg-white py-20">
  <div class="container mx-auto px-6 lg:px-12">
    
    <!-- Title -->
    <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
        Tentang Saya
      </h2>
      <p class="text-gray-600 text-base sm:text-lg">
        Mari berkenalan dengan saya dan keahlian yang saya miliki
      </p>
    </div>
    
    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
      
      <!-- Profile -->
      <div data-aos="fade-right">
        <h3 class="text-2xl font-bold mb-6 text-gray-800">Profil</h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          Saya adalah seorang <span class="font-semibold text-gray-800">Full Stack Developer</span> dengan pengalaman lebih dari 5 tahun dalam mengembangkan aplikasi web dan mobile. 
          Saya memiliki passion dalam menciptakan solusi digital yang inovatif, efisien, dan user-friendly.
        </p>
        <p class="text-gray-600 mb-8 leading-relaxed">
          Keahlian saya mencakup pengembangan front-end dan back-end, database management, cloud computing, 
          serta penerapan best practices dalam software development. Saya selalu tertarik untuk mempelajari 
          teknologi terbaru dan menerapkannya dalam proyek-proyek saya.
        </p>

        <!-- Skills -->
        <div class="flex flex-wrap gap-3">
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">JavaScript</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">PHP</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">React</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">Laravel</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">Node.js</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">MySQL</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">MongoDB</span>
          <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium shadow-sm">AWS</span>
        </div>
      </div>
      
      <!-- Experience -->
      <div data-aos="fade-left">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl p-8 text-white shadow-lg">
          <h3 class="text-2xl font-bold mb-8">Pengalaman</h3>
          
          <div class="space-y-8">
            <div>
              <h4 class="text-xl font-semibold">Senior Full Stack Developer</h4>
              <p class="text-indigo-200 text-sm">Tech Solutions Inc. | 2020 - Sekarang</p>
              <p class="mt-2 text-indigo-100 leading-relaxed">
                Mengembangkan aplikasi enterprise-scale dengan React dan Node.js
              </p>
            </div>
            
            <div>
              <h4 class="text-xl font-semibold">Web Developer</h4>
              <p class="text-indigo-200 text-sm">Digital Creative Agency | 2018 - 2020</p>
              <p class="mt-2 text-indigo-100 leading-relaxed">
                Membuat website custom dan aplikasi web untuk berbagai klien
              </p>
            </div>
            
            <div>
              <h4 class="text-xl font-semibold">Junior Developer</h4>
              <p class="text-indigo-200 text-sm">Startup XYZ | 2017 - 2018</p>
              <p class="mt-2 text-indigo-100 leading-relaxed">
                Memulai karir sebagai developer dengan fokus pada PHP dan JavaScript
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center mt-20" data-aos="fade-up">
      <div class="stat-box">
        <div class="text-4xl font-extrabold text-indigo-600 mb-2 stat-number" data-target="90">0</div>
        <div class="text-gray-600 font-medium">Proyek Selesai</div>
      </div>
      <div class="stat-box">
        <div class="text-4xl font-extrabold text-indigo-600 mb-2 stat-number" data-target="60">0</div>
        <div class="text-gray-600 font-medium">Klien Puas</div>
      </div>
      <div class="stat-box">
        <div class="text-4xl font-extrabold text-indigo-600 mb-2 stat-number" data-target="5">0</div>
        <div class="text-gray-600 font-medium">Tahun Pengalaman</div>
      </div>
      <div class="stat-box">
        <div class="text-4xl font-extrabold text-indigo-600 mb-2 stat-number" data-target="12">0</div>
        <div class="text-gray-600 font-medium">Sertifikat</div>
      </div>
    </div>
  </div>
</section>

<!-- Projects Section -->
<section id="projects" class="bg-gradient-to-b from-gray-50 to-white py-20 relative overflow-hidden">
  <div class="container mx-auto px-6">
    <!-- Section Title -->
    <div class="text-center mb-16" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Proyek Terbaru</h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Beberapa karya pilihan yang mencerminkan keahlian saya dalam membangun solusi digital.
      </p>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
      <?php foreach ($projects as $index => $project): ?>
      <div 
        class="relative group rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2"
        data-aos="zoom-in"
      >
        <!-- Project Image -->
        <div class="relative h-56 bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center text-white text-6xl">
          <i class="fas fa-laptop-code"></i>

         <!-- Overlay dengan animasi floating -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="flex flex-col gap-3 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 pointer-events-auto">
                
                <!-- Detail Button -->
                <button 
                class="flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-lg text-indigo-600 font-semibold transform hover:scale-105 transition-all duration-300"
                onclick="openProjectModal(<?php echo $index; ?>)"
                >
                <i class="fas fa-info-circle text-lg"></i>
                <span class="text-sm">Detail</span>
                </button>

                <!-- Live Demo Button -->
                <a href="<?php echo $project['live_demo'] ?? '#'; ?>" target="_blank"
                class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-full shadow-lg font-semibold transform hover:scale-105 transition-all duration-300"
                >
                <i class="fas fa-external-link-alt text-lg"></i>
                <span class="text-sm">Demo</span>
                </a>
                
            </div>
        </div>
        </div>

        <!-- Project Info -->
        <div class="p-6 bg-white">
          <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors">
            <?php echo $project['title']; ?>
          </h3>
          <p class="text-gray-600 text-sm mb-4 line-clamp-3">
            <?php echo $project['description']; ?>
          </p>

          <!-- Tags -->
          <div class="flex flex-wrap gap-2">
            <?php foreach (explode(',', $project['tags']) as $tag): ?>
            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full shadow-sm">
              #<?php echo trim($tag); ?>
            </span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Modal -->
<div id="project-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300 z-50">
  <div class="bg-white rounded-2xl shadow-xl w-11/12 max-w-3xl relative p-6 md:p-10 transform scale-95 transition-transform duration-300">
    <!-- Close Button -->
    <button onclick="closeProjectModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800">
      <i class="fas fa-times text-2xl"></i>
    </button>

    <!-- Content -->
    <h3 class="text-2xl font-bold text-gray-800 mb-4" id="modal-title"></h3>
    <p class="text-gray-600 mb-4" id="modal-description"></p>
    
    <!-- Tags -->
    <div class="flex flex-wrap gap-2 mb-6" id="modal-tags"></div>

    <!-- Links -->
    <div class="mt-4 flex flex-wrap gap-4">
      <a href="#" id="modal-demo" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
        <i class="fas fa-external-link-alt"></i> Live Demo
      </a>
      <a href="#" id="modal-source" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
        <i class="fas fa-code"></i> Source Code
      </a>
    </div>
  </div>
</div>

<!-- Certificates Section -->
<section id="certificates" class="relative bg-gradient-to-b from-white to-gray-50 py-20 overflow-hidden">
  <div class="container mx-auto px-6">
    
    <!-- Section Title -->
    <div class="text-center mb-16" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Sertifikat</h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Bukti kompetensi dan pencapaian saya dalam perjalanan profesional
      </p>
    </div>

    <!-- Certificates Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
      <?php foreach ($certificates as $index => $cert): ?>
        <div 
          class="group relative bg-white/80 backdrop-blur-lg border border-gray-200 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 p-8 flex flex-col items-center text-center hover:-translate-y-2"
          data-aos="zoom-in"
        >
          <!-- Icon -->
          <div class="flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white mb-6 transform group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-500 shadow-lg">
            <i class="fas fa-award text-3xl"></i>
          </div>

          <!-- Content -->
          <h4 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors">
            <?php echo $cert['title']; ?>
          </h4>
          <p class="text-gray-600 text-sm mb-6">
            <?php echo $cert['issuer']; ?> | 
            <span class="font-medium text-indigo-600"><?php echo $cert['year']; ?></span>
          </p>

          <!-- Action Button -->
          <a href="javascript:void(0);" 
             onclick="openCertModal(<?php echo $index; ?>)" 
             class="mt-auto inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 text-indigo-700 font-medium text-sm shadow-sm hover:bg-indigo-600 hover:text-white transition-all duration-300 group-hover:gap-3">
            <i class="fas fa-external-link-alt"></i> Detail
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Certificates Modal -->
  <div id="cert-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300 z-50">
    <div class="bg-white rounded-2xl shadow-xl w-11/12 max-w-md relative p-6 md:p-10 transform scale-95 transition-transform duration-300">
      <!-- Close Button -->
      <button onclick="closeCertModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800">
        <i class="fas fa-times text-2xl"></i>
      </button>

      <!-- Content -->
      <div class="text-center">
        <div class="flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white mx-auto mb-4 text-3xl">
          <i class="fas fa-award"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-2" id="cert-modal-title"></h3>
        <p class="text-gray-600 text-sm mb-4" id="cert-modal-issuer"></p>
        <p class="text-indigo-600 font-medium" id="cert-modal-year"></p>
      </div>

      <!-- Optional Action Button -->
      <div class="mt-6 flex justify-center">
        <a href="#" id="cert-modal-link" target="_blank" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition flex items-center gap-2">
          <i class="fas fa-external-link-alt"></i> Lihat Sertifikat
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="bg-gradient-to-b from-gray-50 to-white py-20 relative overflow-hidden">
  <div class="container mx-auto px-6">

    <!-- Section Title -->
    <div class="text-center mb-16" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Testimoni Klien</h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Apa yang dikatakan klien tentang karya dan pelayanan saya
      </p>
    </div>

    <!-- Testimonials Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
      <?php foreach ($testimonials as $testimonial): ?>
        <div 
          class="testimonial-card bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-500 p-8 flex flex-col justify-between hover:-translate-y-2"
          data-aos="fade-up"
        >
          <!-- Content -->
          <div class="mb-6">
            <p class="text-gray-700 italic leading-relaxed relative">
              <i class="fas fa-quote-left text-indigo-500 mr-2"></i>
              <?php echo $testimonial['content']; ?>
            </p>
          </div>

          <!-- Author -->
          <div class="flex items-center gap-4">
            <!-- Avatar -->
            <div class="w-14 h-14 flex items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-lg shadow-lg">
              <?php echo substr($testimonial['client_name'], 0, 1); ?>
            </div>

            <!-- Info -->
            <div>
              <h4 class="text-lg font-semibold text-gray-800"><?php echo $testimonial['client_name']; ?></h4>
              <p class="text-sm text-gray-500"><?php echo $testimonial['company']; ?></p>

              <!-- Rating -->
              <div class="flex text-yellow-400 mt-1">
                <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                  <i class="fas fa-star"></i>
                <?php endfor; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="bg-gradient-to-b from-gray-50 to-white py-20 relative overflow-hidden">
  <div class="container mx-auto px-6">
    
    <!-- Section Title -->
    <div class="text-center mb-12" data-aos="fade-up">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full shadow-md mb-6">
        <i data-lucide="mail" class="w-8 h-8 text-indigo-600"></i>
      </div>
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">
        <span class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
          Hubungi Saya
        </span>
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto mt-4 text-lg">
        Tertarik untuk berkolaborasi? Silakan hubungi saya melalui form berikut.
      </p>
    </div>

    <!-- Contact Form -->
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-100 p-8 md:p-12" data-aos="zoom-in">
      <form action="send_message.php" method="POST" class="space-y-6">
        
        <!-- Name & Email -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="name" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
              <i data-lucide="user" class="w-4 h-4 text-indigo-600"></i> Nama Lengkap
            </label>
            <input 
              type="text" id="name" name="name" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
              placeholder="Masukkan nama anda"
            >
          </div>
          <div>
            <label for="email" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
              <i data-lucide="at-sign" class="w-4 h-4 text-indigo-600"></i> Email
            </label>
            <input 
              type="email" id="email" name="email" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
              placeholder="Masukkan email aktif"
            >
          </div>
        </div>

        <!-- Subject -->
        <div>
          <label for="subject" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
            <i data-lucide="bookmark" class="w-4 h-4 text-indigo-600"></i> Subjek
          </label>
          <input 
            type="text" id="subject" name="subject" required
            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
            placeholder="Judul pesan"
          >
        </div>

        <!-- Message -->
        <div>
          <label for="message" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
            <i data-lucide="message-circle" class="w-4 h-4 text-indigo-600"></i> Pesan
          </label>
          <textarea 
            id="message" name="message" rows="5" required
            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
            placeholder="Tulis pesan anda di sini..."
          ></textarea>
        </div>

        <!-- Submit Button -->
        <button 
          type="submit"
          class="w-full py-3 px-6 bg-indigo-600 text-white font-semibold rounded-xl shadow-md hover:bg-indigo-700 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2"
        >
          <i data-lucide="send" class="w-5 h-5"></i>
          Kirim Pesan
        </button>
      </form>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="relative w-full bg-gradient-to-b from-gray-900 to-black text-gray-300 pt-16 pb-10 overflow-hidden">
  <!-- Background Particles -->
  <div class="absolute inset-0" id="footer-particles"></div>

  <!-- Footer Content Wrapper (internal, bebas container global) -->
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    <div class="flex flex-col md:flex-row md:justify-between gap-12 md:gap-0 mb-12">

      <!-- Brand -->
      <div class="flex-1">
        <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
          <i class="fas fa-star text-indigo-400"></i> Portofolio
        </h3>
        <p class="text-gray-400 leading-relaxed">
          Menyediakan solusi digital inovatif yang mengutamakan efisiensi dan pengalaman pengguna.
        </p>
      </div>

      <!-- Contact Info -->
      <div class="flex-1">
        <h4 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
          <i class="fas fa-map-marker-alt text-indigo-400"></i> Kontak
        </h4>
        <ul class="space-y-3">
          <li class="flex items-center gap-3">
            <i class="fas fa-envelope text-indigo-400"></i>
            <span><?php echo $email; ?></span>
          </li>
          <li class="flex items-center gap-3">
            <i class="fas fa-phone-alt text-indigo-400"></i>
            <span><?php echo $phone; ?></span>
          </li>
          <li class="flex items-center gap-3">
            <i class="fas fa-map-marker-alt text-indigo-400"></i>
            <span><?php echo $location; ?></span>
          </li>
        </ul>
      </div>

      <!-- Social Links -->
      <div class="flex-1">
        <h4 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
          <i class="fas fa-globe text-indigo-400"></i> Sosial Media
        </h4>
        <div class="flex gap-4 flex-wrap">
          <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-indigo-600 text-white transition transform hover:scale-110">
            <i class="fab fa-github"></i>
          </a>
          <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-indigo-600 text-white transition transform hover:scale-110">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-indigo-600 text-white transition transform hover:scale-110">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-indigo-600 text-white transition transform hover:scale-110">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
      </div>

    </div>

    <!-- Divider -->
    <div class="border-t border-gray-700 pt-6 text-center text-gray-500 text-sm">
      <p>&copy; 2025 <?php echo $name; ?>. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Initialize AOS
  AOS.init({
    duration: 1000,
    once: true,
    offset: 100
  });

  // Scroll to section from mobile menu
  document.querySelectorAll('#mobile-menu a').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
      // Reset hamburger icon
      const lines = menuBtn.querySelectorAll('span');
      lines[0].classList.remove('rotate-45', 'translate-y-2');
      lines[1].classList.remove('opacity-0');
      lines[2].classList.remove('-rotate-45', '-translate-y-2');
    });
  });

  // Create particles for background
  function createParticles(containerId, count) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    for (let i = 0; i < count; i++) {
      const particle = document.createElement('div');
      particle.classList.add('particle');
      
      // Random properties
      const size = Math.random() * 5 + 2;
      const posX = Math.random() * 100;
      const posY = Math.random() * 100;
      const delay = Math.random() * 5;
      const duration = Math.random() * 10 + 10;
      
      particle.style.width = `${size}px`;
      particle.style.height = `${size}px`;
      particle.style.left = `${posX}%`;
      particle.style.top = `${posY}%`;
      particle.style.animationDelay = `${delay}s`;
      particle.style.animationDuration = `${duration}s`;
      
      container.appendChild(particle);
    }
  }

  // Initialize particles
  createParticles('particles', 30);
  createParticles('footer-particles', 20);
</script>

<script>
  const menuBtn = document.getElementById('menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const burgers = document.querySelectorAll('.burger');

  menuBtn.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.contains('translate-y-0');

    if (isOpen) {
      // Tutup
      mobileMenu.classList.remove('translate-y-0', 'opacity-100');
      mobileMenu.classList.add('-translate-y-full', 'opacity-0');
      burgers[0].classList.remove('rotate-45', 'translate-y-2');
      burgers[1].classList.remove('opacity-0');
      burgers[2].classList.remove('-rotate-45', '-translate-y-2');
    } else {
      // Buka
      mobileMenu.classList.remove('-translate-y-full', 'opacity-0');
      mobileMenu.classList.add('translate-y-0', 'opacity-100');
      burgers[0].classList.add('rotate-45', 'translate-y-2');
      burgers[1].classList.add('opacity-0');
      burgers[2].classList.add('-rotate-45', '-translate-y-2');
    }
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".stat-number");
  const speed = 150; // semakin kecil semakin cepat

  counters.forEach(counter => {
    const updateCount = () => {
      const target = +counter.getAttribute("data-target");
      const count = +counter.innerText;
      const increment = Math.ceil(target / speed);

      if (count < target) {
        counter.innerText = count + increment;
        setTimeout(updateCount, 20);
      } else {
        counter.innerText = target;
      }
    };

    // Jalankan animasi saat elemen terlihat di layar (Intersection Observer)
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          updateCount();
          observer.unobserve(counter);
        }
      });
    }, { threshold: 0.6 });

    observer.observe(counter);
  });
});
</script>

<!-- Lucide Init (jika pakai lucide) -->
<script>
  lucide.createIcons();
</script>

<script>
const projects = <?php echo json_encode($projects); ?>;
const modal = document.getElementById('project-modal');
const modalContent = modal.querySelector('div'); // inner modal for scale animation
const modalTitle = document.getElementById('modal-title');
const modalDescription = document.getElementById('modal-description');
const modalTags = document.getElementById('modal-tags');
const modalDemo = document.getElementById('modal-demo');
const modalSource = document.getElementById('modal-source');

function openProjectModal(index) {
  const project = projects[index];

  modalTitle.textContent = project.title;
  modalDescription.textContent = project.description;

  modalTags.innerHTML = '';
  project.tags.split(',').forEach(tag => {
    const span = document.createElement('span');
    span.className = 'px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full shadow-sm';
    span.textContent = '#' + tag.trim();
    modalTags.appendChild(span);
  });

  modalDemo.href = project.live_demo ?? '#';
  modalSource.href = project.source_code ?? '#';

  modal.classList.remove('opacity-0', 'pointer-events-none');
  setTimeout(() => {
    modalContent.classList.remove('scale-95');
    modalContent.classList.add('scale-100');
  }, 10);
}

function closeProjectModal() {
  // Scale down first
  modalContent.classList.remove('scale-100');
  modalContent.classList.add('scale-95');

  // Tunggu animasi selesai sebelum menyembunyikan overlay
  setTimeout(() => {
    modal.classList.add('opacity-0');
    // Tambahkan pointer-events-none setelah animasi hilang
    setTimeout(() => modal.classList.add('pointer-events-none'), 10);
  }, 300); // sesuai dengan durasi transition-transform (300ms)
}

// Close modal on click outside
modal.addEventListener('click', (e) => {
  if(e.target === modal) closeProjectModal();
});

// Close modal with ESC key
document.addEventListener('keydown', (e) => {
  if(e.key === 'Escape' && !modal.classList.contains('opacity-0')) {
    closeProjectModal();
  }
});
</script>

    <script>
        const certificates = <?php echo json_encode($certificates); ?>;
        const certModal = document.getElementById('cert-modal');
        const certModalContent = certModal.querySelector('div');
        const certModalTitle = document.getElementById('cert-modal-title');
        const certModalIssuer = document.getElementById('cert-modal-issuer');
        const certModalYear = document.getElementById('cert-modal-year');
        const certModalLink = document.getElementById('cert-modal-link');

        function openCertModal(index) {
        const cert = certificates[index];
        certModalTitle.textContent = cert.title;
        certModalIssuer.textContent = cert.issuer;
        certModalYear.textContent = cert.year;
        certModalLink.href = cert.link ?? "#";

        certModal.classList.remove('opacity-0', 'pointer-events-none');
        setTimeout(() => {
            certModalContent.classList.remove('scale-95');
            certModalContent.classList.add('scale-100');
        }, 10);
        }

        function closeCertModal() {
        certModalContent.classList.remove('scale-100');
        certModalContent.classList.add('scale-95');

        setTimeout(() => {
            certModal.classList.add('opacity-0');
            setTimeout(() => certModal.classList.add('pointer-events-none'), 10);
        }, 300);
        }

        // Close modal on click outside
        certModal.addEventListener('click', (e) => {
        if(e.target === certModal) closeCertModal();
        });

        // Close modal with ESC key
        document.addEventListener('keydown', (e) => {
        if(e.key === 'Escape' && !certModal.classList.contains('opacity-0')) {
            closeCertModal();
        }
        });
    </script>

    <script>

    </script>

</body>
</html>