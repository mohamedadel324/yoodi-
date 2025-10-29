  <!-- Header -->
  <header>
    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <div class="cart-icon"><i class="fa-solid fa-download"></i></div>
    <nav>
      <ul class="nav-links">
        <li><a href="{{route('index')}}">الرئيسية</a></li>
        @if (auth()->check())
        <li><a href="{{route('profile')}}">الملف الشخصي</a></li>
        @endif
        <li><a href="{{route('packages')}}">الباقات</a></li>
        <li><a href="{{route('about')}}">من نحن</a></li>
        @if (auth()->check())
        <li><a href="{{route('logout')}}">تسجيل الخروج</a></li>
        @else
        <li><a href="{{route('login')}}">تسجيل الدخول</a></li>
        @endif
        <li><a href="{{route('contact')}}">اتصل بنا</a></li>
        @if (!auth()->check())
        <li><a href="{{route('signup')}}">اشترك الآن</a></li>
        @endif
      </ul>
    </nav>
    <div class="logo">
        <img class="logo-img" src="includes/images/logo.png" alt="Keto Go">
    </div>
  </header>

  <!-- <style>
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(255, 255, 255, 0.9);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .loading-overlay.show {
      opacity: 1;
      visibility: visible;
    }

    .loading-text {
      font-size: 24px;
      color: #54b948;
      font-family: 'Tajawal', sans-serif;
    }

    @keyframes dots {
      0%, 20% { content: ""; }
      40% { content: "."; }
      60% { content: ".."; }
      80%, 100% { content: "..."; }
    }

    .loading-text::after {
      content: "";
      animation: dots 1.5s infinite;
    }
  </style>

  <div class="loading-overlay">
  <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
  <dotlottie-player src="https://lottie.host/753fb69f-ff94-4d87-bdff-f9fccbc0f5e3/ROrlHMfUjw.lottie" background="transparent" speed="1" style="width: 150px; height: 150px" loop autoplay></dotlottie-player>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const overlay = document.querySelector('.loading-overlay');
      overlay.classList.add('show');

      setTimeout(() => {
        overlay.classList.remove('show');
      }, 900);
    });
  </script> -->





  <style>
    .progress-bar {
      position: fixed;
      top: 0;
      left: 0;
      width: 0%;
      height: 4px;
      background: linear-gradient(to right, #ffffff, #ffffff);
      z-index: 1001;
      transition: width 0.2s ease;
    }
  </style>

  <div class="progress-bar"></div>

  <script>
    window.addEventListener('scroll', () => {
      const winScroll = document.documentElement.scrollTop;
      const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrolled = (winScroll / height) * 100;
      document.querySelector('.progress-bar').style.width = scrolled + '%';
    });
  </script>




  <style>
    .scroll-to-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: #54b948;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 1000;
    }

    .scroll-to-top.visible {
      opacity: 1;
      visibility: visible;
    }

    .scroll-to-top:hover {
      background: #478f3d;
      transform: translateY(-3px);
    }
  </style>

  <div class="scroll-to-top">
    <i class="fas fa-chevron-up"></i>
  </div>

  <script>
    const scrollToTop = document.querySelector('.scroll-to-top');

    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        scrollToTop.classList.add('visible');
      } else {
        scrollToTop.classList.remove('visible');
      }
    });

    scrollToTop.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  </script>
