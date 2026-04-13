<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENETEL — Referral Intelligence Platform</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:300,400,500,600,700&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/css/referral-intelligence.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-primary: #0a0e27;
            --bg-secondary: #0f1425;
            --bg-tertiary: #12192e;
            --accent-cyan: #00d9ff;
            --accent-purple: #a366ff;
            --accent-gold: #f5c842;
            --text-primary: #e8ecff;
            --text-secondary: #7880a8;
            --border-color: rgba(79, 108, 255, 0.15);
            --border-color-light: rgba(79, 108, 255, 0.35);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated gradient background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(
                circle at 20% 50%,
                rgba(79, 108, 255, 0.05) 0%,
                transparent 50%
            ),
            radial-gradient(
                circle at 80% 80%,
                rgba(163, 110, 255, 0.05) 0%,
                transparent 50%
            );
            pointer-events: none;
            z-index: 0;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% {
                background: radial-gradient(
                    circle at 20% 50%,
                    rgba(79, 108, 255, 0.05) 0%,
                    transparent 50%
                ),
                radial-gradient(
                    circle at 80% 80%,
                    rgba(163, 110, 255, 0.05) 0%,
                    transparent 50%
                );
            }
            50% {
                background: radial-gradient(
                    circle at 80% 50%,
                    rgba(79, 108, 255, 0.05) 0%,
                    transparent 50%
                ),
                radial-gradient(
                    circle at 20% 80%,
                    rgba(163, 110, 255, 0.05) 0%,
                    transparent 50%
                );
            }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 1;
        }

        section {
            padding: 80px 0;
            position: relative;
        }

        section > .container {
            position: relative;
            z-index: 1;
        }

        /* HERO SECTION */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 120px 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg,
                rgba(0, 217, 255, 0.05) 0%,
                rgba(163, 110, 255, 0.03) 100%);
            pointer-events: none;
        }

        #network-background-hero {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 64px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #00d9ff 0%, #a366ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 18px;
            color: var(--text-secondary);
            margin-bottom: 32px;
            line-height: 1.8;
        }

        .cta-button {
            display: inline-block;
            padding: 14px 40px;
            background: linear-gradient(135deg, #4f6cff 0%, #a366ff 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(79, 108, 255, 0.3);
        }

        .cta-button:hover::before {
            left: 100%;
        }

        /* SECTION HEADERS */
        .section-header {
            text-align: center;
            margin-bottom: 64px;
        }

        .section-header h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #00d9ff 0%, #a366ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-header p {
            font-size: 16px;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* NETWORK VISUALIZATION SECTION */
        .network-section #network-graph {
            position: relative;
            height: 500px;
            background: rgba(15, 20, 37, 0.3);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            margin-bottom: 40px;
        }

        /* TRUST SCORE SECTION */
        .trust-section {
            background: rgba(15, 20, 37, 0.5);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 64px 48px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .trust-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }

        .trust-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .trust-info p {
            color: var(--text-secondary);
            margin-bottom: 16px;
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            .trust-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .trust-section {
                padding: 40px 24px;
            }

            section {
                padding: 60px 0;
            }

            .hero {
                padding: 80px 0;
                min-height: auto;
            }

            .hero h1 {
                font-size: 36px;
            }

            .section-header h2 {
                font-size: 28px;
            }
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            z-index: 999;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(10, 14, 39, 0.7);
            border-bottom: 1px solid var(--border-color);
        }

        nav .container {
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 20px;
            font-weight: 700;
            color: var(--accent-cyan);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent-cyan);
        }

        body {
            padding-top: 70px;
        }

        /* CTA SECTION */
        .cta-section {
            text-align: center;
            background: rgba(79, 108, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 80px 40px;
            position: relative;
            overflow: hidden;
        }

        .cta-section h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #00d9ff 0%, #a366ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-section p {
            color: var(--text-secondary);
            font-size: 16px;
            margin-bottom: 32px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* FOOTER */
        footer {
            background: rgba(10, 14, 39, 0.8);
            border-top: 1px solid var(--border-color);
            padding: 40px 0;
            text-align: center;
            color: var(--text-secondary);
        }

        .scrollbar-styling {
            scrollbar-width: thin;
            scrollbar-color: var(--accent-cyan) transparent;
        }

        .scrollbar-styling::-webkit-scrollbar {
            width: 8px;
        }

        .scrollbar-styling::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-styling::-webkit-scrollbar-thumb {
            background: var(--accent-cyan);
            border-radius: 4px;
        }

        .scrollbar-styling::-webkit-scrollbar-thumb:hover {
            background: var(--accent-purple);
        }
    </style>
</head>
<body class="scrollbar-styling">
    <!-- NAVIGATION -->
    <nav>
        <div class="container">
            <a href="/" class="logo">SENETEL</a>
            <ul class="nav-links">
                <li><a href="#network">Network</a></li>
                <li><a href="#trust">Trust Score</a></li>
                <li><a href="#fraud">Fraud Detection</a></li>
                <li><a href="#leaderboard">Leaderboard</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div id="network-background-hero"></div>
        <div class="container hero-content">
            <h1 data-scroll-animate="fade-up">
                Intelligent Referral Network
            </h1>
            <p data-scroll-animate="fade-up" data-scroll-duration="0.8">
                Experience the next generation of trust scoring and fraud detection technology. Visualize your network's growth while our AI protects you from bad actors.
            </p>
            <a href="#trust" class="cta-button" data-scroll-animate="scale-up" data-scroll-duration="1">
                Explore the System
            </a>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="network">
        <div class="container">
            <div class="section-header">
                <h2 data-scroll-animate="fade-up">How Referral Intelligence Works</h2>
                <p data-scroll-animate="fade-up" data-scroll-duration="0.8">
                    See the connections that matter. Our network visualization shows exactly how your referral ecosystem develops over time.
                </p>
            </div>

            <div class="network-section" data-scroll-animate="fade-up">
                <div id="network-graph"></div>
            </div>

            <div style="background: rgba(79, 108, 255, 0.05); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; text-align: center;" data-scroll-animate="fade-up">
                <p style="color: var(--text-secondary); margin: 0;">
                    Click on any node to view detailed user information including trust score, referrals, and network influence.
                </p>
            </div>
        </div>
    </section>

    <!-- TRUST SCORE ENGINE -->
    <section id="trust">
        <div class="container">
            <div class="section-header">
                <h2 data-scroll-animate="fade-up">Trust Score Engine</h2>
                <p data-scroll-animate="fade-up" data-scroll-duration="0.8">
                    Advanced algorithm analyzing 7 independent signals to generate a comprehensive 0-100 trust score.
                </p>
            </div>

            <div class="trust-section">
                <div class="trust-content">
                    <div class="trust-info" data-scroll-animate="slide-left">
                        <h3>Your Trust Score: 87 / 100</h3>
                        <p>
                            Your trust score reflects your network health and engagement. Contributing factors include referral quality, network strength, absence of fraud signals, and consistent engagement.
                        </p>
                        <ul style="list-style: none; margin-top: 24px;">
                            <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--accent-cyan);">✓</span>
                                <span>All referrals verified</span>
                            </li>
                            <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--accent-cyan);">✓</span>
                                <span>Zero fraud flags</span>
                            </li>
                            <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--accent-cyan);">✓</span>
                                <span>Strong network diversity</span>
                            </li>
                            <li style="display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--accent-cyan);">✓</span>
                                <span>Consistent activity</span>
                            </li>
                        </ul>
                    </div>
                    <div id="trust-score" data-scroll-animate="slide-right"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FRAUD DETECTION -->
    <section id="fraud">
        <div class="container">
            <div class="section-header">
                <h2 data-scroll-animate="fade-up">Fraud Detection System</h2>
                <p data-scroll-animate="fade-up" data-scroll-duration="0.8">
                    Multi-signal analysis protecting your network from sybils and malicious actors.
                </p>
            </div>

            <div id="fraud-detection" data-scroll-animate="fade-up"></div>
        </div>
    </section>

    <!-- LEADERBOARD -->
    <section id="leaderboard">
        <div class="container">
            <div id="leaderboard-container" data-scroll-animate="fade-up"></div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section>
        <div class="container">
            <div class="cta-section">
                <h2 data-scroll-animate="fade-up">Ready to Join the Network?</h2>
                <p data-scroll-animate="fade-up" data-scroll-duration="0.8">
                    Start building your referral network with confidence. Our AI-powered system ensures every connection is genuine.
                </p>
                <a href="/register" class="cta-button" data-scroll-animate="scale-up" data-scroll-duration="1">
                    Sign Up Now
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>&copy; 2026 SENETEL. Intelligent referral network with trust scoring and fraud detection.</p>
        </div>
    </footer>

    <script type="module">
        // Import all visualization components
        import EnhancedNetworkBackground from '/resources/js/components/EnhancedNetworkBackground.js';
        import ScrollAnimationWrapper from '/resources/js/components/ScrollAnimationWrapper.js';
        import ReferralNetworkGraph from '/resources/js/components/ReferralNetworkGraph.js';
        import TrustScoreVisualization from '/resources/js/components/TrustScoreVisualization.js';
        import FraudDetectionVisualization from '/resources/js/components/FraudDetectionVisualization.js';
        import LeaderboardVisualization from '/resources/js/components/LeaderboardVisualization.js';

        // Initialize animated background
        const heroBg = new EnhancedNetworkBackground('network-background-hero', {
            nodeCount: 120,
            particleCount: 250,
            speed: 0.4,
            connectionDistance: 140,
            nodeSize: 2.2
        });

        // Initialize scroll animations
        new ScrollAnimationWrapper();

        // Initialize referral network graph
        const networkGraph = new ReferralNetworkGraph('network-graph');

        // Initialize trust score visualization
        const trustScore = new TrustScoreVisualization('trust-score', 87);

        // Initialize fraud detection visualization
        const fraudDetection = new FraudDetectionVisualization('fraud-detection');

        // Initialize leaderboard
        const leaderboard = new LeaderboardVisualization('leaderboard-container');

        // Smooth scroll for nav links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });

        console.log('✨ SENETEL Referral Intelligence Platform loaded');
    </script>
</body>
</html>
