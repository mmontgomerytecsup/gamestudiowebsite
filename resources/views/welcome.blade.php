<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legends of the Pachamama - Epic Adventure Awaits</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;800&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #D4AF37;
            --secondary-gold: #F4E4BA;
            --accent-red: #C41E3A;
            --deep-purple: #1a0a2e;
            --mystical-blue: #2d1b4e;
            --text-light: #f5f5f5;
            --text-muted: #b8b8b8;
        }

        body {
            font-family: 'Raleway', sans-serif;
            background: linear-gradient(135deg, var(--deep-purple) 0%, var(--mystical-blue) 50%, #0f0f1a 100%);
            color: var(--text-light);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(26, 10, 46, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        .logo {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-gold);
            text-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary-gold);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="%23D4AF37" opacity="0.3"/></svg>') repeat;
            background-size: 50px 50px;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50px); }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
            padding: 0 2rem;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 8px;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease-out;
        }

        .hero-title {
            font-family: 'Cinzel', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary-gold), var(--secondary-gold), var(--accent-red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease-out 0.2s both;
            text-shadow: 0 0 40px rgba(212, 175, 55, 0.3);
        }

        .hero-description {
            font-size: 1.3rem;
            line-height: 1.8;
            color: var(--text-muted);
            margin-bottom: 3rem;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .btn {
            padding: 1rem 2.5rem;
            font-family: 'Raleway', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-gold), var(--accent-red));
            color: white;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary-gold);
            border: 2px solid var(--primary-gold);
        }

        .btn-secondary:hover {
            background: var(--primary-gold);
            color: var(--deep-purple);
        }

        /* Story Section */
        .story {
            padding: 8rem 5%;
            background: rgba(0, 0, 0, 0.3);
        }

        .section-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .story-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            align-items: center;
        }

        .story-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, var(--primary-gold), var(--accent-red));
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .story-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><polygon points="50,0 100,50 50,100 0,50" fill="none" stroke="%23F4E4BA" stroke-width="0.5" opacity="0.3"/></svg>') repeat;
            background-size: 100px 100px;
        }

        .story-content h3 {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .story-content p {
            line-height: 2;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        /* Features Section */
        .features {
            padding: 8rem 5%;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 2.5rem;
            border-radius: 15px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-gold), var(--accent-red));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .feature-card p {
            line-height: 1.8;
            color: var(--text-muted);
        }

        /* Gallery Section */
        .gallery {
            padding: 8rem 5%;
            background: rgba(0, 0, 0, 0.3);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item {
            aspect-ratio: 16/9;
            background: linear-gradient(135deg, var(--mystical-blue), var(--deep-purple));
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .gallery-item:hover {
            transform: scale(1.05);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
        }

        .gallery-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            color: var(--primary-gold);
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect x="10" y="10" width="80" height="80" fill="none" stroke="%23D4AF37" stroke-width="0.5" opacity="0.3"/><circle cx="50" cy="50" r="20" fill="none" stroke="%23F4E4BA" stroke-width="0.5" opacity="0.3"/></svg>') no-repeat center;
            background-size: contain;
        }

        /* Pre-order Section */
        .preorder {
            padding: 8rem 5%;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .pricing-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 3rem 2rem;
            border-radius: 15px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .pricing-card.featured {
            border-color: var(--primary-gold);
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.2);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
        }

        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .pricing-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--primary-gold), var(--accent-red));
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pricing-tier {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .pricing-price {
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 2rem;
        }

        .pricing-price span {
            font-size: 1.2rem;
            color: var(--text-muted);
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-muted);
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        /* Footer */
        footer {
            padding: 4rem 5%;
            background: rgba(0, 0, 0, 0.5);
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            text-align: center;
        }

        .footer-logo {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .social-links a {
            color: var(--text-muted);
            font-size: 1.5rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--primary-gold);
        }

        .copyright {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Animations */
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

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .pricing-card.featured {
                transform: scale(1);
            }

            .pricing-card.featured:hover {
                transform: translateY(-10px);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="logo">PACHAMAMA</div>
        <ul class="nav-links">
            <li><a href="#story">Story</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#preorder">Pre-order</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <p class="hero-subtitle">An Epic Adventure Awaits</p>
            <h1 class="hero-title">Legends of the Pachamama</h1>
            <p class="hero-description">
                Embark on a mystical journey through the ancient Andean mountains. 
                Uncover forgotten secrets, battle mythical creatures, and restore balance 
                to the sacred lands of Pachamama in this breathtaking action-adventure RPG.
            </p>
            <div class="cta-buttons">
                <a href="#preorder" class="btn btn-primary">Pre-order Now</a>
                <a href="#story" class="btn btn-secondary">Discover More</a>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section id="story" class="story">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">The Legend Begins</h2>
                <p class="section-subtitle">
                    In the heart of the Andes, where earth meets sky, an ancient prophecy awakens...
                </p>
            </div>
            <div class="story-grid">
                <div class="story-image"></div>
                <div class="story-content">
                    <h3>Answer the Call of Destiny</h3>
                    <p>
                        You are the last descendant of the Sun Priests, chosen by Pachamama herself 
                        to prevent the return of Supay, the god of death and underworld. As darkness 
                        spreads across the sacred valleys, only you can harness the ancient powers 
                        of the earth mother.
                    </p>
                    <p>
                        Journey through lush cloud forests, scale snow-capped peaks, and explore 
                        mysterious temples hidden for millennia. Along the way, you'll encounter 
                        legendary creatures from Andean mythology, forge alliances with brave warriors, 
                        and uncover the truth about your heritage.
                    </p>
                    <p>
                        The fate of Pachamama rests in your hands. Will you rise to become the legend 
                        foretold in the ancient quipus?
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">Game Features</h2>
                <p class="section-subtitle">
                    Experience a world inspired by rich Andean culture and mythology
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚔️</div>
                    <h3>Dynamic Combat</h3>
                    <p>Master fluid combat combining melee weapons, ranged attacks, and elemental powers granted by Pachamama herself.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏔️</div>
                    <h3>Vast Open World</h3>
                    <p>Explore diverse landscapes from Amazonian jungles to high-altitude plateaus, each filled with secrets and dangers.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎭</div>
                    <h3>Rich Storyline</h3>
                    <p>Uncover a deep narrative woven with authentic Andean myths, legends, and historical elements.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔮</div>
                    <h3>Mystical Powers</h3>
                    <p>Harness elemental abilities tied to earth, water, fire, and air as you progress through your spiritual journey.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏛️</div>
                    <h3>Ancient Temples</h3>
                    <p>Solve intricate puzzles in forgotten Incan temples and unlock powerful artifacts hidden within.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Companion System</h3>
                    <p>Recruit unique companions, each with their own backstory, abilities, and personal quests.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">Screenshots</h2>
                <p class="section-subtitle">
                    Glimpses into the mystical world of Pachamama
                </p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <div class="gallery-placeholder">Sacred Valley</div>
                </div>
                <div class="gallery-item">
                    <div class="gallery-placeholder">Mountain Temple</div>
                </div>
                <div class="gallery-item">
                    <div class="gallery-placeholder">Combat Scene</div>
                </div>
                <div class="gallery-item">
                    <div class="gallery-placeholder">Amazon Basin</div>
                </div>
                <div class="gallery-item">
                    <div class="gallery-placeholder">Character Customization</div>
                </div>
                <div class="gallery-item">
                    <div class="gallery-placeholder">Sunset Over Cusco</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pre-order Section -->
    <section id="preorder" class="preorder">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">Pre-order Now</h2>
                <p class="section-subtitle">
                    Secure your copy and receive exclusive bonuses
                </p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3 class="pricing-tier">Standard Edition</h3>
                    <div class="pricing-price">$59.99</div>
                    <ul class="pricing-features">
                        <li>Full Game</li>
                        <li>Digital Artbook</li>
                        <li>Original Soundtrack</li>
                        <li>Launch Day Access</li>
                    </ul>
                    <a href="#" class="btn btn-secondary">Pre-order</a>
                </div>
                <div class="pricing-card featured">
                    <div class="pricing-badge">Most Popular</div>
                    <h3 class="pricing-tier">Deluxe Edition</h3>
                    <div class="pricing-price">$79.99</div>
                    <ul class="pricing-features">
                        <li>Full Game</li>
                        <li>Season Pass</li>
                        <li>Digital Artbook & OST</li>
                        <li>Exclusive Armor Set</li>
                        <li>3 Days Early Access</li>
                    </ul>
                    <a href="#" class="btn btn-primary">Pre-order</a>
                </div>
                <div class="pricing-card">
                    <h3 class="pricing-tier">Collector's Edition</h3>
                    <div class="pricing-price">$129.99</div>
                    <ul class="pricing-features">
                        <li>Everything in Deluxe</li>
                        <li>Physical Collector's Box</li>
                        <li>Statue of Pachamama</li>
                        <li>World Map Poster</li>
                        <li>Making-of Documentary</li>
                    </ul>
                    <a href="#" class="btn btn-secondary">Pre-order</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-logo">LEGENDS OF THE PACHAMAMA</div>
        <div class="social-links">
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
            <a href="#">YouTube</a>
            <a href="#">Discord</a>
        </div>
        <p class="copyright">
            &copy; 2024 Your Game Studio. All rights reserved. Legends of the Pachamama is a trademark of Your Game Studio.
        </p>
    </footer>

    <script>
        // Smooth scrolling for navigation links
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

        // Navbar background change on scroll
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(26, 10, 46, 0.98)';
            } else {
                nav.style.background = 'rgba(26, 10, 46, 0.9)';
            }
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .pricing-card, .gallery-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>
