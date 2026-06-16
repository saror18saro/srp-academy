<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="SRP Academy — Premier CA & CMA Coaching Institute. Expert faculty, proven results, modern learning.">
<title>SRP Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

<nav class="navbar" id="navbar">
  <a class="logo" href="index.php">
    <div class="logo-badge">SRP</div>
    SRP Academy
  </a>

  <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
    <span></span><span></span><span></span>
  </button>

  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="ca.php">CA Course</a></li>
    <li><a href="cma.php">CMA Course</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="resources.php">Resources</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li class="nav-cta"><a href="register.php">Enroll Now</a></li>
  </ul>
</nav>

<script>
  // Sticky shadow
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 10);
  });

  // Mobile toggle
  const toggle = document.getElementById('navToggle');
  const links  = document.getElementById('navLinks');
  toggle.addEventListener('click', () => links.classList.toggle('open'));

  // Scroll reveal
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  });
</script>
