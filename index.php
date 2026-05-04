<?php
// Muhammad Bilal - Portfolio Landing Page
// Contact: +92-309-1893105 | Bilal.websdeveloper@gmail.com
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Muhammad Bilal | Full-Stack Developer & Digital Marketer</title>
  <meta name="description" content="Muhammad Bilal - Expert Full Stack Web Developer & Digital Marketer from Faisalabad, Pakistan. HTML, CSS, Bootstrap, Tailwind, JS, PHP, MySQL, MERN Stack, SEO, AI Marketing."/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --bg: #050508;
      --bg2: #0a0a12;
      --surface: #0f0f1a;
      --surface2: #14141f;
      --accent: #00f0ff;
      --accent2: #7b2fff;
      --accent3: #ff2f7b;
      --gold: #ffd700;
      --text: #e8e8f0;
      --muted: #6b6b8a;
      --glow: 0 0 40px rgba(0,240,255,0.3);
      --glow2: 0 0 40px rgba(123,47,255,0.3);
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Outfit', sans-serif;
      overflow-x: hidden;
      cursor: none;
    }

    /* CUSTOM CURSOR */
    .cursor {
      position: fixed; width: 12px; height: 12px;
      background: var(--accent); border-radius: 50%;
      pointer-events: none; z-index: 99999;
      transform: translate(-50%, -50%);
      transition: transform 0.1s, background 0.2s;
      mix-blend-mode: screen;
    }
    .cursor-ring {
      position: fixed; width: 40px; height: 40px;
      border: 1px solid rgba(0,240,255,0.4); border-radius: 50%;
      pointer-events: none; z-index: 99998;
      transform: translate(-50%, -50%);
      transition: all 0.15s ease;
    }

    /* SCROLLBAR */
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: var(--accent2); border-radius: 2px; }

    /* NOISE OVERLAY */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none; z-index: 9998; opacity: 0.5;
    }

    /* NAVBAR */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      padding: 20px 60px;
      display: flex; justify-content: space-between; align-items: center;
      background: rgba(5,5,8,0.8);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(0,240,255,0.08);
      animation: slideDown 0.8s ease both;
    }
    @keyframes slideDown { from { transform: translateY(-100%); opacity:0; } to { transform: translateY(0); opacity:1; } }
    .logo {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 28px; letter-spacing: 4px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .nav-links { display: flex; gap: 40px; list-style: none; }
    .nav-links a {
      color: var(--muted); text-decoration: none; font-size: 13px;
      font-weight: 500; letter-spacing: 2px; text-transform: uppercase;
      transition: color 0.3s;
      position: relative;
    }
    .nav-links a::after {
      content: ''; position: absolute; bottom: -4px; left: 0;
      width: 0; height: 1px; background: var(--accent);
      transition: width 0.3s;
    }
    .nav-links a:hover { color: var(--accent); }
    .nav-links a:hover::after { width: 100%; }

    /* HERO */
    .hero {
      min-height: 100vh;
      display: grid; grid-template-columns: 1fr 1fr;
      align-items: center;
      padding: 120px 60px 80px;
      position: relative; overflow: hidden;
    }
    .hero-bg-grid {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(0,240,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,240,255,0.03) 1px, transparent 1px);
      background-size: 60px 60px;
      animation: gridPan 20s linear infinite;
    }
    @keyframes gridPan { from { transform: translateY(0); } to { transform: translateY(60px); } }

    .hero-orb {
      position: absolute; border-radius: 50%;
      filter: blur(120px); pointer-events: none;
    }
    .orb1 { width: 600px; height: 600px; background: rgba(0,240,255,0.08); top: -200px; right: -100px; animation: orbFloat 8s ease-in-out infinite; }
    .orb2 { width: 400px; height: 400px; background: rgba(123,47,255,0.1); bottom: -100px; left: 200px; animation: orbFloat 10s ease-in-out infinite reverse; }
    .orb3 { width: 300px; height: 300px; background: rgba(255,47,123,0.06); top: 50%; left: -100px; animation: orbFloat 12s ease-in-out infinite 2s; }
    @keyframes orbFloat {
      0%,100% { transform: translateY(0) scale(1); }
      50% { transform: translateY(-30px) scale(1.05); }
    }

    .hero-content { position: relative; z-index: 2; }
    .hero-tag {
      display: inline-flex; align-items: center; gap: 8px;
      font-size: 11px; letter-spacing: 3px; text-transform: uppercase;
      color: var(--accent); font-family: 'JetBrains Mono', monospace;
      margin-bottom: 24px;
      opacity: 0; animation: fadeUp 0.8s ease 0.3s both;
    }
    .hero-tag::before {
      content: ''; width: 30px; height: 1px; background: var(--accent);
    }
    .hero-name {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(60px, 8vw, 110px);
      line-height: 0.9; letter-spacing: 2px;
      margin-bottom: 16px;
      opacity: 0; animation: fadeUp 0.8s ease 0.5s both;
    }
    .hero-name span {
      display: block;
      background: linear-gradient(135deg, #fff 0%, var(--accent) 50%, var(--accent2) 100%);
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      background-size: 200% auto;
      animation: shimmer 4s linear infinite;
    }
    @keyframes shimmer { to { background-position: 200% center; } }
    .hero-title-line {
      font-size: 15px; font-weight: 300; color: var(--muted);
      letter-spacing: 3px; text-transform: uppercase;
      margin-bottom: 32px;
      opacity: 0; animation: fadeUp 0.8s ease 0.7s both;
    }
    .hero-title-line span { color: var(--accent3); font-weight: 600; }
    .hero-desc {
      font-size: 16px; color: var(--muted); line-height: 1.8;
      max-width: 480px; margin-bottom: 48px;
      opacity: 0; animation: fadeUp 0.8s ease 0.9s both;
    }
    .hero-btns {
      display: flex; gap: 16px; flex-wrap: wrap;
      opacity: 0; animation: fadeUp 0.8s ease 1.1s both;
    }
    .btn-primary {
      padding: 14px 36px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: #000; font-weight: 700; font-size: 13px;
      letter-spacing: 2px; text-transform: uppercase;
      border: none; border-radius: 2px; cursor: none;
      text-decoration: none; display: inline-block;
      position: relative; overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: var(--glow); }
    .btn-outline {
      padding: 14px 36px;
      border: 1px solid rgba(0,240,255,0.3);
      color: var(--accent); font-weight: 600; font-size: 13px;
      letter-spacing: 2px; text-transform: uppercase;
      border-radius: 2px; cursor: none;
      text-decoration: none; display: inline-block;
      transition: all 0.3s; background: transparent;
    }
    .btn-outline:hover { background: rgba(0,240,255,0.08); border-color: var(--accent); box-shadow: var(--glow); }

    /* HERO IMAGE */
    .hero-visual {
      display: flex; justify-content: center; align-items: center;
      position: relative; z-index: 2;
      opacity: 0; animation: fadeLeft 1s ease 0.6s both;
    }
    @keyframes fadeLeft { from { transform: translateX(60px); opacity:0; } to { transform: translateX(0); opacity:1; } }
    .profile-frame {
      position: relative; width: 380px; height: 480px;
    }
    .profile-frame::before {
      content: '';
      position: absolute; inset: -2px;
      background: linear-gradient(135deg, var(--accent), var(--accent2), var(--accent3));
      border-radius: 4px;
      animation: rotateBorder 4s linear infinite;
      z-index: -1;
    }
    .profile-frame::after {
      content: '';
      position: absolute; inset: -20px;
      border: 1px solid rgba(0,240,255,0.1);
      border-radius: 8px;
      animation: pulseBorder 2s ease-in-out infinite;
    }
    @keyframes pulseBorder { 0%,100% { opacity:0.3; transform: scale(1); } 50% { opacity:1; transform: scale(1.02); } }
    .profile-img {
      width: 100%; height: 100%; object-fit: cover;
      border-radius: 4px; display: block;
      filter: contrast(1.1) saturate(0.9);
    }
    .profile-badge {
      position: absolute; bottom: -20px; right: -20px;
      background: var(--surface2);
      border: 1px solid rgba(0,240,255,0.2);
      padding: 16px 20px; border-radius: 4px;
      backdrop-filter: blur(20px);
      animation: badgeBounce 3s ease-in-out infinite;
    }
    @keyframes badgeBounce { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    .badge-num { font-family: 'Bebas Neue'; font-size: 36px; color: var(--accent); line-height: 1; }
    .badge-label { font-size: 10px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; }

    .profile-badge2 {
      position: absolute; top: -20px; left: -30px;
      background: linear-gradient(135deg, var(--accent2), var(--accent3));
      padding: 10px 16px; border-radius: 4px;
      font-size: 11px; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; color: #fff;
      animation: badgeBounce 3s ease-in-out infinite 1.5s;
    }

    /* SECTION COMMONS */
    section { padding: 100px 60px; position: relative; overflow: hidden; }
    .section-tag {
      font-family: 'JetBrains Mono'; font-size: 11px;
      color: var(--accent); letter-spacing: 4px;
      text-transform: uppercase; margin-bottom: 12px;
      opacity: 0; transform: translateY(30px);
      transition: all 0.7s ease;
    }
    .section-tag.visible { opacity:1; transform: translateY(0); }
    .section-title {
      font-family: 'Bebas Neue'; font-size: clamp(48px, 6vw, 80px);
      line-height: 1; letter-spacing: 2px; margin-bottom: 60px;
      opacity: 0; transform: translateY(40px);
      transition: all 0.7s ease 0.1s;
    }
    .section-title.visible { opacity:1; transform: translateY(0); }

    @keyframes fadeUp { from { transform: translateY(40px); opacity:0; } to { transform: translateY(0); opacity:1; } }

    /* MARQUEE BAND */
    .marquee-band {
      background: linear-gradient(135deg, var(--accent2), var(--accent));
      padding: 18px 0; overflow: hidden;
      border-top: 1px solid rgba(255,255,255,0.1);
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .marquee-track {
      display: flex; gap: 60px; white-space: nowrap;
      animation: marqueeScroll 20s linear infinite;
    }
    @keyframes marqueeScroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    .marquee-item {
      font-family: 'Bebas Neue'; font-size: 18px;
      letter-spacing: 4px; color: rgba(0,0,0,0.7);
      display: flex; align-items: center; gap: 20px;
    }
    .marquee-dot { width: 6px; height: 6px; background: rgba(0,0,0,0.5); border-radius: 50%; }

    /* SKILLS / STACKS */
    .stacks-grid {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
    }
    .stack-card {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 4px; padding: 32px;
      position: relative; overflow: hidden;
      opacity: 0; transform: translateY(40px);
      transition: all 0.6s ease;
    }
    .stack-card.visible { opacity:1; transform: translateY(0); }
    .stack-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      transform: scaleX(0); transition: transform 0.4s ease;
    }
    .stack-card:hover { border-color: rgba(0,240,255,0.2); transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
    .stack-card:hover::before { transform: scaleX(1); }
    .stack-icon { font-size: 36px; margin-bottom: 16px; }
    .stack-cat {
      font-family: 'JetBrains Mono'; font-size: 10px;
      color: var(--accent); letter-spacing: 3px;
      text-transform: uppercase; margin-bottom: 8px;
    }
    .stack-name { font-family: 'Bebas Neue'; font-size: 28px; letter-spacing: 2px; margin-bottom: 12px; }
    .stack-desc { font-size: 13px; color: var(--muted); line-height: 1.7; margin-bottom: 20px; }
    .stack-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .tag {
      padding: 4px 12px; border: 1px solid rgba(0,240,255,0.2);
      border-radius: 2px; font-family: 'JetBrains Mono';
      font-size: 10px; color: var(--accent); letter-spacing: 1px;
    }

    /* SKILLS BARS */
    .skills-section { background: var(--bg2); }
    .skills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px 80px; }
    .skill-item {
      opacity: 0; transform: translateX(-30px);
      transition: all 0.6s ease;
    }
    .skill-item.visible { opacity:1; transform: translateX(0); }
    .skill-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
    .skill-name { font-size: 13px; font-weight: 600; letter-spacing: 1px; }
    .skill-pct { font-family: 'JetBrains Mono'; font-size: 12px; color: var(--accent); }
    .skill-bar { height: 3px; background: rgba(255,255,255,0.06); border-radius: 2px; overflow: hidden; }
    .skill-fill {
      height: 100%; border-radius: 2px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      width: 0%; transition: width 1.2s ease;
    }

    /* SERVICES */
    .services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .service-card {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 4px; padding: 36px 28px;
      text-align: center;
      opacity: 0; transform: translateY(50px) scale(0.95);
      transition: all 0.6s ease;
    }
    .service-card.visible { opacity:1; transform: translateY(0) scale(1); }
    .service-card:hover { background: var(--surface2); box-shadow: 0 30px 80px rgba(0,0,0,0.5); transform: translateY(-8px) scale(1.02); }
    .service-icon { font-size: 42px; margin-bottom: 20px; display: block; }
    .service-title { font-family: 'Bebas Neue'; font-size: 22px; letter-spacing: 2px; margin-bottom: 12px; }
    .service-desc { font-size: 13px; color: var(--muted); line-height: 1.7; }

    /* DIGITAL MARKETING */
    .marketing-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .marketing-visual { position: relative; }
    .marketing-circle {
      width: 400px; height: 400px;
      border: 1px solid rgba(0,240,255,0.1);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      position: relative; margin: 0 auto;
      animation: rotateSlow 30s linear infinite;
    }
    .marketing-circle::before {
      content: ''; position: absolute; inset: 20px;
      border: 1px dashed rgba(123,47,255,0.2); border-radius: 50%;
    }
    @keyframes rotateSlow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    .m-center {
      width: 180px; height: 180px;
      background: linear-gradient(135deg, var(--accent2), var(--accent));
      border-radius: 50%;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      animation: rotateSlow 30s linear infinite reverse;
      box-shadow: 0 0 60px rgba(0,240,255,0.3);
    }
    .m-center span { font-family: 'Bebas Neue'; font-size: 36px; color: #000; }
    .m-center small { font-size: 9px; color: rgba(0,0,0,0.7); letter-spacing: 2px; text-transform: uppercase; }
    .m-orbit {
      position: absolute; width: 60px; height: 60px;
      background: var(--surface2);
      border: 1px solid rgba(0,240,255,0.3);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
      animation: rotateSlow 30s linear infinite reverse;
    }
    .m-orbit:nth-child(1) { top: -30px; left: 50%; transform: translateX(-50%); }
    .m-orbit:nth-child(2) { top: 50%; right: -30px; transform: translateY(-50%); }
    .m-orbit:nth-child(3) { bottom: -30px; left: 50%; transform: translateX(-50%); }
    .m-orbit:nth-child(4) { top: 50%; left: -30px; transform: translateY(-50%); }
    .marketing-items { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .m-item {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 4px; padding: 20px;
      opacity: 0; transform: translateX(40px);
      transition: all 0.6s ease;
    }
    .m-item.visible { opacity:1; transform: translateX(0); }
    .m-item:hover { border-color: rgba(0,240,255,0.2); }
    .m-item-icon { font-size: 28px; margin-bottom: 10px; }
    .m-item-title { font-weight: 700; font-size: 14px; margin-bottom: 6px; }
    .m-item-desc { font-size: 12px; color: var(--muted); line-height: 1.6; }

    /* STATS */
    .stats-section {
      background: linear-gradient(135deg, rgba(0,240,255,0.05), rgba(123,47,255,0.05));
      border-top: 1px solid rgba(0,240,255,0.1);
      border-bottom: 1px solid rgba(0,240,255,0.1);
      padding: 60px;
    }
    .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 40px; text-align: center; }
    .stat-item {
      opacity: 0; transform: translateY(30px);
      transition: all 0.6s ease;
    }
    .stat-item.visible { opacity:1; transform: translateY(0); }
    .stat-num {
      font-family: 'Bebas Neue'; font-size: 64px; line-height: 1;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .stat-label { font-size: 12px; color: var(--muted); letter-spacing: 3px; text-transform: uppercase; margin-top: 8px; }

    /* CONTACT */
    .contact-section { background: var(--bg2); }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start; }
    .contact-info-items { display: flex; flex-direction: column; gap: 24px; margin-top: 40px; }
    .contact-item {
      display: flex; align-items: center; gap: 20px;
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 4px; padding: 24px;
      text-decoration: none; color: inherit;
      opacity: 0; transform: translateX(-30px);
      transition: all 0.6s ease;
    }
    .contact-item.visible { opacity:1; transform: translateX(0); }
    .contact-item:hover { border-color: rgba(0,240,255,0.3); transform: translateX(8px); box-shadow: var(--glow); }
    .contact-icon { font-size: 28px; }
    .contact-label { font-size: 10px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 4px; }
    .contact-val { font-family: 'JetBrains Mono'; font-size: 14px; color: var(--accent); }

    /* CONTACT FORM */
    .contact-form { display: flex; flex-direction: column; gap: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-label { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); }
    .form-input, .form-textarea {
      background: var(--surface);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 2px; padding: 14px 18px;
      color: var(--text); font-family: 'Outfit'; font-size: 14px;
      outline: none; transition: border-color 0.3s;
    }
    .form-input:focus, .form-textarea:focus { border-color: var(--accent); }
    .form-textarea { resize: vertical; min-height: 120px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* FOOTER */
    footer {
      background: var(--bg);
      border-top: 1px solid rgba(255,255,255,0.05);
      padding: 40px 60px;
      display: flex; justify-content: space-between; align-items: center;
    }
    .footer-logo { font-family: 'Bebas Neue'; font-size: 22px; letter-spacing: 4px; color: var(--muted); }
    .footer-copy { font-size: 12px; color: var(--muted); }
    .footer-socials { display: flex; gap: 16px; }
    .social-btn {
      width: 40px; height: 40px;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 2px;
      display: flex; align-items: center; justify-content: center;
      text-decoration: none; font-size: 16px;
      transition: all 0.3s;
    }
    .social-btn:hover { border-color: var(--accent); background: rgba(0,240,255,0.08); transform: translateY(-3px); }

    /* FLOATING WHATSAPP */
    .wa-float {
      position: fixed; bottom: 40px; right: 40px; z-index: 9000;
      width: 60px; height: 60px;
      background: #25D366;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 28px; text-decoration: none;
      box-shadow: 0 8px 32px rgba(37,211,102,0.4);
      animation: waPulse 2s ease-in-out infinite;
      transition: transform 0.3s;
    }
    .wa-float:hover { transform: scale(1.15); }
    @keyframes waPulse {
      0%,100% { box-shadow: 0 8px 32px rgba(37,211,102,0.4); }
      50% { box-shadow: 0 8px 60px rgba(37,211,102,0.7); }
    }

    /* SCROLL TOP */
    .scroll-top {
      position: fixed; bottom: 40px; left: 40px; z-index: 9000;
      width: 46px; height: 46px;
      background: var(--surface2);
      border: 1px solid rgba(0,240,255,0.2);
      border-radius: 2px;
      display: flex; align-items: center; justify-content: center;
      cursor: none; font-size: 20px; color: var(--accent);
      transition: all 0.3s; opacity: 0;
    }
    .scroll-top.show { opacity:1; }
    .scroll-top:hover { background: var(--accent); color: #000; transform: translateY(-4px); }

    /* DIVIDER LINE */
    .glowing-divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--accent), var(--accent2), transparent);
      opacity: 0.3; margin: 0;
    }

    @media (max-width: 1024px) {
      nav { padding: 20px 30px; }
      .hero { grid-template-columns: 1fr; padding: 120px 30px 60px; text-align: center; }
      .hero-visual { margin-top: 60px; }
      .hero-btns { justify-content: center; }
      .hero-desc { margin: 0 auto 48px; }
      .stacks-grid { grid-template-columns: 1fr 1fr; }
      .services-grid { grid-template-columns: 1fr 1fr; }
      .marketing-grid { grid-template-columns: 1fr; }
      .contact-grid { grid-template-columns: 1fr; }
      section { padding: 80px 30px; }
      .stats-grid { grid-template-columns: 1fr 1fr; gap: 30px; }
      .profile-frame { width: 300px; height: 380px; }
      footer { flex-direction: column; gap: 20px; text-align: center; }
    }
    @media (max-width: 640px) {
      .stacks-grid { grid-template-columns: 1fr; }
      .services-grid { grid-template-columns: 1fr; }
      .skills-grid { grid-template-columns: 1fr; }
      .form-row { grid-template-columns: 1fr; }
      .nav-links { display: none; }
      .hero-name { font-size: 56px; }
    }
  </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAVBAR -->
<nav>
  <div class="logo">MB.</div>
  <ul class="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#stacks">Stack</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#marketing">Marketing</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero" id="about">
  <div class="hero-bg-grid"></div>
  <div class="hero-orb orb1"></div>
  <div class="hero-orb orb2"></div>
  <div class="hero-orb orb3"></div>

  <div class="hero-content">
    <div class="hero-tag">⚡ Available For Projects</div>
    <h1 class="hero-name">
      <span>Muhammad</span>
      <span>Bilal</span>
    </h1>
    <div class="hero-title-line">Full Stack Developer <span>&</span> Digital Marketer</div>
    <p class="hero-desc">
      I craft pixel-perfect web experiences and data-driven digital strategies. From front-end interfaces to back-end systems, MERN stack to AI-powered SEO — I deliver end-to-end digital excellence.
    </p>
    <div class="hero-btns">
      <a href="#contact" class="btn-primary">Hire Me Now</a>
      <a href="https://wa.me/923091893105" target="_blank" class="btn-outline">💬 WhatsApp</a>
    </div>
  </div>

  <div class="hero-visual">
    <div class="profile-frame">
      <div class="profile-badge2">🔥 Full Stack</div>
      <img class="profile-img" src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents(__DIR__ . '/WhatsApp_Image_2026-02-23_at_20_14_57.jpeg')); ?>" alt="Muhammad Bilal"/>
      <div class="profile-badge">
        <div class="badge-num">5+</div>
        <div class="badge-label">Years Exp</div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-band">
  <div class="marquee-track" id="marqueeTrack">
    <?php
    $items = ['HTML5','CSS3','JavaScript','Bootstrap','Tailwind CSS','PHP','MySQL','React.js','Node.js','MongoDB','Express.js','SEO','AI Marketing','Digital Strategy','Web Design','API Development'];
    $full = array_merge($items, $items);
    foreach($full as $item) {
      echo '<div class="marquee-item"><span class="marquee-dot"></span>' . htmlspecialchars($item) . '</div>';
    }
    ?>
  </div>
</div>

<!-- STACKS -->
<section id="stacks">
  <div class="section-tag reveal">// Tech Stack</div>
  <h2 class="section-title reveal">Every Tool.<br>Every Stack.</h2>

  <div class="stacks-grid">
    <?php
    $stacks = [
      ['🎨','Frontend Core','HTML5 / CSS3 / JavaScript','Semantic HTML5, modern CSS3 with Flexbox & Grid, vanilla JS & ES6+ for interactive, accessible web interfaces.', ['HTML5','CSS3','JavaScript','ES6+','DOM API']],
      ['⚡','Bootstrap Framework','Rapid UI Development','Building responsive layouts blazing-fast with Bootstrap's grid system, components, and utility classes.', ['Bootstrap 5','Grid System','Components','Sass']],
      ['🌊','Tailwind CSS','Utility-First Styling','Designing custom, consistent interfaces with Tailwind's utility-first approach and JIT compiler.', ['Tailwind CSS','JIT','PostCSS','DaisyUI']],
      ['🐘','PHP Backend','Server-Side Logic','Building robust server-side applications, REST APIs, and dynamic web apps with PHP.', ['PHP 8+','OOP','REST APIs','Composer']],
      ['🗄️','MySQL Database','Data Management','Designing normalized databases, writing complex queries, stored procedures, and optimizing performance.', ['MySQL','PhpMyAdmin','SQL','Indexing']],
      ['⚛️','MERN Stack','Full-Stack JavaScript','End-to-end JavaScript development — MongoDB, Express.js, React.js, and Node.js for modern SPA and APIs.', ['MongoDB','Express.js','React.js','Node.js']],
      ['🔵','React.js','Frontend Framework','Building component-based UIs, managing state with Context & Redux, hooks, and React Router.', ['React','Hooks','Redux','Context API']],
      ['🟢','Node.js & Express','Backend APIs','Creating scalable RESTful APIs, middleware, authentication, and real-time apps with Socket.io.', ['Node.js','Express.js','JWT','Socket.io']],
      ['🍃','MongoDB','NoSQL Database','Schema design, aggregation pipelines, indexing, and Atlas cloud for document-based data storage.', ['MongoDB','Mongoose','Atlas','Aggregation']],
    ];
    foreach($stacks as $i => $s) {
      $delay = ($i % 3) * 0.1;
      echo '<div class="stack-card reveal" style="transition-delay:'.$delay.'s">';
      echo '<div class="stack-icon">'.$s[0].'</div>';
      echo '<div class="stack-cat">'.$s[1].'</div>';
      echo '<div class="stack-name">'.$s[2].'</div>';
      echo '<div class="stack-desc">'.$s[3].'</div>';
      echo '<div class="stack-tags">';
      foreach($s[4] as $tag) echo '<span class="tag">'.$tag.'</span>';
      echo '</div></div>';
    }
    ?>
  </div>
</section>

<div class="glowing-divider"></div>

<!-- SKILL BARS -->
<section class="skills-section">
  <div class="section-tag reveal">// Proficiency</div>
  <h2 class="section-title reveal">Skills<br>Breakdown</h2>
  <div class="skills-grid">
    <?php
    $skills = [
      ['HTML / CSS',98],['JavaScript',90],['Bootstrap',95],['Tailwind CSS',92],
      ['PHP',85],['MySQL',82],['React.js',88],['Node.js',80],
      ['MongoDB',78],['Express.js',80],['SEO & SEM',88],['AI Marketing',85],
    ];
    foreach($skills as $i => $sk) {
      $delay = floor($i/2) * 0.15;
      echo '<div class="skill-item reveal" style="transition-delay:'.$delay.'s" data-pct="'.$sk[1].'">';
      echo '<div class="skill-header"><span class="skill-name">'.$sk[0].'</span><span class="skill-pct">'.$sk[1].'%</span></div>';
      echo '<div class="skill-bar"><div class="skill-fill" style="--target:'.$sk[1].'%"></div></div></div>';
    }
    ?>
  </div>
</section>

<div class="glowing-divider"></div>

<!-- SERVICES -->
<section id="services">
  <div class="section-tag reveal">// What I Do</div>
  <h2 class="section-title reveal">Services<br>Offered</h2>
  <div class="services-grid">
    <?php
    $services = [
      ['🌐','Web Development','Custom websites, landing pages, and web apps built with modern stacks from design to deployment.'],
      ['📱','Responsive Design','Mobile-first, cross-browser compatible designs that look stunning on every device and screen.'],
      ['⚙️','Backend & APIs','Scalable REST APIs, database design, authentication systems, and server management.'],
      ['🛒','E-Commerce','Full-featured online stores with payment integrations, inventory management, and admin panels.'],
      ['📈','SEO Optimization','On-page, off-page, technical SEO to rank your website on top of Google search results.'],
      ['🤖','AI Marketing','AI-powered content generation, chatbot integration, automation workflows, and smart analytics.'],
      ['📣','Digital Marketing','Google Ads, Facebook Ads, email campaigns, and social media marketing strategies.'],
      ['🎯','Performance Tuning','Speed optimization, Core Web Vitals, caching, CDN setup for lightning-fast load times.'],
    ];
    foreach($services as $i => $sv) {
      $delay = ($i % 4) * 0.1;
      echo '<div class="service-card reveal" style="transition-delay:'.$delay.'s">';
      echo '<span class="service-icon">'.$sv[0].'</span>';
      echo '<div class="service-title">'.$sv[1].'</div>';
      echo '<div class="service-desc">'.$sv[2].'</div></div>';
    }
    ?>
  </div>
</section>

<!-- STATS -->
<div class="stats-section">
  <div class="stats-grid">
    <?php
    $stats = [['50+','Projects Completed'],['5+','Years Experience'],['30+','Happy Clients'],['10+','Technologies']];
    foreach($stats as $i => $st) {
      echo '<div class="stat-item reveal" style="transition-delay:'.($i*0.15).'s">';
      echo '<div class="stat-num">'.$st[0].'</div>';
      echo '<div class="stat-label">'.$st[1].'</div></div>';
    }
    ?>
  </div>
</div>

<!-- DIGITAL MARKETING -->
<section id="marketing" style="background:var(--bg2);">
  <div class="section-tag reveal">// Digital Growth</div>
  <h2 class="section-title reveal">Digital Marketing<br>& AI SEO</h2>
  <div class="marketing-grid">
    <div class="marketing-visual">
      <div class="marketing-circle">
        <div class="m-orbit" style="top:-30px;left:50%;transform:translateX(-50%)">📊</div>
        <div class="m-orbit" style="top:50%;right:-30px;transform:translateY(-50%)">🔍</div>
        <div class="m-orbit" style="bottom:-30px;left:50%;transform:translateX(-50%)">📣</div>
        <div class="m-orbit" style="top:50%;left:-30px;transform:translateY(-50%)">🤖</div>
        <div class="m-center">
          <span>AI</span>
          <small>Powered</small>
        </div>
      </div>
    </div>
    <div>
      <div class="marketing-items">
        <?php
        $mItems = [
          ['🔍','SEO & SEM','Keyword research, on-page optimization, link building, technical audits, and Google ranking strategies.'],
          ['🤖','AI Content','AI-powered content creation, automation pipelines, ChatGPT integration, and smart copywriting.'],
          ['📱','Social Media','Facebook, Instagram, LinkedIn, TikTok marketing with engagement and growth strategies.'],
          ['📊','Analytics','Google Analytics 4, Search Console, conversion tracking, heat maps, and data-driven decisions.'],
          ['📧','Email Marketing','Automated email sequences, drip campaigns, segmentation, and high open-rate copywriting.'],
          ['💰','Paid Ads','Google Ads, Meta Ads, retargeting campaigns with ROAS optimization and A/B testing.'],
        ];
        foreach($mItems as $i => $m) {
          echo '<div class="m-item reveal" style="transition-delay:'.($i*0.1).'s">';
          echo '<div class="m-item-icon">'.$m[0].'</div>';
          echo '<div class="m-item-title">'.$m[1].'</div>';
          echo '<div class="m-item-desc">'.$m[2].'</div></div>';
        }
        ?>
      </div>
    </div>
  </div>
</section>

<div class="glowing-divider"></div>

<!-- CONTACT -->
<section id="contact" class="contact-section">
  <div class="section-tag reveal">// Get In Touch</div>
  <h2 class="section-title reveal">Let's Build<br>Something Great</h2>
  <div class="contact-grid">
    <div>
      <p style="color:var(--muted);font-size:15px;line-height:1.8;max-width:420px;">
        Ready to start your project? Let's connect and discuss how I can help you achieve your digital goals. Available for freelance, contracts, and full-time opportunities.
      </p>
      <div class="contact-info-items">
        <a href="https://wa.me/923091893105" target="_blank" class="contact-item reveal">
          <div class="contact-icon">💬</div>
          <div>
            <div class="contact-label">WhatsApp</div>
            <div class="contact-val">+92-309-1893105</div>
          </div>
        </a>
        <a href="tel:+923091893105" class="contact-item reveal" style="transition-delay:0.1s">
          <div class="contact-icon">📞</div>
          <div>
            <div class="contact-label">Phone</div>
            <div class="contact-val">+92-309-1893105</div>
          </div>
        </a>
        <a href="mailto:Bilal.websdeveloper@gmail.com" class="contact-item reveal" style="transition-delay:0.2s">
          <div class="contact-icon">✉️</div>
          <div>
            <div class="contact-label">Email</div>
            <div class="contact-val">Bilal.websdeveloper@gmail.com</div>
          </div>
        </a>
        <div class="contact-item reveal" style="transition-delay:0.3s">
          <div class="contact-icon">📍</div>
          <div>
            <div class="contact-label">Location</div>
            <div class="contact-val">Faisalabad, Punjab, Pakistan</div>
          </div>
        </div>
      </div>
    </div>
    <form class="contact-form" onsubmit="handleForm(event)">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First Name</label>
          <input class="form-input" type="text" placeholder="Muhammad" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Last Name</label>
          <input class="form-input" type="text" placeholder="Ali" required/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-input" type="email" placeholder="your@email.com" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Service Needed</label>
        <select class="form-input" style="cursor:none">
          <option>Web Development</option>
          <option>UI/UX Design</option>
          <option>SEO & Marketing</option>
          <option>MERN Stack App</option>
          <option>E-Commerce</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Message</label>
        <textarea class="form-textarea" placeholder="Tell me about your project..." required></textarea>
      </div>
      <button type="submit" class="btn-primary" style="cursor:none;border:none">Send Message →</button>
    </form>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">Muhammad Bilal</div>
  <div class="footer-copy">© <?php echo date('Y'); ?> Muhammad Bilal. All rights reserved.</div>
  <div class="footer-socials">
    <a class="social-btn" href="https://wa.me/923091893105" target="_blank">💬</a>
    <a class="social-btn" href="mailto:Bilal.websdeveloper@gmail.com">✉️</a>
    <a class="social-btn" href="tel:+923091893105">📞</a>
  </div>
</footer>

<!-- FLOATING BUTTONS -->
<a class="wa-float" href="https://wa.me/923091893105" target="_blank">💬</a>
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

<script>
// CURSOR
const cursor = document.getElementById('cursor');
const ring = document.getElementById('cursorRing');
let mx = 0, my = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; cursor.style.left = mx+'px'; cursor.style.top = my+'px'; });
function animRing() { rx += (mx-rx)*0.12; ry += (my-ry)*0.12; ring.style.left = rx+'px'; ring.style.top = ry+'px'; requestAnimationFrame(animRing); }
animRing();
document.querySelectorAll('a,button,.stack-card,.service-card').forEach(el => {
  el.addEventListener('mouseenter', () => { cursor.style.transform = 'translate(-50%,-50%) scale(2)'; ring.style.transform = 'translate(-50%,-50%) scale(1.5)'; });
  el.addEventListener('mouseleave', () => { cursor.style.transform = 'translate(-50%,-50%) scale(1)'; ring.style.transform = 'translate(-50%,-50%) scale(1)'; });
});

// SCROLL REVEAL
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if(e.isIntersecting) {
      e.target.classList.add('visible');
      if(e.target.classList.contains('skill-item')) {
        const fill = e.target.querySelector('.skill-fill');
        if(fill) setTimeout(() => { fill.style.width = fill.style.getPropertyValue('--target') || e.target.dataset.pct + '%'; }, 100);
      }
    }
  });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal, .stack-card, .skill-item, .service-card, .m-item, .stat-item, .contact-item, .section-tag, .section-title').forEach(el => {
  el.classList.add('reveal');
  observer.observe(el);
});

// Fix skill bars
document.querySelectorAll('.skill-fill').forEach(fill => {
  const target = fill.style.cssText.match(/--target:\s*([^;]+)/)?.[1];
  fill.setAttribute('data-target', target || '80%');
});

// SCROLL TOP BUTTON
window.addEventListener('scroll', () => {
  document.getElementById('scrollTop').classList.toggle('show', window.scrollY > 400);
});

// FORM HANDLER
function handleForm(e) {
  e.preventDefault();
  const btn = e.target.querySelector('button');
  btn.textContent = '✓ Message Sent!';
  btn.style.background = 'linear-gradient(135deg, #00ff88, #00c855)';
  setTimeout(() => { btn.textContent = 'Send Message →'; btn.style.background = ''; }, 3000);
}

// PARALLAX HERO ORBS
document.addEventListener('mousemove', e => {
  const x = (e.clientX / window.innerWidth - 0.5) * 30;
  const y = (e.clientY / window.innerHeight - 0.5) * 30;
  document.querySelectorAll('.hero-orb').forEach((orb, i) => {
    const factor = (i+1) * 0.5;
    orb.style.transform = `translate(${x*factor}px, ${y*factor}px)`;
  });
});

// SKILL BAR TRIGGER
document.querySelectorAll('.skill-item').forEach(item => {
  const pct = item.dataset.pct;
  const fill = item.querySelector('.skill-fill');
  const obs = new IntersectionObserver(entries => {
    if(entries[0].isIntersecting) {
      setTimeout(() => fill.style.width = pct + '%', 200);
      obs.disconnect();
    }
  }, {threshold: 0.5});
  obs.observe(item);
});
</script>
</body>
</html>
