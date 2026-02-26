<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PustakaKita - Perpustakaan Digital Indonesia</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #ffffff;
      color: #333;
      overflow-x: hidden;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
      padding: 12px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }

    .navbar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .navbar-logo:hover {
      transform: scale(1.05);
    }

    .navbar-logo img {
      width: 50px;
      height: 50px;
      object-fit: contain;
      filter: drop-shadow(0 2px 4px rgba(30, 90, 63, 0.1));
    }

    .navbar-logo-text {
      font-size: 22px;
      font-weight: 800;
      background: linear-gradient(135deg, #1e5a3f 0%, #ff8c00 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: -0.5px;
    }

    .navbar-right {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-link {
      color: #333;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s ease;
      padding: 8px 12px;
      position: relative;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, #1e5a3f, #ff8c00);
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .nav-btn {
      padding: 10px 24px;
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      border: none;
      border-radius: 30px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(30, 90, 63, 0.2);
      position: relative;
      overflow: hidden;
    }

    .nav-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s ease;
    }

    .nav-btn:hover::before {
      left: 100%;
    }

    .nav-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(30, 90, 63, 0.3);
    }

    /* ===== HERO SECTION ===== */
    .hero {
      margin-top: 60px;
      min-height: calc(100vh - 60px);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 50px;
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 50%, #f5f7ff 100%);
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(30, 90, 63, 0.15) 0%, transparent 70%);
      border-radius: 50%;
      top: -200px;
      right: -200px;
      animation: float 8s ease-in-out infinite;
    }

    .hero::after {
      content: '';
      position: absolute;
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(255, 140, 0, 0.12) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -150px;
      left: -150px;
      animation: float 10s ease-in-out infinite reverse;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); }
      50% { transform: translateY(30px) scale(1.05); }
    }

    .hero-left {
      flex: 1;
      position: relative;
      z-index: 2;
      animation: slideInLeft 1s ease-out;
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-60px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-logo {
      margin-bottom: 25px;
      display: inline-block;
      position: relative;
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .hero-logo img {
      width: 110px;
      height: 110px;
      object-fit: contain;
      filter: drop-shadow(0 10px 25px rgba(30, 90, 63, 0.2));
    }

    .hero-title {
      font-size: 64px;
      font-weight: 900;
      margin-bottom: 15px;
      line-height: 1.05;
      color: #1a1a1a;
      letter-spacing: -1px;
    }

    .hero-title span:first-child {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      display: inline-block;
      animation: slideInLeft 1s ease-out;
    }

    .hero-title span:last-child {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      display: inline-block;
      animation: slideInRight 1s ease-out;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(60px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-subtitle {
      font-size: 20px;
      color: #666;
      margin-bottom: 15px;
      line-height: 1.4;
      font-weight: 600;
      animation: fadeIn 1s ease-out 0.2s both;
    }

    .hero-description {
      font-size: 16px;
      color: #888;
      margin-bottom: 35px;
      line-height: 1.8;
      max-width: 550px;
      animation: fadeIn 1s ease-out 0.4s both;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
      margin-bottom: 50px;
      animation: fadeIn 1s ease-out 0.6s both;
    }

    .btn-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 36px;
      border: none;
      border-radius: 40px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      position: relative;
      overflow: hidden;
    }

    .btn-cta-primary {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      box-shadow: 0 10px 30px rgba(30, 90, 63, 0.25);
    }

    .btn-cta-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.6s ease;
    }

    .btn-cta-primary:hover::before {
      left: 100%;
    }

    .btn-cta-primary:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 40px rgba(30, 90, 63, 0.35);
    }

    .btn-cta-secondary {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      color: white;
      box-shadow: 0 10px 30px rgba(255, 140, 0, 0.25);
    }

    .btn-cta-secondary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.6s ease;
    }

    .btn-cta-secondary:hover::before {
      left: 100%;
    }

    .btn-cta-secondary:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 40px rgba(255, 140, 0, 0.35);
    }

    .hero-features {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      animation: slideUp 0.8s ease-out 0.3s both;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .feature-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, rgba(30, 90, 63, 0.15) 0%, rgba(30, 90, 63, 0.05) 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: #1e5a3f;
      flex-shrink: 0;
      transition: all 0.3s ease;
      border: 2px solid rgba(30, 90, 63, 0.1);
    }

    .feature-item:hover .feature-icon {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      transform: scale(1.1);
      box-shadow: 0 8px 20px rgba(30, 90, 63, 0.2);
    }

    .feature-icon.orange {
      color: #ff8c00;
      background: linear-gradient(135deg, rgba(255, 140, 0, 0.15) 0%, rgba(255, 140, 0, 0.05) 100%);
      border-color: rgba(255, 140, 0, 0.1);
    }

    .feature-item:hover .feature-icon.orange {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      color: white;
    }

    .feature-text {
      display: flex;
      flex-direction: column;
    }

    .feature-text h4 {
      font-size: 16px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 5px;
    }

    .feature-text p {
      font-size: 14px;
      color: #888;
    }

    .hero-right {
      flex: 1;
      position: relative;
      z-index: 2;
      display: flex;
      justify-content: center;
      align-items: center;
      animation: slideInRight 1s ease-out 0.2s both;
    }

    .illustration {
      width: 100%;
      max-width: 420px;
      height: 420px;
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      border-radius: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 30px 60px rgba(30, 90, 63, 0.25);
    }

    .illustration::before {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      top: -100px;
      right: -100px;
      animation: float 5s ease-in-out infinite;
    }

    .illustration::after {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255, 140, 0, 0.15);
      border-radius: 50%;
      bottom: -50px;
      left: -50px;
      animation: float 7s ease-in-out infinite reverse;
    }

    .illustration-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
    }

    .illustration-icon {
      font-size: 100px;
      margin-bottom: 20px;
      animation: bounce 2.5s ease-in-out infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }

    .illustration-text {
      font-size: 20px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    /* ===== ABOUT SECTION ===== */
    .about {
      padding: 100px 50px;
      background: white;
      position: relative;
    }

    .section-title {
      font-size: 48px;
      font-weight: 900;
      text-align: center;
      margin-bottom: 20px;
      color: #1a1a1a;
      letter-spacing: -1px;
    }

    .section-title span {
      background: linear-gradient(135deg, #1e5a3f 0%, #ff8c00 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .section-subtitle {
      font-size: 17px;
      color: #888;
      text-align: center;
      margin-bottom: 60px;
      max-width: 650px;
      margin-left: auto;
      margin-right: auto;
      line-height: 1.6;
    }

    .about-content {
      display: flex;
      gap: 80px;
      align-items: center;
    }

    .about-text {
      flex: 1;
    }

    .about-text p {
      font-size: 16px;
      color: #666;
      line-height: 1.9;
      margin-bottom: 25px;
    }

    .about-image {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .about-image-box {
      width: 100%;
      max-width: 380px;
      height: 380px;
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      border-radius: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 30px 60px rgba(255, 140, 0, 0.2);
      position: relative;
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .about-image-box:hover {
      transform: translateY(-10px);
    }

    .about-image-box::before {
      content: '';
      position: absolute;
      width: 250px;
      height: 250px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      top: -70px;
      right: -70px;
      animation: float 6s ease-in-out infinite;
    }

    .about-image-icon {
      font-size: 120px;
      color: white;
      position: relative;
      z-index: 2;
      animation: pulse 2s ease-in-out infinite;
    }

    /* ===== ADVANTAGES SECTION ===== */
    .advantages {
      padding: 100px 50px;
      background: linear-gradient(135deg, #f8f9fa 0%, #f0f4ff 100%);
      position: relative;
    }

    .advantages-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 35px;
      margin-top: 60px;
    }

    .advantage-card {
      background: white;
      padding: 45px 35px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      text-align: center;
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
    }

    .advantage-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #1e5a3f, #ff8c00);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.4s ease;
    }

    .advantage-card:hover::before {
      transform: scaleX(1);
    }

    .advantage-card:hover {
      transform: translateY(-15px);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
      border-color: #ff8c00;
    }

    .advantage-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(30, 90, 63, 0.05) 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      color: #1e5a3f;
      margin: 0 auto 25px;
      transition: all 0.4s ease;
    }

    .advantage-card:hover .advantage-icon {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      transform: scale(1.15) rotateY(180deg);
    }

    .advantage-icon.orange {
      color: #ff8c00;
      background: linear-gradient(135deg, rgba(255, 140, 0, 0.1) 0%, rgba(255, 140, 0, 0.05) 100%);
    }

    .advantage-card:hover .advantage-icon.orange {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      color: white;
    }

    .advantage-card h3 {
      font-size: 20px;
      font-weight: 800;
      color: #1a1a1a;
      margin-bottom: 15px;
      letter-spacing: -0.5px;
    }

    .advantage-card p {
      font-size: 15px;
      color: #888;
      line-height: 1.7;
    }

    /* ===== FEATURES SECTION ===== */
    .features {
      padding: 100px 50px;
      background: white;
      position: relative;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-top: 60px;
    }

    .feature-card {
      background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
      padding: 35px 30px;
      border-radius: 18px;
      border: 2px solid #f0f0f0;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200px;
      height: 200px;
      background: radial-gradient(circle, rgba(255, 140, 0, 0.1) 0%, transparent 70%);
      border-radius: 50%;
      transition: all 0.4s ease;
    }

    .feature-card:hover::before {
      top: -25%;
      right: -25%;
    }

    .feature-card:hover {
      border-color: #ff8c00;
      box-shadow: 0 20px 50px rgba(255, 140, 0, 0.15);
      transform: translateY(-10px);
    }

    .feature-card-icon {
      font-size: 45px;
      color: #1e5a3f;
      margin-bottom: 20px;
      transition: all 0.4s ease;
      position: relative;
      z-index: 2;
    }

    .feature-card:hover .feature-card-icon {
      color: #ff8c00;
      transform: scale(1.2) rotate(10deg);
    }

    .feature-card-icon.orange {
      color: #ff8c00;
    }

    .feature-card h4 {
      font-size: 18px;
      font-weight: 800;
      color: #1a1a1a;
      margin-bottom: 12px;
      position: relative;
      z-index: 2;
    }

    .feature-card p {
      font-size: 14px;
      color: #888;
      line-height: 1.7;
      position: relative;
      z-index: 2;
    }

    /* ===== CTA SECTION ===== */
    .cta-section {
      padding: 80px 50px;
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      position: relative;
      overflow: hidden;
      text-align: center;
    }

    .cta-section::before {
      content: '';
      position: absolute;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(255, 140, 0, 0.1) 0%, transparent 70%);
      border-radius: 50%;
      top: -200px;
      right: -200px;
    }

    .cta-section::after {
      content: '';
      position: absolute;
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(255, 140, 0, 0.08) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -150px;
      left: -150px;
    }

    .cta-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
      margin: 0 auto;
    }

    .cta-content h2 {
      font-size: 44px;
      font-weight: 900;
      margin-bottom: 20px;
      letter-spacing: -1px;
    }

    .cta-content p {
      font-size: 18px;
      margin-bottom: 40px;
      opacity: 0.95;
      line-height: 1.8;
    }

    .cta-buttons {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-cta-white {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 36px;
      background: white;
      color: #1e5a3f;
      border: none;
      border-radius: 40px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .btn-cta-white:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }

    /* ===== FOOTER ===== */
    .footer {
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
      color: white;
      padding: 70px 50px 30px;
      position: relative;
      overflow: hidden;
    }

    .footer::before {
      content: '';
      position: absolute;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(255, 140, 0, 0.1) 0%, transparent 70%);
      border-radius: 50%;
      top: -150px;
      right: -150px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 50px;
      margin-bottom: 50px;
      position: relative;
      z-index: 2;
    }

    .footer-section h4 {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 25px;
      color: #ffd700;
      letter-spacing: 0.5px;
    }

    .footer-section p {
      font-size: 15px;
      line-height: 1.8;
      opacity: 0.85;
      margin-bottom: 15px;
    }

    .footer-section ul {
      list-style: none;
    }

    .footer-section ul li {
      margin-bottom: 15px;
    }

    .footer-section ul li a {
      color: white;
      text-decoration: none;
      font-size: 14px;
      transition: all 0.3s ease;
      opacity: 0.8;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .footer-section ul li a:hover {
      opacity: 1;
      color: #ffd700;
      transform: translateX(5px);
    }

    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-icon {
      width: 45px;
      height: 45px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 18px;
      transition: all 0.3s ease;
      cursor: pointer;
      border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .social-icon:hover {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      color: white;
      transform: translateY(-5px);
      border-color: #ff8c00;
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 30px;
      text-align: center;
      font-size: 14px;
      opacity: 0.7;
      position: relative;
      z-index: 2;
      line-height: 1.8;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
      .hero {
        flex-direction: column;
        padding: 40px 30px;
      }

      .hero-right {
        margin-top: 50px;
      }

      .hero-title {
        font-size: 48px;
      }

      .illustration {
        max-width: 380px;
        height: 380px;
      }

      .about-content {
        flex-direction: column;
        gap: 50px;
      }

      .section-title {
        font-size: 38px;
      }
    }

    @media (max-width: 768px) {
      .navbar {
        padding: 10px 20px;
      }

      .navbar-logo img {
        width: 40px;
      }

      .navbar-logo-text {
        font-size: 18px;
      }

      .navbar-right {
        gap: 10px;
      }

      .nav-btn {
        padding: 8px 16px;
        font-size: 13px;
      }

      .hero {
        margin-top: 55px;
        padding: 30px 20px;
      }

      .hero-title {
        font-size: 36px;
      }

      .hero-subtitle {
        font-size: 18px;
      }

      .hero-description {
        font-size: 15px;
      }

      .hero-buttons {
        flex-direction: column;
      }

      .btn-cta {
        width: 100%;
        justify-content: center;
        padding: 14px 28px;
      }

      .hero-features {
        gap: 25px;
      }

      .feature-item {
        margin-bottom: 10px;
      }

      .illustration {
        max-width: 300px;
        height: 300px;
      }

      .illustration-icon {
        font-size: 70px;
      }

      .about, .advantages, .features, .cta-section, .footer {
        padding: 60px 20px;
      }

      .section-title {
        font-size: 32px;
      }

      .advantages-grid, .features-grid {
        gap: 20px;
        grid-template-columns: 1fr;
      }

      .cta-content h2 {
        font-size: 32px;
      }

      .cta-content p {
        font-size: 16px;
      }

      .cta-buttons {
        flex-direction: column;
      }

      .btn-cta-white {
        width: 100%;
        justify-content: center;
      }

      .footer-content {
        gap: 30px;
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar-logo">
      <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
      <div class="navbar-logo-text">PustakaKita</div>
    </div>
    <div class="navbar-right">
      <a href="<?php echo e(route('login')); ?>" class="nav-link">Masuk</a>
      <a href="<?php echo e(route('register')); ?>" class="nav-btn">
        <i class="fas fa-rocket"></i> Daftar Gratis
      </a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-left">
      <div class="hero-logo">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
      </div>

      <h1 class="hero-title">
        <span>Pustaka</span><br><span>Kita</span>
      </h1>

      <p class="hero-subtitle">Perpustakaan Digital Indonesia</p>
      <p class="hero-description">
        Jelajahi jutaan buku berkualitas tinggi dari berbagai genre. Akses unlimited, baca kapan saja, di mana saja dengan teknologi terdepan.
      </p>

      <div class="hero-buttons">
        <a href="<?php echo e(route('index')); ?>" class="btn-cta btn-cta-primary">
          <i class="fas fa-book-open"></i> Jelajahi Buku
        </a>
        <a href="<?php echo e(route('login')); ?>" class="btn-cta btn-cta-secondary">
          <i class="fas fa-play-circle"></i> Mulai Sekarang
        </a>
      </div>

      <div class="hero-features">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="feature-text">
            <h4>10,000+ Buku</h4>
            <p>Koleksi terlengkap</p>
          </div>
        </div>
        <div class="feature-item">
          <div class="feature-icon orange">
            <i class="fas fa-bolt"></i>
          </div>
          <div class="feature-text">
            <h4>Super Cepat</h4>
            <p>Loading instan</p>
          </div>
        </div>
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div class="feature-text">
            <h4>100% Aman</h4>
            <p>Privasi terjamin</p>
          </div>
        </div>
      </div>
    </div>

    <div class="hero-right">
      <div class="illustration">
        <div class="illustration-content">
          <div class="illustration-icon">
            <i class="fas fa-book-reader"></i>
          </div>
          <div class="illustration-text">Baca Sekarang</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section class="about">
    <h2 class="section-title">Tentang <span>PustakaKita</span></h2>
    <p class="section-subtitle">Platform perpustakaan digital yang revolusioner dengan teknologi terdepan untuk kenyamanan membaca Anda</p>
    
    <div class="about-content">
      <div class="about-text">
        <p>
          <strong>PustakaKita</strong> adalah solusi perpustakaan digital terdepan yang menghadirkan pengalaman membaca ke level yang baru. Dengan jutaan koleksi buku berkualitas tinggi, kami berkomitmen untuk membuat literasi digital dapat diakses oleh semua orang di Indonesia.
        </p>
        <p>
          Teknologi AI dan machine learning kami membantu Anda menemukan buku yang sempurna sesuai dengan preferensi unik Anda. Interface yang intuitif dan fitur-fitur canggih membuat setiap sesi membaca menjadi pengalaman yang tak terlupakan.
        </p>
        <p>
          Bergabunglah dengan komunitas pembaca kami yang terus berkembang dan nikmati akses unlimited ke perpustakaan digital terbesar se-Asia Tenggara. Investasi terbaik untuk pengetahuan dan hiburan Anda!
        </p>
      </div>
      <div class="about-image">
        <div class="about-image-box">
          <i class="fas fa-book-open"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- ADVANTAGES SECTION -->
  <section class="advantages">
    <h2 class="section-title">Keunggulan <span>PustakaKita</span></h2>
    <p class="section-subtitle">Rasakan perbedaan dengan fitur-fitur eksklusif yang dirancang untuk kenyamanan maksimal Anda</p>
    
    <div class="advantages-grid">
      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-infinity"></i>
        </div>
        <h3>Akses Unlimited</h3>
        <p>Baca koleksi buku tanpa batas kapan saja tanpa khawatir biaya tambahan atau pembatasan waktu.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-search"></i>
        </div>
        <h3>Pencarian AI</h3>
        <p>Teknologi AI canggih membantu Anda menemukan buku yang sempurna dalam hitungan detik dengan rekomendasi personal.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h3>Simpan Favorit</h3>
        <p>Tandai buku favorit Anda, buat wishlist, dan bagikan dengan teman dalam satu platform terpadu.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3>Multi-Device Sync</h3>
        <p>Baca di smartphone, tablet, atau desktop dengan sinkronisasi otomatis progress membaca Anda di semua perangkat.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Keamanan Bank</h3>
        <p>Data pribadi Anda dilindungi dengan enkripsi military-grade dan sertifikasi keamanan internasional tertinggi.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-headset"></i>
        </div>
        <h3>Support 24/7</h3>
        <p>Tim customer support kami tersedia 24/7 dalam bahasa Indonesia dengan waktu respons kurang dari 5 menit.</p>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="features">
    <h2 class="section-title">Fitur Menarik <span>PustakaKita</span></h2>
    <p class="section-subtitle">Nikmati pengalaman membaca yang lebih interaktif dengan fitur-fitur inovatif kami</p>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-bookmark"></i>
        </div>
        <h4>Bookmark & Catatan</h4>
        <p>Tandai halaman penting, buat highlight, dan tulis catatan pribadi untuk setiap buku yang Anda baca.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-list"></i>
        </div>
        <h4>Daftar Bacaan Pintar</h4>
        <p>Kelola daftar bacaan dengan label, filter, dan prioritas sesuai jadwal dan preferensi Anda.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-star"></i>
        </div>
        <h4>Rating & Review</h4>
        <p>Berikan rating dan ulasan mendalam untuk membantu komunitas menemukan buku yang benar-benar bagus.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-sliders-h"></i>
        </div>
        <h4>Customizable Reader</h4>
        <p>Atur ukuran font, jenis font, spacing, dan warna background sesuai kenyamanan mata Anda.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-moon"></i>
        </div>
        <h4>Dark & Light Mode</h4>
        <p>Pilih tema terang atau gelap dengan filter cahaya otomatis untuk kenyamanan membaca maksimal.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-chart-line"></i>
        </div>
        <h4>Reading Analytics</h4>
        <p>Pantau progress membaca, statistik harian, dan capai target membaca bulanan dengan dashboard interaktif.</p>
      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section class="cta-section">
    <div class="cta-content">
      <h2>Siap Memulai Perjalanan Membaca?</h2>
      <p>Daftar sekarang dan dapatkan akses premium gratis selama 30 hari. Tidak perlu kartu kredit, tidak ada komitmen jangka panjang.</p>
      <div class="cta-buttons">
        <a href="<?php echo e(route('register')); ?>" class="btn-cta-white">
          <i class="fas fa-user-plus"></i> Daftar Sekarang
        </a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h4>Tentang Kami</h4>
        <p>PustakaKita adalah platform perpustakaan digital terpercaya yang menghadirkan jutaan buku berkualitas tinggi dengan teknologi terdepan untuk pengalaman membaca terbaik.</p>
        <div class="social-icons">
          <div class="social-icon">
            <i class="fab fa-facebook-f"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-twitter"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-instagram"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-linkedin-in"></i>
          </div>
        </div>
      </div>

      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Beranda</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Jelajahi Buku</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Blog</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Kategori Populer</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Fiksi & Novel</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Non-Fiksi</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Pendidikan</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Anak-Anak</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Dukungan</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ & Help</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Kebijakan Privasi</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Syarat & Ketentuan</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Hubungi Kami</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2026 <strong>PustakaKita</strong>. Semua hak cipta dilindungi. Dipersembahkan dengan <i class="fas fa-heart" style="color: #ff8c00;"></i> untuk pecinta literasi digital Indonesia.</p>
      <p>Platform perpustakaan digital terpercaya untuk seluruh nusantara | Investasi terbaik untuk pengetahuan Anda</p>
    </div>
  </footer>
</body>
</html>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #ffffff;
      color: #333;
      scroll-behavior: smooth;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      background: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .navbar-logo img {
      width: 45px;
      height: 45px;
      object-fit: contain;
    }

    .navbar-logo-text {
      font-size: 20px;
      font-weight: 700;
      background: linear-gradient(135deg, #1e5a3f 0%, #ff8c00 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .navbar-right {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-link {
      color: #333;
      text-decoration: none;
      font-weight: 500;
      font-size: 14px;
      transition: all 0.3s ease;
      padding: 8px 0;
      border-bottom: 2px solid transparent;
    }

    .nav-link:hover {
      color: #ff8c00;
      border-bottom-color: #ff8c00;
    }

    .nav-btn {
      padding: 10px 20px;
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .nav-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(30, 90, 63, 0.3);
    }

    /* ===== HERO SECTION ===== */
    .hero {
      margin-top: 60px;
      min-height: calc(100vh - 60px);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 50px;
      background: linear-gradient(135deg, #f5f5f5 0%, #fafafa 100%);
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      width: 400px;
      height: 400px;
      background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
      border-radius: 50%;
      top: -100px;
      right: -100px;
      animation: float 6s ease-in-out infinite;
    }

    .hero::after {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: linear-gradient(135deg, rgba(255, 140, 0, 0.08) 0%, rgba(30, 90, 63, 0.08) 100%);
      border-radius: 50%;
      bottom: -50px;
      left: -50px;
      animation: float 8s ease-in-out infinite reverse;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(20px); }
    }

    .hero-left {
      flex: 1;
      position: relative;
      z-index: 2;
      animation: slideInLeft 0.8s ease-out;
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-logo {
      margin-bottom: 30px;
      display: inline-block;
    }

    .hero-logo img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    }

    .hero-title {
      font-size: 56px;
      font-weight: 800;
      margin-bottom: 20px;
      line-height: 1.1;
      color: #1a1a1a;
    }

    .hero-title span:first-child {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-title span:last-child {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-subtitle {
      font-size: 18px;
      color: #666;
      margin-bottom: 15px;
      line-height: 1.6;
    }

    .hero-description {
      font-size: 15px;
      color: #888;
      margin-bottom: 40px;
      line-height: 1.8;
      max-width: 500px;
    }

    .hero-buttons {
      display: flex;
      gap: 15px;
      margin-bottom: 50px;
    }

    .btn-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 32px;
      border: none;
      border-radius: 30px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .btn-cta-primary {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      box-shadow: 0 8px 20px rgba(30, 90, 63, 0.25);
    }

    .btn-cta-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(30, 90, 63, 0.35);
    }

    .btn-cta-secondary {
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      color: white;
      box-shadow: 0 8px 20px rgba(255, 140, 0, 0.25);
    }

    .btn-cta-secondary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(255, 140, 0, 0.35);
    }

    .hero-features {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .feature-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: #1e5a3f;
      flex-shrink: 0;
    }

    .feature-icon.orange {
      color: #ff8c00;
    }

    .feature-text {
      display: flex;
      flex-direction: column;
    }

    .feature-text h4 {
      font-size: 14px;
      font-weight: 600;
      color: #333;
      margin-bottom: 4px;
    }

    .feature-text p {
      font-size: 13px;
      color: #888;
    }

    .hero-right {
      flex: 1;
      position: relative;
      z-index: 2;
      display: flex;
      justify-content: center;
      align-items: center;
      animation: slideInRight 0.8s ease-out;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .illustration {
      width: 100%;
      max-width: 400px;
      height: 400px;
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(30, 90, 63, 0.15);
    }

    .illustration::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 50%;
      top: -50px;
      right: -50px;
    }

    .illustration::after {
      content: '';
      position: absolute;
      width: 150px;
      height: 150px;
      background: rgba(255, 140, 0, 0.1);
      border-radius: 50%;
      bottom: -30px;
      left: -30px;
    }

    .illustration-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
    }

    .illustration-icon {
      font-size: 80px;
      margin-bottom: 20px;
      animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .illustration-text {
      font-size: 18px;
      font-weight: 600;
    }

    /* ===== ABOUT SECTION ===== */
    .about {
      padding: 80px 50px;
      background: white;
      position: relative;
    }

    .section-title {
      font-size: 42px;
      font-weight: 800;
      text-align: center;
      margin-bottom: 20px;
      color: #1a1a1a;
    }

    .section-title span {
      background: linear-gradient(135deg, #1e5a3f 0%, #ff8c00 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .section-subtitle {
      font-size: 16px;
      color: #888;
      text-align: center;
      margin-bottom: 50px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .about-content {
      display: flex;
      gap: 60px;
      align-items: center;
    }

    .about-text {
      flex: 1;
    }

    .about-text p {
      font-size: 15px;
      color: #666;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    .about-image {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .about-image-box {
      width: 100%;
      max-width: 350px;
      height: 350px;
      background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 20px 60px rgba(255, 140, 0, 0.15);
      position: relative;
      overflow: hidden;
    }

    .about-image-box::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      top: -50px;
      right: -50px;
    }

    .about-image-icon {
      font-size: 100px;
      color: white;
      position: relative;
      z-index: 2;
    }

    /* ===== ADVANTAGES SECTION ===== */
    .advantages {
      padding: 80px 50px;
      background: linear-gradient(135deg, #f5f5f5 0%, #fafafa 100%);
      position: relative;
    }

    .advantages-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .advantage-card {
      background: white;
      padding: 35px 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      text-align: center;
    }

    .advantage-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .advantage-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 35px;
      color: #1e5a3f;
      margin: 0 auto 20px;
    }

    .advantage-icon.orange {
      color: #ff8c00;
    }

    .advantage-card h3 {
      font-size: 18px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 12px;
    }

    .advantage-card p {
      font-size: 14px;
      color: #888;
      line-height: 1.6;
    }

    /* ===== FEATURES SECTION ===== */
    .features {
      padding: 80px 50px;
      background: white;
      position: relative;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-top: 50px;
    }

    .feature-card {
      background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
      padding: 30px 25px;
      border-radius: 12px;
      border: 2px solid #f0f0f0;
      transition: all 0.3s ease;
    }

    .feature-card:hover {
      border-color: #ff8c00;
      box-shadow: 0 10px 30px rgba(255, 140, 0, 0.15);
    }

    .feature-card-icon {
      font-size: 40px;
      color: #1e5a3f;
      margin-bottom: 15px;
    }

    .feature-card-icon.orange {
      color: #ff8c00;
    }

    .feature-card h4 {
      font-size: 16px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 10px;
    }

    .feature-card p {
      font-size: 13px;
      color: #888;
      line-height: 1.6;
    }

    /* ===== FOOTER ===== */
    .footer {
      background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
      color: white;
      padding: 60px 50px 30px;
      position: relative;
      overflow: hidden;
    }

    .footer::before {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: rgba(255, 140, 0, 0.1);
      border-radius: 50%;
      top: -100px;
      right: -100px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
      position: relative;
      z-index: 2;
    }

    .footer-section h4 {
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 20px;
      color: #ffd700;
    }

    .footer-section p {
      font-size: 14px;
      line-height: 1.8;
      opacity: 0.9;
      margin-bottom: 15px;
    }

    .footer-section ul {
      list-style: none;
    }

    .footer-section ul li {
      margin-bottom: 12px;
    }

    .footer-section ul li a {
      color: white;
      text-decoration: none;
      font-size: 14px;
      transition: all 0.3s ease;
      opacity: 0.8;
    }

    .footer-section ul li a:hover {
      opacity: 1;
      color: #ffd700;
      padding-left: 5px;
    }

    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-icon {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 18px;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .social-icon:hover {
      background: #ffd700;
      color: #1e5a3f;
      transform: translateY(-3px);
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 30px;
      text-align: center;
      font-size: 13px;
      opacity: 0.8;
      position: relative;
      z-index: 2;
    }

    .footer-bottom p {
      margin-bottom: 10px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
      .hero {
        flex-direction: column;
        padding: 40px 30px;
      }

      .hero-right {
        margin-top: 40px;
      }

      .hero-title {
        font-size: 42px;
      }

      .illustration {
        max-width: 350px;
        height: 350px;
      }

      .illustration-icon {
        font-size: 60px;
      }

      .about-content {
        flex-direction: column;
        gap: 40px;
      }
    }

    @media (max-width: 768px) {
      .navbar {
        padding: 12px 20px;
      }

      .navbar-logo img {
        width: 40px;
      }

      .navbar-right {
        gap: 10px;
      }

      .nav-btn {
        padding: 8px 16px;
        font-size: 13px;
      }

      .hero {
        margin-top: 55px;
        padding: 30px 20px;
      }

      .hero-title {
        font-size: 32px;
      }

      .hero-subtitle {
        font-size: 16px;
      }

      .hero-description {
        font-size: 14px;
      }

      .hero-buttons {
        flex-direction: column;
      }

      .btn-cta {
        width: 100%;
        justify-content: center;
      }

      .hero-features {
        gap: 20px;
      }

      .illustration {
        max-width: 280px;
        height: 280px;
      }

      .illustration-icon {
        font-size: 50px;
      }

      .about, .advantages, .features, .footer {
        padding: 50px 20px;
      }

      .section-title {
        font-size: 32px;
      }

      .advantages-grid, .features-grid {
        gap: 20px;
      }

      .footer-content {
        gap: 30px;
      }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar-logo">
      <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
      <div class="navbar-logo-text">PustakaKita</div>
    </div>
    <div class="navbar-right">
      <a href="<?php echo e(route('login')); ?>" class="nav-link">
        <i class="fas fa-sign-in-alt"></i> Masuk
      </a>
      <a href="<?php echo e(route('register')); ?>" class="nav-btn">
        <i class="fas fa-user-plus"></i> Daftar
      </a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-left">
      <div class="hero-logo">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
      </div>

      <h1 class="hero-title">
        <span>Pustaka</span><span>Kita</span>
      </h1>

      <p class="hero-subtitle">Perpustakaan Digital Indonesia</p>
      <p class="hero-description">
        Jelajahi koleksi buku terlengkap dengan akses mudah, cepat, dan aman. Baca buku favorit Anda kapan saja dan di mana saja.
      </p>

      <div class="hero-buttons">
        <a href="<?php echo e(route('index')); ?>" class="btn-cta btn-cta-primary">
          <i class="fas fa-book-open"></i> Jelajahi Buku
        </a>
        <a href="<?php echo e(route('login')); ?>" class="btn-cta btn-cta-secondary">
          <i class="fas fa-arrow-right"></i> Mulai Sekarang
        </a>
      </div>

      <div class="hero-features">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-book"></i>
          </div>
          <div class="feature-text">
            <h4>10,000+ Buku</h4>
            <p>Koleksi terlengkap</p>
          </div>
        </div>
        <div class="feature-item">
          <div class="feature-icon orange">
            <i class="fas fa-lock"></i>
          </div>
          <div class="feature-text">
            <h4>Aman & Terpercaya</h4>
            <p>Data terlindungi</p>
          </div>
        </div>
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <div class="feature-text">
            <h4>Akses Dimana Saja</h4>
            <p>Semua perangkat</p>
          </div>
        </div>
      </div>
    </div>

    <div class="hero-right">
      <div class="illustration">
        <div class="illustration-content">
          <div class="illustration-icon">
            <i class="fas fa-book-reader"></i>
          </div>
          <div class="illustration-text">Baca Sekarang</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section class="about">
    <h2 class="section-title">Tentang <span>PustakaKita</span></h2>
    <p class="section-subtitle">Platform perpustakaan digital yang menyediakan akses ke ribuan buku berkualitas tinggi</p>
    
    <div class="about-content">
      <div class="about-text">
        <p>
          PustakaKita adalah platform perpustakaan digital terkemuka yang dirancang untuk memberikan akses mudah dan terjangkau ke koleksi buku terlengkap di Indonesia. Kami berkomitmen untuk mempromosikan budaya membaca dan memastikan setiap orang memiliki akses ke pengetahuan.
        </p>
        <p>
          Dengan teknologi terdepan dan desain yang user-friendly, PustakaKita memudahkan Anda untuk menemukan, membaca, dan mengelola koleksi buku digital Anda. Dari fiksi hingga non-fiksi, dari buku anak-anak hingga buku dewasa, semua tersedia di satu platform.
        </p>
        <p>
          Bergabunglah dengan ribuan pembaca yang telah mempercayai PustakaKita sebagai teman setia dalam perjalanan membaca mereka. Dapatkan akses unlimited ke perpustakaan digital kami dan tingkatkan pengetahuan Anda setiap hari.
        </p>
      </div>
      <div class="about-image">
        <div class="about-image-box">
          <i class="fas fa-book-open"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- ADVANTAGES SECTION -->
  <section class="advantages">
    <h2 class="section-title">Keunggulan <span>PustakaKita</span></h2>
    <p class="section-subtitle">Nikmati berbagai keunggulan eksklusif sebagai member PustakaKita</p>
    
    <div class="advantages-grid">
      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-infinity"></i>
        </div>
        <h3>Akses Unlimited</h3>
        <p>Baca koleksi buku tanpa batas kapan saja dan di mana saja tanpa khawatir biaya tambahan.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-search"></i>
        </div>
        <h3>Pencarian Mudah</h3>
        <p>Fitur pencarian canggih membantu Anda menemukan buku yang Anda cari dalam hitungan detik.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h3>Simpan Favorit</h3>
        <p>Tandai buku favorit Anda dan akses daftar koleksi pribadi Anda kapan saja dengan mudah.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3>Multi-Device</h3>
        <p>Baca di smartphone, tablet, atau desktop dengan sinkronisasi otomatis antar perangkat.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Keamanan Data</h3>
        <p>Data pribadi Anda dilindungi dengan enkripsi tingkat bank untuk keamanan maksimal.</p>
      </div>

      <div class="advantage-card">
        <div class="advantage-icon orange">
          <i class="fas fa-headset"></i>
        </div>
        <h3>Dukungan 24/7</h3>
        <p>Tim customer support kami siap membantu Anda kapan saja dengan respons cepat dan profesional.</p>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="features">
    <h2 class="section-title">Fitur Menarik <span>PustakaKita</span></h2>
    <p class="section-subtitle">Teknologi terkini untuk pengalaman membaca yang optimal</p>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-bookmark"></i>
        </div>
        <h4>Bookmark & Catatan</h4>
        <p>Tandai halaman penting dan buat catatan saat membaca untuk referensi di masa depan.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-list"></i>
        </div>
        <h4>Daftar Bacaan</h4>
        <p>Buat dan kelola daftar bacaan pribadi Anda sesuai dengan preferensi dan jadwal membaca.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-star"></i>
        </div>
        <h4>Rating & Review</h4>
        <p>Berikan rating dan ulasan untuk membantu pembaca lain menemukan buku yang bagus.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-filter"></i>
        </div>
        <h4>Filter Canggih</h4>
        <p>Filter berdasarkan genre, penulis, rating, dan tahun penerbitan untuk pencarian optimal.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon">
          <i class="fas fa-adjust"></i>
        </div>
        <h4>Tema Bacaan</h4>
        <p>Pilih tema terang atau gelap sesuai preferensi Anda untuk kenyamanan membaca maksimal.</p>
      </div>

      <div class="feature-card">
        <div class="feature-card-icon orange">
          <i class="fas fa-clock"></i>
        </div>
        <h4>Riwayat Bacaan</h4>
        <p>Pantau progress membaca Anda dan lihat riwayat lengkap buku yang sudah dibaca.</p>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h4>Tentang Kami</h4>
        <p>PustakaKita adalah platform perpustakaan digital terpercaya yang membawa literasi digital ke seluruh Indonesia dengan koleksi buku berkualitas tinggi.</p>
        <div class="social-icons">
          <div class="social-icon">
            <i class="fab fa-facebook-f"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-twitter"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-instagram"></i>
          </div>
          <div class="social-icon">
            <i class="fab fa-linkedin-in"></i>
          </div>
        </div>
      </div>

      <div class="footer-section">
        <h4>Navigasi</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Beranda</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Jelajahi Buku</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Hubungi Kami</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Kategori</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Fiksi</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Non-Fiksi</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Pendidikan</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Anak-Anak</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Dukungan</h4>
        <ul>
          <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Kebijakan Privasi</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Syarat & Ketentuan</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Kontak Support</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2026 PustakaKita. Semua hak cipta dilindungi. Dipersembahkan dengan <i class="fas fa-heart" style="color: #ff8c00;"></i> untuk pecinta buku.</p>
      <p>Platform perpustakaan digital terpercaya untuk seluruh Indonesia</p>
    </div>
  </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/user/landing.blade.php ENDPATH**/ ?>