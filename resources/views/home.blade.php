<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Threads — T-Shirt Store</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="{{ url('forecommercedisign/home.css') }}">
</head>
<body>
  <header id="header">
    <a href="home.html" class="logo">Threads</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav id="nav" aria-hidden="true">
      <a href="home.html" class="active">Home</a>
      <a href="productlist.html">Shop</a>
      <a href="#about">About</a>
    </nav>
    <div class="header-right">
      <div class="auth-links">
        {{-- <a href="signup.html" class="signup-btn">Sign up</a> --}}
        {{-- <a href="login.html">Sign in</a> --}}
         @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="signup-btn"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="signup-btn"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="signup-btn"
                            >
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
      </div>
    </div>
  </header>
  <div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>

  <main>
    <section class="hero">
      <div class="hero-bg"></div>
      <div class="hero-content">
        <p class="hero-tag">New drop</p>
        <h1>Wear what you mean.</h1>
        <p>Premium tees, minimal design. Cotton that lasts and fits that feel right.</p>
        <a href="productlist.html" class="cta">Shop tees →</a>
      </div>
    </section>

    <div class="categories">
      <a href="productlist.html" class="category-pill active">All</a>
      <a href="productlist.html" class="category-pill">Classic</a>
      <a href="productlist.html" class="category-pill">Oversized</a>
      <a href="productlist.html" class="category-pill">Graphic</a>
      <a href="productlist.html" class="category-pill">Limited</a>
    </div>

    <section id="shop" aria-label="Featured products">
      <div class="section-header">
        <h2>Shop tees</h2>
        <a href="productlist.html">View all</a>
      </div>
      <div class="products">
        <article class="product-card">
          <div class="product-image"><span>👕</span></div>
          <div class="product-info">
            <h3>Essential Crew</h3>
            <span class="price">$28</span>
          </div>
        </article>
        <article class="product-card">
          <div class="product-image">
            <span class="product-badge">New</span>
            <span>👕</span>
          </div>
          <div class="product-info">
            <h3>Oversized Box Tee</h3>
            <span class="price">$34</span>
          </div>
        </article>
        <article class="product-card">
          <div class="product-image"><span>👕</span></div>
          <div class="product-info">
            <h3>Stripe Classic</h3>
            <span class="price">$32</span>
          </div>
        </article>
        <article class="product-card">
          <div class="product-image"><span>👕</span></div>
          <div class="product-info">
            <h3>Heavy Cotton</h3>
            <span class="price">$36</span>
          </div>
        </article>
      </div>
    </section>

    <section id="about">
      <h2>About Us</h2>
      <p>
At Thread, we believe a T-shirt is more than just a piece of fabric—it’s a canvas for your personality. We started with a simple mission: to ditch the generic, mass-produced basics and replace them with high-quality, expressive gear that actually feels like you. Whether you’re looking for bold graphic statements, minimalist essentials, or that perfectly soft vintage fit, our curated collections are designed to move with you through every part of your day. We’re obsessed with the details, from the breathability of our cotton to the durability of our prints, because we know your favorite shirt should look just as good on its hundredth wear as it did on its first.
</p>
<p>Why shop with us?

  Premium Quality: We source only the softest, sustainably-sourced fabrics.
  
  Exclusive Designs: Unique styles you won't find in big-box stores.
  
  Fast & Seamless: A friction-free checkout experience from browse to unboxing.</p>
  </section>

    <footer>
      <p>© Threads. Quality tees, no fluff.</p>
    </footer>
  </main>

  <script>
    const header = document.getElementById('header');
    const nav = document.getElementById('nav');
    const menuToggle = document.getElementById('menuToggle');
    const navOverlay = document.getElementById('navOverlay');

    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 80);
    });

    function openMenu() {
      nav.classList.add('open');
      navOverlay.classList.add('open');
      nav.setAttribute('aria-hidden', 'false');
      menuToggle.setAttribute('aria-label', 'Close menu');
      menuToggle.setAttribute('aria-expanded', 'true');
      menuToggle.textContent = '✕';
      document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
      nav.classList.remove('open');
      navOverlay.classList.remove('open');
      nav.setAttribute('aria-hidden', 'true');
      menuToggle.setAttribute('aria-label', 'Open menu');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.textContent = '☰';
      document.body.style.overflow = '';
    }

    menuToggle.addEventListener('click', () => {
      if (nav.classList.contains('open')) closeMenu();
      else openMenu();
    });

    navOverlay.addEventListener('click', closeMenu);

    nav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeMenu);
    });
  </script>
</body>
</html>
