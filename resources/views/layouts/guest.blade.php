<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
  <title>Goldbit - Professional Crypto, Forex, Stocks &amp; Day Trading Platform</title>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Sites meta Data -->
  <meta name="application-name"
    content="Goldbit - Professional Crypto, Forex, Stocks & Day Trading Platform">
  <meta name="author" content="Goldbit">
  <meta name="keywords" content="Goldbit, Crypto, Forex, and Stocks Trading Business">
  <meta name="description"
    content="Experience the power of Goldbit, the ultimate trading platform designed to transform your business with precision analytics and 24/7 customer support.">

  <!-- OG meta data -->
  <meta property="og:title"
    content="Goldbit - Professional Crypto, Forex, Stocks & Day Trading Platform">
  <meta property="og:site_name" content="Goldbit">
  <meta property="og:url" content="{{ url('/') }}">
  <meta property="og:description"
    content="Welcome to Goldbit, a cutting-edge crypto trading platform built for seamless execution and global markets.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="assets/images/og.png">



  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

  <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">



  <!-- main css for template -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

  <!-- ===============>> Preloader start here <<================= -->
  <div class="preloader">
    <x-goldbit-logo :icon-only="true" size="lg" />
  </div>
  <!-- ===============>> Preloader end here <<================= -->



  <!-- ===============>> light&dark switch start here <<================= -->
  <div class="lightdark-switch">
    <span class="switch-btn" id="btnSwitch"><img src="{{ asset('assets/images/icon/moon.svg') }}" alt="light-dark-switchbtn"
        class="swtich-icon"></span>
  </div>
  <!-- ===============>> light&dark switch start here <<================= -->





  <!-- ===============>> Header section start here <<================= -->
  <header class="header-section header-section--style2">
    <div class="header-bottom">
      <div class="container">
        <div class="header-wrapper">
          <div class="logo">
            <a href="{{ url('/') }}" aria-label="Goldbit Home">
              <x-goldbit-logo variant="dark" />
            </a>
          </div>
          <div class="menu-area">
            <ul class="menu menu--style1">
              <li class="menu-item-has-children">
                <a href="{{ url('/#buy-crypto') }}">Buy Crypto</a>
                <ul class="submenu">
                  <li><a href="{{ url('/#buy-crypto') }}">Buy with Card</a></li>
                  <li><a href="{{ url('/#buy-crypto') }}">Buy with Bank Transfer</a></li>
                  <li><a href="{{ url('/#buy-crypto') }}">P2P Trading</a></li>
                  <li><a href="{{ url('/#buy-crypto') }}">Convert Crypto</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="{{ url('/#markets') }}">Markets</a>
                <ul class="submenu">
                  <li><a href="{{ url('/#markets') }}">Spot Markets</a></li>
                  <li><a href="{{ url('/#markets') }}">Futures Markets</a></li>
                  <li><a href="{{ url('/#markets') }}">Market Overview</a></li>
                  <li><a href="{{ url('/#markets') }}">Price Alerts</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="{{ url('/#trade') }}">Trade</a>
                <ul class="submenu">
                  <li><a href="{{ url('/#trade') }}">Spot Trading</a></li>
                  <li><a href="{{ url('/#trade') }}">Margin Trading</a></li>
                  <li><a href="{{ url('/#trade') }}">Futures Trading</a></li>
                  <li><a href="{{ url('/#trade') }}">Copy Trading</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="{{ url('/#features') }}">Features</a>
                <ul class="submenu">
                  <li><a href="{{ url('/#features') }}">Security</a></li>
                  <li><a href="{{ url('/#features') }}">Fast Transactions</a></li>
                  <li><a href="{{ url('/#features') }}">Multi-Currency</a></li>
                  <li><a href="{{ url('/#features') }}">API Access</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="{{ url('/#earn') }}">Earn</a>
                <ul class="submenu">
                  <li><a href="{{ url('/#earn') }}">Staking</a></li>
                  <li><a href="{{ url('/#earn') }}">Savings</a></li>
                  <li><a href="{{ url('/#earn') }}">Liquidity Mining</a></li>
                  <li><a href="{{ url('/#earn') }}">Referral Program</a></li>
                </ul>
              </li>
              <li><a href="{{ url('/#contact') }}">Contact Us</a></li>
            </ul>
          </div>
          <div class="header-action">
            <div class="menu-area">
              @if (request()->routeIs('register'))
                <div class="header-btn">
                  <a href="{{ route('login') }}" class="trk-btn trk-btn--login">
                    <span>Login</span>
                  </a>
                </div>
              @elseif (request()->routeIs('login'))
                <div class="header-btn">
                  <a href="{{ route('register') }}" class="trk-btn trk-btn--signup">
                    <span>Signup</span>
                  </a>
                </div>
              @endif

              <!-- toggle icons -->
              <div class="header-bar d-lg-none header-bar--style1">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- ===============>> Header section end here <<================= -->

  <main class="goldbit-auth-main">
    {{ $slot }}
  </main>



  <!-- ===============>> scrollToTop start here <<================= -->
  <a href="#" class="scrollToTop scrollToTop--style1"><i class="fa-solid fa-arrow-up-from-bracket"></i></a>
  <!-- ===============>> scrollToTop ending here <<================= -->


  <!-- vendor plugins -->

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/all.min.js') }}"></script>
  <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/aos.js') }}"></script>
  <script src="{{ asset('assets/js/fslightbox.js') }}"></script>
  <script src="{{ asset('assets/js/purecounter_vanilla.js') }}"></script>



  <script src="{{ asset('assets/js/custom.js') }}?v={{ filemtime(public_path('assets/js/custom.js')) }}"></script>


</body>

</html>