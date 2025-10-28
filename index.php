<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dexter Mekemlong - Junior Cybersécurité</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Variables et reset */
        :root {
            --primary-color: #1a1a2e;
            --secondary-color: #0f3460;
            --accent-color: #e94560;
            --dark-color: #16213e;
            --light-color: #f5f5f5;
            --text-color: #333;
            --transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.7;
            font-family: 'Raleway', sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
        }

        /* Effet de particules en arrière-plan */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(26, 26, 46, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        nav.scrolled {
            padding: 15px 50px;
            background-color: rgba(26, 26, 46, 0.95);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--light-color);
            display: flex;
            align-items: center;
        }

        .logo span {
            color: var(--accent-color);
            margin-left: 5px;
        }

        .logo i {
            margin-right: 10px;
            color: var(--accent-color);
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--light-color);
            font-weight: 500;
            position: relative;
            transition: var(--transition);
            padding: 5px 0;
        }

        .nav-links a:hover {
            color: var(--accent-color);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent-color);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .menu-toggle {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: white;
        }

        /* Sections générales */
        section {
            padding: 120px 50px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .section-title {
            font-size: 3rem;
            margin-bottom: 60px;
            text-align: center;
            position: relative;
            color: var(--primary-color);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
            border-radius: 2px;
        }

        /* Accueil */
        #accueil {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        #accueil::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.05"><polygon fill="white" points="0,1000 1000,0 1000,1000"/></svg>');
            background-size: cover;
        }

        .accueil-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .accueil-text h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            color: white;
            line-height: 1.1;
        }

        .accueil-text h1 span {
            color: var(--accent-color);
            display: block;
        }

        .accueil-text .typing {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #ddd;
            min-height: 60px;
        }

        .accueil-text .typing span {
            color: var(--accent-color);
        }

        .btn-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 32px;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            z-index: -1;
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(233, 69, 96, 0.4);
        }

        .btn:hover::before {
            width: 100%;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--accent-color);
        }

        .btn-outline:hover {
            background-color: var(--accent-color);
        }

        .accueil-image {
            position: relative;
            text-align: center;
        }

        .profile-img-container {
            position: relative;
            display: inline-block;
        }

        .profile-img {
            width: 100%;
            max-width: 400px;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: morphing 10s ease-in-out infinite;
            border: 5px solid var(--accent-color);
            position: relative;
            z-index: 2;
        }

        @keyframes morphing {
            0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            25% { border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%; }
            50% { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
            75% { border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%; }
            100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        .floating-element {
            position: absolute;
            background: rgba(233, 69, 96, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 40%;
            left: 85%;
            animation-delay: 4s;
        }

        .floating-element:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 15%;
            animation-delay: 6s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, 15px) rotate(90deg); }
            50% { transform: translate(20px, 5px) rotate(180deg); }
            75% { transform: translate(5px, 20px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        /* À propos */
        #apropos {
            background-color: white;
            position: relative;
        }

        .apropos-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .profile-pic {
            width: 50%;
            max-width: 300px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .profile-pic:hover {
            transform: scale(1.03);
            box-shadow: var(--shadow-hover);
        }

        .apropos-text h3 {
            margin-top: 25px;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-size: 1.5rem;
            position: relative;
            padding-left: 15px;
        }

        .apropos-text h3::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, var(--secondary-color), var(--accent-color));
            border-radius: 2px;
        }

        .apropos-text p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: var(--text-color);
        }

        .apropos-text ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .apropos-text li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 20px;
        }

        .apropos-text li::before {
            content: '▸';
            position: absolute;
            left: 0;
            color: var(--accent-color);
        }

        /* Compétences */
        #competences {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
        }

        .competences-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .competence-category {
            margin-bottom: 50px;
        }

        .competence-category h3 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--primary-color);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
            display: inline-block;
        }

        .competence-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .competence-item {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--secondary-color);
            position: relative;
            overflow: hidden;
        }

        .competence-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 52, 96, 0.05) 0%, rgba(233, 69, 96, 0.05) 100%);
            z-index: 0;
            opacity: 0;
            transition: var(--transition);
        }

        .competence-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .competence-item:hover::before {
            opacity: 1;
        }

        .competence-item ul {
            margin-left: 20px;
            position: relative;
            z-index: 1;
        }

        .competence-item li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 15px;
        }

        .competence-item li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--accent-color);
            font-weight: bold;
        }

        /* Certifications & CV */
        #certifications {
            background-color: white;
            position: relative;
        }

        .certifications-container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .certif-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .certif-card {
            background-color: var(--light-color);
            padding: 40px 25px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 4px solid var(--secondary-color);
            position: relative;
            overflow: hidden;
        }

        .certif-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);
            opacity: 0;
            transition: var(--transition);
            z-index: 0;
        }

        .certif-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .certif-card:hover::before {
            opacity: 0.1;
        }

        .certif-card h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--primary-color);
            position: relative;
            z-index: 1;
        }

        .certif-card p {
            color: var(--text-color);
            position: relative;
            z-index: 1;
        }

        .certif-card i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--accent-color);
            position: relative;
            z-index: 1;
        }

        .btn-cv {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 45px;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(15, 52, 96, 0.3);
        }

        .btn-cv:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(15, 52, 96, 0.4);
        }

        .btn-cv i {
            margin-right: 10px;
        }

        /* Projets */
        #projets {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
        }

        .projets-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
        }

        .projet-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 4px solid var(--secondary-color);
            position: relative;
        }

        .projet-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-hover);
        }

        .projet-img {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        .projet-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: var(--transition);
            background-color: white;
        }

        .projet-img:hover img {
            transform: scale(1.05);
        }

        /* Carousel pour le projet Phishing */
        .projet-img.carousel {
            position: relative;
        }

        .carousel-images {
            position: relative;
            height: 100%;
        }

        .carousel-images img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            opacity: 0;
            transition: opacity 0.5s ease;
            background-color: white;
        }

        .carousel-images img.active {
            opacity: 1;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            z-index: 10;
            transition: var(--transition);
        }

        .carousel-btn:hover {
            background: rgba(0, 0, 0, 0.7);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-btn.prev {
            left: 15px;
        }

        .carousel-btn.next {
            right: 15px;
        }

        .carousel-dots {
            position: absolute;
            bottom: 15px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 10;
        }

        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .carousel-dot.active {
            background: white;
            transform: scale(1.2);
        }

        .projet-info {
            padding: 25px;
        }

        .projet-info h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .projet-info p {
            color: var(--text-color);
            margin-bottom: 20px;
        }

        .projet-info ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .projet-info li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 15px;
        }

        .projet-info li::before {
            content: '▸';
            position: absolute;
            left: 0;
            color: var(--accent-color);
        }

        .projet-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .tag {
            background-color: var(--secondary-color);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .tag:hover {
            background-color: var(--accent-color);
            transform: translateY(-2px);
        }

        /* Contact */
        #contact {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            color: white;
            position: relative;
        }

        #contact::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.03"><polygon fill="white" points="0,0 1000,1000 0,1000"/></svg>');
            background-size: cover;
        }

        #contact .section-title {
            color: white;
        }

        #contact .section-title::after {
            background: linear-gradient(90deg, var(--accent-color), white);
        }

        .contact-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            position: relative;
            z-index: 1;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .contact-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(10px);
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            background: rgba(233, 69, 96, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent-color);
            transition: var(--transition);
        }

        .contact-item:hover .contact-icon {
            background: rgba(233, 69, 96, 0.2);
            transform: scale(1.1);
        }

        .contact-text h3 {
            margin-bottom: 5px;
            color: white;
        }

        .contact-text a {
            color: #ddd;
            text-decoration: none;
            transition: var(--transition);
        }

        .contact-text a:hover {
            color: var(--accent-color);
        }

        .contact-form {
            display: grid;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 10px;
            font-weight: 500;
            color: white;
        }

        .form-group input,
        .form-group textarea {
            padding: 15px 20px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.3);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #ccc;
        }

        /* Messages d'alerte */
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
            border: 1px solid #2ecc71;
        }

        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid #e74c3c;
        }

        /* Footer */
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 70px 50px 30px;
            text-align: center;
            position: relative;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 40px 0;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .social-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);
            opacity: 0;
            transition: var(--transition);
        }

        .social-links a:hover {
            transform: translateY(-5px);
        }

        .social-links a:hover::before {
            opacity: 1;
        }

        .social-links a i {
            position: relative;
            z-index: 1;
        }

        .copyright {
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Image de secours */
        .fallback-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .fallback-image i {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .accueil-text h1 {
                font-size: 3.5rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 992px) {
            .accueil-content,
            .apropos-content,
            .contact-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .accueil-text h1 {
                font-size: 3rem;
            }
            
            .projet-img {
                height: 250px;
            }
            
            .nav-links {
                position: fixed;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: var(--dark-color);
                flex-direction: column;
                align-items: center;
                padding: 20px 0;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
                transform: translateY(-150%);
                transition: var(--transition);
            }

            .nav-links.active {
                transform: translateY(0);
            }

            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            section {
                padding: 100px 30px;
            }

            nav {
                padding: 15px 30px;
            }

            .section-title {
                font-size: 2.2rem;
            }
            
            .projet-img {
                height: 200px;
            }
            
            .btn-container {
                justify-content: center;
            }
            
            .accueil-text h1 {
                font-size: 2.5rem;
            }
            
            .typing {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            section {
                padding: 80px 20px;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .accueil-text h1 {
                font-size: 2rem;
            }
            
            .typing {
                font-size: 1.2rem;
            }
            
            .btn {
                padding: 12px 25px;
                font-size: 0.9rem;
            }
            
            .projets-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Effet de particules -->
    <div id="particles-js"></div>

    <!-- Navigation -->
    <nav id="navbar">
        <div class="logo">
            <i class="fas fa-user-secret"></i>Dexter <span>Mekemlong</span>
        </div>
        <div class="nav-links" id="navLinks">
            <a href="#accueil">Accueil</a>
            <a href="#apropos">À propos</a>
            <a href="#competences">Compétences</a>
            <a href="#certifications">Certifications</a>
            <a href="#projets">Projets</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>
    </nav>

    <!-- Section Accueil -->
    <section id="accueil">
        <div class="accueil-content">
            <div class="accueil-text fade-in">
                <h1>Dexter <span>Mekemlong</span></h1>
                <div class="typing">Je suis <span class="typed-text"></span><span class="cursor">&nbsp;</span></div>
                <p>Étudiant en 5ème année de Cybersécurité, passionné par la sécurité offensive, le développement web et l'administration réseau.</p>
                <div class="btn-container">
                    <a href="#projets" class="btn"><i class="fas fa-laptop-code"></i> Voir mes projets</a>
                    <a href="#contact" class="btn btn-outline"><i class="fas fa-paper-plane"></i> Me contacter</a>
                </div>
            </div>
            <div class="accueil-image fade-in">
                <div class="profile-img-container">
                    <div class="floating-elements">
                        <div class="floating-element"></div>
                        <div class="floating-element"></div>
                        <div class="floating-element"></div>
                        <div class="floating-element"></div>
                    </div>
                    <img src="src/img.png" alt="Photo de Dexter Mekemlong" class="profile-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="fallback-image" style="display:none;">
                        <i class="fas fa-user"></i>
                        <p>Photo de profil</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section À propos -->
    <section id="apropos">
        <h2 class="section-title">À propos de moi</h2>
        <div class="apropos-content">
            <div class="apropos-image fade-in">
                <img src="src/img.png" alt="Photo de Dexter Mekemlong" class="profile-pic" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="fallback-image" style="display:none;">
                    <i class="fas fa-user"></i>
                    <p>Photo de profil</p>
                </div>
            </div>
            <div class="apropos-text fade-in">
                <p>Je suis <strong>Dexter Mekemlong</strong>, passionné par la cybersécurité, le développement web et l'administration des réseaux.</p>
                
                <h3>Mon parcours</h3>
                <p>Étudiant en informatique, spécialisé en cybersécurité offensive tout en développant des compétences solides en développement web et en gestion de systèmes réseau. J'expérimente sur des plateformes comme <strong>TryHackMe</strong> et <strong>Hack The Box</strong>.</p>

                <h3>Mes objectifs</h3>
                <p>À moyen terme, je souhaite devenir <strong>Pentester certifié</strong> et contribuer à la protection des systèmes d'information. Je développe également mes projets web pour allier sécurité et innovation.</p>
            </div>
        </div>
    </section>

    <!-- Section Compétences -->
    <section id="competences">
        <h2 class="section-title">Mes Compétences</h2>
        <div class="competences-container">
            <div class="competence-category fade-in">
                <h3>Cybersécurité Offensive</h3>
                <div class="competence-list">
                    <div class="competence-item">
                        <ul>
                            <li>Tests d'intrusion (Pentesting)</li>
                            <li>Analyse de vulnérabilités</li>
                            <li>Ingénierie sociale</li>
                            <li>Exploitation de failles</li>
                            <li>Outils : Nmap, Metasploit, Burp Suite, Wireshark</li>
                            <li>Enum4linux, CrackMapExec</li>
                            <li>Exploitation Android, Reverse Shell</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="competence-category fade-in">
                <h3>Développement Web</h3>
                <div class="competence-list">
                    <div class="competence-item">
                        <ul>
                            <li>HTML, CSS, JavaScript en cours d'apprentissage</li>
                            <li>PHP, MySQL</li>
                            <li>Frameworks : Bootstrap, jQuery en cours d'apprentissage</li>
                            <li>Frontend & Backend</li>
                            <li>Sites web responsives</li>
                            <li>Intégration d'API</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="competence-category fade-in">
                <h3>Réseaux & Systèmes</h3>
                <div class="competence-list">
                    <div class="competence-item">
                        <ul>
                            <li>pfSense, Cisco Packet Tracer</li>
                            <li>Linux (Ubuntu, Kali), Windows Server en cours d'apprentissage</li>
                            <li>DHCP, DNS, VLAN, Routage</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Certifications & CV -->
    <section id="certifications">
        <h2 class="section-title">Certifications & CV</h2>
        <div class="certifications-container">
            <div class="certif-grid">
                <article class="certif-card fade-in">
                    <i class="fas fa-shield-alt"></i>
                    <h3>eJPT</h3>
                    <p>Junior Penetration Tester</p>
                </article>
                <article class="certif-card fade-in">
                    <i class="fas fa-bug"></i>
                    <h3>TryHackMe</h3>
                    <p>Cybersécurité Offensive</p>
                </article>
            </div>
            <a href="document/cv_dexter.pdf" download class="btn-cv fade-in"><i class="fas fa-download"></i> Télécharger mon CV</a>
        </div>
    </section>

    <!-- Section Projets -->
    <section id="projets">
        <h2 class="section-title">Mes Projets</h2>
        <div class="projets-container">
            <!-- Projet Phishing avec carousel -->
            <div class="projet-card fade-in">
                <div class="projet-img carousel">
                    <div class="carousel-images">
                        <!-- Test de différentes extensions possibles -->
                        <img src="src/cap1.png" >alt="Serveur Flask démarré - Projet Phishing" class="active" onerror="tryNextExtension(this, 'PNG')">
                        <img src="src/cap2.png"> alt="Page de connexion factice - Projet Phishing" onerror="tryNextExtension(this, 'PNG')">
                        <img src="src/cap3.png" >alt="Page de redirection après connexion - Projet Phishing" onerror="tryNextExtension(this, 'PNG')">
                        <img src="src/cap4.png" >alt="Logs du serveur avec identifiants capturés - Projet Phishing" onerror="tryNextExtension(this, 'PNG')">
                    </div>
                    <button class="carousel-btn prev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn next">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="carousel-dots">
                        <button class="carousel-dot active" data-index="0"></button>
                        <button class="carousel-dot" data-index="1"></button>
                        <button class="carousel-dot" data-index="2"></button>
                        <button class="carousel-dot" data-index="3"></button>
                    </div>
                </div>
                <div class="projet-info">
                    <h3>Campagne de Phishing Éducative</h3>
                    <p>Mise en place d'une campagne de phishing contrôlée pour sensibiliser aux risques d'ingénierie sociale et tester les mesures de sécurité.</p>
                    <ul>
                        <li><strong>Objectif</strong> : Évaluer la vulnérabilité aux attaques de phishing et former les utilisateurs</li>
                        <li><strong>Techniques</strong> : Création de pages de connexion factices, envoi d'emails d'hameçonnage, capture et analyse des logs</li>
                        <li><strong>Outils</strong> : Flask (Python), HTML/CSS, serveur web local</li>
                        <li><strong>Résultats</strong> : Capture réussie des identifiants de test et démonstration de l'efficacité des attaques par phishing</li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Cybersécurité</div>
                        <div class="tag">Ingénierie Sociale</div>
                        <div class="tag">Python/Flask</div>
                        <div class="tag">Test d'intrusion</div>
                    </div>
                </div>
            </div>
            
            <div class="projet-card fade-in">
                <div class="projet-img">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="projet-info">
                    <h3>Projet Pentesting Web</h3>
                    <li><p>Tests d'intrusion sur des applications web pour identifier et exploiter des vulnérabilités.</p></li>
                    <li><p>Superviser des infrastructures complexes et critiques</p></li>
                    <li><p>Mettre en œuvre des architectures haute disponibilité</p></li>
                    <li><p>Analyser les vulnérabilités et gérer les incidents de sécurité</p></li>   
                    <ul>
                        <li><strong>Outils utilisés</strong> : Nmap, Burp Suite, Metasploit, OWASP top 10, OWASP ZAP</li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Cybersécurité</div>
                        <div class="tag">Pentesting</div>
                    </div>
                </div>
            </div>
            
            <div class="projet-card fade-in">
                <div class="projet-img">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="projet-info">
                    <h3>Site Web Personnel</h3>
                    <p>Développement d'un site personnel pour présenter mes projets et compétences.</p>
                    <ul>
                        <li><p>Automatiser des processus via scripting ou DevOps</p></li>
                        <li><strong>Technologies</strong> : HTML, CSS, JavaScript, Docker, Kubernetest, </li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Développement Web</div>
                        <div class="tag">Portfolio</div>
                    </div>
                </div>
            </div>
            
            <div class="projet-card fade-in">
                <div class="projet-img">
                    <i class="fas fa-network-wired"></i>
                    <div class="carousel-images">
                        <!-- Test de différentes extensions possibles -->
                    <img src="src/res.png" >
                        
                    </div>
                </div>
                <div class="projet-info">

                    <h3>Configuration Réseau avec pfSense</h3>
                    <p>Mise en place d'un pare-feu et de routage sécurisé sur un LAN virtuel.</p>
                    <ul>
                        <li><strong>Outils utilisés</strong> : pfSense, Cisco Packet Tracer</li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Réseaux</div>
                        <div class="tag">Sécurité</div>
                    </div>
                </div>
            </div>
            
            <div class="projet-card fade-in">
                <div class="projet-img">
                    <i class="fas fa-search"></i>
                </div>
                <div class="projet-info">
                    <h3>Scan SMB & Énumération avancée</h3>
                    <p>Analyse réseau via Nmap, Enum4linux et CrackMapExec pour détecter des failles SMB.</p>
                    <ul>
                        <li><strong>Outils utilisés</strong> : Nmap, Enum4linux, CrackMapExec</li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Cybersécurité</div>
                        <div class="tag">Énumération</div>
                    </div>
                </div>
            </div>
            
            <div class="projet-card fade-in">
                <div class="projet-img">
                    <i class="fas fa-running"></i>
                </div>
                <div class="projet-info">
                    <h3>Site Web Athlevo</h3>
                    <p>Création d'un site vitrine responsive en HTML, CSS et JS pour une marque sportive fictive.</p>
                    <ul>
                        <li><strong>Technologies</strong> : HTML, CSS, JavaScript, Responsive Design</li>
                    </ul>
                    <div class="projet-tags">
                        <div class="tag">Développement Web</div>
                        <div class="tag">Responsive</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section id="contact">
        <h2 class="section-title">Contactez-moi</h2>
        <div class="contact-container">
            <div class="contact-info fade-in">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Email</h3>
                        <a href="mailto:mekemlongdexter003@gmail.com">mekemlongdexter003@gmail.com</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </div>
                    <div class="contact-text">
                        <h3>LinkedIn</h3>
                        <a href="https://www.linkedin.com/in/dexter-mekemlong-380b72377/" target="_blank">linkedin.com/in/dexter-mekemlong</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-github"></i>
                    </div>
                    <div class="contact-text">
                        <h3>GitHub</h3>
                        <a href="https://github.com/rolanddexter1/vercel2" target="_blank">github.com/DexterMekemlong</a>
                    </div>
                </div>
            </div>
            <form class="contact-form fade-in" id="contactForm">
                <div id="formMessages"></div>
                <div class="form-group">
                    <label for="name">Nom</label>
                    <input type="text" id="name" name="name" placeholder="Votre nom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Votre email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Votre message" required></textarea>
                </div>
                <button type="submit" class="btn" id="submitBtn"><i class="fas fa-paper-plane"></i> Envoyer</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="social-links">
                <a href="https://www.linkedin.com/in/dexter-mekemlong-380b72377/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://github.com/rolanddexter1/vercel2" target="_blank"><i class="fab fa-github"></i></a>
                <a href="mailto:mekemlongdexter003@gmail.com"><i class="fas fa-envelope"></i></a>
            </div>
            <p class="copyright">© 2023 Dexter Mekemlong. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        // Initialisation des particules
        document.addEventListener('DOMContentLoaded', function() {
            particlesJS('particles-js', {
                particles: {
                    number: { value: 80, density: { enable: true, value_area: 800 } },
                    color: { value: "#e94560" },
                    shape: { type: "circle" },
                    opacity: { value: 0.5, random: true },
                    size: { value: 3, random: true },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: "#0f3460",
                        opacity: 0.4,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 2,
                        direction: "none",
                        random: true,
                        straight: false,
                        out_mode: "out",
                        bounce: false
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: { enable: true, mode: "repulse" },
                        onclick: { enable: true, mode: "push" },
                        resize: true
                    }
                },
                retina_detect: true
            });
        });

        // Navigation scroll
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Menu mobile
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        // Animation au défilement
        const fadeElements = document.querySelectorAll('.fade-in');

        const fadeInOnScroll = function() {
            fadeElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        };

        window.addEventListener('scroll', fadeInOnScroll);
        // Initial check on page load
        fadeInOnScroll();

        // Smooth scroll pour les liens de navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 70,
                        behavior: 'smooth'
                    });
                    
                    // Fermer le menu mobile après clic
                    navLinks.classList.remove('active');
                }
            });
        });

        // Carousel pour le projet Phishing
        document.addEventListener('DOMContentLoaded', function() {
            const carousels = document.querySelectorAll('.carousel');
            
            carousels.forEach(carousel => {
                const images = carousel.querySelectorAll('.carousel-images img');
                const prevBtn = carousel.querySelector('.carousel-btn.prev');
                const nextBtn = carousel.querySelector('.carousel-btn.next');
                const dots = carousel.querySelectorAll('.carousel-dot');
                let currentIndex = 0;
                
                function showImage(index) {
                    images.forEach(img => img.classList.remove('active'));
                    dots.forEach(dot => dot.classList.remove('active'));
                    
                    images[index].classList.add('active');
                    dots[index].classList.add('active');
                    currentIndex = index;
                }
                
                prevBtn.addEventListener('click', () => {
                    let newIndex = currentIndex - 1;
                    if (newIndex < 0) newIndex = images.length - 1;
                    showImage(newIndex);
                });
                
                nextBtn.addEventListener('click', () => {
                    let newIndex = currentIndex + 1;
                    if (newIndex >= images.length) newIndex = 0;
                    showImage(newIndex);
                });
                
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        showImage(index);
                    });
                });
                
                // Auto-rotation du carousel
                setInterval(() => {
                    let newIndex = currentIndex + 1;
                    if (newIndex >= images.length) newIndex = 0;
                    showImage(newIndex);
                }, 5000);
            });
        });

        // Fonction pour essayer différentes extensions d'image
        function tryNextExtension(imgElement, altExtension) {
            const src = imgElement.src;
            const baseSrc = src.substring(0, src.lastIndexOf('.'));
            
            // Essayer l'extension alternative
            if (src.endsWith('.png')) {
                imgElement.src = baseSrc + '.' + altExtension.toLowerCase();
            } else if (src.endsWith('.PNG')) {
                imgElement.src = baseSrc + '.png';
            }
            
            // Si l'image échoue encore, afficher une image de secours
            imgElement.onerror = function() {
                const fallback = document.createElement('div');
                fallback.className = 'fallback-image';
                fallback.innerHTML = '<i class="fas fa-image"></i><p>Image non disponible</p>';
                imgElement.parentNode.appendChild(fallback);
                imgElement.style.display = 'none';
            };
        }

        // Effet de texte tapé à la machine
        const typedTextSpan = document.querySelector(".typed-text");
        const cursorSpan = document.querySelector(".cursor");

        const textArray = ["Junior en Cybersécurité", "Développeur Web", "Pentester", "Administrateur Réseau"];
        const typingDelay = 100;
        const erasingDelay = 50;
        const newTextDelay = 1500;
        let textArrayIndex = 0;
        let charIndex = 0;

        function type() {
            if (charIndex < textArray[textArrayIndex].length) {
                if(!cursorSpan.classList.contains("typing")) cursorSpan.classList.add("typing");
                typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
                charIndex++;
                setTimeout(type, typingDelay);
            } 
            else {
                cursorSpan.classList.remove("typing");
                setTimeout(erase, newTextDelay);
            }
        }

        function erase() {
            if (charIndex > 0) {
                if(!cursorSpan.classList.contains("typing")) cursorSpan.classList.add("typing");
                typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex-1);
                charIndex--;
                setTimeout(erase, erasingDelay);
            } 
            else {
                cursorSpan.classList.remove("typing");
                textArrayIndex++;
                if(textArrayIndex>=textArray.length) textArrayIndex=0;
                setTimeout(type, typingDelay + 1100);
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            if(textArray.length) setTimeout(type, newTextDelay + 250);
        });

        // Gestion du formulaire de contact avec AJAX
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            const formMessages = document.getElementById('formMessages');
            
            // Afficher un indicateur de chargement
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi en cours...';
            submitBtn.disabled = true;
            
            // Effacer les messages précédents
            formMessages.innerHTML = '';
            
            fetch('traitement_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.includes('succès')) {
                    formMessages.innerHTML = '<div class="alert alert-success">Message envoyé avec succès ! Je vous répondrai dans les plus brefs délais.</div>';
                    this.reset();
                } else {
                    formMessages.innerHTML = '<div class="alert alert-error">Une erreur est survenue. Veuillez réessayer.</div>';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                formMessages.innerHTML = '<div class="alert alert-error">Une erreur est survenue lors de l\'envoi du message.</div>';
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Scroll to messages
                formMessages.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    </script>
</body>
</html>