{{-- Section links point at the homepage when used on an inner page. --}}@php($home = request()->is('/') ? '' : '/')
  <header class="site-header" data-header>
    <div class="header-bar">
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" data-nav-toggle>
        <span class="sr-only">Menu</span><span class="nav-toggle-bars" aria-hidden="true"></span>
      </button>

      <nav class="main-nav" id="main-nav" aria-label="Primary">
        <ul class="nav-l" role="list">
          <li class="has-sub" data-submenu>
            <button class="nav-link sub-btn" type="button" aria-expanded="false" aria-controls="sub-about">About Us <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
            <div class="sub" id="sub-about">
              <a href="{{ $home }}#offer">
                <span class="sub-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 10l1.5-5h15L21 10M4 10v10h16V10M3 10a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0M9 20v-5h6v5"/></svg></span>
                <span><b>About Pabili Po</b><small>Who we are and what we offer</small></span>
              </a>
              <a href="{{ $home }}#mission">
                <span class="sub-ic sub-ic-y" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg></span>
                <span><b>Mission &amp; Vision</b><small>Why we're bringing local businesses online</small></span>
              </a>
            </div>
          </li>
          <li><a class="nav-link" href="{{ $home }}#how">How It Works</a></li>
          <li><a class="nav-link" href="{{ $home }}#shoppers">Shop</a></li>
        </ul>
        <ul class="nav-r" role="list">
          <li><a class="nav-link" href="{{ $home }}#for-businesses">For Businesses</a></li>
          <li><a class="nav-link" href="#contact">Contact Us</a></li>
          <li class="nav-cta"><a class="btn btn-primary btn-sm header-cta" href="{{ $home }}#business">Sell on Pabili Po</a></li>
        </ul>
      </nav>

      <a class="brand" href="{{ $home }}#top" aria-label="Pabili Po, Local Neighborhood Online: home">
        <img class="brand-logo" src="/assets/logo.webp" alt="" width="1750" height="690" />
      </a>

      <a class="btn btn-primary btn-sm header-cta-m" href="{{ $home }}#business">Sell<span class="cta-long"> on Pabili Po</span></a>
    </div>
  </header>
