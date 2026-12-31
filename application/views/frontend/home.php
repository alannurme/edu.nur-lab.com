<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'Edu Nur-Lab', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #0f172a;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Header Navigation */
        .navbar {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--secondary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: var(--text-dark);
            background: var(--white);
        }

        .btn-outline:hover {
            background: #f1f5f9;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        /* Hero Section */
        .hero {
            padding: 80px 0 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: var(--secondary);
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 18px;
            color: var(--text-muted);
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
        }

        .hero-image-wrapper {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border);
        }

        .hero-image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Features Section */
        .features {
            padding: 80px 0;
            background: var(--white);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .section-header {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .section-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 12px;
        }

        .section-header p {
            font-size: 16px;
            color: var(--text-muted);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .feature-card {
            padding: 32px;
            border-radius: 12px;
            background: var(--bg-light);
            border: 1px solid var(--border);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.04);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: #dbeafe;
            color: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .feature-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--secondary);
        }

        .feature-card p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Footer */
        .footer {
            padding: 40px 0;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero-title {
                font-size: 36px;
            }
            .hero-buttons {
                justify-content: center;
            }
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar">
        <div class="container nav-wrapper">
            <a href="<?php echo base_url(); ?>" class="logo">
                Edu <span>Nur-Lab</span>
            </a>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#about">About System</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="nav-actions">
                <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-outline">Super Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container hero">
        <div>
            <div class="hero-badge">🎓 Smart Education ERP System</div>
            <h1 class="hero-title">Empowering Education with Intelligent Management</h1>
            <p class="hero-subtitle">All-in-one comprehensive school and institution management solution. Streamline attendance, fees, exams, and student performance effortlessly.</p>
            <div class="hero-buttons">
                <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-primary">Access Control Panel</a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <img src="<?php echo base_url('uploads/hero_banner.jpg'); ?>" alt="Education Management Platform" loading="eager" decoding="async" fetchpriority="high">
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Edu Nur-Lab?</h2>
                <p>Designed for modern educational institutes with powerful features tailored for administrators, teachers, and students.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Smart Analytics</h3>
                    <p>Track academic progress, attendance stats, and financial reports in real-time with clean visual charts.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Automated Fee System</h3>
                    <p>Manage student fee structures, generate invoices, and integrate online payment gateways seamlessly.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Multi-Branch Management</h3>
                    <p>Seamlessly control multiple campus branches, user permissions, and staff accounts from one central panel.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer container">
        <p>&copy; <?php echo date('Y'); ?> Edu Nur-Lab. Built with CodeIgniter & Light Mode Theme.</p>
    </footer>

</body>
</html>
