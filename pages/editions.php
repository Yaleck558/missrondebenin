<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Éditions - Miss Ronde Bénin</title>
    <meta name="description" content="Revivez les moments forts des éditions précédentes de Miss Ronde Bénin. Découvrez nos lauréates, les galeries photos et les temps forts de chaque édition.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Bree+Serif&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <style>
        /* ========================================
           RESET & BASE STYLES
        ======================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --color-primary: #D4AF37;
            --color-primary-dark: #B8941F;
            --color-secondary: #1A1A1A;
            --color-accent: #8B4513;
            --color-light: #F5F5F5;
            --color-white: #FFFFFF;
            --color-text: #333333;
            --color-text-light: #666666;
            --font-primary: 'Lilita One', cursive;
            --font-secondary: 'Poppins', sans-serif;
            --font-serif: 'Bree Serif', serif;
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: var(--font-secondary);
            color: var(--color-text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        button {
            cursor: pointer;
            border: none;
            outline: none;
        }
        
        /* ========================================
           HEADER NAVIGATION
        ======================================== */
        header {
            background: var(--color-white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }
        
        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo {
            height: 70px;
            width: auto;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 2.5rem;
            align-items: center;
        }
        
        nav a {
            font-weight: 600;
            color: var(--color-text);
            transition: var(--transition);
            position: relative;
            padding: 0.5rem 0;
            font-size: 1.05rem;
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--color-primary);
            transition: var(--transition);
        }
        
        nav a:hover,
        nav a.active {
            color: var(--color-primary);
        }
        
        nav a:hover::after,
        nav a.active::after {
            width: 100%;
        }
        
        .menu-toggle {
            display: none;
            background: transparent;
            font-size: 1.8rem;
            color: var(--color-text);
        }
        
        .header-actions {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .btn-voter {
            background: var(--color-primary);
            color: var(--color-white);
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: 0 3px 10px rgba(212, 175, 55, 0.3);
        }
        
        .btn-voter:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        
        .btn-candidate {
            background: var(--color-secondary);
            color: var(--color-white);
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        
        .btn-candidate:hover {
            background: #000000;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        /* ========================================
           PAGE HERO
        ======================================== */
        .page-hero {
            position: relative;
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(26, 26, 26, 0.4) 100%),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><rect fill="%23f5f5f5" width="1200" height="800"/><circle cx="200" cy="200" r="150" fill="%23D4AF37" opacity="0.1"/><circle cx="1000" cy="600" r="200" fill="%238B4513" opacity="0.08"/></svg>') center/cover;
            overflow: hidden;
        }
        
        .page-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 50%);
        }
        
        .page-hero-content {
            position: relative;
            text-align: center;
            max-width: 900px;
            padding: 2rem;
            z-index: 2;
        }
        
        .page-hero h1 {
            font-family: var(--font-primary);
            font-size: 4.5rem;
            color: var(--color-secondary);
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }
        
        .page-hero-subtitle {
            font-size: 1.3rem;
            color: var(--color-text-light);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        /* ========================================
           CONTAINER & SECTIONS
        ======================================== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        section {
            padding: 7rem 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 5rem;
        }
        
        .section-subtitle {
            color: var(--color-primary);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        
        .section-title {
            font-family: var(--font-primary);
            font-size: 3.5rem;
            color: var(--color-secondary);
            margin-bottom: 2rem;
        }
        
        .section-description {
            font-size: 1.25rem;
            color: var(--color-text-light);
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            font-weight: 400;
        }
        
        /* ========================================
           EDITIONS HISTORY
        ======================================== */
        .editions-history {
            background: var(--color-white);
        }
        
        .edition-block {
            margin-bottom: 8rem;
        }
        
        .edition-block:last-child {
            margin-bottom: 0;
        }
        
        .edition-header {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }
        
        .edition-year {
            font-family: var(--font-primary);
            font-size: 5rem;
            color: var(--color-primary);
            opacity: 0.2;
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
        }
        
        .edition-title {
            font-family: var(--font-serif);
            font-size: 2.5rem;
            color: var(--color-secondary);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .edition-date {
            color: var(--color-text-light);
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .edition-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 3rem;
        }
        
        .edition-content.reverse {
            direction: rtl;
        }
        
        .edition-content.reverse > * {
            direction: ltr;
        }
        
        .edition-image-main {
            width: 100%;
            height: 500px;
            border-radius: 25px;
            object-fit: cover;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
            transition: var(--transition);
        }
        
        .edition-image-main:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.3);
        }
        
        .edition-text h3 {
            font-family: var(--font-serif);
            font-size: 2rem;
            color: var(--color-secondary);
            margin-bottom: 1.5rem;
        }
        
        .edition-text p {
            color: var(--color-text);
            line-height: 1.9;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }
        
        .winner-info {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            padding: 2.5rem;
            border-radius: 20px;
            color: var(--color-white);
            margin-top: 2rem;
        }
        
        .winner-info h4 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .winner-info h4 span {
            font-size: 2.5rem;
        }
        
        .winner-info p {
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 0;
        }
        
        .highlights {
            margin-top: 3rem;
        }
        
        .highlights h4 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-secondary);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .highlights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }
        
        .highlight-item {
            background: var(--color-light);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: var(--transition);
        }
        
        .highlight-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
        }
        
        .highlight-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .highlight-item h5 {
            font-size: 1.3rem;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .highlight-item p {
            color: var(--color-text-light);
            font-size: 0.95rem;
        }
        
        /* ========================================
           PHOTO GALLERY
        ======================================== */
        .photo-gallery {
            background: linear-gradient(135deg, var(--color-light) 0%, #FFFFFF 100%);
        }
        
        .gallery-container {
            margin-top: 3rem;
        }
        
        .edition-gallery {
            margin-bottom: 5rem;
        }
        
        .edition-gallery:last-child {
            margin-bottom: 0;
        }
        
        .edition-gallery h3 {
            font-family: var(--font-serif);
            font-size: 2.2rem;
            color: var(--color-secondary);
            margin-bottom: 2.5rem;
            text-align: center;
            position: relative;
        }
        
        .edition-gallery h3::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--color-primary);
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            aspect-ratio: 1;
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            padding: 2rem;
            transform: translateY(100%);
            transition: var(--transition);
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        
        .gallery-overlay p {
            color: var(--color-white);
            font-size: 1.05rem;
            font-weight: 600;
        }
        
        /* ========================================
           MOMENTS FORTS
        ======================================== */
        .moments-forts {
            background: linear-gradient(135deg, #1A1A1A 0%, #2C2C2C 100%);
            color: var(--color-white);
        }
        
        .moments-forts .section-title {
            color: var(--color-white);
        }
        
        .moments-forts .section-description {
            color: rgba(255,255,255,0.85);
        }
        
        .moments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .moment-card {
            background: rgba(255,255,255,0.05);
            border-radius: 25px;
            overflow: hidden;
            transition: var(--transition);
            border: 2px solid rgba(212, 175, 55, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .moment-card:hover {
            transform: translateY(-10px);
            border-color: var(--color-primary);
            box-shadow: 0 20px 50px rgba(212, 175, 55, 0.3);
        }
        
        .moment-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        
        .moment-content {
            padding: 2.5rem;
        }
        
        .moment-year {
            color: var(--color-primary);
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .moment-card h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-white);
            margin-bottom: 1.2rem;
        }
        
        .moment-card p {
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        /* ========================================
           STATISTIQUES
        ======================================== */
        .statistiques {
            background: var(--color-white);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 3rem;
            background: var(--color-light);
            border-radius: 20px;
            transition: var(--transition);
            border: 3px solid transparent;
        }
        
        .stat-card:hover {
            border-color: var(--color-primary);
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.2);
        }
        
        .stat-number {
            font-family: var(--font-primary);
            font-size: 4.5rem;
            color: var(--color-primary);
            margin-bottom: 1rem;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 1.3rem;
            color: var(--color-secondary);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-description {
            color: var(--color-text-light);
            font-size: 1rem;
        }
        
        /* ========================================
           CTA SECTION
        ======================================== */
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            padding: 7rem 2rem;
            text-align: center;
            color: var(--color-white);
        }
        
        .cta-section h2 {
            font-family: var(--font-primary);
            font-size: 3.5rem;
            margin-bottom: 2rem;
        }
        
        .cta-section p {
            font-size: 1.4rem;
            margin-bottom: 3rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }
        
        .cta-buttons {
            display: flex;
            gap: 2rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-large {
            padding: 1.5rem 4rem;
            font-size: 1.3rem;
            font-weight: 800;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            display: inline-block;
        }
        
        .btn-white {
            background: var(--color-white);
            color: var(--color-primary);
        }
        
        .btn-white:hover {
            background: var(--color-light);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        
        .btn-dark {
            background: var(--color-secondary);
            color: var(--color-white);
        }
        
        .btn-dark:hover {
            background: #000000;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        
        /* ========================================
           FOOTER
        ======================================== */
        footer {
            background: var(--color-secondary);
            color: var(--color-white);
            padding: 4rem 2rem 2rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-section h3 {
            font-family: var(--font-serif);
            color: var(--color-primary);
            margin-bottom: 1.5rem;
            font-size: 1.6rem;
        }
        
        .footer-section p,
        .footer-section a {
            color: rgba(255,255,255,0.85);
            line-height: 2;
            transition: var(--transition);
            font-size: 1.05rem;
        }
        
        .footer-section a:hover {
            color: var(--color-primary);
            padding-left: 8px;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-icon {
            width: 50px;
            height: 50px;
            background: rgba(212, 175, 55, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: var(--transition);
        }
        
        .social-icon:hover {
            background: var(--color-primary);
            transform: translateY(-5px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            font-size: 1.05rem;
        }
        
        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */
        @media (max-width: 1024px) {
            .page-hero h1 {
                font-size: 3.5rem;
            }
            
            .section-title {
                font-size: 3rem;
            }
            
            .edition-content {
                grid-template-columns: 1fr;
            }
            
            .edition-content.reverse {
                direction: ltr;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                position: relative;
            }
            
            .logo {
                height: 50px;
            }
            
            .menu-toggle {
                display: block;
            }
            
            nav {
                position: static;
            }
            
            nav ul {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: var(--color-white);
                flex-direction: column;
                padding: 2rem;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                display: none;
                gap: 1.5rem;
            }
            
            nav ul.active {
                display: flex;
            }
            
            .header-actions {
                flex-direction: column;
                width: 100%;
                gap: 1rem;
            }
            
            .btn-voter,
            .btn-candidate {
                width: 100%;
                text-align: center;
            }
            
            .page-hero h1 {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .edition-year {
                font-size: 3rem;
                top: -20px;
            }
            
            .edition-title {
                font-size: 2rem;
            }
            
            .gallery-grid,
            .moments-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-section h2 {
                font-size: 2.5rem;
            }
            
            .stat-number {
                font-size: 3.5rem;
            }
        }
        
        /* ========================================
           ANIMATIONS
        ======================================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .page-hero-content > * {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }
        
        .page-hero h1 {
            animation-delay: 0.2s;
        }
        
        .page-hero-subtitle {
            animation-delay: 0.4s;
        }
    </style>
</head>
<body>
    <!-- ========================================
         HEADER NAVIGATION
    ======================================== -->
    <header>
        <div class="header-container">
            <div class="logo-container">
                <a href="../index.php"><img src="../assets/logo.png" alt="Logo Miss Ronde Bénin" class="logo"></a>
            </div>
            
            <nav>
                <button class="menu-toggle" onclick="toggleMenu()">☰</button>
                <ul id="mainMenu">
                    <li><a href="concours.php">Le Concours</a></li>
                    <li><a href="editions.php" class="active">Éditions</a></li>
                    <li><a href="candidates.php">Candidates</a></li>
                    <li><a href="partners.php">Partenaires</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li class="header-actions">
                        <a href="../voter.html" class="btn-voter">🗳️ Voter</a>
                        <a href="../devenir-candidate.html" class="btn-candidate">👑 Devenir Candidate</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ========================================
         PAGE HERO
    ======================================== -->
    <section class="page-hero">
        <div class="page-hero-content">
            <h1>Les Éditions</h1>
            <p class="page-hero-subtitle">
                Revivez les moments forts de Miss Ronde Bénin à travers les éditions qui ont 
                marqué l'histoire de notre concours et célébré la beauté authentique.
            </p>
        </div>
    </section>

    <!-- ========================================
         ÉDITIONS HISTORY
    ======================================== -->
    <section class="editions-history">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Notre histoire</div>
                <h2 class="section-title">Retour sur nos Éditions</h2>
                <p class="section-description">
                    Chaque édition de Miss Ronde Bénin est une célébration unique de la beauté, 
                    de la confiance et de l'élégance. Découvrez les moments qui ont marqué notre histoire.
                </p>
            </div>
            
            <!-- ÉDITION 2023 -->
            <div class="edition-block">
                <div class="edition-header">
                    <div class="edition-year">2023</div>
                    <h2 class="edition-title">Édition Inaugurale 2023</h2>
                    <p class="edition-date">Samedi 18 Novembre 2023 • Cotonou, Bénin</p>
                </div>
                
                <div class="edition-content">
                    <div class="edition-image">
                        <img src="../assets/1.jpg" alt="Miss Ronde Bénin 2023" class="edition-image-main">
                    </div>
                    <div class="edition-text">
                        <h3>Une Première Historique</h3>
                        <p>
                            L'année 2023 a marqué le lancement historique de Miss Ronde Bénin, un événement 
                            qui a révolutionné la perception de la beauté au Bénin. Cette première édition a 
                            rassemblé 18 candidates exceptionnelles venues de tout le pays, toutes déterminées 
                            à briser les stéréotypes et à célébrer la beauté sous toutes ses formes.
                        </p>
                        <p>
                            La cérémonie s'est déroulée dans une ambiance électrique au Palais des Congrès 
                            de Cotonou, devant plus de 1500 spectateurs enthousiastes et des millions de 
                            téléspectateurs. Ce fut une soirée mémorable remplie d'émotion, d'élégance et 
                            de fierté nationale.
                        </p>
                        
                        <div class="winner-info">
                            <h4><span>👑</span> Lauréate 2023</h4>
                            <p>
                                <strong>Sandrelle YAHOUÉDÉHOU</strong> a été couronnée première Miss Ronde Bénin. 
                                Cette étudiante en sciences de gestion de 24 ans, originaire de Porto-Novo, 
                                a séduit le jury et le public par son élégance naturelle, son intelligence et 
                                son engagement pour la cause des femmes rondes au Bénin.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="highlights">
                    <h4>Temps Forts de l'Édition 2023</h4>
                    <div class="highlights-grid">
                        <div class="highlight-item">
                            <span class="highlight-icon">🎭</span>
                            <h5>18 Candidates</h5>
                            <p>Venues de toutes les régions du Bénin</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">👥</span>
                            <h5>1500+ Spectateurs</h5>
                            <p>Présents au Palais des Congrès</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">📺</span>
                            <h5>Retransmission TV</h5>
                            <p>Diffusée sur Canal + Bénin</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">🎁</span>
                            <h5>Prix Exceptionnels</h5>
                            <p>D'une valeur de 5 millions FCFA</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ÉDITION 2024 -->
            <div class="edition-block">
                <div class="edition-header">
                    <div class="edition-year">2024</div>
                    <h2 class="edition-title">Édition 2024</h2>
                    <p class="edition-date">Samedi 23 Novembre 2024 • Cotonou, Bénin</p>
                </div>
                
                <div class="edition-content reverse">
                    <div class="edition-image">
                        <img src="../assets/2.jpg" alt="Miss Ronde Bénin 2024" class="edition-image-main">
                    </div>
                    <div class="edition-text">
                        <h3>Un Succès Retentissant</h3>
                        <p>
                            La deuxième édition de Miss Ronde Bénin a confirmé le succès fulgurant du concours 
                            avec une organisation encore plus prestigieuse et une participation record. L'événement 
                            a attiré 22 candidates d'une beauté et d'une élégance exceptionnelles, représentant 
                            fièrement la diversité de notre pays.
                        </p>
                        <p>
                            Cette édition a été marquée par l'introduction de nouvelles épreuves, notamment un 
                            défilé en tenues traditionnelles africaines sublimes et une épreuve de talent qui a 
                            révélé des aptitudes artistiques remarquables chez nos candidates. Le niveau de 
                            compétition était si élevé que le jury a eu du mal à départager les finalistes.
                        </p>
                        
                        <div class="winner-info">
                            <h4><span>👑</span> Lauréate 2024</h4>
                            <p>
                                <strong>Grâce KOSSOUHO</strong>, 26 ans, entrepreneure dans le secteur de la mode 
                                et originaire d'Abomey-Calavi, a remporté la couronne de Miss Ronde Bénin 2024. 
                                Son charisme exceptionnel, sa vision entrepreneuriale et son engagement pour 
                                l'autonomisation des femmes ont conquis le cœur du jury et du public.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="highlights">
                    <h4>Temps Forts de l'Édition 2024</h4>
                    <div class="highlights-grid">
                        <div class="highlight-item">
                            <span class="highlight-icon">🎭</span>
                            <h5>22 Candidates</h5>
                            <p>Record de participation</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">👥</span>
                            <h5>2000+ Spectateurs</h5>
                            <p>Salle comble au Palais</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">🌍</span>
                            <h5>Rayonnement International</h5>
                            <p>Couverture médiatique africaine</p>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">🏆</span>
                            <h5>Partenaires Prestigieux</h5>
                            <p>15 sponsors de renom</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ÉDITION 2025 À VENIR -->
            <div class="edition-block">
                <div class="edition-header">
                    <div class="edition-year">2025</div>
                    <h2 class="edition-title">Édition 2025 - À Venir</h2>
                    <p class="edition-date">Date à annoncer • Cotonou, Bénin</p>
                </div>
                
                <div class="edition-content">
                    <div class="edition-image">
                        <img src="../assets/3.jpg" alt="Miss Ronde Bénin 2025" class="edition-image-main">
                    </div>
                    <div class="edition-text">
                        <h3>Préparez-vous à Vivre l'Exception</h3>
                        <p>
                            L'édition 2025 s'annonce comme la plus grandiose de l'histoire de Miss Ronde Bénin. 
                            Nous préparons un événement spectaculaire qui repoussera toutes les limites et célébrera 
                            la beauté ronde béninoise avec encore plus d'éclat et de prestige.
                        </p>
                        <p>
                            Cette année, nous introduisons de nouvelles catégories, des prix encore plus 
                            exceptionnels et des opportunités professionnelles inédites pour les candidates. 
                            Les inscriptions sont ouvertes et nous recherchons les femmes les plus confiantes, 
                            les plus élégantes et les plus inspirantes du Bénin.
                        </p>
                        <p>
                            Serez-vous la prochaine Miss Ronde Bénin qui incarnera la beauté authentique 
                            et l'élégance naturelle de la femme béninoise ?
                        </p>
                        
                        <div class="winner-info">
                            <h4><span>✨</span> Ce qui vous attend</h4>
                            <p>
                                Une préparation intensive de 3 mois avec des coachs professionnels, des formations 
                                en éloquence et développement personnel, des shootings photo professionnels, 
                                une visibilité médiatique nationale et internationale, et des dotations d'une 
                                valeur exceptionnelle de plus de 10 millions FCFA.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         GALERIE PHOTOS
    ======================================== -->
    <section class="photo-gallery">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Souvenirs</div>
                <h2 class="section-title">Galerie Photos</h2>
                <p class="section-description">
                    Revivez les plus beaux moments de nos éditions à travers cette galerie 
                    qui capture l'essence de la beauté, de l'élégance et de la fierté.
                </p>
            </div>
            
            <div class="gallery-container">
                <!-- Galerie Édition 2023 -->
                <div class="edition-gallery">
                    <h3>Édition 2023</h3>
                    <div class="gallery-grid">
                        <div class="gallery-item">
                            <img src="../assets/4.jpg" alt="Miss Ronde Bénin 2023 - Moment 1">
                            <div class="gallery-overlay">
                                <p>Défilé en tenue traditionnelle</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="../assets/5.jpg" alt="Miss Ronde Bénin 2023 - Moment 2">
                            <div class="gallery-overlay">
                                <p>Couronnement de la lauréate</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="../assets/6.jpg" alt="Miss Ronde Bénin 2023 - Moment 3">
                            <div class="gallery-overlay">
                                <p>Épreuve de talent</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Galerie Édition 2024 -->
                <div class="edition-gallery">
                    <h3>Édition 2024</h3>
                    <div class="gallery-grid">
                        <div class="gallery-item">
                            <img src="../assets/7.jpg" alt="Miss Ronde Bénin 2024 - Moment 1">
                            <div class="gallery-overlay">
                                <p>Défilé en robe de soirée</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="../assets/8.jpg" alt="Miss Ronde Bénin 2024 - Moment 2">
                            <div class="gallery-overlay">
                                <p>Questions-réponses</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="../assets/9.jpg" alt="Miss Ronde Bénin 2024 - Moment 3">
                            <div class="gallery-overlay">
                                <p>Photo de groupe des finalistes</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Galerie Images en ligne -->
                <div class="edition-gallery">
                    <h3>Coulisses & Préparations</h3>
                    <div class="gallery-grid">
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&auto=format&fit=crop" alt="Préparation des candidates">
                            <div class="gallery-overlay">
                                <p>Préparation en coulisses</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&auto=format&fit=crop" alt="Séance maquillage">
                            <div class="gallery-overlay">
                                <p>Séance maquillage</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&auto=format&fit=crop" alt="Répétitions">
                            <div class="gallery-overlay">
                                <p>Répétitions du défilé</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=800&auto=format&fit=crop" alt="Coaching">
                            <div class="gallery-overlay">
                                <p>Séances de coaching</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1543269664-56d93c1b41a6?w=800&auto=format&fit=crop" alt="Essayages">
                            <div class="gallery-overlay">
                                <p>Essayages de tenues</p>
                            </div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&auto=format&fit=crop" alt="Public">
                            <div class="gallery-overlay">
                                <p>Le public en délire</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         MOMENTS FORTS
    ======================================== -->
    <section class="moments-forts">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Inoubliable</div>
                <h2 class="section-title">Moments Marquants</h2>
                <p class="section-description">
                    Ces instants qui ont fait vibrer le public et marqué à jamais l'histoire 
                    de Miss Ronde Bénin.
                </p>
            </div>
            
            <div class="moments-grid">
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=800&auto=format&fit=crop" alt="Premier couronnement" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2023</div>
                        <h3>Le Premier Couronnement</h3>
                        <p>
                            Le moment historique où Sandrelle YAHOUÉDÉHOU a reçu la première couronne 
                            de Miss Ronde Bénin. Un instant chargé d'émotion qui a marqué le début 
                            d'une nouvelle ère pour la beauté béninoise.
                        </p>
                    </div>
                </div>
                
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&auto=format&fit=crop" alt="Standing ovation" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2024</div>
                        <h3>La Standing Ovation</h3>
                        <p>
                            Lorsque les 22 candidates sont montées ensemble sur scène pour la photo 
                            de clôture, le public s'est levé d'un seul homme pour une ovation de 
                            5 minutes. Un moment de pure magie et de solidarité féminine.
                        </p>
                    </div>
                </div>
                
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&auto=format&fit=crop" alt="Défilé traditionnel" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2024</div>
                        <h3>Le Défilé Traditionnel</h3>
                        <p>
                            L'introduction du défilé en tenues traditionnelles béninoises a été un 
                            moment de fierté nationale intense. Chaque candidate a sublimé notre 
                            patrimoine culturel avec grâce et élégance.
                        </p>
                    </div>
                </div>
                
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1529333166437-7750a6dd5a70?w=800&auto=format&fit=crop" alt="Témoignage émouvant" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2023</div>
                        <h3>Le Témoignage Émouvant</h3>
                        <p>
                            Une candidate a partagé son parcours de harcèlement à la confiance en soi, 
                            faisant pleurer toute la salle. Ce témoignage a illustré l'impact profond 
                            et transformateur de Miss Ronde Bénin.
                        </p>
                    </div>
                </div>
                
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?w=800&auto=format&fit=crop" alt="Performance artistique" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2024</div>
                        <h3>La Performance Artistique</h3>
                        <p>
                            L'épreuve de talent 2024 a révélé des artistes exceptionnelles avec une 
                            prestation de danse contemporaine qui a littéralement coupé le souffle 
                            au public et au jury.
                        </p>
                    </div>
                </div>
                
                <div class="moment-card">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&auto=format&fit=crop" alt="L'union des générations" class="moment-image">
                    <div class="moment-content">
                        <div class="moment-year">2024</div>
                        <h3>L'Union des Générations</h3>
                        <p>
                            La rencontre émouvante entre Miss Ronde Bénin 2023 et 2024 lors de la 
                            passation de couronne, symbolisant la transmission d'un héritage et 
                            d'une mission commune.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         STATISTIQUES
    ======================================== -->
    <section class="statistiques">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">En chiffres</div>
                <h2 class="section-title">Miss Ronde Bénin en Statistiques</h2>
                <p class="section-description">
                    Découvrez l'impact et la croissance de Miss Ronde Bénin à travers 
                    quelques chiffres clés qui témoignent de notre succès.
                </p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Candidates</div>
                    <p class="stat-description">Ont participé aux éditions 2023-2024</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">3500+</div>
                    <div class="stat-label">Spectateurs</div>
                    <p class="stat-description">Ont assisté aux cérémonies en direct</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">2M+</div>
                    <div class="stat-label">Téléspectateurs</div>
                    <p class="stat-description">Ont suivi les retransmissions télévisées</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">15M+</div>
                    <div class="stat-label">FCFA</div>
                    <p class="stat-description">En dotations et prix distribués</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Partenaires</div>
                    <p class="stat-description">Nous soutiennent depuis le début</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Satisfaction</div>
                    <p class="stat-description">Des candidates et du public</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         CALL TO ACTION
    ======================================== -->
    <section class="cta-section">
        <div class="container">
            <h2>Faites Partie de l'Histoire !</h2>
            <p>
                Rejoignez la prochaine génération de Miss Ronde Bénin et laissez votre empreinte 
                dans l'histoire de ce concours qui célèbre la beauté authentique et la confiance en soi.
            </p>
            <div class="cta-buttons">
                <a href="../devenir-candidate.html" class="btn-large btn-white">👑 Devenir Candidate 2025</a>
                <a href="../voter.html" class="btn-large btn-dark">🗳️ Voter pour votre Favorite</a>
            </div>
        </div>
    </section>

    <!-- ========================================
         FOOTER
    ======================================== -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Miss Ronde Bénin</h3>
                <p>
                    Célébrer la beauté authentique et valoriser la femme béninoise ronde dans toute sa splendeur.
                </p>
<div class="social-links">
    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
</div>

            </div>
            
            <div class="footer-section">
                <h3>Liens Rapides</h3>
                <ul class="footer-links">
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="concours.php">Le Concours</a></li>
                    <li><a href="editions.php">Éditions</a></li>
                    <li><a href="candidates.php">Candidates</a></li>
                    <li><a href="partners.php">Partenaires</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Participer</h3>
                <ul class="footer-links">
                    <li><a href="../devenir-candidate.html">Devenir Candidate</a></li>
                    <li><a href="../voter.html">Voter</a></li>
                    <li><a href="#">Critères de Sélection</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Règlement</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p>📧 contact@missrondebenin.bj</p>
                <p>📱 +229 XX XX XX XX XX</p>
                <p>📍 Cotonou, Bénin</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mainMenu');
            menu.classList.toggle('active');
        }
    </script>
</body>
</html>