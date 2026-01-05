<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DonasiCare - Sistem Manajemen Donasi & Penggalangan Dana</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://img.icons8.com/color/96/000000/charity.png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Montserrat:wght@400;600;700;800&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- CSS Styles -->
    <style>
        :root {
            --primary-1: #4361ee;
            --primary-2: #3a56d4;
            --secondary-1: #7209b7;
            --secondary-2: #560bad;
            --accent-1: #f72585;
            --accent-2: #b5179e;
            --success: #4cc9f0;
            --warning: #f8961e;
            --light-1: #f8f9fa;
            --light-2: #e9ecef;
            --dark-1: #212529;
            --dark-2: #343a40;
            --gradient-1: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            --gradient-2: linear-gradient(135deg, #f72585 0%, #b5179e 50%, #7209b7 100%);
            --gradient-3: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            --gradient-4: linear-gradient(135deg, #f8961e 0%, #f72585 100%);
            --shadow-1: 0 10px 20px rgba(0, 0, 0, 0.1);
            --shadow-2: 0 15px 30px rgba(0, 0, 0, 0.15);
            --shadow-3: 0 20px 40px rgba(0, 0, 0, 0.2);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito', sans-serif;
            line-height: 1.7;
            color: var(--dark-1);
            background-color: #fefefe;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 10% 20%, rgba(67, 97, 238, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(242, 202, 239, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 50% 50%, rgba(114, 9, 183, 0.05) 0%, transparent 20%);
            z-index: -1;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 3.5rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 2.8rem;
            color: var(--primary-2);
            position: relative;
            display: inline-block;
        }

        h3 {
            font-size: 1.8rem;
            color: var(--secondary-1);
        }

        p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            color: var(--dark-2);
        }

        .container {
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .section-title h2 {
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: var(--gradient-2);
            border-radius: 5px;
        }

        .section-title p {
            max-width: 700px;
            margin: 2rem auto 0;
            font-size: 1.2rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 32px;
            border: none;
            border-radius: 50px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-1);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2);
        }

        .btn-secondary {
            background: var(--gradient-4);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-1);
            border: 3px solid var(--primary-1);
        }

        .btn-outline:hover {
            background: var(--gradient-1);
            color: white;
            transform: translateY(-5px);
            box-shadow: var(--shadow-2);
        }

        /* Header & Navigation */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            transition: var(--transition);
        }

        header.scrolled {
            padding: 5px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            transition: var(--transition);
        }

        .logo {
            display: flex;
            align-items: center;
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-1);
            text-decoration: none;
        }

        .logo-icon {
            margin-right: 10px;
            font-size: 2.5rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-1);
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            padding: 5px 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--gradient-2);
            transition: width 0.3s;
            border-radius: 2px;
        }

        .nav-links a:hover {
            color: var(--primary-1);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            background: var(--gradient-1);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 10px;
            font-size: 1.5rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .mobile-menu-btn:hover {
            transform: rotate(90deg);
        }

        /* Hero Section */
        .hero {
            padding: 160px 0 100px;
            background: 
                radial-gradient(circle at 20% 80%, rgba(67, 97, 238, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(247, 37, 133, 0.1) 0%, transparent 40%),
                linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1551836026-d5c2c5af78e4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.15;
            z-index: 0;
        }

        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }

        .hero-text {
            flex: 1;
            padding-right: 50px;
        }

        .hero-text p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            color: var(--dark-2);
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
        }

        .stats {
            display: flex;
            gap: 40px;
            margin-top: 30px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow-1);
            transition: var(--transition);
            min-width: 150px;
        }

        .stat-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-2);
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            display: block;
            background: var(--gradient-2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--dark-2);
            font-weight: 600;
        }

        .hero-image {
            flex: 1;
            position: relative;
        }

        .floating-image {
            position: relative;
            width: 100%;
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-3);
            transform: perspective(1000px) rotateY(-10deg);
            transition: var(--transition);
        }

        .floating-image:hover {
            transform: perspective(1000px) rotateY(0deg);
        }

        .floating-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
        }

        .features .container {
            position: relative;
            z-index: 1;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: var(--shadow-1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 5px solid transparent;
        }

        .feature-card:nth-child(1) {
            border-top-color: #4361ee;
        }

        .feature-card:nth-child(2) {
            border-top-color: #7209b7;
        }

        .feature-card:nth-child(3) {
            border-top-color: #f72585;
        }

        .feature-card:nth-child(4) {
            border-top-color: #4cc9f0;
        }

        .feature-card:nth-child(5) {
            border-top-color: #f8961e;
        }

        .feature-card:nth-child(6) {
            border-top-color: #3a0ca3;
        }

        .feature-card:hover {
            transform: translateY(-20px);
            box-shadow: var(--shadow-3);
        }

        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: inline-block;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .feature-card h3 {
            margin-bottom: 15px;
            font-size: 1.6rem;
        }

        /* How It Works Section */
        .how-it-works {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }

        .steps-container {
            position: relative;
            margin-top: 50px;
        }

        .steps-line {
            position: absolute;
            top: 100px;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-1);
            z-index: 1;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }

        .step-number {
            width: 100px;
            height: 100px;
            background: white;
            border: 5px solid;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0 auto 30px;
            box-shadow: var(--shadow-2);
            transition: var(--transition);
        }

        .step:nth-child(1) .step-number {
            border-color: #4361ee;
            color: #4361ee;
        }

        .step:nth-child(2) .step-number {
            border-color: #7209b7;
            color: #7209b7;
        }

        .step:nth-child(3) .step-number {
            border-color: #f72585;
            color: #f72585;
        }

        .step:nth-child(4) .step-number {
            border-color: #4cc9f0;
            color: #4cc9f0;
        }

        .step:hover .step-number {
            transform: scale(1.1) rotate(10deg);
        }

        /* Campaigns Preview */
        .campaigns {
            padding: 100px 0;
            background: white;
        }

        .campaigns-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .campaign-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-1);
            transition: var(--transition);
            position: relative;
        }

        .campaign-card:hover {
            transform: translateY(-20px);
            box-shadow: var(--shadow-3);
        }

        .campaign-image {
            height: 220px;
            overflow: hidden;
        }

        .campaign-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .campaign-card:hover .campaign-image img {
            transform: scale(1.1);
        }

        .campaign-content {
            padding: 25px;
            position: relative;
        }

        .campaign-category {
            position: absolute;
            top: -15px;
            left: 25px;
            background: var(--gradient-2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .campaign-title {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--dark-1);
        }

        .campaign-description {
            color: var(--dark-2);
            margin-bottom: 20px;
            font-size: 1rem;
        }

        .progress-container {
            margin-bottom: 20px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .progress-bar {
            height: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            border-radius: 5px;
            background: var(--gradient-1);
        }

        .campaign-stats {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-1);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--dark-2);
        }

        /* Testimonials */
        .testimonials {
            padding: 100px 0;
            background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        .testimonials::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(67, 97, 238, 0.9);
        }

        .testimonials .container {
            position: relative;
            z-index: 1;
        }

        .testimonials .section-title h2,
        .testimonials .section-title p {
            color: white;
        }

        .testimonials-slider {
            max-width: 900px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--shadow-2);
            margin: 0 20px;
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 5rem;
            font-family: serif;
            color: var(--primary-1);
            opacity: 0.2;
        }

        .testimonial-content {
            font-size: 1.1rem;
            font-style: italic;
            margin-bottom: 25px;
            color: var(--dark-2);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            border: 3px solid var(--primary-1);
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            margin-bottom: 5px;
            color: var(--dark-1);
        }

        .author-info p {
            margin-bottom: 0;
            color: var(--dark-2);
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            background: var(--gradient-1);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1521791055366-0d553872125f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.1;
        }

        .cta .container {
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            color: white;
            font-size: 3.2rem;
            margin-bottom: 20px;
        }

        .cta p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto 40px;
        }

        .cta .btn {
            background: white;
            color: var(--primary-1);
            font-size: 1.2rem;
            padding: 20px 50px;
        }

        /* Footer */
        footer {
            background: var(--dark-1);
            color: white;
            padding: 80px 0 30px;
            position: relative;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 50px;
        }

        .footer-logo {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .footer-logo .logo-icon {
            font-size: 2.5rem;
            margin-right: 10px;
        }

        .footer-about p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 25px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--gradient-1);
            transform: translateY(-5px);
        }

        .footer-links h4, .footer-contact h4, .footer-newsletter h4 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h4::after, .footer-contact h4::after, .footer-newsletter h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gradient-2);
            border-radius: 2px;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }

        .footer-links a i {
            margin-right: 10px;
            width: 20px;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .contact-icon {
            margin-right: 15px;
            color: var(--accent-1);
            font-size: 1.2rem;
        }

        .contact-text {
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-form {
            display: flex;
            margin-top: 20px;
        }

        .newsletter-input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-family: 'Nunito', sans-serif;
        }

        .newsletter-btn {
            background: var(--gradient-1);
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            background: var(--gradient-2);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .float-animation {
            animation: float 5s ease-in-out infinite;
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            h1 { font-size: 3rem; }
            h2 { font-size: 2.5rem; }
        }

        @media (max-width: 992px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-text {
                padding-right: 0;
                margin-bottom: 50px;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .stats {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .steps {
                flex-direction: column;
                gap: 60px;
            }
            
            .steps-line {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                z-index: 999;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                margin: 15px 0;
            }
            
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            h1 { font-size: 2.5rem; }
            h2 { font-size: 2rem; }
            
            .floating-image {
                height: 400px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 140px 0 80px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                margin-bottom: 15px;
            }
            
            .stats {
                flex-direction: column;
                align-items: center;
            }
            
            .campaigns-grid {
                grid-template-columns: 1fr;
            }
            
            .testimonial-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header id="header">
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">
                    <i class="fas fa-hands-helping logo-icon"></i>
                    <span>DonasiCare</span>
                </a>
                
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-links" id="navLinks">
                    <li><a href="#home"><i class="fas fa-home"></i> Beranda</a></li>
                    <li><a href="#features"><i class="fas fa-star"></i> Fitur</a></li>
                    <li><a href="#how-it-works"><i class="fas fa-cogs"></i> Cara Kerja</a></li>
                    <li><a href="#campaigns"><i class="fas fa-hand-holding-heart"></i> Galang Dana</a></li>
                    <li><a href="#testimonials"><i class="fas fa-comments"></i> Testimoni</a></li>
                    <li><a href="#" class="btn btn-secondary"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text animate__animated animate__fadeInLeft">
                    <h1>Kelola Donasi & Galang Dana dengan <span style="color: #f72585;">Lebih Mudah</span></h1>
                    <p>Sistem informasi manajemen donasi terintegrasi untuk organisasi, yayasan, dan komunitas sosial. Transparan, akuntabel, dan efisien dengan teknologi terkini.</p>
                    <div class="hero-buttons">
                        <a href="#" class="btn btn-primary"><i class="fas fa-rocket"></i> Mulai Galang Dana</a>
                        <a href="#features" class="btn btn-outline"><i class="fas fa-play-circle"></i> Lihat Demo</a>
                    </div>
                    
                    <div class="stats">
                        <div class="stat-item float-animation">
                            <span class="stat-number" id="totalDonations">15.234</span>
                            <span class="stat-label">Donasi Terkumpul</span>
                        </div>
                        <div class="stat-item float-animation" style="animation-delay: 0.2s;">
                            <span class="stat-number" id="totalCampaigns">342</span>
                            <span class="stat-label">Program Aktif</span>
                        </div>
                        <div class="stat-item float-animation" style="animation-delay: 0.4s;">
                            <span class="stat-number" id="totalDonors">8.567</span>
                            <span class="stat-label">Donatur Aktif</span>
                        </div>
                    </div>
                </div>
                
                <div class="hero-image animate__animated animate__fadeInRight">
                    <div class="floating-image">
                        <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Sistem Manajemen Donasi">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Fitur Unggulan Sistem</h2>
                <p>Platform lengkap untuk mengelola semua kebutuhan donasi Anda dengan teknologi terkini</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card animate__animated">
                    <i class="fas fa-chart-line feature-icon"></i>
                    <h3>Dashboard Analitik Real-Time</h3>
                    <p>Pantau perkembangan donasi secara real-time dengan grafik interaktif dan laporan yang informatif.</p>
                </div>
                
                <div class="feature-card animate__animated">
                    <i class="fas fa-shield-alt feature-icon"></i>
                    <h3>Keamanan Transaksi Terbaik</h3>
                    <p>Sistem pembayaran terintegrasi dengan enkripsi end-to-end untuk keamanan transaksi donasi.</p>
                </div>
                
                <div class="feature-card animate__animated">
                    <i class="fas fa-mobile-alt feature-icon"></i>
                    <h3>Responsif Mobile First</h3>
                    <p>Akses dan kelola sistem donasi dari perangkat mobile dengan antarmuka yang optimal dan cepat.</p>
                </div>
                
                <div class="feature-card animate__animated">
                    <i class="fas fa-users feature-icon"></i>
                    <h3>Manajemen Donatur Cerdas</h3>
                    <p>Kelola data donatur, riwayat donasi, dan komunikasi dalam satu platform terpadu yang cerdas.</p>
                </div>
                
                <div class="feature-card animate__animated">
                    <i class="fas fa-file-invoice-dollar feature-icon"></i>
                    <h3>Laporan Otomatis Lengkap</h3>
                    <p>Generate laporan keuangan dan donasi secara otomatis dengan format yang siap digunakan untuk audit.</p>
                </div>
                
                <div class="feature-card animate__animated">
                    <i class="fas fa-plug feature-icon"></i>
                    <h3>Integrasi API Ekstensif</h3>
                    <p>Terhubung dengan platform pembayaran, media sosial, CRM, dan sistem eksternal lainnya dengan mudah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Cara Kerja Sistem</h2>
                <p>Langkah-langkah mudah menggunakan platform donasi kami</p>
            </div>
            
            <div class="steps-container">
                <div class="steps-line"></div>
                <div class="steps">
                    <div class="step animate__animated">
                        <div class="step-number">1</div>
                        <h3>Daftar Akun</h3>
                        <p>Registrasi sebagai organisasi atau individu yang akan menggalang dana dengan verifikasi cepat.</p>
                    </div>
                    
                    <div class="step animate__animated">
                        <div class="step-number">2</div>
                        <h3>Buat Program</h3>
                        <p>Buat program donasi dengan tujuan, target, dan informasi yang jelas serta transparan.</p>
                    </div>
                    
                    <div class="step animate__animated">
                        <div class="step-number">3</div>
                        <h3>Publikasikan</h3>
                        <p>Sebarkan program donasi melalui berbagai channel yang tersedia secara otomatis.</p>
                    </div>
                    
                    <div class="step animate__animated">
                        <div class="step-number">4</div>
                        <h3>Kelola Donasi</h3>
                        <p>Pantau dan kelola donasi yang masuk beserta laporan keuangannya secara real-time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Campaigns Preview -->
    <section class="campaigns" id="campaigns">
        <div class="container">
            <div class="section-title">
                <h2>Program Donasi Terbaru</h2>
                <p>Berbagai program donasi yang sedang berlangsung dan membutuhkan bantuan Anda</p>
            </div>
            
            <div class="campaigns-grid">
                <div class="campaign-card animate__animated">
                    <div class="campaign-image">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Bantu Pendidikan Anak Yatim">
                    </div>
                    <div class="campaign-content">
                        <div class="campaign-category">Pendidikan</div>
                        <h3 class="campaign-title">Bantu Pendidikan Anak Yatim</h3>
                        <p class="campaign-description">Mendukung biaya pendidikan anak yatim di seluruh Indonesia untuk masa depan yang lebih baik.</p>
                        
                        <div class="progress-container">
                            <div class="progress-info">
                                <span>Terkumpul: Rp 150 Juta</span>
                                <span>75%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress" style="width: 75%"></div>
                            </div>
                        </div>
                        
                        <div class="campaign-stats">
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div class="stat-label">Donatur</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">45</div>
                                <div class="stat-label">Hari Lagi</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="campaign-card animate__animated">
                    <div class="campaign-image">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Bangun Rumah Untuk Korban Bencana">
                    </div>
                    <div class="campaign-content">
                        <div class="campaign-category">Bencana Alam</div>
                        <h3 class="campaign-title">Bangun Rumah Untuk Korban Bencana</h3>
                        <p class="campaign-description">Membangun kembali rumah bagi keluarga yang kehilangan tempat tinggal akibat bencana alam.</p>
                        
                        <div class="progress-container">
                            <div class="progress-info">
                                <span>Terkumpul: Rp 80 Juta</span>
                                <span>40%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress" style="width: 40%"></div>
                            </div>
                        </div>
                        
                        <div class="campaign-stats">
                            <div class="stat">
                                <div class="stat-value">89</div>
                                <div class="stat-label">Donatur</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">22</div>
                                <div class="stat-label">Hari Lagi</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="campaign-card animate__animated">
                    <div class="campaign-image">
                        <img src="https://images.unsplash.com/photo-1559309106-ed14040fd35d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2067&q=80" alt="Program Makanan Gratis">
                    </div>
                    <div class="campaign-content">
                        <div class="campaign-category">Kemanusiaan</div>
                        <h3 class="campaign-title">Program Makanan Gratis</h3>
                        <p class="campaign-description">Menyediakan makanan bergizi untuk keluarga kurang mampu di daerah perkotaan.</p>
                        
                        <div class="progress-container">
                            <div class="progress-info">
                                <span>Terkumpul: Rp 45 Juta</span>
                                <span>90%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress" style="width: 90%"></div>
                            </div>
                        </div>
                        
                        <div class="campaign-stats">
                            <div class="stat">
                                <div class="stat-value">210</div>
                                <div class="stat-label">Donatur</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">5</div>
                                <div class="stat-label">Hari Lagi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 60px;">
                <a href="#" class="btn btn-primary"><i class="fas fa-list"></i> Lihat Semua Program</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Apa Kata Mereka</h2>
                <p>Testimoni dari organisasi yang telah menggunakan sistem kami</p>
            </div>
            
            <div class="testimonials-slider">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "Sistem DonasiCare telah mengubah cara kami mengelola donasi. Dashboard yang intuitif dan laporan otomatis membuat pekerjaan kami lebih efisien. Donatur juga merasa lebih percaya dengan transparansi yang kami berikan."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=987&q=80" alt="Andi Wijaya">
                        </div>
                        <div class="author-info">
                            <h4>AHMAD SAPUTRA</h4>
                            <p>Direktur Utama Donasi Care</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2 class="animate__animated animate__pulse animate__infinite">Siap Mengelola Donasi dengan Lebih Baik?</h2>
            <p class="animate__animated">Bergabunglah dengan ratusan organisasi yang telah menggunakan sistem kami untuk mengelola donasi secara transparan dan efisien. Dapatkan akses gratis 30 hari!</p>
            <a href="#" class="btn pulse-animation"><i class="fas fa-user-plus"></i> Daftar Sekarang - Gratis 30 Hari!</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="footer-logo">
                        <i class="fas fa-hands-helping logo-icon"></i>
                        <span>DonasiCare</span>
                    </div>
                    <p>Sistem informasi manajemen donasi dan penggalangan dana yang membantu organisasi mengelola program sosial dengan transparan dan akuntabel.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                        <li><a href="#features"><i class="fas fa-chevron-right"></i> Fitur</a></li>
                        <li><a href="#how-it-works"><i class="fas fa-chevron-right"></i> Cara Kerja</a></li>
                        <li><a href="#campaigns"><i class="fas fa-chevron-right"></i> Program Donasi</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Blog & Artikel</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Kebijakan Privasi</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h4>Kontak Kami</h4>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <div class="contact-text">Jl. Kemanusiaan No. 123, Jakarta Pusat, Indonesia</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone contact-icon"></i>
                        <div class="contact-text">+62 21 1234 5678</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <div class="contact-text">info@donasicare.id</div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock contact-icon"></i>
                        <div class="contact-text">Senin - Jumat: 08:00 - 17:00</div>
                    </div>
                </div>
                
                <div class="footer-newsletter">
                    <h4>Berlangganan Newsletter</h4>
                    <p>Dapatkan informasi terbaru tentang fitur, tips, dan program donasi langsung di email Anda.</p>
                    <div class="newsletter-form">
                        <input type="email" class="newsletter-input" placeholder="Email Anda">
                        <button class="newsletter-btn"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2026 DonasiCare - Sistem Informasi Manajemen Donasi dan Penggalangan Dana.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');
        
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileMenuBtn.innerHTML = navLinks.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
        
        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Animate elements on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.animate__animated');
            const windowHeight = window.innerHeight;
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                
                if (elementPosition < windowHeight - 100) {
                    element.classList.add('animate__fadeInUp');
                }
            });
        };
        
        // Initialize scroll animation
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
        
        // Animate stats counter
        const animateCounter = (elementId, targetValue, duration = 2000) => {
            const element = document.getElementById(elementId);
            if (!element) return;
            
            const startValue = 0;
            const increment = targetValue / (duration / 16);
            let currentValue = startValue;
            
            const timer = setInterval(() => {
                currentValue += increment;
                if (currentValue >= targetValue) {
                    element.textContent = targetValue.toLocaleString();
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(currentValue).toLocaleString();
                }
            }, 16);
        };
        
        // Initialize counter animation when page loads
        window.addEventListener('load', () => {
            setTimeout(() => {
                animateCounter('totalDonations', 15234);
                animateCounter('totalCampaigns', 342);
                animateCounter('totalDonors', 8567);
            }, 1000);
        });
        
        // Add hover effect to feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-20px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Add newsletter form submission
        const newsletterForm = document.querySelector('.newsletter-form');
        const newsletterInput = document.querySelector('.newsletter-input');
        const newsletterBtn = document.querySelector('.newsletter-btn');
        
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (newsletterInput.value && newsletterInput.value.includes('@')) {
                newsletterBtn.innerHTML = '<i class="fas fa-check"></i>';
                newsletterBtn.style.background = 'var(--success)';
                newsletterInput.value = '';
                
                setTimeout(() => {
                    newsletterBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
                    newsletterBtn.style.background = '';
                }, 2000);
            } else {
                newsletterInput.style.border = '2px solid var(--accent-1)';
                setTimeout(() => {
                    newsletterInput.style.border = '';
                }, 2000);
            }
        });
        
        // Add floating animation to stats
        const statItems = document.querySelectorAll('.stat-item');
        statItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
        });
        
        // Add parallax effect to features section
        window.addEventListener('scroll', () => {
            const featuresSection = document.querySelector('.features');
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            if (featuresSection) {
                featuresSection.style.backgroundPosition = `center ${rate}px`;
            }
        });
    </script>
</body>
</html>