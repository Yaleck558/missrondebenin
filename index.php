<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miss Ronde Bénin - Célébrer la Beauté Authentique</title>
    <meta name="description" content="Miss Ronde Bénin est un concours de beauté qui célèbre et valorise la femme béninoise ronde, dans toute sa splendeur et sa diversité.">
    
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
        
        nav a:hover {
            color: var(--color-primary);
        }
        
        nav a:hover::after {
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
           HERO SECTION
        ======================================== */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, rgba(26, 26, 26, 0.3) 100%),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><rect fill="%23f5f5f5" width="1200" height="800"/><circle cx="200" cy="200" r="150" fill="%23D4AF37" opacity="0.1"/><circle cx="1000" cy="600" r="200" fill="%238B4513" opacity="0.08"/></svg>') center/cover;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(212, 175, 55, 0.1) 0%, transparent 50%);
        }
        
        .hero-content {
            position: relative;
            text-align: center;
            max-width: 900px;
            padding: 2rem;
            z-index: 2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--color-primary);
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 1.5rem;
            font-weight: 700;
            font-family: var(--font-secondary);
        }
        
        .hero h1 {
            font-family: var(--font-primary);
            font-size: 5rem;
            color: var(--color-secondary);
            margin-bottom: 2rem;
            line-height: 1.1;
        }
        
        .hero-text {
            font-size: 1.4rem;
            color: var(--color-text);
            margin-bottom: 3rem;
            line-height: 1.8;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 400;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cta-button {
            display: inline-block;
            background: var(--color-primary);
            color: var(--color-white);
            padding: 1.3rem 3.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
        }
        
        .cta-button:hover {
            background: var(--color-primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }
        
        .cta-secondary {
            background: transparent;
            color: var(--color-secondary);
            border: 3px solid var(--color-secondary);
            box-shadow: none;
        }
        
        .cta-secondary:hover {
            background: var(--color-secondary);
            color: var(--color-white);
        }
        
        /* ========================================
           PRESENTATION SECTION
        ======================================== */
        .presentation {
            padding: 7rem 2rem;
            background: var(--color-white);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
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
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
            font-weight: 400;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }
        
        .value-card {
            background: var(--color-light);
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            transition: var(--transition);
            border: 3px solid transparent;
        }
        
        .value-card:hover {
            transform: translateY(-8px);
            border-color: var(--color-primary);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.25);
        }
        
        .value-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }
        
        .value-card h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-secondary);
            margin-bottom: 1.2rem;
        }
        
        .value-card p {
            color: var(--color-text-light);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        /* ========================================
           EDITIONS SECTION
        ======================================== */
        .editions {
            padding: 7rem 2rem;
            background: linear-gradient(135deg, var(--color-light) 0%, #FFFFFF 100%);
        }
        
        .editions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .edition-card {
            background: var(--color-white);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            transition: var(--transition);
        }
        
        .edition-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        
        .edition-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
        
        .edition-content {
            padding: 2.5rem;
        }
        
        .edition-year {
            color: var(--color-primary);
            font-weight: 800;
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
        }
        
        .edition-card h3 {
            font-family: var(--font-serif);
            font-size: 2rem;
            color: var(--color-secondary);
            margin-bottom: 1.2rem;
        }
        
        .edition-card p {
            color: var(--color-text-light);
            line-height: 1.8;
            margin-bottom: 1.5rem;
            font-size: 1.05rem;
        }
        
        .read-more {
            color: var(--color-primary);
            font-weight: 700;
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }
        
        .read-more:hover {
            gap: 1rem;
        }
        
        /* ========================================
           WHY PARTICIPATE SECTION
        ======================================== */
        .why-participate {
            padding: 7rem 2rem;
            background: var(--color-white);
        }
        
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }
        
        .benefit-item {
            display: flex;
            gap: 2rem;
            padding: 2.5rem;
            background: var(--color-light);
            border-radius: 20px;
            border-left: 5px solid var(--color-primary);
            transition: var(--transition);
        }
        
        .benefit-item:hover {
            background: var(--color-white);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            transform: translateX(5px);
        }
        
        .benefit-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--color-primary);
            font-family: var(--font-primary);
            line-height: 1;
        }
        
        .benefit-text h4 {
            font-size: 1.5rem;
            color: var(--color-secondary);
            margin-bottom: 0.8rem;
            font-weight: 700;
        }
        
        .benefit-text p {
            color: var(--color-text-light);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        /* ========================================
           GALLERY SECTION
        ======================================== */
        .gallery {
            padding: 7rem 2rem;
            background: linear-gradient(135deg, #1A1A1A 0%, #2C2C2C 100%);
            color: var(--color-white);
        }
        
        .gallery .section-title {
            color: var(--color-white);
        }
        
        .gallery .section-description {
            color: rgba(255,255,255,0.85);
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }
        
        .gallery-item {
            aspect-ratio: 1;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.4);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        /* ========================================
           CALL TO ACTION SECTION
        ======================================== */
        .cta-section {
            padding: 7rem 2rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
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
            .hero h1 {
                font-size: 4rem;
            }
            
            .section-title {
                font-size: 3rem;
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
            
            nav ul > li:last-child {
                display: block;
            }
            
            .header-actions {
                flex-direction: column;
                width: 100%;
                gap: 1rem;
                position: static;
                transform: none;
            }
            
            .btn-voter,
            .btn-candidate {
                display: block;
                width: 100%;
                text-align: center;
                padding: 1rem 2rem;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero-text {
                font-size: 1.15rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
            
            .cta-section h2 {
                font-size: 2.5rem;
            }
            
            .editions-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .values-grid,
            .benefits-grid {
                grid-template-columns: 1fr;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .cta-button {
                width: 100%;
                max-width: 350px;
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
        
        .hero-content > * {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }
        
        .hero-subtitle {
            animation-delay: 0.2s;
        }
        
        .hero h1 {
            animation-delay: 0.4s;
        }
        
        .hero-text {
            animation-delay: 0.6s;
        }
        
        .hero-buttons {
            animation-delay: 0.8s;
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
                <a href="index.php"><img src="assets/logo.png" alt="Logo Miss Ronde Bénin" class="logo"></a>
            </div>
            
            <nav>
                <button class="menu-toggle" onclick="toggleMenu()">☰</button>
                <ul id="mainMenu">

                    <li><a href="pages/concours.php">Le Concours</a></li>
                    <li><a href="pages/editions.php">Éditions</a></li>
                    <li><a href="pages/candidates.php">Candidates</a></li>
                    <li><a href="pages/partners.php">Partenaires</a></li>
                    <li><a href="pages/contact.php">Contact</a></li>
                    <li class="header-actions">
                        <a href="voter.html" class="btn-voter">🗳️ Voter</a>
                        <a href="devenir-candidate.html" class="btn-candidate">👑 Devenir Candidate</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ========================================
         HERO SECTION
    ======================================== -->
    <section class="hero">
        <div class="hero-content"> 
            <h1>Célébrer la Beauté<br>Authentique</h1>
            <p class="hero-text">
                Miss Ronde Bénin est un événement national qui valorise la femme béninoise dans toute sa splendeur, 
                brisant les codes et célébrant la diversité des corps avec fierté et élégance.
            </p>
            <div class="hero-buttons">
                <a href="devenir-candidate.html" class="cta-button">👑 Devenir Candidate</a>
                <a href="voter.html" class="cta-button cta-secondary">🗳️ Voter Maintenant</a>
            </div>
        </div>
    </section>

    <!-- ========================================
         PRESENTATION SECTION
    ======================================== -->
    <section class="presentation">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">À propos</div>
                <h2 class="section-title">Miss Ronde Bénin</h2>
                <p class="section-description">
                    Bien plus qu'un concours de beauté, Miss Ronde Bénin est un mouvement culturel et social 
                    qui redonne confiance aux femmes rondes et célèbre la beauté sous toutes ses formes. 
                    Nous croyons fermement que chaque femme mérite de briller, quelle que soit sa morphologie.
                </p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">💎</div>
                    <h3>Diversité</h3>
                    <p>
                        Nous célébrons la richesse de la diversité corporelle et valorisons chaque femme 
                        dans son unicité et son authenticité.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">✨</div>
                    <h3>Confiance en soi</h3>
                    <p>
                        Notre mission est de redonner confiance aux femmes rondes qui se cachent derrière 
                        leurs complexes et de les encourager à s'affirmer.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">👑</div>
                    <h3>Beauté Naturelle</h3>
                    <p>
                        Nous prônons l'acceptation de soi et mettons en lumière la beauté naturelle, 
                        le charme et la force intérieure de chaque participante.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         EDITIONS SECTION
    ======================================== -->
    <section class="editions">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Nos éditions</div>
                <h2 class="section-title">Les Dernières Éditions</h2>
                <p class="section-description">
                    Découvrez les moments forts de nos éditions précédentes, où élégance, 
                    talent et beauté se sont rencontrés pour créer des souvenirs inoubliables.
                </p>
            </div>
            
            <div class="editions-grid">
                <div class="edition-card">
                    <img src="assets/1.jpg" alt="Édition 2023" class="edition-image">
                    <div class="edition-content">
                        <div class="edition-year">ÉDITION 2023</div>
                        <h3>Une Soirée Mémorable</h3>
                        <p>
                            Sandrelle Yahouédéhou a été couronnée Miss Ronde Bénin 2023 lors d'une 
                            cérémonie grandiose qui a célébré la beauté ronde béninoise avec fierté et élégance.
                        </p>
                        <a href="editions.html" class="read-more">En savoir plus →</a>
                    </div>
                </div>
                
                <div class="edition-card">
                    <img src="assets/2.jpg" alt="Édition 2024" class="edition-image">
                    <div class="edition-content">
                        <div class="edition-year">ÉDITION 2024</div>
                        <h3>Un Succès Retentissant</h3>
                        <p>
                            L'édition 2024 a marqué les esprits avec une organisation impeccable et 
                            des candidates exceptionnelles qui ont incarné avec brio les valeurs de confiance et d'authenticité.
                        </p>
                        <a href="editions.html" class="read-more">En savoir plus →</a>
                    </div>
                </div>
                
                <div class="edition-card">
                    <img src="assets/3.jpg" alt="Édition 2025" class="edition-image">
                    <div class="edition-content">
                        <div class="edition-year">ÉDITION 2025</div>
                        <h3>Préparez-vous à Briller</h3>
                        <p>
                            La nouvelle édition s'annonce exceptionnelle avec des surprises inédites, 
                            des partenaires prestigieux et une célébration grandiose de la femme béninoise.
                        </p>
                        <a href="devenir-candidate.html" class="read-more">Participer →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         WHY PARTICIPATE SECTION
    ======================================== -->
    <section class="why-participate">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Pourquoi participer</div>
                <h2 class="section-title">Vivez une Expérience Unique</h2>
                <p class="section-description">
                    Participer à Miss Ronde Bénin, c'est bien plus qu'un concours. C'est une aventure 
                    transformatrice qui vous permettra de vous révéler et de briller devant tout le pays.
                </p>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-number">01</div>
                    <div class="benefit-text">
                        <h4>Valorisation & Visibilité</h4>
                        <p>
                            Gagnez en notoriété et devenez une ambassadrice de la beauté ronde au Bénin. 
                            Une plateforme pour inspirer et influencer positivement.
                        </p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-number">02</div>
                    <div class="benefit-text">
                        <h4>Développement Personnel</h4>
                        <p>
                            Bénéficiez de formations en éloquence, maintien, communication et développement 
                            personnel pour renforcer votre confiance en vous.
                        </p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-number">03</div>
                    <div class="benefit-text">
                        <h4>Récompenses & Cadeaux</h4>
                        <p>
                            Des prix exceptionnels, des contrats de partenariat et de nombreux cadeaux 
                            attendent les lauréates de cette édition.
                        </p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-number">04</div>
                    <div class="benefit-text">
                        <h4>Réseau & Opportunités</h4>
                        <p>
                            Intégrez un réseau de femmes influentes et accédez à des opportunités 
                            professionnelles dans le mannequinat, les médias et l'entrepreneuriat.
                        </p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-number">05</div>
                    <div class="benefit-text">
                        <h4>Impact Social</h4>
                        <p>
                            Devenez une voix pour le changement et contribuez à transformer les mentalités 
                            sur les standards de beauté dans notre société.
                        </p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-number">06</div>
                    <div class="benefit-text">
                        <h4>Souvenirs Inoubliables</h4>
                        <p>
                            Vivez des moments magiques, créez des liens d'amitié durables et gardez 
                            des souvenirs précieux de cette aventure exceptionnelle.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         GALLERY SECTION
    ======================================== -->
    <section class="gallery">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Galerie</div>
                <h2 class="section-title">Moments d'Exception</h2>
                <p class="section-description">
                    Revivez les plus beaux moments de nos éditions précédentes à travers 
                    cette galerie photo qui célèbre l'élégance et la grâce de nos candidates.
                </p>
            </div>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="assets/4.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
                <div class="gallery-item">
                    <img src="assets/5.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
                <div class="gallery-item">
                    <img src="assets/6.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
                <div class="gallery-item">
                    <img src="assets/7.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
                <div class="gallery-item">
                    <img src="assets/8.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
                <div class="gallery-item">
                    <img src="assets/9.jpg" alt="Galerie Miss Ronde Bénin">
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         CALL TO ACTION SECTION
    ======================================== -->
    <section class="cta-section">
        <div class="container">
            <h2>Prête à Vivre Votre Rêve ?</h2>
            <p>
                Rejoignez-nous pour l'édition 2025 de Miss Ronde Bénin et faites partie de cette 
                aventure exceptionnelle qui célèbre la beauté authentique et la confiance en soi.
            </p>
            <div class="cta-buttons">
                <a href="devenir-candidate.html" class="btn-large btn-white">👑 Devenir Candidate</a>
                <a href="voter.html" class="btn-large btn-dark">🗳️ Voter pour votre Favorite</a>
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
                  
                    <li><a href="pages/concours.php">Le Concours</a></li>
                    <li><a href="pages/editions.php">Éditions</a></li>
                    <li><a href="pages/candidates.php">Candidates</a></li>
                    <li><a href="pages/partners.php">Partenaires</a></li>
                    <li><a href="pages/contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Participer</h3>
                <ul class="footer-links">
                    <li><a href="devenir-candidate.html">Devenir Candidate</a></li>
                    <li><a href="voter.html">Voter</a></li>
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