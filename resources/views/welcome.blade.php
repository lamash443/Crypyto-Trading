<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
  <title>{{ $settings['site_title'] ?? 'Goldbit - Professional Crypto Trading Platform' }}</title>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Sites meta Data -->
  <meta name="application-name" content="{{ $settings['site_name'] ?? 'Goldbit' }}">
  <meta name="author" content="{{ $settings['site_name'] ?? 'Goldbit' }}">
  <meta name="description" content="{{ $settings['site_description'] ?? 'Goldbit Professional Multipurpose Crypto Trading Platform' }}">

  <!-- OG meta data -->
  <meta property="og:title" content="{{ $settings['site_title'] ?? 'Goldbit' }}">
  <meta property="og:site_name" content="{{ $settings['site_name'] ?? 'Goldbit' }}">
  <meta property="og:description" content="{{ $settings['site_description'] ?? 'Goldbit Professional Trading' }}">
  <meta property="og:type" content="website">

  <link rel="shortcut icon" href="{{ asset($settings['site_favicon'] ?? 'assets/images/favicon.png') }}" type="image/x-icon">

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">

  <!-- main css for template -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>

<body>

  <!-- ===============>> Preloader start here <<================= -->
  <div class="preloader">
    <x-goldbit-logo :icon-only="true" size="lg" />
  </div>
  <!-- ===============>> Preloader end here <<================= -->

  <!-- ===============>> light&dark switch start here <<================= -->
  <div class="lightdark-switch">
    <span class="switch-btn" id="btnSwitch"><img src="{{ asset('assets/images/icon/moon.svg') }}" alt="light-dark-switchbtn" class="swtich-icon"></span>
  </div>
  <!-- ===============>> light&dark switch start here <<================= -->

  <!-- ===============>> Header section start here <<================= -->
  <header class="header-section header-section--style2">
    <div class="header-bottom">
      <div class="container">
        <div class="header-wrapper">
          <div class="logo">
            <a href="{{ url('/') }}" aria-label="{{ $settings['site_name'] ?? 'Goldbit' }}">
              <x-goldbit-logo variant="dark" />
            </a>
          </div>
          <div class="menu-area">
            <ul class="menu menu--style1">
              <li class="mobile-menu-actions d-lg-none">
                <div class="mobile-menu-actions__row">
                  @auth
                    <a href="{{ route('dashboard') }}" class="trk-btn trk-btn--login">Dashboard</a>
                    @if(auth()->user()->is_admin)
                      <a href="/admin" class="trk-btn trk-btn--signup">Admin</a>
                    @endif
                  @else
                    <a href="{{ route('login') }}" class="trk-btn trk-btn--login">Login</a>
                    <a href="{{ route('register') }}" class="trk-btn trk-btn--signup">Register</a>
                  @endauth
                </div>
              </li>
              <li class="mobile-menu-search d-lg-none">
                <form class="mobile-menu-search__form" id="mobileMenuSearchForm">
                  <input type="search" id="mobileMenuSearchInput" class="form-control" placeholder="Search markets, features, earn..." autocomplete="off">
                  <button type="submit" class="mobile-menu-search__btn" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                  </button>
                </form>
                <div id="mobileMenuSearchResults" class="mobile-menu-search__results d-none">
                  <a href="#buy-crypto">Buy Crypto</a>
                  <a href="#markets">Markets</a>
                  <a href="#trade">Trade</a>
                  <a href="#features">Features</a>
                  <a href="#earn">Earn</a>
                  <a href="#contact">Contact Us</a>
                </div>
              </li>
              <li class="menu-item-has-children">
                <a href="#buy-crypto">Buy Crypto</a>
                <ul class="submenu">
                  <li><a href="#buy-crypto">Buy with Card</a></li>
                  <li><a href="#buy-crypto">Buy with Bank Transfer</a></li>
                  <li><a href="#buy-crypto">P2P Trading</a></li>
                  <li><a href="#buy-crypto">Convert Crypto</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="#markets">Markets</a>
                <ul class="submenu">
                  <li><a href="#markets">Spot Markets</a></li>
                  <li><a href="#markets">Futures Markets</a></li>
                  <li><a href="#markets">Market Overview</a></li>
                  <li><a href="#markets">Price Alerts</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="#trade">Trade</a>
                <ul class="submenu">
                  <li><a href="#trade">Spot Trading</a></li>
                  <li><a href="#trade">Margin Trading</a></li>
                  <li><a href="#trade">Futures Trading</a></li>
                  <li><a href="#trade">Copy Trading</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="#features">Features</a>
                <ul class="submenu">
                  <li><a href="#features">Security</a></li>
                  <li><a href="#features">Fast Transactions</a></li>
                  <li><a href="#features">Multi-Currency</a></li>
                  <li><a href="#features">API Access</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="#earn">Earn</a>
                <ul class="submenu">
                  <li><a href="#earn">Staking</a></li>
                  <li><a href="#earn">Savings</a></li>
                  <li><a href="#earn">Liquidity Mining</a></li>
                  <li><a href="#earn">Referral Program</a></li>
                </ul>
              </li>
              <li><a href="#contact">Contact Us</a></li>
            </ul>
          </div>
          <div class="header-action">
            <div class="menu-area">
              <button type="button" class="navbar-search-btn" data-bs-toggle="modal" data-bs-target="#navbarSearchModal" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
              <div class="header-btn">
                @auth
                  <a href="{{ route('dashboard') }}" class="trk-btn trk-btn--login">
                    <span>Dashboard</span>
                  </a>
                  @if(auth()->user()->is_admin)
                    <a href="/admin" class="trk-btn trk-btn--signup d-none d-md-inline-flex">
                      <span>Admin</span>
                    </a>
                  @endif
                @else
                  <a href="{{ route('login') }}" class="trk-btn trk-btn--login d-none d-md-inline-flex">
                    <span>Login</span>
                  </a>
                  <a href="{{ route('register') }}" class="trk-btn trk-btn--signup">
                    <span>Signup</span>
                  </a>
                @endauth
              </div>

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

  <!-- ===============>> Banner section start here <<================= -->
  <section class="banner banner--style1">
    <div class="banner__bg">
      <div class="banner__bg-element">
        <img src="{{ asset('assets/images/banner/home1/bg.png') }}" alt="section-bg-element" class="dark d-none d-lg-block">
        <span class="bg-color d-lg-none"></span>
      </div>
    </div>
    <div class="container">
      <div class="banner__wrapper">
        <div class="row gy-5 gx-4 align-items-center">
          <div class="col-lg-5 col-md-12">
            <div class="banner__content" data-aos="fade-right" data-aos-duration="1000">
              <div class="banner__content-coin">
                <img src="{{ asset($banner?->metadata['coin_icon'] ?? 'assets/images/banner/home1/3.png') }}" alt="coin icon">
              </div>
              <h1 class="banner__content-heading">{!! $banner?->title ?? 'The future of <span>Crypto</span> is here.' !!}</h1> 
              <p class="banner__content-moto">{{ $banner?->subtitle ?? 'Trade crypto and more on a platform you can trust. Achieve champion profits' }}</p>
              <div class="banner__btn-group btn-group">
                <a href="{{ $banner?->button_link ?? route('register') }}" class="trk-btn trk-btn--primary trk-btn--arrow">{{ $banner?->button_text ?? 'Get Started' }}
                  <span><i class="fa-solid fa-arrow-right"></i></span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-7 col-md-12">
            <div class="banner__thumb banner__thumb--dashboard" data-aos="fade-left" data-aos-duration="1000">
              <x-hero-trading-dashboard />
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="banner__shape">
      <span class="banner__shape-item banner__shape-item--1">
        <img src="{{ asset($banner?->metadata['bg_shape'] ?? 'assets/images/banner/home1/4.png') }}" alt="shape icon">
      </span>
    </div>
  </section>
  <!-- ===============>> Banner section end here <<================= -->

  <!-- ===============>> partner section start here <<================= -->
  <div class="partner partner--gradient">
    <div class="container">
      <div class="partner__wrapper">
        <div class="partner__slider swiper">
          <div class="swiper-wrapper">
            @forelse($partners as $partner)
              <div class="swiper-slide">
                <div class="partner__item">
                  <div class="partner__item-inner">
                    <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="dark">
                  </div>
                </div>
              </div>
            @empty
              <div class="swiper-slide">
                <div class="partner__item">
                  <div class="partner__item-inner">
                    <img src="{{ asset('assets/images/partner/light/1.png') }}" alt="partner logo" class="dark">
                  </div>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ===============>> partner section end here <<================= -->

  <!-- ===============>> About section start here <<================= -->
  <section class="about about--style1" id="about">
    <div class="container">
      <div class="about__wrapper">
        <div class="row gx-5 gy-4 gy-sm-0 align-items-center">
          <div class="col-lg-6">
            <div class="about__thumb pe-lg-4" data-aos="fade-right" data-aos-duration="800">
              <x-about-crypto-price-card />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about__content" data-aos="fade-left" data-aos-duration="800">
              <div class="about__content-inner">
                <h2>{!! $about?->title ?? 'Explore crypto like Bitcoin, Ethereum, and Dogecoin.' !!}</h2>
                <p class="mb-0">{{ $about?->content ?? "Simply and securely buy, sell, and manage hundreds of cryptocurrencies." }}</p>
                <div class="mt-4">
                  <a href="{{ $about?->button_link ?? '#features' }}" class="trk-btn trk-btn--border trk-btn--primary">{{ $about?->button_text ?? 'Explore More' }}</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> About section end here <<================= -->

  <!-- ===============>> feature section start here <<================= -->
  <section class="feature feature--style1 padding-bottom padding-top bg-color" id="features">
    <div class="container">
      <div class="feature__wrapper">
        <div class="row g-5 align-items-center justify-content-between">
          <div class="col-md-6 col-lg-5">
            <div class="feature__content" data-aos="fade-right" data-aos-duration="800">
              <div class="feature__content-inner">
                <div class="section-header">
                  <h2 class="mb-10 mt-minus-5"><span>benefits </span>We offer</h2>
                  <p class="mb-0">Unlock the full potential of our product with our advanced features and top-notch security.</p>
                </div>

                <div class="feature__nav">
                  <div class="nav nav--feature flex-column nav-pills" id="feat-pills-tab" role="tablist" aria-orientation="vertical">
                    @foreach($features as $index => $feature)
                      <div class="nav-link {{ $index === 0 ? 'active' : '' }}" id="{{ $feature->tab_id }}-tab" data-bs-toggle="pill"
                        data-bs-target="#{{ $feature->tab_id }}" role="tab" aria-controls="{{ $feature->tab_id }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                        <div class="feature__item">
                          <div class="feature__item-inner">
                            <div class="feature__item-content">
                              <h6>{{ $feature->title }}</h6>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>

              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
            <div class="feature__thumb pt-5 pt-md-0" data-aos="fade-left" data-aos-duration="800">
              <div class="feature__thumb-inner">
                <div class="tab-content" id="feat-pills-tabContent">
                  @foreach($features as $index => $feature)
                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="{{ $feature->tab_id }}" role="tabpanel"
                      aria-labelledby="{{ $feature->tab_id }}-tab" tabindex="0">
                      <div class="feature__image floating-content">
                        <img src="{{ asset($feature->image ?? 'assets/images/feature/1.png') }}" alt="{{ $feature->tab_title }}">
                        <div class="floating-content__top-right floating-content__top-right--style2" data-aos="fade-left" data-aos-duration="1000">
                          <div class="floating-content__item floating-content__item--style2 text-center">
                            <img src="{{ asset('assets/images/feature/5.png') }}" alt="feature badge">
                            <p class="style2">{{ $feature->tab_title }}</p>
                          </div>
                        </div>
                      </div>
                      <div class="mt-4">
                        <p class="text-muted">{{ $feature->description }}</p>
                        @if(is_array($feature->points))
                          <ul class="list-unstyled">
                            @foreach($feature->points as $pt)
                              <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> {{ $pt }}</li>
                            @endforeach
                          </ul>
                        @endif
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> feature section end here <<================= -->

  <!-- ===============>> service section start here <<================= -->
  <section class="service padding-top padding-bottom" id="services">
    <div class="section-header section-header--max50">
      <h2 class="mb-10 mt-minus-5"><span>services </span>We offer</h2>
      <p>We offer the best services around - from trading to investing, security, and specialized support!</p>
    </div>
    <div class="container">
      <div class="service__wrapper">
        <div class="row g-4 align-items-center">
          @foreach($services as $service)
            <div class="col-sm-6 col-md-6 col-lg-4">
              <div class="service__item service__item--style1" data-aos="fade-up" data-aos-duration="800">
                <div class="service__item-inner text-center">
                  <div class="service__item-thumb mb-30">
                    <img class="dark" src="{{ asset($service->icon ?? 'assets/images/service/1.png') }}" alt="{{ $service->title }}">
                  </div>
                  <div class="service__item-content">
                    <h5><a class="stretched-link" href="#">{{ $service->title }}</a></h5>
                    <p class="mb-0">{{ $service->description }}</p>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> service section end here <<================= -->

  <!-- ===============>> roadmap section start here <<================= -->
  <section class="roadmap roadmap--style1 padding-top padding-bottom bg-color" id="roadmap">
    <div class="container">
      <div class="section-header section-header--max50">
        <h2 class="mb-10 mt-minus-5">Product <span> roadmap</span></h2>
        <p>A strategic roadmap shows the path ahead, helps traders plan, and guides the delivery of our platform.</p>
      </div>
      <div class="roadmap__wrapper">
        <div class="row gy-4 gy-md-0 gx-5">
          @foreach($roadmap as $index => $item)
            @if($index % 2 === 0)
              <div class="col-md-6 offset-md-6">
                <div class="roadmap__item ms-md-4 aos-init aos-animate" data-aos="fade-left" data-aos-duration="800">
                  <div class="roadmap__item-inner">
                    <div class="roadmap__item-content">
                      <div class="roadmap__item-header">
                        <h3>{{ $item->title }}</h3>
                        <span>{{ $item->step_number ?? ('P' . ($index + 1)) }}</span>
                      </div>
                      <p>{{ $item->description }}</p>
                    </div>
                  </div>
                </div>
              </div>
            @else
              <div class="col-md-6">
                <div class="roadmap__item roadmap__item--style2 ms-auto me-md-4 aos-init aos-animate" data-aos="fade-right" data-aos-duration="800">
                  <div class="roadmap__item-inner">
                    <div class="roadmap__item-content">
                      <div class="roadmap__item-header">
                        <h3>{{ $item->title }}</h3>
                        <span>{{ $item->step_number ?? ('P' . ($index + 1)) }}</span>
                      </div>
                      <p>{{ $item->description }}</p>
                    </div>
                  </div>
                </div>
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> roadmap section end here <<================= -->

  <!-- ===============>> pricing section start here <<================= -->
  <section class="pricing padding-top padding-bottom" id="pricing">
    <div class="section-header section-header--max50">
      <h2 class="mb-10 mt-minus-5">Our <span>pricing </span>plans</h2>
      <p>Choose the package that suits your investment strategy with transparent terms and no hidden fees.</p>
    </div>
    <div class="container">
      <div class="pricing__wrapper">
        <div class="row g-4 align-items-center">
          @foreach($pricingPlans as $plan)
            <div class="col-md-6 col-lg-4">
              <div class="pricing__item" data-aos="fade-up" data-aos-duration="1000">
                <div class="pricing__item-inner {{ $plan->is_featured ? 'active' : '' }}">
                  <div class="pricing__item-content">
                    <div class="pricing__item-top">
                      <h6 class="mb-15">{{ $plan->name }} @if($plan->badge) <span class="badge bg-primary text-white ms-1">{{ $plan->badge }}</span> @endif</h6>
                      <h3 class="mb-25">${{ number_format($plan->price, 0) }}/<span>{{ ucfirst($plan->billing_period) }}</span></h3>
                    </div>

                    <div class="pricing__item-middle">
                      <ul class="pricing__list">
                        @if(is_array($plan->features))
                          @foreach($plan->features as $feat)
                            <li class="pricing__list-item">
                              <span><img src="{{ asset('assets/images/icon/check.svg') }}" alt="check" class="dark"></span>
                              {{ $feat }}
                            </li>
                          @endforeach
                        @endif
                      </ul>
                    </div>

                    <div class="pricing__item-bottom">
                      <a href="{{ $plan->button_link ?? route('register') }}" class="trk-btn {{ $plan->is_featured ? 'trk-btn--primary' : 'trk-btn--outline' }}">{{ $plan->button_text ?? 'Choose Plan' }}</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> pricing section end here <<================= -->

  <!-- ===============>> blog section start here <<================= -->
  <section class="blog padding-top padding-bottom" id="blog">
    <div class="container">
      <div class="section-header d-md-flex align-items-center justify-content-between">
        <div class="section-header__content">
          <h2 class="mb-10"><span>articles</span> for pro traders</h2>
          <p class="mb-0">Stay informed with expert insights, market research, and top strategies from our trading desk.</p>
        </div>
        <div class="section-header__action">
          <div class="swiper-nav swiper-nav--style1">
            <button class="swiper-nav__btn blog__slider-prev"><i class="fa-solid fa-angle-left"></i></button>
            <button class="swiper-nav__btn blog__slider-next active"><i class="fa-solid fa-angle-right"></i></button>
          </div>
        </div>
      </div>
      <div class="blog__wrapper" data-aos="fade-up" data-aos-duration="1000">
        <div class="blog__slider swiper">
          <div class="swiper-wrapper">
            @foreach($blogPosts as $post)
              <div class="swiper-slide">
                <div class="blog__item blog__item--style2">
                  <div class="blog__item-inner">
                    <div class="blog__thumb">
                      <img src="{{ asset($post->image ?? 'assets/images/blog/1.png') }}" alt="{{ $post->title }}">
                    </div>
                    <div class="blog__content">
                      <div class="blog__meta">
                        <span class="blog__meta-tag blog__meta-tag--style1">{{ $post->category ?? 'Crypto' }}</span>
                      </div>
                      <h5><a href="#">{{ $post->title }}</a></h5>
                      <p class="mb-15">{{ $post->excerpt }}</p>
                      <div class="blog__writer">
                        <div class="blog__writer-thumb">
                          <img src="{{ asset('assets/images/blog/author/1.png') }}" alt="writer">
                        </div>
                        <div class="blog__writer-designation">
                          <h6 class="mb-0">{{ $post->author ?? 'Editorial Team' }}</h6>
                          <span>{{ $post->published_at ? $post->published_at->format('d/m/Y') : date('d/m/Y') }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> blog section end here <<================= -->

  <!-- ===============>> testimonial section start here <<================= -->
  <section class="testimonial padding-top padding-bottom-style2 bg-color" id="testimonials">
    <div class="container">
      <div class="section-header d-md-flex align-items-center justify-content-between">
        <div class="section-header__content">
          <h2 class="mb-10">connect with <span>our Clients </span></h2>
          <p class="mb-0">Hear what professional traders and retail investors say about their {{ $settings['site_name'] ?? 'Goldbit' }} experience.</p>
        </div>
        <div class="section-header__action">
          <div class="swiper-nav">
            <button class="swiper-nav__btn testimonial__slider-prev"><i class="fa-solid fa-angle-left"></i></button>
            <button class="swiper-nav__btn testimonial__slider-next active"><i class="fa-solid fa-angle-right"></i></button>
          </div>
        </div>
      </div>
      <div class="testimonial__wrapper" data-aos="fade-up" data-aos-duration="1000">
        <div class="testimonial__slider swiper">
          <div class="swiper-wrapper">
            @foreach($testimonials as $t)
              <div class="swiper-slide">
                <div class="testimonial__item testimonial__item--style1">
                  <div class="testimonial__item-inner">
                    <div class="testimonial__item-content">
                      <p class="mb-0">{{ $t->comment }}</p>
                      <div class="testimonial__footer">
                        <div class="testimonial__author">
                          <div class="testimonial__author-thumb">
                            <img src="{{ asset($t->avatar ?? 'assets/images/testimonial/1.png') }}" alt="{{ $t->client_name }}">
                          </div>
                          <div class="testimonial__author-designation">
                            <h6>{{ $t->client_name }}</h6>
                            <span>{{ $t->designation ?? $t->company ?? 'Trader' }}</span>
                          </div>
                        </div>
                        <div class="testimonial__quote">
                          <span><i class="fa-solid fa-quote-right"></i></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> testimonial section end here <<================= -->

  <!-- ===============>> faq section start here <<================= -->
  <section class="faq padding-top padding-bottom of-hidden" id="faq">
    <div class="section-header section-header--max65">
      <h2 class="mb-10 mt-minus-5"><span>Frequently</span> Asked questions</h2>
      <p>Got questions? We've got answers. Explore our frequently asked questions or contact our 24/7 support team.</p>
    </div>
    <div class="container">
      <div class="faq__wrapper">
        <div class="row g-5 align-items-center justify-content-between">
          <div class="col-lg-6">
            <div class="accordion accordion--style1" id="faqAccordion1" data-aos="fade-right" data-aos-duration="1000">
              <div class="row">
                @foreach($faqs->take(ceil($faqs->count() / 2)) as $index => $faq)
                  <div class="col-12">
                    <div class="accordion__item accordion-item">
                      <div class="accordion__header accordion-header" id="faq-head-{{ $faq->id }}">
                        <button class="accordion__button accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq-body-{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faq-body-{{ $faq->id }}">
                          <span class="accordion__button-content">{{ $faq->question }}</span>
                        </button>
                      </div>
                      <div id="faq-body-{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faq-head-{{ $faq->id }}"
                        data-bs-parent="#faqAccordion1">
                        <div class="accordion__body accordion-body">
                          <p class="mb-15">{{ $faq->answer }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="accordion accordion--style1" id="faqAccordion2" data-aos="fade-left" data-aos-duration="1000">
              <div class="row">
                @foreach($faqs->skip(ceil($faqs->count() / 2)) as $faq)
                  <div class="col-12">
                    <div class="accordion__item accordion-item">
                      <div class="accordion__header accordion-header" id="faq-head-{{ $faq->id }}">
                        <button class="accordion__button accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq-body-{{ $faq->id }}" aria-expanded="false" aria-controls="faq-body-{{ $faq->id }}">
                          <span class="accordion__button-content">{{ $faq->question }}</span>
                        </button>
                      </div>
                      <div id="faq-body-{{ $faq->id }}" class="accordion-collapse collapse" aria-labelledby="faq-head-{{ $faq->id }}"
                        data-bs-parent="#faqAccordion2">
                        <div class="accordion__body accordion-body">
                          <p class="mb-15">{{ $faq->answer }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> faq section end here <<================= -->

  <!-- ===============>> footer start here <<================= -->
  <footer class="footer">
    <div class="container">
      <div class="footer__wrapper">
        <div class="footer__top footer__top--style1">
          <div class="row gy-5 gx-4">
            <div class="col-md-6">
              <div class="footer__about">
                <a href="{{ url('/') }}" class="footer__about-logo" aria-label="{{ $settings['site_name'] ?? 'Goldbit' }}">
                  <x-goldbit-logo variant="dark" size="lg" />
                </a>
                <p class="footer__about-moto">{{ $settings['site_description'] ?? 'Goldbit is a full-featured trading platform with low latency matching and institutional custody.' }}</p>
                <div class="footer__app">
                  <div class="footer__app-item footer__app-item--apple">
                    <div class="footer__app-inner">
                      <div class="footer__app-thumb">
                        <a href="https://www.apple.com/app-store/" target="_blank" class="stretched-link">
                          <img src="{{ asset('assets/images/footer/apple.png') }}" alt="apple-icon">
                        </a>
                      </div>
                      <div class="footer__app-content">
                        <span>Download on the</span>
                        <p class="mb-0">App Store</p>
                      </div>
                    </div>
                  </div>
                  <div class="footer__app-item footer__app-item--playstore">
                    <div class="footer__app-inner">
                      <div class="footer__app-thumb">
                        <a href="https://play.google.com/store" target="_blank" class="stretched-link">
                          <img src="{{ asset('assets/images/footer/play.png') }}" alt="playstore-icon">
                        </a>
                      </div>
                      <div class="footer__app-content">
                        <span>GET IT ON</span>
                        <p class="mb-0">Google Play</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            @foreach($footerSections as $section)
              <div class="col-md-2 col-sm-4 col-6">
                <div class="footer__links">
                  <div class="footer__links-tittle">
                    <h6>{{ $section->title }}</h6>
                  </div>
                  <div class="footer__links-content">
                    <ul class="footer__linklist">
                      @if(is_array($section->links))
                        @foreach($section->links as $link)
                          <li class="footer__linklist-item">
                            <a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? '' }}</a>
                          </li>
                        @endforeach
                      @endif
                    </ul>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="footer__bottom">
          <div class="footer__end">
            <div class="footer__end-copyright">
              <p class="mb-0">{{ $settings['copyright_text'] ?? ('© ' . date('Y') . ' Goldbit. All Rights Reserved.') }}</p>
            </div>
            <div>
              <ul class="social">
                @if(!empty($settings['facebook_url']))
                  <li class="social__item"><a href="{{ $settings['facebook_url'] }}" target="_blank" class="social__link social__link--style22"><i class="fab fa-facebook-f"></i></a></li>
                @endif
                @if(!empty($settings['instagram_url']))
                  <li class="social__item"><a href="{{ $settings['instagram_url'] }}" target="_blank" class="social__link social__link--style22"><i class="fab fa-instagram"></i></a></li>
                @endif
                @if(!empty($settings['linkedin_url']))
                  <li class="social__item"><a href="{{ $settings['linkedin_url'] }}" target="_blank" class="social__link social__link--style22"><i class="fa-brands fa-linkedin-in"></i></a></li>
                @endif
                @if(!empty($settings['youtube_url']))
                  <li class="social__item"><a href="{{ $settings['youtube_url'] }}" target="_blank" class="social__link social__link--style22"><i class="fab fa-youtube"></i></a></li>
                @endif
                @if(!empty($settings['twitter_url']))
                  <li class="social__item"><a href="{{ $settings['twitter_url'] }}" target="_blank" class="social__link social__link--style22"><i class="fab fa-twitter"></i></a></li>
                @endif
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer__shape">
      <span class="footer__shape-item footer__shape-item--1"><img src="{{ asset('assets/images/footer/1.png') }}" alt="shape icon"></span>
      <span class="footer__shape-item footer__shape-item--2"><span></span></span>
    </div>
  </footer>
  <!-- ===============>> footer end here <<================= -->

  <!-- ===============>> Navbar Search Modal start here <<================= -->
  <div class="modal fade" id="navbarSearchModal" tabindex="-1" aria-labelledby="navbarSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content navbar-search-modal">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title" id="navbarSearchModalLabel">Search</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="search" id="navbarSearchInput" class="form-control" placeholder="Search markets, features, earn, FAQ..." autocomplete="off">
          </div>
          <div id="navbarSearchResults" class="list-group list-group-flush">
            <a href="#buy-crypto" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Buy Crypto</a>
            <a href="#markets" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Markets</a>
            <a href="#trade" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Trade</a>
            <a href="#features" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Features</a>
            <a href="#earn" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Earn</a>
            <a href="#contact" class="list-group-item list-group-item-action" data-bs-dismiss="modal">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ===============>> Navbar Search Modal end here <<================= -->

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
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var searchModal = document.getElementById('navbarSearchModal');
      var searchInput = document.getElementById('navbarSearchInput');
      var resultsList = document.getElementById('navbarSearchResults');
      if (!searchModal || !searchInput || !resultsList) return;

      var items = Array.from(resultsList.querySelectorAll('a'));
      searchModal.addEventListener('shown.bs.modal', function () {
        searchInput.value = '';
        items.forEach(function (item) { item.classList.remove('d-none'); });
        searchInput.focus();
      });

      searchInput.addEventListener('input', function () {
        var q = searchInput.value.trim().toLowerCase();
        items.forEach(function (item) {
          var match = item.textContent.toLowerCase().includes(q);
          item.classList.toggle('d-none', !match);
        });
      });

      resultsList.addEventListener('click', function (e) {
        var link = e.target.closest('a[href^="#"]');
        if (!link) return;
        var target = document.querySelector(link.getAttribute('href'));
        if (target) {
          setTimeout(function () {
            target.scrollIntoView({ behavior: 'smooth' });
          }, 150);
        }
      });

      var mobileSearchForm = document.getElementById('mobileMenuSearchForm');
      var mobileSearchInput = document.getElementById('mobileMenuSearchInput');
      var mobileResults = document.getElementById('mobileMenuSearchResults');
      if (mobileSearchForm && mobileSearchInput && mobileResults) {
        var mobileItems = Array.from(mobileResults.querySelectorAll('a'));
        var closeMobileMenu = function () {
          var bar = document.querySelector('.header-bar');
          var menu = document.querySelector('.menu');
          if (bar) bar.classList.remove('active');
          if (menu) menu.classList.remove('active');
        };

        mobileSearchInput.addEventListener('input', function () {
          var q = mobileSearchInput.value.trim().toLowerCase();
          if (!q) {
            mobileResults.classList.add('d-none');
            return;
          }
          var anyMatch = false;
          mobileItems.forEach(function (item) {
            var match = item.textContent.toLowerCase().includes(q);
            item.classList.toggle('d-none', !match);
            if (match) anyMatch = true;
          });
          mobileResults.classList.toggle('d-none', !anyMatch);
        });

        mobileSearchForm.addEventListener('submit', function (e) {
          e.preventDefault();
          var firstMatch = mobileItems.find(function (item) {
            return !item.classList.contains('d-none');
          });
          if (firstMatch) {
            var target = document.querySelector(firstMatch.getAttribute('href'));
            closeMobileMenu();
            if (target) target.scrollIntoView({ behavior: 'smooth' });
          }
        });

        mobileResults.addEventListener('click', function (e) {
          var link = e.target.closest('a[href^="#"]');
          if (!link) return;
          e.preventDefault();
          var target = document.querySelector(link.getAttribute('href'));
          closeMobileMenu();
          if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
      }

      var terminal = document.getElementById('heroTradingTerminal');
      if (terminal) {
        var sideBtns = terminal.querySelectorAll('.side-btn');
        var submitBtn = document.getElementById('terminalSubmitBtn');
        sideBtns.forEach(function (btn) {
          btn.addEventListener('click', function () {
            sideBtns.forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            if (submitBtn) {
              var isSell = btn.dataset.side === 'sell';
              submitBtn.textContent = isSell ? 'Sell BTC' : 'Buy BTC';
              submitBtn.classList.toggle('is-sell', isSell);
            }
          });
        });

        var tfBtns = terminal.querySelectorAll('.tf-btn');
        tfBtns.forEach(function (btn) {
          btn.addEventListener('click', function () {
            tfBtns.forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
          });
        });
      }

      var priceCard = document.getElementById('aboutCryptoPriceCard');
      if (priceCard) {
        var coinData = {
          btc: {
            name: 'Bitcoin', symbol: 'BTC', rank: '#1', icon: '₿', color: '#f7931a', textColor: '#ffffff',
            price: '$104,752.00', change: '+2.37% (24h)', up: true,
            low: '$102,290.38', high: '$105,429.31',
            mcap: '$2.08T', vol: '$48.62B', supply: '19.87M BTC', ath: '$111,970.17',
            pts: '0,108 38,102 76,110 114,92 152,86 190,94 228,74 266,62 304,68 342,42 380,30 420,24'
          },
          eth: {
            name: 'Ethereum', symbol: 'ETH', rank: '#2', icon: 'Ξ', color: '#627eea', textColor: '#ffffff',
            price: '$2,489.25', change: '+1.89% (24h)', up: true,
            low: '$2,412.10', high: '$2,534.80',
            mcap: '$300.4B', vol: '$18.95B', supply: '120.7M ETH', ath: '$4,891.70',
            pts: '0,115 38,108 76,96 114,102 152,88 190,76 228,82 266,64 304,56 342,48 380,38 420,32'
          },
          doge: {
            name: 'Dogecoin', symbol: 'DOGE', rank: '#8', icon: 'Ð', color: '#c2a633', textColor: '#ffffff',
            price: '$0.1842', change: '+4.12% (24h)', up: true,
            low: '$0.1745', high: '$0.1890',
            mcap: '$27.54B', vol: '$1.42B', supply: '149.5B DOGE', ath: '$0.7376',
            pts: '0,120 38,112 76,116 114,98 152,92 190,78 228,84 266,58 304,50 342,36 380,28 420,20'
          },
          bnb: {
            name: 'BNB', symbol: 'BNB', rank: '#5', icon: 'B', color: '#f3ba2f', textColor: '#0b0e11',
            price: '$647.51', change: '+1.33% (24h)', up: true,
            low: '$635.20', high: '$654.90',
            mcap: '$91.21B', vol: '$1.68B', supply: '140.8M BNB', ath: '$793.35',
            pts: '0,100 38,96 76,104 114,90 152,84 190,88 228,72 266,68 304,58 342,52 380,42 420,34'
          },
          sol: {
            name: 'Solana', symbol: 'SOL', rank: '#6', icon: 'S', color: '#9945ff', textColor: '#ffffff',
            price: '$152.40', change: '-0.84% (24h)', up: false,
            low: '$149.10', high: '$156.80',
            mcap: '$79.45B', vol: '$3.21B', supply: '521.3M SOL', ath: '$294.33',
            pts: '0,44 38,52 76,48 114,62 152,58 190,72 228,68 266,84 304,78 342,92 380,88 420,98'
          }
        };

        var renderCoin = function (key) {
          var d = coinData[key] || coinData.btc;
          document.getElementById('gbCoinName').textContent = d.name;
          document.getElementById('gbCoinSymbol').textContent = d.symbol;
          document.getElementById('gbCoinRank').textContent = d.rank;
          var iconEl = document.getElementById('gbCoinIcon');
          iconEl.textContent = d.icon;
          iconEl.style.background = d.color;
          iconEl.style.color = d.textColor;
          document.getElementById('gbCoinPrice').textContent = d.price;
          var chgEl = document.getElementById('gbCoinChange');
          chgEl.className = 'gb-price-card__change ' + (d.up ? 'is-up' : 'is-down');
          chgEl.innerHTML = '<i class="fa-solid ' + (d.up ? 'fa-caret-up' : 'fa-caret-down') + '"></i> ' + d.change;
          document.getElementById('gbCoinLow').textContent = d.low;
          document.getElementById('gbCoinHigh').textContent = d.high;
          document.getElementById('gbCoinMcap').textContent = d.mcap;
          document.getElementById('gbCoinVol').textContent = d.vol;
          document.getElementById('gbCoinSupply').textContent = d.supply;
          document.getElementById('gbCoinAth').textContent = d.ath;
          document.getElementById('gbCoinBuyBtn').textContent = 'Buy ' + d.name;
          document.getElementById('gbCoinPair').textContent = d.symbol + '/USDT';

          document.getElementById('gbCoinLine').setAttribute('points', d.pts);
          document.getElementById('gbCoinArea').setAttribute('points', d.pts + ' 420,140 0,140');
          var lastPt = d.pts.split(' ').pop().split(',');
          document.getElementById('gbCoinDot').setAttribute('cx', lastPt[0]);
          document.getElementById('gbCoinDot').setAttribute('cy', lastPt[1]);
        };

        priceCard.querySelectorAll('.coin-pill').forEach(function (btn) {
          btn.addEventListener('click', function () {
            priceCard.querySelectorAll('.coin-pill').forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            renderCoin(btn.dataset.coin);
          });
        });

        priceCard.querySelectorAll('.tf-pill').forEach(function (btn) {
          btn.addEventListener('click', function () {
            priceCard.querySelectorAll('.tf-pill').forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
          });
        });
      }
    });
  </script>

</body>

</html>
