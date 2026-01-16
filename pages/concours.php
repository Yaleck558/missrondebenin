<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Concours - Miss Ronde Bénin</title>
    <meta name="description" content="Découvrez tout sur le concours Miss Ronde Bénin : critères d'éligibilité, étapes de sélection, règlement et comment participer.">
    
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
           PRESENTATION SECTION
        ======================================== */
        .presentation {
            background: var(--color-white);
        }
        
        .intro-text {
            max-width: 900px;
            margin: 0 auto 4rem;
            text-align: center;
        }
        
        .intro-text p {
            font-size: 1.2rem;
            line-height: 1.9;
            color: var(--color-text);
            margin-bottom: 1.5rem;
        }
        
        .intro-text .highlight {
            color: var(--color-primary);
            font-weight: 700;
        }
        
        /* ========================================
           CRITERES SECTION
        ======================================== */
        .criteres {
            background: linear-gradient(135deg, var(--color-light) 0%, #FFFFFF 100%);
        }
        
        .criteres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .critere-card {
            background: var(--color-white);
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transition: var(--transition);
            border-left: 5px solid var(--color-primary);
        }
        
        .critere-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.2);
        }
        
        .critere-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        
        .critere-card h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-secondary);
            margin-bottom: 1.2rem;
        }
        
        .critere-list {
            list-style: none;
            padding: 0;
        }
        
        .critere-list li {
            padding: 0.8rem 0 0.8rem 2rem;
            position: relative;
            color: var(--color-text);
            line-height: 1.7;
            font-size: 1.05rem;
        }
        
        .critere-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--color-primary);
            font-weight: 800;
            font-size: 1.3rem;
        }
        
        /* ========================================
           ETAPES SECTION
        ======================================== */
        .etapes {
            background: var(--color-white);
        }
        
        .timeline {
            position: relative;
            max-width: 900px;
            margin: 4rem auto;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--color-primary), var(--color-accent));
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 4rem;
            display: flex;
            align-items: center;
        }
        
        .timeline-item:nth-child(odd) {
            flex-direction: row;
        }
        
        .timeline-item:nth-child(even) {
            flex-direction: row-reverse;
        }
        
        .timeline-content {
            width: 45%;
            background: var(--color-light);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: var(--transition);
        }
        
        .timeline-content:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
        }
        
        .timeline-number {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 80px;
            background: var(--color-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-primary);
            font-size: 2rem;
            color: var(--color-white);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
            z-index: 10;
        }
        
        .timeline-content h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-secondary);
            margin-bottom: 1rem;
        }
        
        .timeline-content p {
            color: var(--color-text-light);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        /* ========================================
           EPREUVES SECTION
        ======================================== */
        .epreuves {
            background: linear-gradient(135deg, #1A1A1A 0%, #2C2C2C 100%);
            color: var(--color-white);
        }
        
        .epreuves .section-title {
            color: var(--color-white);
        }
        
        .epreuves .section-description {
            color: rgba(255,255,255,0.85);
        }
        
        .epreuves-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }
        
        .epreuve-card {
            background: rgba(255,255,255,0.05);
            padding: 3rem;
            border-radius: 20px;
            border: 2px solid rgba(212, 175, 55, 0.3);
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }
        
        .epreuve-card:hover {
            background: rgba(255,255,255,0.1);
            border-color: var(--color-primary);
            transform: translateY(-8px);
        }
        
        .epreuve-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        
        .epreuve-card h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-primary);
            margin-bottom: 1.2rem;
        }
        
        .epreuve-card p {
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            font-size: 1.05rem;
        }
        
        /* ========================================
           REGLEMENT SECTION
        ======================================== */
        .reglement {
            background: var(--color-white);
        }
        
        .reglement-content {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .reglement-box {
            background: var(--color-light);
            padding: 3rem;
            border-radius: 20px;
            margin-bottom: 2.5rem;
            border-left: 5px solid var(--color-primary);
        }
        
        .reglement-box h3 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            color: var(--color-secondary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .reglement-box h3 span {
            font-size: 2rem;
        }
        
        .reglement-list {
            list-style: none;
            padding: 0;
        }
        
        .reglement-list li {
            padding: 1rem 0 1rem 2.5rem;
            position: relative;
            color: var(--color-text);
            line-height: 1.8;
            font-size: 1.05rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .reglement-list li:last-child {
            border-bottom: none;
        }
        
        .reglement-list li::before {
            content: '►';
            position: absolute;
            left: 0;
            color: var(--color-primary);
            font-size: 1rem;
        }
        
        .important-note {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: var(--color-white);
            padding: 2.5rem;
            border-radius: 20px;
            margin-top: 3rem;
            text-align: center;
        }
        
        .important-note h4 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        
        .important-note p {
            font-size: 1.15rem;
            line-height: 1.8;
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
            
            .timeline::before {
                left: 30px;
            }
            
            .timeline-item {
                flex-direction: column !important;
                padding-left: 80px;
            }
            
            .timeline-content {
                width: 100%;
            }
            
            .timeline-number {
                left: 30px;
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
            
            .criteres-grid,
            .epreuves-grid {
                grid-template-columns: 1fr;
            }
            
            .timeline-item {
                padding-left: 60px;
            }
            
            .timeline-number {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
                left: 20px;
            }
            
            .timeline::before {
                left: 20px;
            }
            
            .cta-section h2 {
                font-size: 2.5rem;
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
                    <li><a href="concours.php" class="active">Le Concours</a></li>
                    <li><a href="editions.php">Éditions</a></li>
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
            <h1>Le Concours</h1>
            <p class="page-hero-subtitle">
                Découvrez tout ce que vous devez savoir sur Miss Ronde Bénin : 
                critères d'éligibilité, étapes de sélection et règlement du concours.
            </p>
        </div>
    </section>

    <!-- ========================================
         PRESENTATION SECTION
    ======================================== -->
    <section class="presentation">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Un concours unique</div>
                <h2 class="section-title">Plus qu'une Compétition</h2>
            </div>
            
            <div class="intro-text">
                <p>
                    Miss Ronde Bénin est bien plus qu'un simple concours de beauté. C'est une 
                    <span class="highlight">célébration de la diversité corporelle</span>, 
                    une plateforme de valorisation de la femme béninoise ronde et un mouvement 
                    qui vise à transformer les mentalités sur les standards de beauté dans notre société.
                </p>
                <p>
                    Chaque année, des femmes exceptionnelles de tout le Bénin se rassemblent pour 
                    participer à cette aventure transformatrice qui célèbre 
                    <span class="highlight">la confiance en soi, l'élégance naturelle et l'authenticité</span>.
                </p>
                <p>
                    Le concours est structuré en plusieurs étapes rigoureuses qui permettent d'identifier 
                    les candidates les plus méritantes, non seulement sur la base de leur beauté physique, 
                    mais aussi de leur personnalité, leur intelligence, leur talent et leur engagement social.
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================
         CRITERES D'ELIGIBILITE
    ======================================== -->
    <section class="criteres">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Qui peut participer</div>
                <h2 class="section-title">Critères d'Éligibilité</h2>
                <p class="section-description">
                    Pour participer au concours Miss Ronde Bénin, les candidates doivent répondre 
                    aux critères suivants. Ces exigences garantissent l'équité et l'intégrité du concours.
                </p>
            </div>
            
            <div class="criteres-grid">
                <div class="critere-card">
                    <span class="critere-icon">🇧🇯</span>
                    <h3>Nationalité & Résidence</h3>
                    <ul class="critere-list">
                        <li>Être de nationalité béninoise (de naissance ou naturalisée)</li>
                        <li>Résider au Bénin au moment de l'inscription</li>
                        <li>Posséder une pièce d'identité valide</li>
                    </ul>
                </div>
                
                <div class="critere-card">
                    <span class="critere-icon">🎂</span>
                    <h3>Âge & Statut</h3>
                    <ul class="critere-list">
                        <li>Avoir entre 18 et 35 ans au moment de l'inscription</li>
                        <li>Être célibataire, mariée ou divorcée (pas de restriction)</li>
                        <li>Les mères de famille sont les bienvenues</li>
                    </ul>
                </div>
                
                <div class="critere-card">
                    <span class="critere-icon">⚖️</span>
                    <h3>Critères Physiques</h3>
                    <ul class="critere-list">
                        <li>Porter fièrement une morphologie ronde ou curvy</li>
                        <li>Avoir une taille 40 et plus (taille européenne)</li>
                        <li>Peser au minimum 6kg de plus que sa taille en cm</li>
                        <li>Aucune restriction de taille minimale</li>
                    </ul>
                </div>
                
                <div class="critere-card">
                    <span class="critere-icon">✨</span>
                    <h3>Moralité & Engagement</h3>
                    <ul class="critere-list">
                        <li>Avoir un comportement conforme aux bonnes mœurs</li>
                        <li>Ne pas avoir de casier judiciaire</li>
                        <li>Respecter les valeurs d'élégance et de dignité</li>
                        <li>S'engager à représenter positivement le concours</li>
                    </ul>
                </div>
                
                <div class="critere-card">
                    <span class="critere-icon">📸</span>
                    <h3>Image & Réputation</h3>
                    <ul class="critere-list">
                        <li>N'avoir jamais participé à des contenus à caractère érotique ou pornographique</li>
                        <li>Ne pas être liée par un contrat exclusif avec une agence de mannequins</li>
                        <li>Être libre d'exploiter son image pour le concours</li>
                        <li>Ne pas avoir participé à des concours contraires aux valeurs de Miss Ronde Bénin</li>
                    </ul>
                </div>
                
                <div class="critere-card">
                    <span class="critere-icon">💪</span>
                    <h3>Engagement & Disponibilité</h3>
                    <ul class="critere-list">
                        <li>Être disponible pour toute la durée de la préparation et du concours</li>
                        <li>S'engager à participer aux formations et coaching</li>
                        <li>Accepter les obligations liées au titre en cas de victoire</li>
                        <li>Être prête à devenir une ambassadrice de la beauté ronde au Bénin</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         ETAPES DU CONCOURS
    ======================================== -->
    <section class="etapes">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Le processus</div>
                <h2 class="section-title">Les Étapes du Concours</h2>
                <p class="section-description">
                    Le concours Miss Ronde Bénin se déroule en plusieurs étapes rigoureuses, 
                    depuis l'inscription jusqu'à la grande finale nationale.
                </p>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-number">1</div>
                    <div class="timeline-content">
                        <h3>Inscription en Ligne</h3>
                        <p>
                            Les candidates s'inscrivent en ligne via le formulaire officiel disponible 
                            sur notre site web. Elles doivent fournir leurs informations personnelles, 
                            des photos récentes et une lettre de motivation expliquant pourquoi elles 
                            souhaitent participer au concours.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">2</div>
                    <div class="timeline-content">
                        <h3>Présélection des Dossiers</h3>
                        <p>
                            Un comité d'organisation examine tous les dossiers reçus et vérifie 
                            l'éligibilité des candidates selon les critères établis. Les candidates 
                            retenues sont contactées pour passer à l'étape suivante.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">3</div>
                    <div class="timeline-content">
                        <h3>Casting & Auditions</h3>
                        <p>
                            Les candidates présélectionnées participent à des castings dans différentes 
                            villes du Bénin. Durant ces sessions, elles passent des entretiens individuels, 
                            présentent leur talent et effectuent un défilé devant un jury professionnel.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">4</div>
                    <div class="timeline-content">
                        <h3>Sélection des Finalistes</h3>
                        <p>
                            À l'issue des auditions, le jury sélectionne les finalistes qui participeront 
                            à la grande finale nationale. Généralement, entre 15 et 20 candidates sont 
                            retenues pour représenter les différentes régions du Bénin.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">5</div>
                    <div class="timeline-content">
                        <h3>Formation & Préparation</h3>
                        <p>
                            Les finalistes bénéficient d'un programme intensif de formation incluant 
                            des cours d'éloquence, de maintien, de communication médiatique, de 
                            développement personnel, ainsi que des séances de coaching beauté et fitness.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">6</div>
                    <div class="timeline-content">
                        <h3>Vote du Public</h3>
                        <p>
                            Avant la grande finale, les finalistes sont présentées au public qui peut 
                            voter pour sa candidate préférée via différents canaux (SMS, réseaux sociaux, 
                            site web). Les votes du public comptent pour 50% du résultat final.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">7</div>
                    <div class="timeline-content">
                        <h3>Grande Finale Nationale</h3>
                        <p>
                            La grande finale se déroule lors d'une cérémonie prestigieuse retransmise 
                            en direct. Les finalistes participent à plusieurs épreuves (défilé en tenue 
                            traditionnelle, robe de soirée, talent, questions-réponses) devant un jury 
                            de personnalités et le public.
                        </p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-number">8</div>
                    <div class="timeline-content">
                        <h3>Couronnement</h3>
                        <p>
                            À l'issue des délibérations combinant les votes du jury (50%) et du public (50%), 
                            Miss Ronde Bénin est couronnée ainsi que ses dauphines. La gagnante reçoit sa 
                            couronne, son écharpe, et de nombreux prix et opportunités.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         EPREUVES DU CONCOURS
    ======================================== -->
    <section class="epreuves">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Lors de la finale</div>
                <h2 class="section-title">Les Épreuves</h2>
                <p class="section-description">
                    La grande finale comprend plusieurs épreuves permettant d'évaluer 
                    les candidates sur différents aspects : élégance, culture, talent et personnalité.
                </p>
            </div>
            
            <div class="epreuves-grid">
                <div class="epreuve-card">
                    <span class="epreuve-icon">👗</span>
                    <h3>Défilé en Tenue Traditionnelle</h3>
                    <p>
                        Les candidates défilent dans des tenues traditionnelles béninoises sublimes, 
                        mettant en valeur la richesse de notre patrimoine culturel et leur fierté 
                        d'être béninoises. Cette épreuve valorise l'attachement aux racines.
                    </p>
                </div>
                
                <div class="epreuve-card">
                    <span class="epreuve-icon">✨</span>
                    <h3>Défilé en Robe de Soirée</h3>
                    <p>
                        Dans de magnifiques robes de soirée élégantes, les candidates démontrent 
                        leur grâce, leur maintien et leur capacité à rayonner sur scène. C'est 
                        l'épreuve phare qui met en lumière leur beauté et leur confiance en soi.
                    </p>
                </div>
                
                <div class="epreuve-card">
                    <span class="epreuve-icon">🎭</span>
                    <h3>Épreuve de Talent</h3>
                    <p>
                        Chaque candidate présente un talent particulier : chant, danse, poésie, 
                        art oratoire, comédie, ou toute autre compétence artistique. Cette épreuve 
                        révèle la personnalité unique et les capacités de chacune.
                    </p>
                </div>
                
                <div class="epreuve-card">
                    <span class="epreuve-icon">🎤</span>
                    <h3>Questions-Réponses</h3>
                    <p>
                        Les candidates répondent à des questions de culture générale, d'actualité 
                        et sur leurs projets personnels. Cette épreuve évalue leur intelligence, 
                        leur éloquence et leur capacité à s'exprimer avec assurance.
                    </p>
                </div>
                
                <div class="epreuve-card">
                    <span class="epreuve-icon">💬</span>
                    <h3>Présentation Personnelle</h3>
                    <p>
                        Chaque finaliste se présente au jury et au public en parlant de son parcours, 
                        ses ambitions, ses valeurs et ce qu'elle apporterait en tant que Miss Ronde Bénin. 
                        Une épreuve clé pour révéler leur authenticité.
                    </p>
                </div>
                
                <div class="epreuve-card">
                    <span class="epreuve-icon">🌟</span>
                    <h3>Épreuve Surprise</h3>
                    <p>
                        Une épreuve surprise peut être organisée lors de la finale pour tester 
                        la créativité, la spontanéité et la capacité d'adaptation des candidates 
                        face à des situations inattendues.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         REGLEMENT
    ======================================== -->
    <section class="reglement">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">À lire attentivement</div>
                <h2 class="section-title">Règlement du Concours</h2>
                <p class="section-description">
                    Le règlement suivant s'applique à toutes les candidates et doit être 
                    accepté sans réserve lors de l'inscription au concours.
                </p>
            </div>
            
            <div class="reglement-content">
                <div class="reglement-box">
                    <h3><span>📋</span> Participation Volontaire</h3>
                    <ul class="reglement-list">
                        <li>La participation au concours est strictement volontaire et personnelle</li>
                        <li>Toute candidate peut se retirer à tout moment, mais sera automatiquement disqualifiée</li>
                        <li>Aucune obligation ne lie la candidate avant ou après sa participation</li>
                        <li>La candidate participe pour son intérêt personnel et non professionnel</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>📄</span> Dossier de Candidature</h3>
                    <ul class="reglement-list">
                        <li>Le dossier d'inscription doit être complet, sincère et conforme à la réalité</li>
                        <li>Toute fausse déclaration entraîne l'annulation pure et simple de la candidature</li>
                        <li>Les informations fournies doivent être détaillées et à jour</li>
                        <li>La candidate doit informer immédiatement l'organisation de toute erreur ou mise à jour</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>🎯</span> Engagements de la Candidate</h3>
                    <ul class="reglement-list">
                        <li>Respecter le règlement du concours sans réserve ni restriction</li>
                        <li>Se conformer aux valeurs d'élégance, de dignité et de respect véhiculées par Miss Ronde Bénin</li>
                        <li>Participer activement à toutes les étapes du concours (castings, formations, finale)</li>
                        <li>Accepter les décisions du jury qui sont finales et sans appel</li>
                        <li>Représenter positivement le concours dans tous ses engagements publics</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>📸</span> Droits d'Image & Communication</h3>
                    <ul class="reglement-list">
                        <li>La candidate autorise l'organisation à utiliser son image, son nom et sa voix à des fins promotionnelles</li>
                        <li>Le concours fera l'objet d'une médiatisation (télévision, réseaux sociaux, presse)</li>
                        <li>Les candidates acceptent d'être photographiées et filmées durant tout le concours</li>
                        <li>Aucune rémunération n'est due pour l'utilisation de l'image dans le cadre du concours</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>🏆</span> Obligations de la Lauréate</h3>
                    <ul class="reglement-list">
                        <li>La gagnante s'engage à assumer son rôle de Miss Ronde Bénin pendant toute la durée de son règne (1 an)</li>
                        <li>Elle doit être disponible pour les événements officiels et les actions de représentation</li>
                        <li>Elle ne peut participer à d'autres concours similaires pendant son règne</li>
                        <li>Elle doit porter son écharpe uniquement lors d'événements officiels autorisés</li>
                        <li>En cas de manquement grave, elle peut être destituée de son titre</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>⚖️</span> Désistement & Disqualification</h3>
                    <ul class="reglement-list">
                        <li>Une candidate peut être disqualifiée si elle ne respecte pas les critères d'éligibilité</li>
                        <li>Tout comportement contraire aux bonnes mœurs entraîne une disqualification immédiate</li>
                        <li>Le non-respect du règlement ou des valeurs du concours est motif de disqualification</li>
                        <li>L'organisation se réserve le droit de disqualifier une candidate à tout moment pour motif légitime</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>💰</span> Frais & Dotations</h3>
                    <ul class="reglement-list">
                        <li>Les frais d'inscription sont non remboursables</li>
                        <li>Les frais de déplacement pour les auditions sont à la charge des candidates</li>
                        <li>L'hébergement et la restauration lors de la préparation finale sont pris en charge par l'organisation</li>
                        <li>Les dotations remises à la gagnante et aux dauphines ne peuvent être cédées ou échangées</li>
                    </ul>
                </div>
                
                <div class="reglement-box">
                    <h3><span>📱</span> Protection des Données Personnelles</h3>
                    <ul class="reglement-list">
                        <li>Les données personnelles des candidates sont collectées conformément à la réglementation en vigueur</li>
                        <li>Ces données sont utilisées uniquement dans le cadre de l'organisation du concours</li>
                        <li>Les candidates disposent d'un droit d'accès, de rectification et de suppression de leurs données</li>
                        <li>Les données ne sont jamais vendues ou partagées avec des tiers sans consentement</li>
                    </ul>
                </div>
                
                <div class="important-note">
                    <h4>⚠️ Note Importante</h4>
                    <p>
                        L'organisation se réserve le droit de modifier le présent règlement en cas de force majeure 
                        ou de circonstances exceptionnelles. Toute modification sera communiquée aux candidates 
                        dans les plus brefs délais. En participant au concours, chaque candidate reconnaît avoir 
                        lu, compris et accepté l'intégralité de ce règlement sans réserve.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         CALL TO ACTION
    ======================================== -->
    <section class="cta-section">
        <div class="container">
            <h2>Prête à Rejoindre l'Aventure ?</h2>
            <p>
                Ne laissez pas passer cette opportunité unique de participer au plus grand 
                concours de beauté ronde du Bénin. Inscrivez-vous dès maintenant et commencez 
                votre parcours vers le couronnement !
            </p>
            <div class="cta-buttons">
                <a href="../devenir-candidate.html" class="btn-large btn-white">👑 S'inscrire Maintenant</a>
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