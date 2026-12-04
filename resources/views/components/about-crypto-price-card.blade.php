<div class="gb-price-card" id="aboutCryptoPriceCard">
  <!-- Coin Switcher Tabs -->
  <div class="gb-price-card__coins" role="tablist" aria-label="Select cryptocurrency">
    <button type="button" class="coin-pill is-active" data-coin="btc">
      <span class="coin-dot" style="background:#f7931a;">B</span> BTC
    </button>
    <button type="button" class="coin-pill" data-coin="eth">
      <span class="coin-dot" style="background:#627eea;">E</span> ETH
    </button>
    <button type="button" class="coin-pill" data-coin="doge">
      <span class="coin-dot" style="background:#c2a633;">D</span> DOGE
    </button>
    <button type="button" class="coin-pill" data-coin="bnb">
      <span class="coin-dot" style="background:#f3ba2f;color:#0b0e11;">B</span> BNB
    </button>
    <button type="button" class="coin-pill" data-coin="sol">
      <span class="coin-dot" style="background:#9945ff;">S</span> SOL
    </button>
  </div>

  <!-- Header: Coin Name & Price -->
  <div class="gb-price-card__header">
    <div class="gb-price-card__identity">
      <span class="gb-price-card__icon" id="gbCoinIcon" style="background:#f7931a;">&#8383;</span>
      <div>
        <div class="gb-price-card__title">
          <span id="gbCoinName">Bitcoin</span>
          <span class="symbol" id="gbCoinSymbol">BTC</span>
          <span class="rank" id="gbCoinRank">#1</span>
        </div>
        <div class="gb-price-card__subtitle">Live Market Price (USD)</div>
      </div>
    </div>

    <div class="gb-price-card__price-wrap">
      <div class="gb-price-card__price" id="gbCoinPrice">$104,752.00</div>
      <div class="gb-price-card__change is-up" id="gbCoinChange">
        <i class="fa-solid fa-caret-up"></i> +2.37% (24h)
      </div>
    </div>
  </div>

  <!-- Timeframe Bar -->
  <div class="gb-price-card__tf-bar">
    <span class="gb-price-card__range-info">
      Low: <b id="gbCoinLow">$102,290.38</b> &nbsp;|&nbsp; High: <b id="gbCoinHigh">$105,429.31</b>
    </span>
    <div class="gb-price-card__tfs">
      <button type="button" class="tf-pill is-active" data-tf="1D">1D</button>
      <button type="button" class="tf-pill" data-tf="7D">7D</button>
      <button type="button" class="tf-pill" data-tf="1M">1M</button>
      <button type="button" class="tf-pill" data-tf="1Y">1Y</button>
      <button type="button" class="tf-pill" data-tf="ALL">ALL</button>
    </div>
  </div>

  <!-- Area Chart -->
  <div class="gb-price-card__chart">
    <svg viewBox="0 0 420 140" preserveAspectRatio="none" class="gb-price-card__svg" aria-hidden="true">
      <defs>
        <linearGradient id="gbPriceAreaGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#f0b90b" stop-opacity="0.28" />
          <stop offset="100%" stop-color="#f0b90b" stop-opacity="0.0" />
        </linearGradient>
      </defs>
      <line x1="0" y1="35" x2="420" y2="35" stroke="currentColor" stroke-opacity="0.06" stroke-dasharray="3 3" />
      <line x1="0" y1="70" x2="420" y2="70" stroke="currentColor" stroke-opacity="0.06" stroke-dasharray="3 3" />
      <line x1="0" y1="105" x2="420" y2="105" stroke="currentColor" stroke-opacity="0.06" stroke-dasharray="3 3" />
      <polygon id="gbCoinArea" fill="url(#gbPriceAreaGrad)"
        points="0,108 38,102 76,110 114,92 152,86 190,94 228,74 266,62 304,68 342,42 380,30 420,24 420,140 0,140" />
      <polyline id="gbCoinLine" fill="none" stroke="#f0b90b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
        points="0,108 38,102 76,110 114,92 152,86 190,94 228,74 266,62 304,68 342,42 380,30 420,24" />
      <circle id="gbCoinDot" cx="420" cy="24" r="4" fill="#f0b90b" />
    </svg>
  </div>

  <!-- Market Stats Grid -->
  <div class="gb-price-card__stats">
    <div class="stat-box">
      <span class="stat-label">Market Cap</span>
      <span class="stat-val" id="gbCoinMcap">$2.08T</span>
    </div>
    <div class="stat-box">
      <span class="stat-label">Volume (24h)</span>
      <span class="stat-val" id="gbCoinVol">$48.62B</span>
    </div>
    <div class="stat-box">
      <span class="stat-label">Circulating Supply</span>
      <span class="stat-val" id="gbCoinSupply">19.87M BTC</span>
    </div>
    <div class="stat-box">
      <span class="stat-label">All-Time High</span>
      <span class="stat-val" id="gbCoinAth">$111,970.17</span>
    </div>
  </div>

  <!-- Action Footer -->
  <div class="gb-price-card__footer">
    <a href="{{ route('register') }}" class="gb-price-card__buy" id="gbCoinBuyBtn">Buy Bitcoin</a>
    <a href="{{ route('login') }}" class="gb-price-card__trade">Trade <span id="gbCoinPair">BTC/USDT</span> <i class="fa-solid fa-arrow-right ms-1"></i></a>
  </div>
</div>
