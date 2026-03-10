<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nimbus Compass | Ethical Consulting & Corporate Governance</title>
  <meta name="description" content="Nimbus Compass provides expert ethical framework development, compliance auditing, and sustainability consulting to elevate corporate social responsibility.">
  <link rel="icon" href="favicon.ico">
  <link href="https://fonts.bunny.net/css?family=nunito:400,600" rel="stylesheet">
  <style>
    /* VARIABLES */
    :root {
      --primary-50: #f1fdf9;
      --primary-100: #e3fbf3;
      --primary-200: #bff7e4;
      --primary-300: #91f2d1;
      --primary-400: #5aebbb;
      --primary-500: #24d198;
      --primary-600: #15a676;
      --primary-700: #118561;
      --primary-800: #106a4f;
      --primary-900: #0e5641;
      --neutral-dark: #1a1a2e;
      --neutral-light: #f8f9fa;
      --accent-color: #5aebbb;

      --font-body: 'Nunito', sans-serif;
      --font-heading: serif;
      
      --border-radius-minimal: 4px;
      --section-padding-compact: 1.5rem;
    }

    /* BASE STYLES */
    body {
      font-family: var(--font-body);
      color: var(--neutral-dark);
      margin: 0;
      line-height: 1.6;
      background-color: var(--neutral-light);
    }
    
    h1, h2, h3, h4, h5, h6 {
      font-family: var(--font-heading);
      font-weight: 800;
      line-height: 1.25;
      color: var(--neutral-dark);
      margin-top: 0;
      margin-bottom: 0.5em;
    }

    h1 { font-size: 2.5rem; }
    h2 { font-size: 2rem; }
    h3 { font-size: 1.75rem; }
    h4 { font-size: 1.5rem; }

    a {
      text-decoration: none;
      color: var(--primary-600);
      transition: color 0.3s ease;
    }
    a:hover {
      color: var(--accent-color);
    }

    /* UTILITIES */
    .container {
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
      padding-left: 1rem;
      padding-right: 1rem;
    }

    .section-spacing {
      padding-top: var(--section-padding-compact);
      padding-bottom: var(--section-padding-compact);
    }

    .text-light {
      color: var(--neutral-light) !important;
    }

    .text-dark {
      color: var(--neutral-dark) !important;
    }

    /* BUTTONS */
    .btn {
      display: inline-block;
      padding: 0.8em 1.5em;
      border-radius: var(--border-radius-minimal);
      text-align: center;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-solid-accent {
      background-color: var(--accent-color);
      color: var(--neutral-dark);
    }
    .btn-solid-accent:hover {
      background-color: var(--primary-500);
      color: var(--neutral-dark);
      transform: translateY(-2px);
    }
    
    /* CARDS */
    .card {
      background-color: var(--neutral-light);
      border: 1px solid var(--primary-200);
      border-radius: var(--border-radius-minimal);
      padding: 1.5rem;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-12px); /* translateY-large */
    }

    /* IMAGES */
    img {
      max-width: 100%;
      height: auto;
      display: block;
    }

    /* SQUARE ICON CONTAINER */
    .square-icon-container {
      padding: 0.75rem;
      background-color: var(--primary-100);
      border: 1px solid var(--primary-300);
      border-radius: 0; /* Sharp corners */
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px; /* Example size */
      height: 48px;
    }
    .square-icon-container svg {
      width: 100%;
      height: 100%;
      color: var(--primary-700);
    }

    /* HEADER */
    .site-header {
      background-color: var(--neutral-dark);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .site-header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .site-header .brand {
      color: var(--neutral-light);
      font-family: var(--font-heading);
      font-weight: 800;
      font-size: 1.75rem;
    }

    .site-header nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 1.5rem;
    }
    .site-header nav a {
      color: var(--neutral-light);
      font-weight: 600;
      transition: color 0.3s ease, border-bottom 0.3s ease;
      padding-bottom: 0.25rem;
      border-bottom: 2px solid transparent;
    }
    .site-header nav a:hover {
      color: var(--accent-color);
      border-bottom-color: var(--accent-color);
    }

    .site-header .nav-toggle {
      display: none; /* Hidden on desktop */
      background: none;
      border: none;
      color: var(--neutral-light);
      font-size: 1.5rem;
      cursor: pointer;
      padding: 0.5rem;
    }

    @media (max-width: 768px) {
      .site-header nav {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: var(--neutral-dark);
        flex-direction: column;
        align-items: center;
        padding: 1rem 0;
        border-top: 1px solid rgba(255,255,255,0.1);
      }
      .site-header nav.active {
        display: flex;
      }
      .site-header nav ul {
        flex-direction: column;
        text-align: center;
        width: 100%;
        gap: 0.5rem;
      }
      .site-header nav li {
        width: 100%;
      }
      .site-header nav a {
        display: block;
        padding: 0.75rem 1rem;
        border-bottom: none;
        color: var(--neutral-light);
      }
      .site-header nav a:hover {
        background-color: rgba(255,255,255,0.1);
        color: var(--accent-color);
      }
      .site-header .nav-toggle {
        display: block;
      }
    }

    /* HERO SECTION */
    .hero-section {
      background-color: var(--neutral-dark);
      padding: 4rem 1rem;
      color: var(--neutral-light);
      text-align: center;
    }

    .hero-content {
      padding: 2rem 0;
    }

    .hero-section h1 {
      font-size: 3rem;
      line-height: 1.1;
      margin-bottom: 1rem;
      color: var(--neutral-light);
    }

    .hero-section .subheadline {
      font-size: 1.25rem;
      margin-bottom: 2rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .hero-image {
      margin-bottom: 2rem;
    }

    @media (min-width: 768px) {
      .hero-section {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: left;
        padding: 6rem 1rem;
      }
      .hero-section .container {
        display: flex;
        flex-direction: row; /* Default for desktop */
        align-items: center;
        gap: 3rem;
      }
      .hero-image {
        order: 2; /* Image on right for desktop */
        flex: 1;
        margin-bottom: 0;
      }
      .hero-content {
        order: 1; /* Content on left for desktop */
        flex: 1;
        padding: 0;
      }
      .hero-section h1 {
        font-size: 4rem;
      }
      .hero-section .subheadline {
        font-size: 1.5rem;
        margin-left: 0;
        margin-right: 0;
      }
    }
    
    @media (max-width: 767px) {
      .hero-image {
        order: 1; /* Image on top for mobile */
      }
      .hero-content {
        order: 2; /* Content below image for mobile */
      }
    }

    /* ABOUT SECTION */
    .about-section {
      padding: var(--section-padding-compact) 0;
      text-align: center;
    }

    .about-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2rem;
    }

    .about-content h2 {
        font-size: 2.2rem;
        margin-bottom: 1rem;
    }

    .about-image img {
        border-radius: var(--border-radius-minimal);
    }
    
    @media (min-width: 768px) {
        .about-section .container {
            display: flex;
            align-items: center;
            gap: 3rem;
            text-align: left;
        }
        .about-content {
            flex: 1;
            align-items: flex-start;
        }
        .about-image {
            flex: 1;
        }
    }

    /* EXPERTISE SECTION (BENTO GRID) */
    .expertise-section {
      background-color: var(--neutral-light);
      padding: var(--section-padding-compact) 0;
    }

    .bento-grid {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .hero-card {
      background-color: var(--primary-50);
      border: 1px solid var(--primary-200);
      border-radius: var(--border-radius-minimal);
      padding: 1.5rem;
      text-align: center;
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    .hero-card:hover {
      transform: translateY(-12px);
    }
    .hero-card h3 {
      font-size: 1.7rem;
      margin-bottom: 0.75rem;
      color: var(--primary-800);
    }
    .hero-card p {
      margin-bottom: 1rem;
      color: var(--primary-700);
    }
    .hero-card img {
      border-radius: var(--border-radius-minimal);
      margin-top: 1rem;
      max-height: 300px;
      object-fit: cover;
    }

    .sidebar-cards {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .sidebar-card {
      background-color: var(--neutral-light);
      border: 1px solid var(--primary-200);
      border-radius: var(--border-radius-minimal);
      padding: 1rem;
      text-align: left;
      transition: transform 0.3s ease;
    }
    .sidebar-card:hover {
      transform: translateY(-12px);
    }
    .sidebar-card h4 {
      margin-top: 0.5rem;
      margin-bottom: 0.5rem;
      font-size: 1.2rem;
      color: var(--primary-700);
    }
    .sidebar-card p {
      font-size: 0.95rem;
      color: var(--neutral-dark);
    }
    .sidebar-card .square-icon-container {
      margin-bottom: 0.75rem;
    }

    @media (min-width: 768px) {
      .bento-grid {
        flex-direction: row;
        align-items: stretch;
      }
      .hero-card {
        flex: 3; /* Approx 75% width */
        padding: 2rem;
        text-align: left;
        align-items: flex-start;
      }
      .hero-card img {
          width: 100%;
          height: auto;
          max-height: 400px;
          object-fit: cover;
      }
      .sidebar-cards {
        flex: 1; /* Approx 25% width */
        gap: 1rem;
      }
      .sidebar-card {
        padding: 1.25rem;
      }
    }

    /* TESTIMONIALS SECTION */
    .testimonials-section {
      padding: var(--section-padding-compact) 0;
      text-align: center;
      background-color: var(--primary-50);
    }

    .testimonials-section h2 {
      margin-bottom: 2rem;
      font-size: 2.2rem;
      color: var(--primary-800);
    }

    .testimonial-grid {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .testimonial-card {
      background-color: var(--neutral-light);
      border: 1px solid var(--primary-200);
      border-radius: var(--border-radius-minimal);
      padding: 1.5rem;
      text-align: center;
      transition: transform 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }
    .testimonial-card:hover {
      transform: translateY(-12px);
    }

    .testimonial-card img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 1rem;
      border: 2px solid var(--accent-color);
    }

    .testimonial-card .quote {
      font-style: italic;
      margin-bottom: 1rem;
      color: var(--neutral-dark);
    }

    .testimonial-card .author {
      font-weight: 600;
      color: var(--primary-700);
      margin-bottom: 0.25rem;
    }

    .testimonial-card .role {
      font-size: 0.9rem;
      color: var(--primary-600);
    }

    @media (min-width: 768px) {
      .testimonial-grid {
        flex-direction: row;
        justify-content: center;
        align-items: stretch;
      }
      .testimonial-card {
        flex: 1;
      }
    }

    /* FOOTER */
    .site-footer {
      background-color: var(--neutral-dark); /* Dark background */
      color: var(--neutral-light); /* Light text for contrast */
      padding: var(--section-padding-compact) 0;
      text-align: center;
      font-size: 0.9rem;
    }

    .site-footer a {
      color: var(--accent-color);
    }
    .site-footer a:hover {
      color: var(--primary-400);
    }

    .footer-content {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        align-items: center;
    }

    .footer-brand {
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 1.5rem;
        color: var(--accent-color);
    }

    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .footer-cta .btn {
        margin-top: 1rem;
        background-color: var(--accent-color);
        color: var(--neutral-dark);
        padding: 0.7em 1.2em;
        font-size: 1rem;
    }

    .footer-legal-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    @media (min-width: 768px) {
        .footer-content {
            flex-direction: row;
            justify-content: space-between;
            align-items: flex-start;
            text-align: left;
        }
        .footer-brand, .contact-details, .footer-cta {
            flex-basis: auto;
        }
        .footer-cta {
            text-align: right;
        }
        .footer-legal-links {
            justify-content: flex-start;
            margin-top: 0;
            width: 100%;
        }
    }

    /* Cookie Consent */
    #cookie-consent-banner {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: rgba(26, 26, 46, 0.9); /* neutral-dark with transparency */
      color: var(--neutral-light);
      padding: 1rem;
      text-align: center;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
      display: flex;
      flex-direction: column;
      gap: 1rem;
      align-items: center;
      justify-content: center;
      z-index: 10000;
    }
    #cookie-consent-banner p {
      margin: 0;
      font-size: 0.9rem;
      line-height: 1.4;
    }
    #cookie-consent-banner .btn {
      background-color: var(--accent-color);
      color: var(--neutral-dark);
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      border-radius: var(--border-radius-minimal);
      cursor: pointer;
      border: none;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }
    #cookie-consent-banner .btn:hover {
      background-color: var(--primary-500);
      transform: translateY(-2px);
    }

    @media (min-width: 768px) {
      #cookie-consent-banner {
        flex-direction: row;
        justify-content: space-between;
        padding: 0.75rem 2rem;
      }
    }

    /* Scroll animations for visual effects */
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .fade-in.appear {
      opacity: 1;
      transform: translateY(0);
    }
    .scale-on-scroll {
      transform: scale(0.95);
      opacity: 0;
      transition: transform 0.8s ease-out, opacity 0.8s ease-out;
    }
    .scale-on-scroll.appear {
      transform: scale(1);
      opacity: 1;
    }

    /* Reduced motion preference */
    @media (prefers-reduced-motion: reduce) {
      .fade-in, .fade-in.appear,
      .scale-on-scroll, .scale-on-scroll.appear,
      .card, .hero-card, .sidebar-card, .testimonial-card,
      .site-header nav a, .btn {
        transition: none !important;
        transform: none !important;
        opacity: 1 !important;
      }
    }

  </style>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <div class="brand">Nimbus Compass</div>
      <button class="nav-toggle" aria-label="Toggle navigation">&#9776;</button>
      <nav>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#expertise">Expertise</a></li>
          <li><a href="#testimonials">Testimonials</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <a href="#contact" class="btn btn-solid-accent d-none d-md-inline-block">Consultation</a>
      </nav>
    </div>
  </header>
<main>
    <section id="hero" class="hero-section">
      <div class="container">
        <div class="hero-content fade-in">
          <h1>Elevating Corporate Conscience at Nimbus Compass</h1>
          <p class="subheadline">We integrate moral philosophy with corporate governance to build resilient, ethical, and sustainable enterprises.</p>
          <a href="#expertise" class="btn btn-solid-accent">Develop Your Framework</a>
        </div>
        <div class="hero-image fade-in">
          <img src="images/hero-ethical-consulting.jpeg" alt="Professional board meeting discussing corporate social responsibility" width="1024" height="640">
        </div>
      </div>
    </section>

    <section id="about" class="about-section section-spacing">
      <div class="container">
        <div class="about-image fade-in scale-on-scroll">
          <img src="images/about-philosophy-integration.jpeg" alt="Symbolic representation of balance and corporate responsibility" width="512" height="512">
        </div>
        <div class="about-content fade-in">
          <h2>The Corporate Integrity Mandate</h2>
          <p>At Nimbus Compass, we believe that true profitability is inseparable from ethical responsibility. Our sustainability consulting and compliance auditing protocols ensure your operational practices align with the highest standards of universal moral philosophy. We guide organizations in fostering workplace cultures of integrity, making values-driven decisions that resonate throughout their operations and beyond. From implementing bespoke ethical frameworks to conducting rigorous assessments, our mission is to empower businesses to thrive responsibly, securing long-term stakeholder trust and genuine societal impact.</p>
        </div>
      </div>
    </section>

    <section id="expertise" class="expertise-section section-spacing">
      <div class="container">
        <div class="bento-grid">
          <div class="hero-card fade-in scale-on-scroll">
            <h3>Ethical Framework Development</h3>
            <p>Customized foundational guidelines for navigating complex governance dilemmas, securing stakeholder trust, and ensuring robust corporate social responsibility. We design frameworks that are not just theoretical, but deeply embedded into your daily operations, providing clarity and direction for every decision, from supply chain management to board-level strategy. This ensures a proactive approach to ethical challenges rather than a reactive one.</p>
            <img src="images/expertise-framework-development.jpeg" alt="Abstract image representing strategic planning and ethical alignment in business" width="768" height="512">
          </div>
          <div class="sidebar-cards">
            <div class="sidebar-card fade-in scale-on-scroll">
              <div class="square-icon-container">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-briefcase"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
              </div>
              <h4>Corporate Governance</h4>
              <p>Structuring board-level oversight and transparency. We help establish robust governance models that promote accountability, mitigate risks, and enhance decision-making processes, ensuring your leadership operates with utmost integrity and foresight.</p>
            </div>
            <div class="sidebar-card fade-in scale-on-scroll">
              <div class="square-icon-container">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              </div>
              <h4>Compliance Auditing</h4>
              <p>Rigorous checks against global sustainability standards and emerging ethical guidelines. Our meticulous audits identify potential vulnerabilities and ensure adherence to both local regulations and international best practices, safeguarding your reputation.</p>
            </div>
            <div class="sidebar-card fade-in scale-on-scroll">
              <div class="square-icon-container">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-leaf"><path d="M17 14c-1.24-.72-2.19-2.07-2.67-4.14C13.88 7.37 14 5.37 14 4h0a3.9 3.9 0 0 0-3-4c-2 0-3 1-3 2a4 4 0 0 0 2.8 4c0 1 0 2-1 3-1 1-2 1-3 1a5 5 0 0 1-5-5c0-1 0-2 1-3l-2-2c-2 0-4 1-4 3 0 2 0 4 1 6 1 2 2 4 4 5 2 1 4 1 6 0a9 9 0 0 0 5-5z"></path></svg>
              </div>
              <h4>Sustainability Consulting</h4>
              <p>Engineering eco-friendly and socially positive supply chains. We help integrate sustainable practices into operations, fostering environmental stewardship and social equity throughout your value chain.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="testimonials" class="testimonials-section section-spacing">
      <div class="container">
        <h2>Esteemed Partners of Nimbus Compass</h2>
        <div class="testimonial-grid">
          <div class="testimonial-card fade-in scale-on-scroll">
            <img src="images/testimonial-headshot-one.jpeg" alt="Headshot of Isabella T." width="128" height="128">
            <p class="quote">"The ethical frameworks developed by Nimbus Compass completely transformed our supplier compliance metrics. Their actionable insights and commitment to transparency have been invaluable."</p>
            <p class="author">Isabella T.</p>
            <p class="role">Chief Sustainability Officer, TerraGrow Systems</p>
          </div>
          <div class="testimonial-card fade-in scale-on-scroll">
            <img src="images/testimonial-headshot-two.jpeg" alt="Headshot of Marcus V." width="128" height="128">
            <p class="quote">"Their deep dive into moral philosophy provided a governance structure that truly aligns with our organizational culture. We now operate with a stronger sense of purpose and ethical clarity."</p>
            <p class="author">Marcus V.</p>
            <p class="role">VP of Corporate Affairs, Zenith Innovations</p>
          </div>
          <div class="testimonial-card fade-in scale-on-scroll">
            <img src="images/testimonial-headshot-three.jpeg" alt="Headshot of Helena R." width="128" height="128">
            <p class="quote">"Unparalleled expertise in audit rigor. We now face regulatory scrutiny with absolute confidence, thanks to Nimbus Compass's thorough and proactive approach."</p>
            <p class="author">Helena R.</p>
            <p class="role">General Counsel, Lumina Financial Group</p>
          </div>
        </div>
      </div>
    </section>
  </main>
<footer id="contact" class="site-footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-info">
            <div class="footer-brand">Nimbus Compass</div>
            <p>Expert Ethical Consulting</p>
            <div class="contact-details">
                <p><strong>Address:</strong> unnamed road, New York, New York, 11222, USA</p>
                <p><strong>Phone:</strong> <a href="tel:+13052710874">+1 (305) 271-0874</a></p>
                <p><strong>Email:</strong> <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>">info@<?php echo $_SERVER['HTTP_HOST']; ?></a></p>
            </div>
            <div class="footer-legal-links">
                <a href="./privacy.html">Privacy Policy</a>
                <a href="./tos.html">Terms of Service</a>
            </div>
        </div>
        <div class="footer-cta">
            <h3>Ready to elevate your corporate conscience?</h3>
            <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>" class="btn btn-solid-accent">Schedule an Ethics Audit</a>
        </div>
      </div>
      <hr style="border-color: rgba(255,255,255,0.1); margin-top: 2rem; margin-bottom: 1.5rem;">
      <p class="copyright text-light">&copy; 2024 Nimbus Compass. Ethical Consulting Reserved.</p>
    </div>
  </footer>

  <div id="cookie-consent-banner">
    <p>We use cookies to ensure you get the best browsing experience on our website. By using our site, you agree to our <a href="./privacy.html">Privacy Policy</a>.</p>
    <button class="btn" id="accept-cookies">Accept</button>
  </div>

  <script>
    // Mobile navigation toggle
    document.querySelector('.nav-toggle').addEventListener('click', function() {
      document.querySelector('.site-header nav').classList.toggle('active');
    });

    // Close nav when a link is clicked (for mobile)
    document.querySelectorAll('.site-header nav a, .site-header nav .btn').forEach(item => {
      item.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
          document.querySelector('.site-header nav').classList.remove('active');
        }
      });
    });

    // Cookie Consent Logic
    const COOKIE_NAME = 'consent_[[COMPANY_NAME_HASH]]_accepted'; // Unique cookie name prefix
    const cookieConsentBanner = document.getElementById('cookie-consent-banner');
    const acceptCookiesButton = document.getElementById('accept-cookies');

    function setCookie(name, value, days) {
      let expires = "";
      if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
      }
      document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
    }

    function getCookie(name) {
      const nameEQ = name + "=";
      const ca = document.cookie.split(';');
      for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
      }
      return null;
    }

    if (!getCookie(COOKIE_NAME)) {
      cookieConsentBanner.style.display = 'flex';
    }

    acceptCookiesButton.addEventListener('click', () => {
      setCookie(COOKIE_NAME, 'true', 365); // Consent valid for 1 year
      cookieConsentBanner.style.display = 'none';
    });

    // Scroll-based animations
    const elements = document.querySelectorAll('.fade-in, .scale-on-scroll');

    const observerOptions = {
        root: null, // viewport
        rootMargin: '0px',
        threshold: 0.1 // 10% of element visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('appear');
                observer.unobserve(entry.target); // Stop observing once animated
            }
        });
    }, observerOptions);

    elements.forEach(el => {
        observer.observe(el);
    });

  </script>
</body>
</html>