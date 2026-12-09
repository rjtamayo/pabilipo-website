{{-- Section links point at the homepage when used on an inner page. --}}@php($home = request()->is('/') ? '' : '/')
  <footer class="site-footer" id="contact">
    <div class="container">
      <div class="ft-top">
        <div class="ft-brand">
          <a class="brand brand-footer" href="{{ $home }}#top" aria-label="Pabili Po, Local Neighborhood Online: back to top">
            <img class="brand-logo" src="/assets/logo.webp" alt="" width="1750" height="690" loading="lazy" />
          </a>
          <p class="ft-tag" lang="tl">Hanap mo? <em>Dito lang.</em></p>
          <p class="ft-sub">Your all-in-one business solution: online store, POS and delivery for Philippine local businesses and the communities they serve.</p>
          <!-- TODO: add the official Facebook and Instagram page URLs -->
          <ul class="ft-social" role="list">
            <li><a href="#" aria-label="Pabili Po on Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="fill" d="M22 12a10 10 0 10-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0022 12z"/></svg></a></li>
            <li><a href="#" aria-label="Pabili Po on Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle class="fill" cx="17.3" cy="6.7" r="1.2"/></svg></a></li>
          </ul>
        </div>

        <div class="ft-links">
          <nav aria-label="For businesses">
            <h3>Businesses</h3>
            <ul role="list"><li><a href="{{ $home }}#merchants">Merchant tools</a></li><li><a href="{{ $home }}#offer">Pricing</a></li><li><a href="{{ $home }}#business">Put your business online</a></li></ul>
          </nav>
          <nav aria-label="Shop">
            <h3>Shop</h3>
            <ul role="list"><li><a href="{{ $home }}#shoppers">Categories</a></li><li><a href="{{ $home }}#easy">How it works</a></li><li><a href="{{ $home }}#shop">Explore Pabili Po</a></li></ul>
          </nav>
          <nav aria-label="Company">
            <h3>Company</h3>
            <ul role="list"><li><a href="#">About us</a></li><li><a href="{{ $home }}#mission">Our vision</a></li><li><a href="#">Blogs</a></li><li><a href="#">Contact us</a></li></ul>
          </nav>
          <nav aria-label="Support and legal">
            <h3>Support</h3>
            <ul role="list"><li><a href="#">Report a violation</a></li><li><a href="#">Privacy</a></li><li><a href="#">Terms</a></li></ul>
          </nav>
        </div>
      </div>

      <div class="ft-areas">
        <p class="ft-areas-t"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span><b>Service areas</b> Serving communities across the Philippines</span></p>
        <ul class="ft-pills" role="list" aria-label="Featured locations">
          <li>Cagayan de Oro City</li><li>Metro Manila</li><li>Mandaluyong</li>
        </ul>
      </div>

      <div class="ft-bottom">
        <p>© <span data-year>2026</span> Pabili Po. Built for small and medium enterprises (SMEs).</p>
        <p>Made with <span class="ft-heart" aria-hidden="true">♥</span><span class="sr-only">love</span> in the Philippines.</p>
      </div>
    </div>
  </footer>
