<div class="gb-terminal" id="heroTradingTerminal">
  <!-- Top Browser / App Bar -->
  <div class="gb-terminal__topbar">
    <div class="gb-terminal__dots">
      <span class="dot dot--red"></span>
      <span class="dot dot--yellow"></span>
      <span class="dot dot--green"></span>
      <span class="gb-terminal__nav-arrows d-none d-sm-inline-flex">
        <i class="fa-solid fa-arrow-left"></i>
        <i class="fa-solid fa-arrow-right"></i>
      </span>
    </div>

    <div class="gb-terminal__search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <span class="gb-terminal__search-text">Search</span>
      <span class="gb-terminal__search-tags d-none d-sm-inline-flex">
        <span>BTC</span><span>ETH</span><span>PEPE</span>
      </span>
    </div>

    <div class="gb-terminal__top-actions">
      <span class="gb-terminal__top-icon d-none d-md-inline-flex"><i class="fa-regular fa-bell"></i></span>
      <a href="{{ route('login') }}" class="gb-terminal__top-login d-none d-sm-inline-block">Login</a>
      <a href="{{ route('register') }}" class="gb-terminal__top-register">Register</a>
    </div>
  </div>

  <!-- Main App Body -->
  <div class="gb-terminal__body">
    <!-- Left Rail -->
    <aside class="gb-terminal__rail d-none d-sm-flex">
      <div class="gb-terminal__rail-top">
        <div class="gb-terminal__rail-logo" title="GoldBit">
          <x-goldbit-logo :icon-only="true" size="sm" />
        </div>
        <div class="gb-terminal__rail-item">
          <i class="fa-solid fa-chart-simple"></i>
          <span>Markets</span>
        </div>
        <div class="gb-terminal__rail-item">
          <i class="fa-solid fa-coins"></i>
          <span>Buy</span>
        </div>
        <div class="gb-terminal__rail-item is-active">
          <i class="fa-solid fa-sliders"></i>
          <span>Trade</span>
        </div>
        <div class="gb-terminal__rail-item">
          <i class="fa-solid fa-arrow-trend-up"></i>
          <span>Futures</span>
        </div>
        <div class="gb-terminal__rail-item">
          <i class="fa-solid fa-grip"></i>
          <span>All</span>
        </div>
      </div>
      <div class="gb-terminal__rail-bottom">
        <i class="fa-solid fa-rotate"></i>
        <i class="fa-solid fa-gear"></i>
      </div>
    </aside>

    <!-- Workspace -->
    <div class="gb-terminal__workspace">
      <!-- Pair Tabs -->
      <div class="gb-terminal__tabs">
        <div class="gb-terminal__tab is-active">
          <i class="fa-solid fa-bars-staggered me-1"></i> BTC/USDC
        </div>
        <span class="gb-terminal__tab-add">+</span>
        <div class="gb-terminal__tabs-right d-none d-md-flex">
          <span>Layout</span>
          <i class="fa-solid fa-table-columns"></i>
          <i class="fa-solid fa-gear"></i>
        </div>
      </div>

      <!-- Ticker Bar -->
      <div class="gb-terminal__ticker">
        <div class="gb-terminal__pair">
          <span class="gb-terminal__star"><i class="fa-solid fa-star"></i></span>
          <div>
            <div class="gb-terminal__pair-name">BTC/USDC <i class="fa-solid fa-caret-down"></i></div>
            <div class="gb-terminal__pair-sub">Bitcoin Price</div>
          </div>
        </div>
        <div class="gb-terminal__price-block">
          <div class="gb-terminal__price-main is-down">104,752.00</div>
          <div class="gb-terminal__price-fiat">&pound;77,381.20</div>
        </div>
        <div class="gb-terminal__stat">
          <span class="label">24h Change</span>
          <span class="val is-up">+2,426.00 +2.37%</span>
        </div>
        <div class="gb-terminal__stat d-none d-sm-flex">
          <span class="label">24h High</span>
          <span class="val">105,429.31</span>
        </div>
        <div class="gb-terminal__stat d-none d-md-flex">
          <span class="label">24h Low</span>
          <span class="val">102,290.38</span>
        </div>
        <div class="gb-terminal__stat d-none d-xl-flex">
          <span class="label">24h Vol(BTC)</span>
          <span class="val">3,687.20</span>
        </div>
      </div>

      <!-- Core Grid: Chart + Order Book + Trade Form -->
      <div class="gb-terminal__grid">
        <!-- Chart + Bottom Orders -->
        <div class="gb-terminal__center">
          <div class="gb-terminal__chart-card">
            <div class="gb-terminal__subtabs">
              <span class="is-active">Chart</span>
              <span>Info</span>
              <span class="d-none d-sm-inline">Trading Data</span>
              <span class="d-none d-md-inline">Analysis</span>
            </div>

            <div class="gb-terminal__timeframes">
              <div class="gb-terminal__tf-list">
                <span>Time</span>
                <button type="button" class="tf-btn">1s</button>
                <button type="button" class="tf-btn">15m</button>
                <button type="button" class="tf-btn is-active">1H</button>
                <button type="button" class="tf-btn">4H</button>
                <button type="button" class="tf-btn">1D</button>
              </div>
              <div class="gb-terminal__chart-modes d-none d-sm-flex">
                <span class="is-active">Original</span>
                <span>Trading View</span>
                <span>Depth</span>
              </div>
            </div>

            <div class="gb-terminal__ohlc">
              <span>2025/06/07 11:21</span>
              <span>O: <b class="is-down">104754.01</b></span>
              <span>H: <b class="is-down">104754.01</b></span>
              <span class="d-none d-sm-inline">L: <b class="is-down">104752.00</b></span>
              <span>C: <b class="is-down">104752.00</b></span>
            </div>

            <!-- SVG Candlestick & MA Chart -->
            <div class="gb-terminal__svg-wrap">
              <div class="gb-terminal__watermark">GOLDBIT</div>
              <svg viewBox="0 0 420 175" preserveAspectRatio="none" class="gb-terminal__svg" aria-hidden="true">
                <!-- Grid lines -->
                <line x1="0" y1="30" x2="375" y2="30" stroke="currentColor" stroke-opacity="0.06" />
                <line x1="0" y1="65" x2="375" y2="65" stroke="currentColor" stroke-opacity="0.06" />
                <line x1="0" y1="100" x2="375" y2="100" stroke="currentColor" stroke-opacity="0.06" />
                <line x1="0" y1="135" x2="375" y2="135" stroke="currentColor" stroke-opacity="0.06" />

                <!-- Price Axis Labels -->
                <text x="380" y="33" class="axis-txt">104800.00</text>
                <rect x="376" y="45" width="43" height="14" rx="2" fill="#f6465d" />
                <text x="379" y="55" class="axis-badge">104752.00</text>
                <text x="380" y="72" class="axis-txt">104700.00</text>
                <text x="380" y="103" class="axis-txt">104600.00</text>
                <text x="380" y="138" class="axis-txt">104500.00</text>

                <!-- Area under MA7 -->
                <polygon points="8,112 42,115 76,104 110,94 144,82 178,76 212,68 246,56 280,38 314,24 348,48 348,140 8,140"
                  fill="url(#gbChartGrad)" />
                <defs>
                  <linearGradient id="gbChartGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FCD535" stop-opacity="0.22" />
                    <stop offset="100%" stop-color="#FCD535" stop-opacity="0.0" />
                  </linearGradient>
                </defs>

                <!-- MA Lines -->
                <polyline fill="none" stroke="#a855f7" stroke-width="1.2"
                  points="8,118 42,119 76,114 110,108 144,104 178,99 212,92 246,84 280,76 314,68 348,70" />
                <polyline fill="none" stroke="#ec4899" stroke-width="1.2"
                  points="8,114 42,116 76,109 110,100 144,90 178,86 212,78 246,68 280,52 314,44 348,54" />
                <polyline fill="none" stroke="#eab308" stroke-width="1.5"
                  points="8,112 42,115 76,104 110,94 144,82 178,76 212,68 246,56 280,38 314,24 348,48" />

                <!-- Candlesticks -->
                <g stroke-width="1">
                  <!-- Green candles -->
                  <line x1="25" y1="106" x2="25" y2="122" stroke="#0ecb81" />
                  <rect x="22" y="109" width="6" height="9" fill="#0ecb81" />

                  <line x1="60" y1="98" x2="60" y2="114" stroke="#0ecb81" />
                  <rect x="57" y="101" width="6" height="9" fill="#0ecb81" />

                  <line x1="95" y1="88" x2="95" y2="104" stroke="#0ecb81" />
                  <rect x="92" y="90" width="6" height="10" fill="#0ecb81" />

                  <line x1="130" y1="74" x2="130" y2="94" stroke="#0ecb81" />
                  <rect x="127" y="77" width="6" height="12" fill="#0ecb81" />

                  <line x1="165" y1="78" x2="165" y2="92" stroke="#f6465d" />
                  <rect x="162" y="80" width="6" height="8" fill="#f6465d" />

                  <line x1="200" y1="62" x2="200" y2="82" stroke="#0ecb81" />
                  <rect x="197" y="65" width="6" height="12" fill="#0ecb81" />

                  <line x1="235" y1="48" x2="235" y2="68" stroke="#0ecb81" />
                  <rect x="232" y="51" width="6" height="12" fill="#0ecb81" />

                  <line x1="270" y1="30" x2="270" y2="54" stroke="#0ecb81" />
                  <rect x="267" y="34" width="6" height="14" fill="#0ecb81" />

                  <line x1="305" y1="20" x2="305" y2="42" stroke="#0ecb81" />
                  <rect x="302" y="23" width="6" height="13" fill="#0ecb81" />

                  <line x1="340" y1="34" x2="340" y2="58" stroke="#f6465d" />
                  <rect x="337" y="38" width="6" height="14" fill="#f6465d" />
                </g>

                <!-- Volume Bars -->
                <rect x="22" y="152" width="6" height="12" fill="#0ecb81" opacity="0.65" />
                <rect x="57" y="148" width="6" height="16" fill="#0ecb81" opacity="0.65" />
                <rect x="92" y="154" width="6" height="10" fill="#0ecb81" opacity="0.65" />
                <rect x="127" y="146" width="6" height="18" fill="#0ecb81" opacity="0.65" />
                <rect x="162" y="153" width="6" height="11" fill="#f6465d" opacity="0.65" />
                <rect x="197" y="149" width="6" height="15" fill="#0ecb81" opacity="0.65" />
                <rect x="232" y="144" width="6" height="20" fill="#0ecb81" opacity="0.65" />
                <rect x="267" y="141" width="6" height="23" fill="#0ecb81" opacity="0.65" />
                <rect x="302" y="145" width="6" height="19" fill="#0ecb81" opacity="0.65" />
                <rect x="337" y="150" width="6" height="14" fill="#f6465d" opacity="0.65" />
              </svg>
              <div class="gb-terminal__time-axis">
                <span>10:15</span><span>10:30</span><span>10:45</span><span>11:00</span><span>11:15</span>
              </div>
            </div>
          </div>

          <!-- Open Orders Strip -->
          <div class="gb-terminal__orders">
            <div class="gb-terminal__subtabs">
              <span class="is-active">Open Orders(0)</span>
              <span>Order History</span>
              <span class="d-none d-sm-inline">Trade History</span>
              <span class="d-none d-md-inline">Funds</span>
            </div>
            <div class="gb-terminal__orders-head">
              <span>Date</span><span>Pair</span><span>Type</span><span>Side</span><span>Price</span><span>Amount</span>
            </div>
          </div>
        </div>

        <!-- Order Book + Market Trades -->
        <div class="gb-terminal__book-col d-none d-md-flex">
          <div class="gb-terminal__book">
            <div class="gb-terminal__panel-head">
              <span>Order Book</span>
              <span class="muted">0.01</span>
            </div>
            <div class="gb-terminal__book-cols">
              <span>Price(USDC)</span><span>Amount</span><span>Total</span>
            </div>
            <div class="gb-terminal__book-rows">
              <div class="book-row is-ask"><span class="bar" style="width:28%"></span><span class="p">104754.02</span><span>0.02966</span><span>3.11K</span></div>
              <div class="book-row is-ask"><span class="bar" style="width:45%"></span><span class="p">104754.01</span><span>0.12000</span><span>12.57K</span></div>
              <div class="book-row is-ask"><span class="bar" style="width:22%"></span><span class="p">104754.00</span><span>0.04580</span><span>4.80K</span></div>
              <div class="book-row is-ask"><span class="bar" style="width:38%"></span><span class="p">104752.02</span><span>0.06588</span><span>6.90K</span></div>
              <div class="book-row is-ask"><span class="bar" style="width:78%"></span><span class="p">104752.01</span><span>1.65478</span><span>173.3K</span></div>
            </div>

            <div class="gb-terminal__mid-price">
              <span class="is-down">104,752.00 &darr;</span>
              <span class="fiat">&pound;77,381.20</span>
            </div>

            <div class="gb-terminal__book-rows">
              <div class="book-row is-bid"><span class="bar" style="width:42%"></span><span class="p">104752.00</span><span>0.19726</span><span>20.66K</span></div>
              <div class="book-row is-bid"><span class="bar" style="width:84%"></span><span class="p">104751.91</span><span>2.00000</span><span>209.5K</span></div>
              <div class="book-row is-bid"><span class="bar" style="width:30%"></span><span class="p">104750.23</span><span>0.12000</span><span>12.57K</span></div>
              <div class="book-row is-bid"><span class="bar" style="width:16%"></span><span class="p">104750.22</span><span>0.01909</span><span>2.00K</span></div>
              <div class="book-row is-bid"><span class="bar" style="width:26%"></span><span class="p">104750.00</span><span>0.04580</span><span>4.80K</span></div>
            </div>

            <div class="gb-terminal__ratio">
              <span class="is-up">B 17.35%</span>
              <div class="ratio-bar">
                <div class="ratio-bar__buy" style="width:24%"></div>
                <div class="ratio-bar__sell" style="width:76%"></div>
              </div>
              <span class="is-down">82.65% S</span>
            </div>
          </div>

          <div class="gb-terminal__trades">
            <div class="gb-terminal__panel-head">
              <span>Market Trades</span>
              <span class="muted">My Trades</span>
            </div>
            <div class="gb-terminal__book-rows">
              <div class="book-row is-ask"><span class="p">104,752.00</span><span>0.04000</span><span>11:21:31</span></div>
              <div class="book-row is-ask"><span class="p">104,752.00</span><span>0.02200</span><span>11:21:26</span></div>
              <div class="book-row is-bid"><span class="p">104,752.01</span><span>0.01200</span><span>11:21:25</span></div>
              <div class="book-row is-bid"><span class="p">104,752.01</span><span>0.00200</span><span>11:21:25</span></div>
            </div>
          </div>
        </div>

        <!-- Right Order Entry Panel -->
        <div class="gb-terminal__trade-col">
          <div class="gb-terminal__subtabs">
            <span class="is-active">Spot</span>
            <span>Cross</span>
            <span>Isolated</span>
          </div>

          <div class="gb-terminal__side-switch">
            <button type="button" class="side-btn is-buy is-active" data-side="buy">Buy</button>
            <button type="button" class="side-btn is-sell" data-side="sell">Sell</button>
          </div>

          <div class="gb-terminal__order-types">
            <span class="is-active">Limit</span>
            <span>Market</span>
            <span>Stop Limit</span>
          </div>

          <div class="gb-terminal__field">
            <label>Price</label>
            <div class="gb-terminal__input-box">
              <input type="text" value="104752.00" readonly>
              <span>USDC</span>
            </div>
          </div>

          <div class="gb-terminal__field">
            <label>Amount</label>
            <div class="gb-terminal__input-box">
              <input type="text" placeholder="0.00" readonly>
              <span>BTC</span>
            </div>
          </div>

          <div class="gb-terminal__slider">
            <span></span><span></span><span></span><span></span><span></span>
          </div>

          <div class="gb-terminal__field">
            <label>Total</label>
            <div class="gb-terminal__input-box">
              <input type="text" placeholder="Minimum 5" readonly>
              <span>USDC</span>
            </div>
          </div>

          <div class="gb-terminal__avail">
            <div><span>Avbl</span><b>0.00034743 USDC</b></div>
            <div><span>Max Buy</span><b>0.00000 BTC</b></div>
          </div>

          <a href="{{ route('register') }}" class="gb-terminal__submit-btn" id="terminalSubmitBtn">Buy BTC</a>
        </div>
      </div>

      <!-- Bottom Status Ticker -->
      <div class="gb-terminal__statusbar">
        <div class="gb-terminal__tickers">
          <span>BNB/FDUSD <b class="is-up">+1.33%</b> 647.51</span>
          <span class="d-none d-sm-inline">BTC/FDUSD <b class="is-up">+2.37%</b> 104,874.99</span>
          <span class="d-none d-lg-inline">ETH/FDUSD <b class="is-up">+1.89%</b> 2,489.25</span>
        </div>
        <div class="gb-terminal__status-right d-none d-sm-flex">
          <span><i class="fa-regular fa-circle-question"></i> Online Support</span>
          <span>11:21:35</span>
          <span class="is-up"><i class="fa-solid fa-signal"></i> v1.54.18</span>
        </div>
      </div>
    </div>
  </div>
</div>
