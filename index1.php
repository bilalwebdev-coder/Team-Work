<?php
$name = "Muhammad Bilal";
$title = "Full Stack Web Developer & Digital Marketing Specialist";
$phone = "+92-309-1893105";
$whatsapp = "923091893105";
$email = "bilal.websdeveloper@gmail.com";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $name; ?> | Web Developer</title>
  <meta name="description" content="Professional animated dark neon portfolio landing page for Muhammad Bilal, full stack web developer and digital marketing specialist." />

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
          },
          colors: {
            dark: '#020617',
            card: '#070b18',
            neon: '#00f5ff',
            purple: '#8b5cf6',
            pink: '#ff3cac',
          },
          animation: {
            float: 'float 6s ease-in-out infinite',
            glow: 'glow 2.4s ease-in-out infinite alternate',
            borderSpin: 'borderSpin 5s linear infinite',
            moveGradient: 'moveGradient 8s ease infinite',
            pulseNeon: 'pulseNeon 2.8s ease-in-out infinite',
            orbit: 'orbit 12s linear infinite',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-20px)' },
            },
            glow: {
              '0%': { boxShadow: '0 0 20px rgba(0,245,255,.28), 0 0 40px rgba(139,92,246,.18)' },
              '100%': { boxShadow: '0 0 35px rgba(0,245,255,.55), 0 0 80px rgba(255,60,172,.28)' },
            },
            borderSpin: {
              '100%': { transform: 'rotate(360deg)' },
            },
            moveGradient: {
              '0%, 100%': { backgroundPosition: '0% 50%' },
              '50%': { backgroundPosition: '100% 50%' },
            },
            pulseNeon: {
              '0%, 100%': { opacity: '.45', transform: 'scale(1)' },
              '50%': { opacity: '1', transform: 'scale(1.08)' },
            },
            orbit: {
              '0%': { transform: 'rotate(0deg) translateX(130px) rotate(0deg)' },
              '100%': { transform: 'rotate(360deg) translateX(130px) rotate(-360deg)' },
            },
          },
        }
      }
    }
  </script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    html { scroll-behavior: smooth; }

    body {
      background: #020617;
      color: #fff;
      overflow-x: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background:
        radial-gradient(circle at 20% 15%, rgba(0,245,255,.18), transparent 28%),
        radial-gradient(circle at 80% 25%, rgba(255,60,172,.14), transparent 30%),
        radial-gradient(circle at 50% 85%, rgba(139,92,246,.18), transparent 32%);
      z-index: -3;
    }

    body::after {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image: linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
      background-size: 54px 54px;
      mask-image: linear-gradient(to bottom, #000, transparent 85%);
      z-index: -2;
    }

    .gradient-text {
      background: linear-gradient(90deg, #00f5ff, #8b5cf6, #ff3cac, #00f5ff);
      background-size: 300% 300%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: moveGradient 6s ease infinite;
    }

    .glass {
      background: linear-gradient(145deg, rgba(255,255,255,.08), rgba(255,255,255,.025));
      border: 1px solid rgba(255,255,255,.12);
      backdrop-filter: blur(20px);
    }

    .neon-card {
      position: relative;
      overflow: hidden;
      transition: .5s ease;
    }

    .neon-card::before {
      content: "";
      position: absolute;
      inset: -2px;
      background: linear-gradient(120deg, transparent, rgba(0,245,255,.85), rgba(255,60,172,.75), transparent);
      transform: translateX(-120%);
      transition: .75s ease;
      z-index: 0;
    }

    .neon-card:hover::before { transform: translateX(120%); }
    .neon-card > * { position: relative; z-index: 1; }

    .neon-btn {
      position: relative;
      overflow: hidden;
      box-shadow: 0 0 18px rgba(0,245,255,.35), inset 0 0 18px rgba(255,255,255,.12);
    }

    .neon-btn::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
      transform: translateX(-100%);
      transition: .6s;
    }

    .neon-btn:hover::after { transform: translateX(100%); }

    .hero-orb {
      position: absolute;
      width: 14px;
      height: 14px;
      border-radius: 999px;
      background: #00f5ff;
      box-shadow: 0 0 20px #00f5ff, 0 0 50px #00f5ff;
      animation: orbit 10s linear infinite;
    }

    .animated-border {
      position: relative;
      isolation: isolate;
      border-radius: 30px;
    }

    .animated-border::before {
      content: "";
      position: absolute;
      inset: -2px;
      border-radius: 32px;
      background: conic-gradient(from 0deg, #00f5ff, #8b5cf6, #ff3cac, #00f5ff);
      animation: borderSpin 5s linear infinite;
      z-index: -2;
    }

    .animated-border::after {
      content: "";
      position: absolute;
      inset: 2px;
      border-radius: 28px;
      background: rgba(7,11,24,.96);
      z-index: -1;
    }

    .typing {
      width: fit-content;
      border-right: 3px solid #00f5ff;
      white-space: nowrap;
      overflow: hidden;
      animation: typing 4s steps(44) infinite alternate, cursor .7s infinite;
    }

    @keyframes typing {
      from { max-width: 0; }
      to { max-width: 100%; }
    }

    @keyframes cursor {
      50% { border-color: transparent; }
    }

    .auth-panel {
      min-height: 520px;
      background:
        linear-gradient(145deg, rgba(0,245,255,.08), rgba(255,60,172,.06)),
        rgba(255,255,255,.035);
    }
  </style>
</head>
<body>
  <header class="fixed top-0 left-0 w-full z-50 border-b border-white/10 bg-dark/75 backdrop-blur-2xl">
    <nav class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">
      <a href="#home" class="text-xl font-black tracking-tight gradient-text"><?php echo $name; ?></a>

      <div class="hidden lg:flex items-center gap-8 text-sm text-slate-300">
        <a href="#about" class="hover:text-neon transition">About</a>
        <a href="#skills" class="hover:text-neon transition">Skills</a>
        <a href="#services" class="hover:text-neon transition">Services</a>
        <a href="#auth" class="hover:text-neon transition">Sign In</a>
        <a href="#contact" class="hover:text-neon transition">Contact</a>
      </div>

      <div class="flex items-center gap-3">
        <a href="#auth" class="hidden sm:inline-flex rounded-full border border-neon/40 px-5 py-2.5 font-bold text-sm text-neon hover:bg-neon hover:text-dark transition">Sign In</a>
        <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="neon-btn rounded-full bg-gradient-to-r from-neon via-purple to-pink bg-[length:220%_220%] animate-moveGradient px-5 py-2.5 font-bold text-sm text-white">
          Hire Me
        </a>
      </div>
    </nav>
  </header>

  <main>
    <section id="home" class="relative min-h-screen flex items-center pt-28 overflow-hidden">
      <div class="absolute top-1/4 left-1/2 hero-orb"></div>
      <div class="absolute top-20 right-20 w-36 h-36 rounded-full bg-neon/20 blur-3xl animate-pulseNeon"></div>
      <div class="absolute bottom-24 left-20 w-44 h-44 rounded-full bg-pink/20 blur-3xl animate-pulseNeon"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-14 items-center">
        <div data-aos="fade-right">
          <span class="inline-flex items-center gap-2 rounded-full border border-neon/30 bg-neon/10 px-4 py-2 text-sm text-neon mb-6 shadow-lg shadow-neon/10">
            <span class="w-2 h-2 rounded-full bg-neon animate-pulse"></span>
            Available for freelance & business projects
          </span>

          <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6">
            Hi, I’m <span class="gradient-text"><?php echo $name; ?></span>
          </h1>

          <p class="typing text-neon font-semibold mb-5">Full Stack Web Developer • UI Expert • Digital Marketer</p>

          <p class="text-xl md:text-2xl text-slate-300 leading-relaxed mb-8 max-w-2xl">
            I create premium, high-converting, animated, responsive, and SEO-friendly websites using HTML5, CSS3, Tailwind, Bootstrap, PHP, JavaScript, and modern digital marketing strategies.
          </p>

          <div class="flex flex-col sm:flex-row gap-4">
            <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="neon-btn rounded-full bg-gradient-to-r from-neon via-purple to-pink bg-[length:220%_220%] animate-moveGradient px-8 py-4 font-bold text-white text-center">
              <i class="bi bi-whatsapp mr-2"></i> Contact on WhatsApp
            </a>
            <a href="#auth" class="rounded-full border border-white/20 px-8 py-4 font-bold text-white hover:bg-white hover:text-dark transition text-center">
              <i class="bi bi-person-circle mr-2"></i> Sign In / Sign Up
            </a>
          </div>

          <div class="grid grid-cols-3 gap-4 mt-12 max-w-xl">
            <div class="glass neon-card rounded-2xl p-5 text-center animate-glow">
              <h3 class="text-3xl font-black gradient-text">100%</h3>
              <p class="text-xs text-slate-400 mt-1">Responsive</p>
            </div>
            <div class="glass neon-card rounded-2xl p-5 text-center">
              <h3 class="text-3xl font-black gradient-text">SEO</h3>
              <p class="text-xs text-slate-400 mt-1">Optimized</p>
            </div>
            <div class="glass neon-card rounded-2xl p-5 text-center">
              <h3 class="text-3xl font-black gradient-text">Fast</h3>
              <p class="text-xs text-slate-400 mt-1">Performance</p>
            </div>
          </div>
        </div>

        <div data-aos="fade-left" class="relative flex justify-center">
          <div class="absolute w-96 h-96 rounded-full bg-purple/30 blur-3xl animate-pulse"></div>
          <div class="animated-border w-full max-w-md p-8 animate-float">
            <div class="relative z-10">
              <div class="flex items-center gap-3 mb-8">
                <span class="w-3 h-3 rounded-full bg-red-400 shadow-lg shadow-red-400/70"></span>
                <span class="w-3 h-3 rounded-full bg-yellow-400 shadow-lg shadow-yellow-400/70"></span>
                <span class="w-3 h-3 rounded-full bg-green-400 shadow-lg shadow-green-400/70"></span>
              </div>
              <div class="space-y-4 font-mono text-sm">
                <p><span class="text-pink">const</span> developer = {</p>
                <p class="pl-5"><span class="text-neon">name</span>: <span class="text-green-300">"<?php echo $name; ?>"</span>,</p>
                <p class="pl-5"><span class="text-neon">role</span>: <span class="text-green-300">"Full Stack Developer"</span>,</p>
                <p class="pl-5"><span class="text-neon">frontend</span>: [<span class="text-green-300">"HTML5"</span>, <span class="text-green-300">"CSS3"</span>, <span class="text-green-300">"Tailwind"</span>],</p>
                <p class="pl-5"><span class="text-neon">backend</span>: [<span class="text-green-300">"PHP"</span>, <span class="text-green-300">"Forms"</span>, <span class="text-green-300">"Dynamic Pages"</span>],</p>
                <p class="pl-5"><span class="text-neon">marketing</span>: <span class="text-green-300">"SEO + Growth"</span>,</p>
                <p class="pl-5"><span class="text-neon">status</span>: <span class="text-green-300">"Available"</span></p>
                <p>};</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="py-24 relative">
      <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-12 items-center">
        <div data-aos="zoom-in" class="glass neon-card rounded-3xl p-8 md:p-10">
          <h2 class="text-4xl font-black mb-5">About <span class="gradient-text">Me</span></h2>
          <p class="text-slate-300 leading-8 mb-5">
            I am Muhammad Bilal, a passionate web developer who builds modern, beautiful, animated, and conversion-focused websites for businesses, brands, startups, and individuals.
          </p>
          <p class="text-slate-300 leading-8">
            My goal is to deliver clean code, premium design, smooth animations, mobile-friendly structure, fast performance, SEO-ready pages, and digital marketing support that helps businesses grow online.
          </p>
        </div>

        <div data-aos="fade-up" class="grid sm:grid-cols-2 gap-5">
          <div class="glass neon-card rounded-3xl p-6">
            <i class="bi bi-code-slash text-4xl text-neon"></i>
            <h3 class="text-xl font-bold mt-5 mb-2">Clean Code</h3>
            <p class="text-slate-400">Professional HTML, CSS, Tailwind, Bootstrap, JavaScript, and PHP structure.</p>
          </div>
          <div class="glass neon-card rounded-3xl p-6">
            <i class="bi bi-phone text-4xl text-neon"></i>
            <h3 class="text-xl font-bold mt-5 mb-2">Responsive Design</h3>
            <p class="text-slate-400">Pixel-perfect layouts for desktop, tablet, and mobile screens.</p>
          </div>
          <div class="glass neon-card rounded-3xl p-6">
            <i class="bi bi-graph-up-arrow text-4xl text-neon"></i>
            <h3 class="text-xl font-bold mt-5 mb-2">Digital Marketing</h3>
            <p class="text-slate-400">SEO-friendly pages, lead generation sections, and conversion strategy.</p>
          </div>
          <div class="glass neon-card rounded-3xl p-6">
            <i class="bi bi-lightning-charge text-4xl text-neon"></i>
            <h3 class="text-xl font-bold mt-5 mb-2">Performance</h3>
            <p class="text-slate-400">Fast loading, optimized visuals, smooth interaction, and better UX.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="skills" class="py-24 bg-white/[.025]">
      <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-14" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-black mb-4">My <span class="gradient-text">Skills</span></h2>
          <p class="text-slate-400 max-w-2xl mx-auto">Technologies and tools I use to build premium, animated, fast, and professional websites.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <?php
            $skills = [
              ['HTML5', 'bi-filetype-html', 'Semantic, clean website structure'],
              ['CSS3', 'bi-filetype-css', 'Modern styling and animations'],
              ['Tailwind CSS', 'bi-wind', 'Fast and professional UI systems'],
              ['Bootstrap', 'bi-bootstrap', 'Responsive framework layouts'],
              ['PHP', 'bi-filetype-php', 'Dynamic website development'],
              ['JavaScript', 'bi-filetype-js', 'Interactive user experiences'],
              ['SEO', 'bi-search', 'Search-friendly website structure'],
              ['Digital Marketing', 'bi-megaphone', 'Growth and conversion strategy'],
            ];
            foreach ($skills as $skill) {
              echo '<div data-aos="fade-up" class="neon-card glass rounded-3xl p-6 transition duration-500 hover:-translate-y-3 hover:border-neon/60">';
              echo '<i class="bi '.$skill[1].' text-4xl text-neon"></i>';
              echo '<h3 class="text-xl font-bold mt-5 mb-2">'.$skill[0].'</h3>';
              echo '<p class="text-slate-400">'.$skill[2].'</p>';
              echo '</div>';
            }
          ?>
        </div>
      </div>
    </section>

    <section id="services" class="py-24">
      <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-14" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-black mb-4">Professional <span class="gradient-text">Services</span></h2>
          <p class="text-slate-400 max-w-2xl mx-auto">Complete web solutions for businesses that want premium design, better performance, and online growth.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
          <div data-aos="fade-up" class="glass neon-card rounded-3xl p-8 transition duration-500 hover:-translate-y-3">
            <i class="bi bi-window text-5xl text-neon"></i>
            <h3 class="text-2xl font-bold mt-6 mb-4">Website Development</h3>
            <p class="text-slate-400 leading-7">Custom landing pages, business websites, portfolio websites, PHP pages, and professional responsive layouts.</p>
          </div>
          <div data-aos="fade-up" data-aos-delay="120" class="glass neon-card rounded-3xl p-8 transition duration-500 hover:-translate-y-3">
            <i class="bi bi-palette text-5xl text-neon"></i>
            <h3 class="text-2xl font-bold mt-6 mb-4">UI/UX Design</h3>
            <p class="text-slate-400 leading-7">Beautiful interfaces, smooth animations, neon visuals, clean spacing, and premium user experience.</p>
          </div>
          <div data-aos="fade-up" data-aos-delay="240" class="glass neon-card rounded-3xl p-8 transition duration-500 hover:-translate-y-3">
            <i class="bi bi-bar-chart-line text-5xl text-neon"></i>
            <h3 class="text-2xl font-bold mt-6 mb-4">Digital Marketing</h3>
            <p class="text-slate-400 leading-7">SEO-ready website structure, marketing-focused sections, lead generation, and conversion optimization.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="auth" class="py-24 bg-white/[.025]">
      <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-14" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-black mb-4">Client <span class="gradient-text">Access</span></h2>
          <p class="text-slate-400 max-w-2xl mx-auto">Modern sign in and sign up panels for clients who want to start a project or access their dashboard.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 items-stretch">
          <div data-aos="fade-right" class="auth-panel glass animated-border p-8 md:p-10">
            <div class="relative z-10">
              <div class="w-16 h-16 rounded-2xl bg-neon/10 border border-neon/30 flex items-center justify-center text-neon text-3xl mb-6 animate-glow">
                <i class="bi bi-box-arrow-in-right"></i>
              </div>
              <h3 class="text-3xl font-black mb-2">Sign In</h3>
              <p class="text-slate-400 mb-8">Login to continue your project discussion or access your client area.</p>

              <form class="space-y-5" action="#" method="post">
                <div>
                  <label class="text-sm text-slate-400">Email Address</label>
                  <input type="email" placeholder="Enter your email" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
                </div>
                <div>
                  <label class="text-sm text-slate-400">Password</label>
                  <input type="password" placeholder="Enter password" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
                </div>
                <div class="flex items-center justify-between text-sm text-slate-400">
                  <label class="flex items-center gap-2"><input type="checkbox" class="accent-cyan-400"> Remember me</label>
                  <a href="mailto:<?php echo $email; ?>" class="text-neon hover:underline">Need help?</a>
                </div>
                <button type="submit" class="neon-btn w-full rounded-full bg-gradient-to-r from-neon via-purple to-pink bg-[length:220%_220%] animate-moveGradient px-8 py-4 font-bold text-white">
                  Sign In
                </button>
              </form>
            </div>
          </div>

          <div data-aos="fade-left" class="auth-panel glass animated-border p-8 md:p-10">
            <div class="relative z-10">
              <div class="w-16 h-16 rounded-2xl bg-pink/10 border border-pink/30 flex items-center justify-center text-pink text-3xl mb-6 animate-glow">
                <i class="bi bi-person-plus"></i>
              </div>
              <h3 class="text-3xl font-black mb-2">Sign Up</h3>
              <p class="text-slate-400 mb-8">Create a request and start your website or digital marketing project.</p>

              <form class="space-y-5" action="mailto:<?php echo $email; ?>" method="post" enctype="text/plain">
                <div>
                  <label class="text-sm text-slate-400">Full Name</label>
                  <input type="text" name="name" placeholder="Enter your full name" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
                </div>
                <div>
                  <label class="text-sm text-slate-400">Email Address</label>
                  <input type="email" name="email" placeholder="Enter your email" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
                </div>
                <div>
                  <label class="text-sm text-slate-400">Project Type</label>
                  <select name="project_type" class="w-full mt-2 rounded-2xl bg-[#080d1d] border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
                    <option value="Landing Page">Landing Page</option>
                    <option value="Business Website">Business Website</option>
                    <option value="Portfolio Website">Portfolio Website</option>
                    <option value="Digital Marketing">Digital Marketing</option>
                    <option value="Custom PHP Website">Custom PHP Website</option>
                  </select>
                </div>
                <button type="submit" class="neon-btn w-full rounded-full bg-gradient-to-r from-pink via-purple to-neon bg-[length:220%_220%] animate-moveGradient px-8 py-4 font-bold text-white">
                  Create Request
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-24">
      <div class="max-w-7xl mx-auto px-5">
        <div class="glass rounded-[36px] p-8 md:p-14 text-center relative overflow-hidden" data-aos="zoom-in">
          <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-purple/30 blur-3xl rounded-full animate-pulseNeon"></div>
          <div class="relative z-10">
            <h2 class="text-4xl md:text-6xl font-black mb-6">Let’s Build Something <span class="gradient-text">Amazing</span></h2>
            <p class="text-slate-300 max-w-3xl mx-auto text-lg leading-8 mb-9">
              Need a modern website, animated landing page, portfolio, business website, PHP solution, or digital marketing support? I can help you create a powerful online presence.
            </p>
            <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="neon-btn inline-flex items-center justify-center rounded-full bg-gradient-to-r from-neon via-purple to-pink bg-[length:220%_220%] animate-moveGradient px-10 py-4 font-bold text-white shadow-xl">
              Start Project Now <i class="bi bi-arrow-right ml-2"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="py-24 bg-white/[.025]">
      <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-10 items-center">
        <div data-aos="fade-right">
          <h2 class="text-4xl md:text-5xl font-black mb-6">Contact <span class="gradient-text">Me</span></h2>
          <p class="text-slate-300 leading-8 mb-8">Contact me directly for website development, landing pages, responsive design, PHP websites, SEO-friendly pages, and digital marketing support.</p>

          <div class="space-y-4">
            <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="glass neon-card rounded-2xl p-5 flex items-center gap-4 hover:border-neon/50 transition">
              <span class="w-12 h-12 rounded-full bg-neon/10 flex items-center justify-center text-neon text-2xl"><i class="bi bi-whatsapp"></i></span>
              <div>
                <p class="text-slate-400 text-sm">WhatsApp / Phone</p>
                <h3 class="font-bold"><?php echo $phone; ?></h3>
              </div>
            </a>
            <a href="mailto:<?php echo $email; ?>" class="glass neon-card rounded-2xl p-5 flex items-center gap-4 hover:border-neon/50 transition">
              <span class="w-12 h-12 rounded-full bg-neon/10 flex items-center justify-center text-neon text-2xl"><i class="bi bi-envelope"></i></span>
              <div>
                <p class="text-slate-400 text-sm">Email Address</p>
                <h3 class="font-bold break-all"><?php echo $email; ?></h3>
              </div>
            </a>
          </div>
        </div>

        <form data-aos="fade-left" class="glass neon-card rounded-3xl p-8 space-y-5" action="mailto:<?php echo $email; ?>" method="post" enctype="text/plain">
          <div>
            <label class="text-sm text-slate-400">Your Name</label>
            <input type="text" name="name" placeholder="Enter your name" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
          </div>
          <div>
            <label class="text-sm text-slate-400">Your Email</label>
            <input type="email" name="email" placeholder="Enter your email" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required>
          </div>
          <div>
            <label class="text-sm text-slate-400">Message</label>
            <textarea name="message" rows="5" placeholder="Tell me about your project" class="w-full mt-2 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 outline-none focus:border-neon focus:shadow-lg focus:shadow-neon/20 transition" required></textarea>
          </div>
          <button type="submit" class="neon-btn w-full rounded-full bg-gradient-to-r from-neon via-purple to-pink bg-[length:220%_220%] animate-moveGradient px-8 py-4 font-bold text-white">
            Send Message
          </button>
        </form>
      </div>
    </section>
  </main>

  <footer class="border-t border-white/10 py-8">
    <div class="max-w-7xl mx-auto px-5 flex flex-col md:flex-row items-center justify-between gap-4 text-slate-400 text-sm">
      <p>© <?php echo date('Y'); ?> <?php echo $name; ?>. All rights reserved.</p>
      <div class="flex items-center gap-4">
        <a href="https://wa.me/<?php echo $whatsapp; ?>" target="_blank" class="hover:text-neon transition">WhatsApp</a>
        <a href="mailto:<?php echo $email; ?>" class="hover:text-neon transition">Email</a>
      </div>
    </div>
  </footer>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 950,
      once: true,
      offset: 90,
      easing: 'ease-out-cubic'
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      });
    });
  </script>
</body>
</html>
