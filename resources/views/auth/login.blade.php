<x-guest-layout>
  <!-- ===============>> account start here <<================= -->
  <section class="account padding-top padding-bottom sec-bg-color2">
    <div class="container">
      <div class="account__wrapper" data-aos="fade-up" data-aos-duration="800">
        <div class="account__inner overflow-hidden" style="border-radius: 8px;">
          <div class="row g-0 align-items-stretch">
            <!-- Left GoldBit P2P Info Panel -->
            <div class="col-lg-6 d-none d-lg-block">
              <div class="bybit-login-panel">
                <div>
                  <h2 style="font-size: 1.65rem;">Buy &amp; sell directly with <span>GoldBit P2P</span></h2>
                  <p class="bybit-login-subtitle">
                    Trade crypto securely peer-to-peer at zero platform fees. Choose your preferred currency and payment method with instant escrow protection.
                  </p>

                  <div class="bybit-p2p-stats">
                    <div class="bybit-p2p-stat">
                      <div class="bybit-p2p-stat__value">70+</div>
                      <p class="bybit-p2p-stat__label">Supported fiat</p>
                    </div>
                    <div class="bybit-p2p-stat">
                      <div class="bybit-p2p-stat__value">0</div>
                      <p class="bybit-p2p-stat__label">Fee</p>
                    </div>
                    <div class="bybit-p2p-stat">
                      <div class="bybit-p2p-stat__value">300+</div>
                      <p class="bybit-p2p-stat__label">Cryptos</p>
                    </div>
                  </div>

                  <ul class="bybit-p2p-list">
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-bolt"></i></span>
                      <div>
                        <h6>Zero Transaction Fees</h6>
                        <p>Buy and sell crypto directly with verified merchants at 0% P2P trading fees.</p>
                      </div>
                    </li>
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-wallet"></i></span>
                      <div>
                        <h6>Flexible Payment Methods</h6>
                        <p>Pay via bank transfers, cards, and local e-wallets across 70+ fiat currencies.</p>
                      </div>
                    </li>
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-lock"></i></span>
                      <div>
                        <h6>Escrow Protected Trades</h6>
                        <p>Every order is safeguarded in escrow until both buyer and seller confirm settlement.</p>
                      </div>
                    </li>
                  </ul>
                </div>

                <div class="bybit-p2p-footer">
                  <span><i class="fa-solid fa-headset me-1"></i> 24/7 Live Customer Support</span>
                  <span>Backed by <strong>Escrow Security</strong></span>
                </div>
              </div>
            </div>

            <!-- Right Login Form -->
            <div class="col-lg-6">
              <div class="account__content account__content--style2 bybit-login-form-wrap" style="max-inline-size: 100%; height: 100%;">

                <!-- account tittle -->
                <div class="account__header mb-4">
                  <h2 style="font-size: 1.85rem; font-weight: 700; margin-bottom: 8px;">Welcome to GoldBit</h2>
                  <p class="mb-0">Hey there! Ready to log in? Just enter your email and password below and you'll be back in action
                    in no time. Let's go!</p>
                </div>

                <!-- account social -->
                <div class="account__social">
                  <a href="#" class="account__social-btn"><span><img src="{{ asset('assets/images/others/google.svg') }}"
                        alt="google icon"></span>
                    Continue with google
                  </a>
                </div>

                <!-- account divider -->
                <div class="account__divider account__divider--style1">
                  <span>or</span>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-success" :status="session('status')" />

                <!-- account form -->
                <form method="POST" action="{{ route('login') }}" class="account__form">
                  @csrf
                  <div class="row g-4">
                    <div class="col-12">
                      <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email"
                          value="{{ old('email') }}" required autofocus autocomplete="username">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="form-pass">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control showhide-pass" name="password" id="password" placeholder="Password"
                          required autocomplete="current-password">
                        <button type="button" id="btnToggle" class="form-pass__toggle"><i id="eyeIcon"
                            class="fa fa-eye"></i></button>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                      </div>
                    </div>
                  </div>

                  <div class="account__check">
                    <div class="account__check-remember">
                      <input type="checkbox" class="form-check-input" name="remember" id="remember_me">
                      <label for="remember_me" class="form-check-label">
                        Remember me
                      </label>
                    </div>
                    <div class="account__check-forgot">
                      @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
                      @endif
                    </div>
                  </div>

                  <button type="submit" class="trk-btn trk-btn--border trk-btn--primary d-block mt-4">Sign in</button>
                </form>

                <div class="account__switch">
                  <p class="d-flex justify-content-between align-items-center mb-0">
                    <span>Don't have an account?</span>
                    <a href="{{ route('register') }}">Sign up</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="account__shape">
      <span class="account__shape-item account__shape-item--1"><img src="{{ asset('assets/images/contact/4.png') }}"
          alt="shape-icon"></span>
    </div>
  </section>
  <!-- ===============>> account end here <<================= -->
</x-guest-layout>
