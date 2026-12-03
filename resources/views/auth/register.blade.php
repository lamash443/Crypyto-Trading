<x-guest-layout>
  <!-- ===============>> account start here <<================= -->
  <section class="account padding-top padding-bottom sec-bg-color2">
    <div class="container">
      <div class="account__wrapper" data-aos="fade-up" data-aos-duration="800">
        <div class="account__inner overflow-hidden" style="border-radius: 8px;">
          <div class="row g-0 align-items-stretch">
            <!-- Left Binance Promo Info Panel -->
            <div class="col-lg-6 d-none d-lg-block">
              <div class="bybit-login-panel">
                <div>
                  <h2>Join Binance. Earn Up to <span>$100</span>.</h2>
                  <p class="bybit-login-subtitle">
                    Complete tasks. Unlock up to $100 in welcome rewards. Crypto, Stocks, TradFi, Gold, Payments &amp; Web3 - ALL in one.
                  </p>

                  <div class="bybit-p2p-stats bybit-p2p-stats--cols-2">
                    <div class="bybit-p2p-stat">
                      <div class="bybit-p2p-stat__value">338,411,580</div>
                      <p class="bybit-p2p-stat__label">Users Trust Binance</p>
                    </div>
                    <div class="bybit-p2p-stat">
                      <div class="bybit-p2p-stat__value">No.1</div>
                      <p class="bybit-p2p-stat__label">In Trading Volume &amp; Customer Asset</p>
                    </div>
                  </div>

                  <ul class="bybit-p2p-list">
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-gift"></i></span>
                      <div>
                        <h6>Unlock Up to $100 Welcome Rewards</h6>
                        <p>Complete tasks after registration to claim up to $100 in trading fee rebates and bonuses.</p>
                      </div>
                    </li>
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-layer-group"></i></span>
                      <div>
                        <h6>ALL-in-One Global Markets</h6>
                        <p>Crypto, Stocks, TradFi, Gold, Payments &amp; Web3 accessible from a single unified account.</p>
                      </div>
                    </li>
                    <li>
                      <span class="bybit-p2p-list__icon"><i class="fa-solid fa-shield-halved"></i></span>
                      <div>
                        <h6>No.1 In Trading Volume &amp; Customer Asset</h6>
                        <p>Join 338,411,580+ users trading with industry-leading liquidity and asset protection.</p>
                      </div>
                    </li>
                  </ul>
                </div>

                <div class="bybit-p2p-footer">
                  <span><i class="fa-solid fa-headset me-1"></i> 24/7 Live Customer Support</span>
                  <span>Trusted by <strong>338,411,580+ Users</strong></span>
                </div>
              </div>
            </div>

            <!-- Right Register Form -->
            <div class="col-lg-6">
              <div class="account__content account__content--style2 bybit-login-form-wrap" style="max-inline-size: 100%; height: 100%;">

                <!-- account tittle -->
                <div class="account__header mb-4">
                  <h2>Create Your Account</h2>
                  <p class="mb-0">Hey there! Ready to join the party? We just need a few details from you to get started. Let's do
                    this!</p>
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

                <!-- account form -->
                <form method="POST" action="{{ route('register') }}" class="account__form">
                  @csrf
                  <div class="row g-4">
                    <div class="col-12">
                      <div>
                        <label for="name" class="form-label">Name</label>
                        <input class="form-control" type="text" name="name" id="name" placeholder="Ex. Jhon Doe" value="{{ old('name') }}" required autofocus autocomplete="name">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger" />
                      </div>
                    </div>
                    <div class="col-12">
                      <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}" required autocomplete="username">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="form-pass">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control showhide-pass" name="password" id="password" placeholder="Password" required autocomplete="new-password">
                        <button type="button" id="btnToggle" class="form-pass__toggle"><i id="eyeIcon1"
                            class="fa fa-eye"></i></button>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="form-pass">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control showhide-pass" name="password_confirmation" id="password_confirmation"
                          placeholder="Re-type password" required autocomplete="new-password">
                        <button type="button" id="btnCToggle" class="form-pass__toggle"><i id="eyeIcon2"
                            class="fa fa-eye"></i></button>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="trk-btn trk-btn--border trk-btn--primary d-block mt-4">Sign Up</button>
                </form>

                <div class="account__switch">
                  <p class="d-flex justify-content-between align-items-center mb-0">
                    <span>Already have an account?</span>
                    <a href="{{ route('login') }}">Login</a>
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
