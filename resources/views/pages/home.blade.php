{{--
  Page: Home
  Slug: /
--}}
@extends('layouts.app')

@section('title', 'Pabili Po: Your Business. One Platform.')
@section('description', 'Pabili Po connects local buyers with community merchants and gives businesses e-commerce and POS tools in one platform.')

@section('content')
  <main id="main">
    <!-- ============ 1. HERO ============ -->
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="hero-bg" aria-hidden="true"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span></div>

      <div class="container hero-inner">
        <div class="hero-content">
          <p class="hero-chip" data-anim style="--d:.05s"><span class="dot" aria-hidden="true"></span>Local Neighborhood Online</p>
          <h1 id="hero-title" class="hero-title">
            <span class="w" style="--w:0">Hanap</span> <span class="w" style="--w:1">Mo?</span>
            <span class="hl">
              <span class="w" style="--w:2">Dito</span> <span class="w" style="--w:3">Lang.</span>
              <svg class="hl-underline" viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M4 16 C 70 6, 160 4, 296 12"/></svg>
              <svg class="hl-sparks" viewBox="0 0 60 60" aria-hidden="true"><path d="M14 30 L22 6"/><path d="M28 36 L52 22"/><path d="M30 50 L56 52"/></svg>
            </span>
          </h1>
          <p class="hero-sub" data-anim style="--d:.55s">Your All-in-One Business Solution</p>
          <p class="hero-lead" data-anim style="--d:.65s">Discover local businesses, shop what you need, pay online, and have it delivered to your doorstep.</p>
          <div class="cta-row cta-row-center" data-anim style="--d:.75s">
            <a class="btn-card btn-card-yellow" href="#shop">
              <small>I want to shop</small>
              <span>Explore Pabili Po <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </a>
            <a class="btn-card btn-card-blue" href="#business">
              <small>I own a business</small>
              <span>Put My Business Online <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </a>
          </div>
          <ul class="cat-chips" aria-label="Popular categories">
            <li style="--c:0"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg>Water</a></li>
            <li style="--c:1"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c1 4 5 5.5 5 10a5 5 0 0 1-10 0c0-2.5 1.5-3.5 2-5 1 1.5 2 1.5 2 1.5S10 6 12 3z"/></svg>LPG</a></li>
            <li style="--c:2"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3 3 6l2 4 2-1v12h10V9l2 1 2-4-5-3c-.5 2-2 3-4 3S8.5 5 8 3z"/></svg>Laundry</a></li>
            <li style="--c:3"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9h18l-2 11H5z"/><path d="m8 9 3-6M16 9l-3-6"/></svg>Groceries</a></li>
            <li style="--c:4"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="5.5" cy="10" r="2"/><circle cx="9.5" cy="5.5" r="2"/><circle cx="14.5" cy="5.5" r="2"/><circle cx="18.5" cy="10" r="2"/><path d="M12 11c-3 0-6 4.5-6 7 0 2 2 2.5 3 2.5s2-.7 3-.7 2 .7 3 .7 3-.5 3-2.5c0-2.5-3-7-6-7z"/></svg>Pet Supplies</a></li>
            <li style="--c:5"><a href="#shop"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="12" r="1.4"/><circle cx="12" cy="12" r="1.4"/><circle cx="18" cy="12" r="1.4"/></svg>More</a></li>
          </ul>
        </div>
      </div>

      <!-- Scroll-driven delivery: the rider rides from the sari-sari store to the customer and back -->
      <div class="hero-ride" data-ride>
        <div class="ride-sticky">
          <div class="ride-view" data-ride-view>
            <div class="ride-stage" data-ride-stage>
              <!-- layered scene, positioned in a 1000 x 455 design space -->
              <svg class="sc-backdrop" viewBox="0 0 1000 455" aria-hidden="true" focusable="false">
                <defs>
                  <radialGradient id="glowStore" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#FFBA14" stop-opacity=".34"/><stop offset=".6" stop-color="#FFBA14" stop-opacity=".1"/><stop offset="1" stop-color="#FFBA14" stop-opacity="0"/></radialGradient>
                  <radialGradient id="glowHome" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#1A85FF" stop-opacity=".2"/><stop offset=".6" stop-color="#1A85FF" stop-opacity=".07"/><stop offset="1" stop-color="#1A85FF" stop-opacity="0"/></radialGradient>
                  <radialGradient id="glowSun" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#FFE08A" stop-opacity=".7"/><stop offset="1" stop-color="#FFE08A" stop-opacity="0"/></radialGradient>
                  <linearGradient id="road" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#EEF2F9"/><stop offset=".55" stop-color="#EAEFF7"/><stop offset="1" stop-color="#EAEFF7" stop-opacity="0"/></linearGradient>
                  
                </defs>

                <!-- far layer: horizon, rooftops, palms (moves a little on scroll) -->
                <g data-depth=".022">
                  <circle cx="660" cy="200" r="90" fill="url(#glowSun)"/>
                  <g fill="none" stroke="#D3DCEC" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M330 330 H1000"/>
                    <path d="M372 330 V300 L398 284 L424 300 V330 M388 330 V314 H404 V330"/>
                    <path d="M436 330 V308 H486 V330 M436 308 L461 292 L486 308"/>
                    <path d="M560 330 V296 L590 278 L620 296 V330 M578 306 H602 V320 H578 Z"/>
                    <path d="M520 330 C 516 290, 520 262, 532 236"/>
                    <path d="M532 236 C 514 230, 498 236, 488 248 M532 236 C 520 222, 502 220, 490 224 M532 236 C 540 220, 556 214, 572 218 M532 236 C 550 232, 566 240, 574 252 M532 236 C 532 222, 526 212, 518 206"/>
                    <path d="M955 330 C 950 280, 952 236, 966 200"/>
                    <path d="M966 200 C 946 194, 928 200, 918 214 M966 200 C 952 184, 934 182, 920 186 M966 200 C 974 184, 992 178, 1006 182 M966 200 C 984 196, 998 206, 1004 218"/>
                  </g>
                </g>

                <!-- mid layer: power pole, wires, banderitas -->
                <g data-depth=".011">
                  <g fill="none" stroke="#C9D3E6" stroke-width="1.8" stroke-linecap="round">
                    <path d="M640 330 V150 M624 160 H656 M628 172 H652"/>
                    <path d="M300 128 C 420 168, 540 170, 640 160"/>
                    <path d="M640 160 C 740 172, 860 168, 1000 140"/>
                    <path d="M640 172 C 760 186, 880 182, 1000 156"/>
                  </g>
                  <g opacity=".6">
                    <polygon points="318,134 334,139 324,152" fill="#FF4757"/><polygon points="350,144 366,148 356,161" fill="#FFBA14"/>
                    <polygon points="382,152 398,155 388,168" fill="#1A85FF"/><polygon points="414,158 430,160 420,173" fill="#2EA83A"/>
                    <polygon points="446,162 462,164 452,177" fill="#FF4757"/><polygon points="478,165 494,166 484,179" fill="#FFBA14"/>
                    <polygon points="510,166 526,167 516,180" fill="#1A85FF"/><polygon points="542,166 558,166 548,179" fill="#2EA83A"/>
                    <polygon points="574,165 590,164 580,177" fill="#FF4757"/><polygon points="606,162 622,161 612,174" fill="#FFBA14"/>
                  </g>
                </g>

                <!-- highlights behind the story's places -->
                <ellipse cx="150" cy="265" rx="250" ry="215" fill="url(#glowStore)"/>
                <ellipse cx="800" cy="285" rx="270" ry="200" fill="url(#glowHome)"/>

                <!-- the street -->
                <path d="M-20 455 L-20 418 C 200 410, 520 402, 1020 392 L1020 455 Z" fill="url(#road)"/>
                <path d="M-20 418 C 200 410, 520 402, 1020 392" fill="none" stroke="#D6DEEC" stroke-width="1.6"/>
                <g fill="#8CCB8F" opacity=".7">
                  <path d="M318 412 q4 -12 6 0 q3 -10 6 0z"/><path d="M468 406 q4 -12 6 0 q3 -10 6 0z"/><path d="M548 403 q4 -12 6 0 q3 -10 6 0z"/><path d="M890 394 q4 -12 6 0 q3 -10 6 0z"/>
                </g>

                <!-- grounding shadows -->
                <ellipse cx="150" cy="452" rx="175" ry="12" fill="#052755" opacity=".1"/>
                <ellipse cx="795" cy="400" rx="235" ry="11" fill="#052755" opacity=".08"/>
                <ellipse cx="744" cy="409" rx="40" ry="5" fill="#052755" opacity=".14"/>
                
              </svg>
              <img class="sc sc-house" data-depth=".008" src="/assets/generated/scene-house.webp" alt="" width="534" height="289" decoding="async" />
              <img class="sc sc-customer" src="/assets/generated/scene-customer.webp" alt="" width="165" height="339" decoding="async" />
              <svg class="ride-route" viewBox="0 0 1000 455" preserveAspectRatio="none" aria-hidden="true">
                <path class="route-base" d="M330 449 C 450 455, 560 442, 650 419"/>
                <path class="route-fill" data-route pathLength="1" d="M330 449 C 450 455, 560 442, 650 419"/>
              </svg>
              <div class="ride-bike" data-ride-bike>
                <div class="ride-flip" data-ride-flip>
                  <span class="ride-shadow"></span>
                  <span class="dust d1"></span><span class="dust d2"></span><span class="dust d3"></span>
                  <img src="/assets/generated/scene-rider.webp" alt="" width="327" height="382" decoding="async" />
                </div>
                <span class="ride-chip chip-moving" data-chip="moving"><i class="pulse"></i>On the way · <b data-eta>4 min</b></span>
              </div>
              <img class="sc sc-store" data-depth="-.01" src="/assets/generated/scene-store.webp" alt="" width="365" height="483" decoding="async" />
              <span class="ride-chip chip-store" data-chip="store"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10v10h16V10"/><path d="M2.5 10 4.5 4h15l2 6z"/></svg>Pabili po! Order ready</span>
              <span class="ride-chip chip-picked" data-chip="picked"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Picked up from the <span lang="tl">tindahan</span></span>
              <span class="ride-chip chip-done" data-chip="done"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Delivered! Salamat po</span>
            </div>
          </div>
<p class="ride-hint" data-ride-hint><span class="mouse" aria-hidden="true"></span>Scroll to deliver</p>
        </div>
      </div>
      <p class="sr-only">Illustration: a Pabili Po rider on a red motorcycle picks up a paper bag of groceries from a smiling tindera at a sari-sari store. As you scroll, he rides down the street to a customer waiting with her phone in front of her house, and rides back to the store when you scroll up.</p>
    </section>

    <!-- ============ 2. WHAT WE OFFER (pinned 3D product tour) ============ -->
    <section class="offer" id="offer" aria-labelledby="offer-title">
      <div class="container offer-intro">
        <p class="offer-kicker reveal">What we offer</p>
        <h2 id="offer-title" class="offer-title reveal" style="--i:1">Your business. <span>One platform.</span></h2>
        <p class="offer-sub reveal" style="--i:2">Everything you need to bring your business online and serve more customers.</p>
        <p class="offer-copy reveal" style="--i:3">Pabili Po provides businesses with ecommerce and Point-of-Sale (POS) solutions in one platform, making it easier to showcase products, manage sales, and connect with customers.</p>
      </div>

      <div class="tour" data-tour>
        <div class="tour-sticky">
          <div class="container tour-grid">
            <ol class="tour-list" role="list">
              <li class="tour-item is-active" data-tone="blue">
                <h3>
                  <button type="button" class="tour-btn" data-tour-go="0" aria-current="step">
                    <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 10v10h16V10"/><path d="M2.5 10 4.5 4h15l2 6z"/><path d="M2.5 10a2.4 2.4 0 0 0 4.8 0 2.4 2.4 0 0 0 4.7 0 2.4 2.4 0 0 0 4.7 0 2.4 2.4 0 0 0 4.8 0"/><path d="M9.5 20v-5h5v5"/></svg></span>
                    <span class="tour-name">Ecommerce Made Simple</span>
                    <span class="tour-n" aria-hidden="true">01</span>
                  </button>
                </h3>
                <div class="tour-desc"><div>
                  <p>Get your own online storefront where customers can discover and shop for your products.</p>
                </div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
              <li class="tour-item" data-tone="yellow">
                <h3>
                  <button type="button" class="tour-btn" data-tour-go="1">
                    <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="2.5" width="14" height="19" rx="2.5"/><rect x="8" y="5.5" width="8" height="4" rx="1"/><path d="M8.6 13h.01M12 13h.01M15.4 13h.01M8.6 16.5h.01M12 16.5h.01M15.4 16.5h.01"/></svg></span>
                    <span class="tour-name">Point-of-Sale Solutions</span>
                    <span class="tour-n" aria-hidden="true">02</span>
                  </button>
                </h3>
                <div class="tour-desc"><div>
                  <p>Manage your business transactions with tools designed to support your day-to-day operations.</p>
                </div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
              <li class="tour-item" data-tone="green">
                <h3>
                  <button type="button" class="tour-btn" data-tour-go="2">
                    <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12.2V4.5A1.5 1.5 0 0 1 4.5 3h7.7l9 9-9.2 9.2z"/><circle cx="8" cy="8" r="1.6"/></svg></span>
                    <span class="tour-name">Straightforward Pricing</span>
                    <span class="tour-n" aria-hidden="true">03</span>
                  </button>
                </h3>
                <div class="tour-desc"><div>
                  <p>No transaction commissions. Just a straightforward subscription to access the platform and its business solutions.</p>
                </div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
            </ol>

            <div class="tour-stage" data-tour-stage data-state="0" aria-hidden="true">
              <div class="tour-panel"><span class="tour-big" data-tour-big>01</span></div>
              <div class="tour-scene" data-tour-scene>
                <div class="ped"><i class="ped-ring"></i><i class="ped-ring r2"></i></div>

                <!-- 01 · storefront phone -->
                <div class="obj obj-shop" data-obj>
                  <div class="dev t-phone" data-extrude="9,2">
                    <div class="face">
                      <div class="scr">
                        <div class="ps-status"><b>9:41</b><span></span></div>
                        <div class="ps-head">
                          <span class="ps-av"><svg viewBox="0 0 24 24"><path d="M4 10v10h16V10"/><path d="M2.5 10 4.5 4h15l2 6z"/></svg></span>
                          <span><b>Tindahan ni Aling Rosa</b><small><i></i>Open now · 0.4 km</small></span>
                        </div>
                        <div class="ps-search">Search products</div>
                        <div class="ps-cats"><span class="on">All</span><span>Water</span><span>LPG</span><span>Groceries</span></div>
                        <div class="ps-grid">
                          <div class="ps-tile t-blue"><svg viewBox="0 0 40 40"><rect x="15" y="4" width="10" height="5" rx="1.5" fill="#2B44B8"/><path d="M13 12q0-3 3-3h8q3 0 3 3v22q0 2-2 2H15q-2 0-2-2z" fill="#8EC5FF"/><rect x="13" y="18" width="14" height="8" fill="#3F5EE3"/></svg><b>Purified Water</b><span>₱35</span><em>+</em></div>
                          <div class="ps-tile t-red"><svg viewBox="0 0 40 40"><rect x="16" y="3" width="8" height="6" rx="2" fill="#7A8699"/><rect x="10" y="9" width="20" height="27" rx="8" fill="#FF4757"/><rect x="10" y="19" width="20" height="4" fill="#E0283E"/></svg><b>LPG Refill</b><span>₱1,050</span><em>+</em></div>
                          <div class="ps-tile t-yellow"><svg viewBox="0 0 40 40"><path d="M11 8h18l3 27H8z" fill="#F4E3B5"/><path d="M11 8q9 5 18 0" fill="none" stroke="#C9A85A" stroke-width="2"/><rect x="13" y="18" width="14" height="9" rx="2" fill="#FFBA14"/></svg><b>Rice 5kg</b><span>₱275</span><em>+</em></div>
                          <div class="ps-tile t-green"><svg viewBox="0 0 40 40"><rect x="9" y="12" width="22" height="22" rx="4" fill="#2EA83A"/><rect x="13" y="7" width="14" height="6" rx="2" fill="#1E7B2A"/><circle cx="20" cy="23" r="5" fill="#fff" opacity=".85"/></svg><b>Detergent</b><span>₱18</span><em>+</em></div>
                        </div>
                        <div class="ps-cart"><span>View cart · 3 items</span><b>₱328</b></div>
                      </div>
                    </div>
                  </div>
                  <div class="pop" style="--x:-250px;--y:-210px;--z:90px;--d:.05">
                    <div class="pc pc-note"><span class="pc-ic ic-red"><svg viewBox="0 0 24 24"><path d="M6 9a6 6 0 0 1 12 0c0 5 2 6.5 2 6.5H4S6 14 6 9"/><path d="M10 19a2 2 0 0 0 4 0"/></svg></span><span><b>New order #1042</b><small>2 items · for delivery</small></span></div>
                  </div>
                  <div class="pop" style="--x:88px;--y:-70px;--z:130px;--d:.2">
                    <div class="pc pc-prod"><svg viewBox="0 0 40 40"><rect x="16" y="3" width="8" height="6" rx="2" fill="#7A8699"/><rect x="10" y="9" width="20" height="27" rx="8" fill="#FF4757"/><rect x="10" y="19" width="20" height="4" fill="#E0283E"/></svg><span><b>LPG Refill</b><small>Added to cart</small></span><em>+1</em></div>
                  </div>
                  <div class="pop" style="--x:-262px;--y:118px;--z:70px;--d:.35">
                    <div class="pc pc-rate"><b>4.9</b><span class="stars">★★★★★</span><small>from your <i lang="tl">suki</i></small></div>
                  </div>
                </div>

                <!-- 02 · POS tablet + receipt -->
                <div class="obj obj-pos" data-obj>
                  <div class="stand"><i></i></div>
                  <div class="dev tablet" data-extrude="9,2">
                    <div class="face">
                      <div class="scr">
                        <div class="pos-l">
                          <div class="pos-top"><b>New sale</b><span>Counter 1</span></div>
                          <div class="pos-row"><span class="dot d-blue"></span>Water <i>×2</i><b>₱70</b></div>
                          <div class="pos-row"><span class="dot d-yellow"></span>Rice 5kg <i>×1</i><b>₱275</b></div>
                          <div class="pos-row"><span class="dot d-green"></span>Detergent <i>×3</i><b>₱54</b></div>
                          <div class="pos-row"><span class="dot d-red"></span>Pandesal <i>×10</i><b>₱50</b></div>
                          <div class="pos-sum"><span>Total</span><b>₱449.00</b></div>
                        </div>
                        <div class="pos-r">
                          <div class="pos-keys"><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span><span>.</span><span>0</span><span>⌫</span></div>
                          <div class="pos-pay">Charge ₱449</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="pop" style="--x:150px;--y:-10px;--z:120px;--d:.15">
                    <div class="receipt">
                      <b>PABILI PO</b><small>Official receipt</small>
                      <p><span>Water ×2</span><span>70.00</span></p>
                      <p><span>Rice 5kg</span><span>275.00</span></p>
                      <p><span>Detergent ×3</span><span>54.00</span></p>
                      <p><span>Pandesal ×10</span><span>50.00</span></p>
                      <p class="tot"><span>TOTAL</span><span>₱449.00</span></p>
                      <small class="ty">Salamat po!</small>
                    </div>
                  </div>
                  <div class="pop" style="--x:-275px;--y:-262px;--z:80px;--d:.3">
                    <div class="pc pc-note"><span class="pc-ic ic-green"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span><span><b>Payment received</b><small>Paid via QR · ₱449</small></span></div>
                  </div>
                  <div class="pop" style="--x:-282px;--y:70px;--z:120px;--d:.42">
                    <div class="pc pc-chart"><small>Today's sales</small><b>₱8,420</b><span class="t-bars"><i style="--h:.35"></i><i style="--h:.55"></i><i style="--h:.45"></i><i style="--h:.7"></i><i style="--h:.6"></i><i style="--h:.9"></i><i style="--h:1"></i></span></div>
                  </div>
                </div>

                <!-- 03 · pricing plan -->
                <div class="obj obj-price" data-obj>
                  <div class="dev plan" data-extrude="7,2">
                    <div class="face">
                      <div class="pl-top"><span class="pl-tag"><svg viewBox="0 0 24 24"><path d="M3 12.2V4.5A1.5 1.5 0 0 1 4.5 3h7.7l9 9-9.2 9.2z"/><circle cx="8" cy="8" r="1.6"/></svg>One simple plan</span></div>
                      <div class="pl-big"><b>0%</b><span>commission<br />on every sale</span></div>
                      <ul class="pl-list">
                        <li>Online storefront</li>
                        <li>POS &amp; inventory</li>
                        <li>Order management</li>
                        <li>Customer connection</li>
                      </ul>
                      <div class="pl-cta">Straightforward subscription</div>
                    </div>
                  </div>
                  <div class="pop" style="--x:150px;--y:-10px;--z:120px;--d:.12">
                    <div class="coins"><span class="coin c3" data-extrude="6,2"><b>₱</b></span><span class="coin c2" data-extrude="6,2"><b>₱</b></span><span class="coin c1" data-extrude="6,2"><b>₱</b></span></div>
                  </div>
                  <div class="pop" style="--x:-262px;--y:-170px;--z:90px;--d:.28">
                    <div class="pc pc-strike"><span class="pc-ic ic-red"><svg viewBox="0 0 24 24"><path d="M19 5 5 19"/><circle cx="7" cy="7" r="2.2"/><circle cx="17" cy="17" r="2.2"/></svg></span><span><b><s>Transaction fees</s></b><small>None. Zero. Wala.</small></span></div>
                  </div>
                  <div class="pop" style="--x:-250px;--y:110px;--z:70px;--d:.42">
                    <div class="pc pc-note"><span class="pc-ic ic-green"><svg viewBox="0 0 24 24"><path d="M12 3v18"/><path d="M17 7.5c0-1.9-2.2-3-5-3s-5 1.1-5 3 2.2 2.8 5 3.4 5 1.6 5 3.6-2.2 3-5 3-5-1.1-5-3"/></svg></span><span><b>Your sales stay yours</b><small>No cut taken from your <i lang="tl">kita</i></small></span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <p class="tour-hint" data-tour-hint aria-hidden="true"><span></span>Keep scrolling</p>
        </div>
      </div>
    </section>

    <!-- ============ 3. HOW IT WORKS (pinned scroll) ============ -->
    <section class="how" id="how" aria-labelledby="how-title">
      <div class="how-track" data-how>
        <div class="how-sticky">
          <div class="how-intro">
            <p class="eyebrow">Madali lang!</p>
            <h2 id="how-title">How buying local is now easy</h2>
            <p class="how-sub">Four simple steps from your <em lang="tl">suki</em> store to your doorstep.</p>
            <ol class="steps" role="list">
              <li class="step is-active" style="--fill:0">
                <button type="button" class="step-btn" data-step-go="0" aria-current="step">
                  <span class="step-ring"><span class="step-num">1</span></span>
                  <span class="step-text"><span class="step-title">Connect</span><span class="step-desc">Reach your favourite neighbourhood store by call, SMS, or social media, whichever is easiest for you.</span></span>
                </button>
              </li>
              <li class="step" style="--fill:0">
                <button type="button" class="step-btn" data-step-go="1">
                  <span class="step-ring"><span class="step-num">2</span></span>
                  <span class="step-text"><span class="step-title">Pay Online</span><span class="step-desc">Pay securely with an e-wallet or online banking, or choose cash on delivery.</span></span>
                </button>
              </li>
              <li class="step" style="--fill:0">
                <button type="button" class="step-btn" data-step-go="2">
                  <span class="step-ring"><span class="step-num">3</span></span>
                  <span class="step-text"><span class="step-title">Process</span><span class="step-desc">The merchant confirms your order and prepares it, tracked in their Pabili Po POS.</span></span>
                </button>
              </li>
              <li class="step" style="--fill:0">
                <button type="button" class="step-btn" data-step-go="3">
                  <span class="step-ring"><span class="step-num">4</span></span>
                  <span class="step-text"><span class="step-title">Deliver</span><span class="step-desc">A local rider brings it to your door. Track them live and confirm when it arrives.</span></span>
                </button>
              </li>
            </ol>
          </div>

          <div class="phone-stage" aria-hidden="true">
            <div class="phone-glow"></div>
            <div class="phone">
              <div class="phone-island"></div>
              <div class="screen-wrap">
                <!-- Screen 1: Connect -->
                <div class="screen is-active" data-screen="0">
                  <div class="statusbar"><span>9:41</span><span class="sb-icons"><i></i><i></i><i></i></span></div>
                  <div class="app-bar"><span class="ab-back">‹</span><span>Store</span><span class="ab-dot">♡</span></div>
                  <div class="screen-view">
                    <div class="screen-body">
                      <div class="store-cover"><span class="store-avatar">AN</span></div>
                      <div class="store-meta">
                        <strong>Aling Nena's Sari-Sari</strong>
                        <span>Brgy. San Roque · 350 m away</span>
                        <div class="chips"><span class="chip chip-green">Open now</span><span class="chip">★ 4.9</span><span class="chip">15–25 min</span></div>
                      </div>
                      <p class="ui-label">Popular items</p>
                      <ul class="products">
                        <li><i style="--c:#FDE68A">E</i><span><b>Itlog</b><small>1 tray · 30 pcs</small></span><em>₱240</em></li>
                        <li><i style="--c:#E7F5F2">B</i><span><b>Bigas</b><small>Dinorado · 5 kg</small></span><em>₱280</em></li>
                        <li><i style="--c:#FFE4D6">P</i><span><b>Pandesal</b><small>10 pcs · fresh</small></span><em>₱50</em></li>
                        <li><i style="--c:#E0E7FF">S</i><span><b>Softdrinks</b><small>1.5 L</small></span><em>₱85</em></li>
                        <li><i style="--c:#FCE7F3">C</i><span><b>Coffee 3-in-1</b><small>10 sachets</small></span><em>₱95</em></li>
                        <li><i style="--c:#DCFCE7">G</i><span><b>Gulay pack</b><small>Pinakbet mix</small></span><em>₱120</em></li>
                        <li><i style="--c:#FEF3C7">D</i><span><b>Dish soap</b><small>250 ml</small></span><em>₱38</em></li>
                      </ul>
                    </div>
                    <div class="chat-pop">
                      <div class="bubble bubble-out">Pabili po! 1 tray itlog at 5 kg bigas. Salamat!</div>
                      <div class="bubble bubble-in">Sige po! Sending your order link…</div>
                    </div>
                    <div class="dock">
                      <p class="ui-label">Order your way</p>
                      <div class="contact-row">
                        <span class="contact"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>Call</span>
                        <span class="contact"><svg viewBox="0 0 24 24"><path d="M4 5h16v11H8l-4 4z"/></svg>SMS</span>
                        <span class="contact contact-main tap-btn" data-tap><svg viewBox="0 0 24 24"><path d="M12 3C7 3 3 6.6 3 11c0 2.4 1.2 4.6 3.2 6L6 21l4-2c.6.1 1.3.2 2 .2 5 0 9-3.6 9-8.1S17 3 12 3z"/><path d="m8 12 3-3 2 2 3-3"/></svg>Chat</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Screen 2: Pay -->
                <div class="screen" data-screen="1">
                  <div class="statusbar"><span>9:42</span><span class="sb-icons"><i></i><i></i><i></i></span></div>
                  <div class="app-bar"><span class="ab-back">‹</span><span>Checkout</span><span class="ab-dot">⋯</span></div>
                  <div class="screen-view">
                    <div class="screen-body">
                      <div class="card">
                        <p class="card-title">Aling Nena's Sari-Sari</p>
                        <div class="line"><span>1 × Itlog (tray)</span><span>₱240</span></div>
                        <div class="line"><span>1 × Bigas 5 kg</span><span>₱280</span></div>
                        <div class="line muted"><span>Delivery fee</span><span>₱40</span></div>
                        <div class="line total"><span>Total</span><span>₱560</span></div>
                      </div>
                      <p class="ui-label">Deliver to</p>
                      <div class="card addr"><b>Home</b><small>Blk 4 Lot 12, Brgy. San Roque</small></div>
                      <p class="ui-label">Payment method</p>
                      <ul class="pay-list">
                        <li class="is-selected"><i style="--c:#1D4ED8">G</i>E-wallet<span class="radio"></span></li>
                        <li><i style="--c:#059669">M</i>Mobile wallet<span class="radio"></span></li>
                        <li><i style="--c:#7C3AED">B</i>Online banking<span class="radio"></span></li>
                        <li><i style="--c:#B45309">₱</i>Cash on delivery<span class="radio"></span></li>
                      </ul>
                    </div>
                    <div class="dock">
                      <span class="big-btn tap-btn" data-tap>Pay ₱560</span>
                    </div>
                    <div class="done-sheet">
                      <span class="done-check"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                      <b>Payment received</b>
                      <small>Ref. PP-1042 · ₱560.00</small>
                      <span class="done-tl">Salamat po!</span>
                    </div>
                  </div>
                </div>

                <!-- Screen 3: Process (merchant) -->
                <div class="screen screen-merchant" data-screen="2">
                  <div class="statusbar"><span>9:43</span><span class="sb-icons"><i></i><i></i><i></i></span></div>
                  <div class="app-bar"><span>Merchant Hub</span><span class="chip chip-green">Store open</span></div>
                  <div class="screen-view">
                    <div class="screen-body">
                      <div class="card order-card">
                        <div class="order-head"><b>New order #PP-1042</b><span class="chip chip-orange">Paid</span></div>
                        <small>Ria M. · 350 m · Paid by e-wallet</small>
                        <div class="line"><span>Itlog (tray)</span><span>×1</span></div>
                        <div class="line"><span>Bigas 5 kg</span><span>×1</span></div>
                      </div>
                      <ol class="timeline">
                        <li class="tl-done"><span></span>Order received <small>9:41</small></li>
                        <li class="tl-done"><span></span>Payment confirmed <small>9:42</small></li>
                        <li class="tl-prep"><span></span>Preparing items<div class="prep-bar"><i></i></div></li>
                        <li class="tl-ready"><span></span>Ready for rider</li>
                      </ol>
                      <div class="card pos-card">
                        <small>POS · Today</small>
                        <div class="pos-row"><b>₱8,420</b><span>23 orders</span></div>
                        <div class="bars"><i style="--h:.35"></i><i style="--h:.55"></i><i style="--h:.4"></i><i style="--h:.7"></i><i style="--h:.6"></i><i style="--h:.85"></i><i style="--h:.5"></i></div>
                      </div>
                    </div>
                    <div class="toast">Rider assigned · Kuya Jun, 3 min away</div>
                    <div class="dock">
                      <span class="big-btn big-btn-teal tap-btn" data-tap>Mark as ready</span>
                    </div>
                  </div>
                </div>

                <!-- Screen 4: Deliver -->
                <div class="screen" data-screen="3">
                  <div class="statusbar"><span>9:51</span><span class="sb-icons"><i></i><i></i><i></i></span></div>
                  <div class="app-bar"><span class="ab-back">‹</span><span>Track order</span><span class="eta-chip" data-eta>6 min</span></div>
                  <div class="screen-view">
                    <div class="screen-body">
                      <svg class="map" viewBox="0 0 300 250">
                        <rect width="300" height="250" fill="#EEF0E6"/>
                        <g fill="#E1E6D6"><rect x="10" y="10" width="70" height="60" rx="6"/><rect x="100" y="10" width="90" height="60" rx="6"/><rect x="210" y="10" width="80" height="30" rx="6"/><rect x="10" y="95" width="70" height="70" rx="6"/><rect x="100" y="95" width="90" height="70" rx="6"/><rect x="210" y="70" width="80" height="95" rx="6"/><rect x="100" y="190" width="90" height="50" rx="6"/><rect x="210" y="190" width="80" height="50" rx="6"/></g>
                        <rect x="150" y="105" width="30" height="50" rx="4" fill="#CFE3C9"/>
                        <g stroke="#fff" stroke-width="12" fill="none"><path d="M0 82 H300 M0 178 H300 M90 0 V250 M200 0 V250"/></g>
                        <path id="route" d="M45 205 L45 178 L90 178 L90 82 L200 82 L200 55 L245 55" fill="none" stroke="#C2410C" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="2 9"/>
                        <g transform="translate(45 205)"><circle r="11" fill="#0F766E"/><path d="M-5 -2 h10 v6 h-10z M-6 -2 l2 -4 h8 l2 4" fill="#fff"/></g>
                        <g transform="translate(245 55)"><circle r="11" fill="#C2410C"/><path d="M-5 5 v-6 l5 -4 5 4 v6z" fill="#fff"/></g>
                        <g data-rider><circle r="13" fill="#fff" stroke="#C2410C" stroke-width="3"/><circle r="6" fill="#C2410C"/></g>
                      </svg>
                      <div class="rider-sheet">
                        <div class="rider-row">
                          <span class="rider-avatar">KJ</span>
                          <span><b>Kuya Jun</b><small>Motorcycle · NBC 1234</small></span>
                          <span class="rider-call"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span>
                        </div>
                        <div class="deliver-bar"><i></i></div>
                        <div class="deliver-legs"><span>Picked up</span><span>On the way</span><span>At your gate</span></div>
                      </div>
                      <p class="ui-label">Your order</p>
                      <div class="card">
                        <div class="line"><span>Itlog (tray), Bigas 5 kg</span><span>2 items</span></div>
                        <div class="line total"><span>Paid by e-wallet</span><span>₱560</span></div>
                      </div>
                    </div>
                    <div class="dock">
                      <span class="big-btn tap-btn" data-tap>Order received</span>
                    </div>
                    <div class="done-sheet">
                      <span class="done-check"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                      <b>Delivered!</b>
                      <small>Rate Kuya Jun ★★★★★</small>
                      <span class="done-tl">Salamat sa pagsuporta sa lokal!</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Illustrated hand (swap for a photographic PNG/WebP cut-out if desired; keep fingertip at 35.5% / 3.3%) -->
            <div class="hand" data-hand>
              <svg viewBox="0 0 220 360">
                <defs>
                  <linearGradient id="skin" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0" stop-color="#C98B5A"/><stop offset=".5" stop-color="#B9794A"/><stop offset="1" stop-color="#A2663A"/>
                  </linearGradient>
                </defs>
                <rect x="38" y="292" width="156" height="90" rx="20" fill="#3F5EE3"/>
                <rect x="34" y="282" width="164" height="26" rx="12" fill="#2B44B8"/>
                <path d="M52 172 C50 150 60 140 74 140 L150 150 C176 155 186 176 183 206 L176 262 C172 286 150 300 120 300 L82 300 C60 300 48 282 48 260 Z" fill="url(#skin)"/>
                <rect x="98" y="126" width="36" height="56" rx="18" fill="#B9794A"/>
                <rect x="130" y="134" width="33" height="52" rx="16.5" fill="#AD6E40"/>
                <rect x="157" y="147" width="29" height="46" rx="14.5" fill="#A2663A"/>
                <path d="M104 160 c8 4 18 4 26 0 M136 166 c7 4 16 4 22 0 M162 176 c6 3 13 3 18 0" stroke="#8E5630" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".55"/>
                <path d="M58 182 L60 40 C60 22 70 12 79 12 C89 12 98 22 98 40 L99 172 Z" fill="url(#skin)"/>
                <path d="M68 28 C68 19 90 19 90 28 L89 44 C82 47 76 47 69 44 Z" fill="#E2B08A" opacity=".85"/>
                <path d="M66 96 c8 3 18 3 26 0 M65 132 c9 3 19 3 28 0" stroke="#8E5630" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".5"/>
                <path d="M58 246 C66 214 92 198 120 194 C136 192 146 204 138 216 C130 226 112 230 96 240 C86 246 78 256 70 262 Z" fill="#A86B3E"/>
                <path d="M82 250 C92 236 108 228 124 222" stroke="#C98B5A" stroke-width="3" fill="none" stroke-linecap="round" opacity=".6"/>
              </svg>
            </div>
            <span class="touch" data-touch></span>
          </div>

          <div class="how-caption">
            <div class="cap is-active"><span class="cap-num">01</span><p class="cap-tl" lang="tl">Tawag, text, o chat.</p><p class="cap-en">No new habits needed. Message your <em lang="tl">suki</em> store the way you already do.</p></div>
            <div class="cap"><span class="cap-num">02</span><p class="cap-tl" lang="tl">Bayad na, walang hassle.</p><p class="cap-en">Pay in a few taps and get an instant receipt, no exact change needed.</p></div>
            <div class="cap"><span class="cap-num">03</span><p class="cap-tl" lang="tl">Inihahanda na po!</p><p class="cap-en">Merchants see every order in one queue, so nothing gets missed during the rush.</p></div>
            <div class="cap"><span class="cap-num">04</span><p class="cap-tl" lang="tl">Nandito na si Kuya Rider!</p><p class="cap-en">Live tracking from the store to your gate, with confirmation on delivery.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 3b. FOR LOCAL BUSINESSES (the problem → the fix) ============ -->
    <section class="biz" id="for-businesses" aria-labelledby="biz-title">
      <div class="container">
        <div class="biz-head">
          <div class="reveal">
            <p class="biz-kicker">For local businesses</p>
            <h2 id="biz-title">Local shops are already selling. <span>Their tools haven't caught up.</span></h2>
          </div>
          <p class="biz-lead reveal" style="--i:1">Orders arrive from every direction, and every peso is tracked by hand. For most neighborhood stores, running the business means juggling all of this, every single day:</p>
        </div>

        <div class="biz-board" data-biz>
          <div class="biz-switch" aria-hidden="true">
            <span class="sw-a">Today</span><span class="sw-b">With Pabili Po</span><i></i>
          </div>

          <ul class="juggle" role="list">
            <li class="jc" style="--r:-5deg;--tx:-10px;--ty:14px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-msg"><svg viewBox="0 0 24 24"><path d="M12 3C7 3 3 6.6 3 11.1c0 2.5 1.3 4.7 3.3 6.2V21l3.1-1.7c.8.2 1.7.3 2.6.3 5 0 9-3.6 9-8.1S17 3 12 3Z"/><path d="m7.5 13 3-3 2.5 2 3.5-3"/></svg></span>
                  <h3>Messenger</h3>
                  <p>Orders buried between chats, stickers and “hm po?”</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>One order queue</h3>
                  <p>Chats, calls and app orders land in one list.</p>
                </div>
              </div>
            </li>
            <li class="jc" style="--r:4deg;--tx:6px;--ty:-8px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-call"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span>
                  <h3>Phone calls</h3>
                  <p>Orders taken from memory in the middle of the rush.</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>Nothing gets missed</h3>
                  <p>Every order is written down for you, item by item.</p>
                </div>
              </div>
            </li>
            <li class="jc" style="--r:-3deg;--tx:12px;--ty:18px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-note"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3v18M12 8h4M12 12h4"/></svg></span>
                  <h3>Notebook</h3>
                  <p>Sales, stock and <i lang="tl">utang</i> written by hand.</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>Records that keep themselves</h3>
                  <p>Your POS logs every sale and updates stock as you sell.</p>
                </div>
              </div>
            </li>
            <li class="jc" style="--r:5deg;--tx:-14px;--ty:-6px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-cash"><svg viewBox="0 0 24 24"><rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/></svg></span>
                  <h3>Cash</h3>
                  <p>End-of-day <i lang="tl">kita</i> is counted by hand, and still a guess.</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>Know your <i lang="tl">kita</i></h3>
                  <p>See today's sales at a glance, in-store and online.</p>
                </div>
              </div>
            </li>
            <li class="jc" style="--r:-4deg;--tx:8px;--ty:10px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-shot"><svg viewBox="0 0 24 24"><path d="M4 8h3l1.5-2.5h7L17 8h3v11H4z"/><circle cx="12" cy="13" r="3.2"/></svg></span>
                  <h3>GCash screenshots</h3>
                  <p>Proof of payment lost somewhere in the gallery.</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>Payments on record</h3>
                  <p>Online payments are recorded with each order.</p>
                </div>
              </div>
            </li>
            <li class="jc" style="--r:3deg;--tx:-6px;--ty:-14px">
              <div class="jc-in">
                <div class="jc-face jc-front">
                  <span class="jc-ic ic-box"><svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg></span>
                  <h3>Manual delivery tracking</h3>
                  <p>“<span lang="tl">Nasaan na po?</span>” messages, all day long.</p>
                </div>
                <div class="jc-face jc-back">
                  <span class="jc-ok"><svg viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></svg></span>
                  <h3><span class="sr-only">With Pabili Po: </span>Live delivery updates</h3>
                  <p>Customers follow their order from your store to their gate.</p>
                </div>
              </div>
            </li>
          </ul>
        </div>

        <div class="biz-close">
          <p class="biz-note reveal">The shops are nearby. The products are on the shelf. It's the buying and selling that still feels complicated.</p>
          <div class="biz-punch reveal" style="--i:1">
            <p>They don't need to become a big ecommerce company. <em>They just need the right tools.</em></p>
            <a class="btn-card btn-card-yellow" href="#business">
              <small>I own a business</small>
              <span>Put My Business Online <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 3c. WHY WE BUILT PABILI PO (the connector) ============ -->
    <section class="why" id="why" aria-labelledby="why-title">
      <canvas class="why-fx" data-particles aria-hidden="true"></canvas>
      <div class="container">
        <div class="why-head">
          <p class="why-kicker reveal">That's why we built Pabili Po.</p>
          <h2 id="why-title" class="reveal" style="--i:1">Your all-in-one business solution, <span>now online.</span></h2>
          <p class="why-lead reveal" style="--i:2">Pabili Po connects customers with the local businesses around them, and gives those businesses the tools to sell, manage and grow online.</p>
        </div>

        <div class="hub reveal" style="--i:1">
          <article class="hub-side hub-cust">
            <div class="hub-avatars" aria-hidden="true">
              <span style="--c:#FFBA14">A</span><span style="--c:#FF4757">J</span><span style="--c:#2EA83A">M</span><span style="--c:#1A85FF">R</span><span class="more">+</span>
            </div>
            <h3>Customers</h3>
            <ul role="list">
              <li>Find trusted stores nearby</li>
              <li>Order by app, chat, call or SMS</li>
              <li>Pay online and track delivery</li>
            </ul>
          </article>

          <div class="wire wire-in" aria-hidden="true"><i class="w-line"></i><b class="pkt p1">Order</b><b class="pkt p2"></b><b class="pkt back p3"></b></div>

          <div class="hub-core">
            <div class="core-ring" aria-hidden="true"></div>
            <div class="core-ring r2" aria-hidden="true"></div>
            <div class="core-orbit" aria-hidden="true">
              <span class="orb o1"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.5 1.2h8.4a1.5 1.5 0 0 0 1.4-1.1L20 8H6.2"/><circle cx="9.5" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/></svg></span>
              <span class="orb o2"><b>₱</b></span>
              <span class="orb o3"><svg viewBox="0 0 24 24"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h3l3-6h4l2 6M12 11l-2-4H7M15 7h3"/></svg></span>
            </div>
            <div class="core-disc">
              <img src="/assets/logo.webp" alt="Pabili Po" width="1750" height="690" loading="lazy" decoding="async" />
              <span>connects</span>
            </div>
          </div>

          <div class="wire wire-out" aria-hidden="true"><i class="w-line"></i><b class="pkt p1"></b><b class="pkt p2">Order</b><b class="pkt back p3"></b></div>

          <article class="hub-side hub-biz">
            <div class="hub-shops" aria-hidden="true">
              <span title="Sari-sari"><svg viewBox="0 0 24 24"><path d="M4 10v10h16V10"/><path d="M2.5 10 4.5 4h15l2 6z"/></svg></span>
              <span><svg viewBox="0 0 24 24"><path d="M4 11h16a8 8 0 0 1-16 0zM8 7c0-1.5 1-1.5 1-3M12 7c0-1.5 1-1.5 1-3M16 7c0-1.5 1-1.5 1-3"/></svg></span>
              <span><svg viewBox="0 0 24 24"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11"/></svg></span>
              <span><svg viewBox="0 0 24 24"><rect x="7" y="7" width="10" height="14" rx="4"/><path d="M10 3h4v4h-4z"/></svg></span>
              <span><svg viewBox="0 0 24 24"><path d="M8 3 4 6l2 4 2-1v12h8V9l2 1 2-4-4-3c-.5 1.5-2 2.5-4 2.5S8.5 4.5 8 3"/></svg></span>
            </div>
            <h3>Local businesses</h3>
            <ul role="list">
              <li>Your own online storefront</li>
              <li>POS, orders and payments in one place</li>
              <li>Closer to every <i lang="tl">suki</i></li>
            </ul>
          </article>
        </div>

      </div>
    </section>

    <!-- ============ 3d. HOW PABILI PO WORKS (3D tiles) ============ -->
    <section class="works" id="works" aria-labelledby="works-title">
      <div class="container">
        <div class="works-head">
          <p class="works-kicker reveal">How Pabili Po works</p>
          <h2 id="works-title" class="reveal" style="--i:1">Everything local, <span>in one place.</span></h2>
          <p class="works-lead reveal" style="--i:2">From finding a store to getting your order at the gate, all in one app.</p>
        </div>

        <ol class="wk-grid" role="list">
          <li class="wk" data-wk style="--tone:#3F5EE3;--tone-2:#6C86F5;--edge:#2B44B8;--bg:#EEF2FF">
            <div class="wk-3d" aria-hidden="true"><div class="tok" data-extrude="8,2.2"><span class="tok-face"><svg viewBox="0 0 24 24"><path d="M6 8h12l-1 12H7z"/><path d="M9 8a3 3 0 0 1 6 0"/></svg></span></div><i class="wk-sh"></i></div>
            <span class="wk-n" aria-hidden="true">01</span>
            <h3>Discover</h3>
            <p>Find businesses and products near you.</p>
          </li>
          <li class="wk" data-wk style="--tone:#FFBA14;--tone-2:#FFD25C;--edge:#C98A00;--bg:#FFF7DD">
            <div class="wk-3d" aria-hidden="true"><div class="tok" data-extrude="8,2.2"><span class="tok-face"><svg viewBox="0 0 24 24"><rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/></svg></span></div><i class="wk-sh"></i></div>
            <span class="wk-n" aria-hidden="true">02</span>
            <h3>Order</h3>
            <p>Browse products and place your order online.</p>
          </li>
          <li class="wk" data-wk style="--tone:#FF4757;--tone-2:#FF7A86;--edge:#C21F33;--bg:#FFF0EC">
            <div class="wk-3d" aria-hidden="true"><div class="tok" data-extrude="8,2.2"><span class="tok-face"><svg viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10h18M7 15h4"/></svg></span></div><i class="wk-sh"></i></div>
            <span class="wk-n" aria-hidden="true">03</span>
            <h3>Pay</h3>
            <p>Pay with GCash or QR, or any other payment method the store accepts.</p>
          </li>
          <li class="wk" data-wk style="--tone:#2EA83A;--tone-2:#5FCB69;--edge:#1E7B2A;--bg:#E8F8EA">
            <div class="wk-3d" aria-hidden="true"><div class="tok" data-extrude="8,2.2"><span class="tok-face"><svg viewBox="0 0 24 24"><path d="M2.5 6h11v9h-11z"/><path d="M13.5 9h4l3 3v3h-7"/><circle cx="6.5" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg></span></div><i class="wk-sh"></i></div>
            <span class="wk-n" aria-hidden="true">04</span>
            <h3>Deliver</h3>
            <p>Get it delivered to your door, or pick it up yourself.</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- ============ 3e. FOR MERCHANTS (banner expands into the laptop scene) ============ -->
    <section class="merch" id="merchants" aria-labelledby="merch-title">
      <div class="mc-track" data-merch>
        <div class="mc-sticky">
          <div class="mc-card">
            <div class="mc-banner" aria-hidden="true">
              <span class="mc-b-ic"><svg viewBox="0 0 24 24"><path d="m3 17 6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg></span>
              <span class="mc-b-txt"><small>For merchants</small><b>Sell &amp; Manage</b><span>Online storefront, POS tools, and customer and sales management.</span></span>
              <span class="mc-b-cue">Scroll to see merchant tools <i></i></span>
            </div>

            <div class="mc-main">
              <div class="mc-copy">
                <p class="mc-kicker">Your all-in-one business solution</p>
                <h2 id="merch-title">Your business deserves more than a <span>Facebook page.</span></h2>
                <p class="mc-lead">Pabili Po gives you the tools to build your digital presence, accept orders, manage your business and reach more customers.</p>
                <ul class="mc-tiles" role="list">
                  <li class="mt is-on" data-tone="blue"><b>Sell</b><span>Online store · Product catalog · Orders</span></li>
                  <li class="mt" data-tone="red"><b>Manage</b><span>POS · Sales · Customers · Reports</span></li>
                  <li class="mt" data-tone="green"><b>Get paid</b><span>GCash · QR payments · Cash / COD</span></li>
                  <li class="mt" data-tone="yellow"><b>Grow</b><span>Promotions · Customer retention · Digital marketing</span></li>
                </ul>
                <a class="btn-card btn-card-yellow mc-cta" href="#business">
                  <small>For business owners</small>
                  <span>Put Your Business Online <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
              </div>

              <div class="mc-stage" data-mc-stage aria-hidden="true">
                <div class="mc-scene" data-mc-scene>
                  <div class="lap" data-lap>
                    <div class="lap-base" data-extrude="7,2">
                      <div class="lap-deck"><i class="keys"></i><i class="pad"></i></div>
                    </div>
                    <div class="lap-lid" data-lid data-extrude="5,1.6">
                      <div class="lap-screen">
                        <div class="db" data-focus="0">
                          <aside class="db-side">
                            <b><img src="/assets/logo.webp" alt="" width="1750" height="690" loading="lazy" /></b>
                            <span class="on">Dashboard</span><span>Orders</span><span>Products</span><span>Customers</span><span>Payments</span><span>Reports</span>
                          </aside>
                          <div class="db-main">
                            <div class="db-top"><b>Magandang araw, Aling Rosa!</b><small>Here's your store today</small></div>
                            <div class="db-stats db-p" data-p="1">
                              <span><small>Total sales</small><b data-count="12450" data-pre="₱">₱12,450</b><em>+8%</em></span>
                              <span><small>Orders</small><b data-count="245">245</b><em>+12%</em></span>
                              <span><small>Customers</small><b data-count="118">118</b><em>+15%</em></span>
                              <span><small>Avg. order</small><b data-count="420" data-pre="₱">₱420</b><em>+3%</em></span>
                            </div>
                            <div class="db-row">
                              <div class="db-orders db-p" data-p="0">
                                <h4>Live orders</h4>
                                <p><i style="--c:#FFE08A">JD</i>Juan D.<em class="s-pend">Pending</em><b>₱520</b></p>
                                <p><i style="--c:#FFC9CF">AS</i>Ana S.<em class="s-proc">Processing</em><b>₱340</b></p>
                                <p><i style="--c:#C9D6FF">MR</i>Mark R.<em class="s-done">Delivered</em><b>₱780</b></p>
                                <p><i style="--c:#C8F0CD">RP</i>Rosa P.<em class="s-conf">Confirmed</em><b>₱650</b></p>
                              </div>
                              <div class="db-col">
                                <div class="db-pay db-p" data-p="2">
                                  <h4>Payments today</h4>
                                  <p><span class="pm pm-g">GCash</span><span class="pm pm-q">QR</span><span class="pm pm-c">Cash / COD</span></p>
                                </div>
                                <div class="db-chart db-p" data-p="3">
                                  <h4>Sales overview</h4>
                                  <div class="db-bars"><i style="--h:.35"></i><i style="--h:.5"></i><i style="--h:.42"></i><i style="--h:.66"></i><i style="--h:.8"></i><i style="--h:1"></i></div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <i class="lap-shadow"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 3f. THE ALL-IN-ONE BUSINESS PLATFORM ============ -->
    <section class="plat" id="platform" aria-labelledby="plat-title">
      <div class="container">
        <div class="plat-head">
          <p class="plat-kicker reveal">The all-in-one business platform</p>
          <h2 id="plat-title" class="reveal" style="--i:1">More than just selling online.</h2>
          <p class="plat-lead reveal" style="--i:2">Pabili Po brings together ecommerce, POS, payment options, and courier and delivery services, so you can manage sales and reach customers from one platform.</p>
        </div>

        <p class="eq" aria-label="Ecommerce plus POS plus payments plus delivery equals Pabili Po">
          <span class="eq-p reveal" style="--i:0">Ecommerce</span><i class="reveal" style="--i:1">+</i>
          <span class="eq-p reveal" style="--i:2">POS</span><i class="reveal" style="--i:3">+</i>
          <span class="eq-p reveal" style="--i:4">Payments</span><i class="reveal" style="--i:5">+</i>
          <span class="eq-p reveal" style="--i:6">Delivery</span><i class="reveal" style="--i:7">=</i>
          <span class="eq-logo reveal" style="--i:8"><img src="/assets/logo.webp" alt="" width="1750" height="690" loading="lazy" /></span>
        </p>

        <div class="bento">
          <article class="bn bn-sell reveal">
            <div class="bn-txt">
              <span class="bn-ic"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.5 1.2h8.4a1.5 1.5 0 0 0 1.4-1.1L20 8H6.2"/><circle cx="9.5" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/></svg></span>
              <h3>Sell online.</h3>
              <p>Showcase your products through your own online storefront.</p>
            </div>
            <div class="bn-vis vis-shop" aria-hidden="true">
              <span style="--c:#EAF2FF"><i style="--k:#3F5EE3"></i><b>Water</b><em>₱35</em></span>
              <span style="--c:#FFF5D6"><i style="--k:#FFBA14"></i><b>Rice 5kg</b><em>₱275</em></span>
              <span style="--c:#FFECEE"><i style="--k:#FF4757"></i><b>LPG</b><em>₱1,050</em></span>
            </div>
          </article>

          <article class="bn bn-manage reveal" style="--i:1">
            <div class="bn-txt">
              <span class="bn-ic"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></span>
              <h3>Manage transactions.</h3>
              <p>Use POS tools to support your daily business operations.</p>
            </div>
            <div class="bn-vis vis-pos" aria-hidden="true">
              <p><span>Sale #1042</span><b>₱449</b></p>
              <p><span>Sale #1043</span><b>₱128</b></p>
              <p class="hot"><span>Sale #1044</span><b>₱86</b></p>
            </div>
          </article>

          <article class="bn bn-pay reveal">
            <div class="bn-txt">
              <h3>Payment options</h3>
              <p>Let customers pay the way they already do.</p>
            </div>
            <ul class="partners" role="list">
              <li class="pt pt-gcash">GCash</li>
              <li class="pt pt-maya">Maya</li>
              <li class="pt pt-more">Other supported gateways</li>
            </ul>
          </article>

          <article class="bn bn-ship reveal" style="--i:1">
            <div class="bn-txt">
              <h3>Courier &amp; delivery services</h3>
              <p>Get orders to your customers through supported courier and delivery partners.</p>
            </div>
            <ul class="partners" role="list">
              <li class="pt pt-jt">J&amp;T Express</li>
              <li class="pt pt-lala">Lalamove</li>
              <li class="pt pt-more">Other supported services</li>
            </ul>
            <div class="vis-route" aria-hidden="true"><i class="rt-line"></i><i class="rt-a"></i><i class="rt-bike"></i><i class="rt-b"></i></div>
          </article>
        </div>
      </div>
    </section>

    <!-- ============ 3g. FOR SHOPPERS (3D essentials carousel) ============ -->
    <section class="shop" id="shoppers" aria-labelledby="shop-title">
      <div class="container shop-grid">
        <div class="shop-copy">
          <p class="shop-kicker reveal">For shoppers</p>
          <h2 id="shop-title" class="reveal" style="--i:1">What you need is <span>closer than you think.</span></h2>
          <p class="shop-lead reveal" style="--i:2">From everyday essentials to the services you use every week, discover what's available from businesses right around your community.</p>
          <ul class="shop-perks reveal" style="--i:3" role="list">
            <li><span class="sp-ic"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>Stores in your own barangay</li>
            <li><span class="sp-ic"><svg viewBox="0 0 24 24"><path d="M12 3C7 3 3 6.6 3 11.1c0 2.5 1.3 4.7 3.3 6.2V21l3.1-1.7c.8.2 1.7.3 2.6.3 5 0 9-3.6 9-8.1S17 3 12 3Z"/></svg></span>Order by app, chat, call or SMS</li>
            <li><span class="sp-ic"><svg viewBox="0 0 24 24"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h3l3-6h4l2 6M12 11l-2-4H7M15 7h3"/></svg></span>Pay online, track to your gate</li>
          </ul>
          <div class="shop-cta reveal" style="--i:4">
            <a class="btn-card btn-card-blue" href="#get-started">
              <small>New to Pabili Po?</small>
              <span>Join Pabili Po <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </a>
            <p class="shop-note">Create your account and start shopping local.</p>
          </div>
        </div>

        <div class="car-stage" data-car>
          <div class="car-scene">
            <div class="car-bag" aria-hidden="true">
              <i class="bag-handle"></i>
              <div class="bag-body" data-extrude="8,2.4"><span class="bag-face"><img src="/assets/logo.webp" alt="" width="1750" height="690" loading="lazy" /><b>Hanap mo?<br />Dito lang.</b></span></div>
            </div>
            <ul class="ring" data-ring role="list" aria-label="Everyday essentials you can find on Pabili Po">
              <li class="cc" style="--t:#1A85FF;--t2:#7CC0FF;--e:#0F5FC2"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11"/></svg></span><b>Water</b><small>Refill gallons and bottled water</small></li>
              <li class="cc" style="--t:#E0283E;--t2:#FF7A86;--e:#A31527"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="7" y="7" width="10" height="14" rx="4"/><path d="M10 3h4v4h-4z"/></svg></span><b>LPG</b><small>Tank refills and swaps</small></li>
              <li class="cc" style="--t:#2EA83A;--t2:#74D47D;--e:#1E7B2A"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2.5"/><circle cx="12" cy="13" r="4.5"/><path d="M7 6.5h2"/></svg></span><b>Laundry</b><small>Wash, dry and fold</small></li>
              <li class="cc" style="--t:#E79A00;--t2:#FFC94A;--e:#A86C00"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 11h16a8 8 0 0 1-16 0zM8 7c0-1.5 1-1.5 1-3M12 7c0-1.5 1-1.5 1-3M16 7c0-1.5 1-1.5 1-3"/></svg></span><b>Rice</b><small>By the kilo or by the sack</small></li>
              <li class="cc" style="--t:#B81D30;--t2:#FF6B7A;--e:#7E1020"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="15" r="4.5"/><circle cx="6" cy="9" r="2"/><circle cx="10" cy="5.5" r="2"/><circle cx="14" cy="5.5" r="2"/><circle cx="18" cy="9" r="2"/></svg></span><b>Pet supplies</b><small>Food and care for your pets</small></li>
              <li class="cc" style="--t:#3F5EE3;--t2:#8EA6FF;--e:#2B44B8"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M15 4a5 5 0 0 1 4 8l-6 6a3 3 0 0 1-4.5-4L14 8"/><path d="m6.5 16.5-2 2a1.5 1.5 0 1 0 2 2l2-2"/></svg></span><b>Meat</b><small>Fresh cuts from nearby sellers</small></li>
              <li class="cc" style="--t:#8A5A00;--t2:#D9A63A;--e:#5C3C00"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 11 12 4l8 7v9H4z"/><path d="M10 20v-5h4v5"/></svg></span><b>Household needs</b><small>Cleaning and everyday basics</small></li>
              <li class="cc cc-more" style="--t:#052755;--t2:#3B5A8F;--e:#021733"><span class="cc-tok" data-extrude="5,2" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span><b>More local businesses</b><small>New shops near you</small></li>
            </ul>
            <i class="car-floor" aria-hidden="true"></i>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 3h. PABILI PO IN 3 EASY STEPS (pinned phone + hand) ============ -->
    <section class="easy" id="easy" aria-labelledby="easy-title">
      <div class="container easy-intro">
        <p class="easy-kicker reveal">How it works</p>
        <h2 id="easy-title" class="reveal" style="--i:1">Pabili Po in <span>3 easy steps.</span></h2>
      </div>

      <div class="ez-track" data-ez>
        <div class="ez-sticky">
          <canvas class="ez-fx" data-particles="ink" aria-hidden="true"></canvas>
          <div class="container ez-grid">
            <ol class="tour-list ez-list" role="list">
              <li class="tour-item is-active" data-tone="blue">
                <h3><button type="button" class="tour-btn" data-ez-go="0" aria-current="step">
                  <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg></span>
                  <span class="tour-name"><small class="ez-step">Step 1</small><span lang="tl">Hanap</span></span>
                  <span class="tour-n" aria-hidden="true">01</span>
                </button></h3>
                <div class="tour-desc"><div><p>Find what you need nearby. Search for water, LPG, laundry and more, and pick a store close to you.</p></div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
              <li class="tour-item" data-tone="yellow">
                <h3><button type="button" class="tour-btn" data-ez-go="1">
                  <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.5 1.2h8.4a1.5 1.5 0 0 0 1.4-1.1L20 8H6.2"/><circle cx="9.5" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/></svg></span>
                  <span class="tour-name"><small class="ez-step">Step 2</small><span lang="tl">Pabili Po</span></span>
                  <span class="tour-n" aria-hidden="true">02</span>
                </button></h3>
                <div class="tour-desc"><div><p>Order and pay your way. Add to your cart, choose GCash or cash on delivery, and place your order.</p></div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
              <li class="tour-item" data-tone="green">
                <h3><button type="button" class="tour-btn" data-ez-go="2">
                  <span class="tour-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
                  <span class="tour-name"><small class="ez-step">Step 3</small><span lang="tl">Dito Lang</span></span>
                  <span class="tour-n" aria-hidden="true">03</span>
                </button></h3>
                <div class="tour-desc"><div><p>Get it delivered from a local business. Follow your rider live, from the store to your gate.</p></div></div>
                <span class="tour-bar" aria-hidden="true"><i></i></span>
              </li>
            </ol>

            <div class="ez-stage" data-ez-stage aria-hidden="true">
              <div class="ez-glow"></div>
              <div class="ez-phone" data-ez-phone>
                <div class="ez-island"></div>
                <div class="ez-screens">
                  <!-- 1 · Hanap -->
                  <div class="ezs ezs-find is-active">
                    <div class="ez-search" data-tgt="search"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span data-typed></span><i class="caret"></i><em class="ph">Search water, LPG, laundry…</em></div>
                    <div class="ez-chips"><span class="on">Water</span><span>LPG</span><span>Laundry</span><span>Groceries</span><span>Pet</span></div>
                    <div class="ez-list">
                      <div class="ez-store" data-tgt="store"><i class="th th-water"><svg viewBox="0 0 40 40"><rect x="16" y="4" width="8" height="5" rx="1.5" fill="#2B44B8"/><path d="M13 12q0-3 3-3h8q3 0 3 3v22q0 2-2 2H15q-2 0-2-2z" fill="#8EC5FF"/><rect x="13" y="18" width="14" height="8" fill="#3F5EE3"/></svg></i><span><b>Pure Flow Water</b><small>0.3 km away</small></span><em>★ 4.8</em></div>
                      <div class="ez-store"><i class="th th-lpg"><svg viewBox="0 0 40 40"><rect x="16" y="3" width="8" height="6" rx="2" fill="#7A8699"/><rect x="10" y="9" width="20" height="27" rx="8" fill="#8FA3B8"/><rect x="10" y="19" width="20" height="4" fill="#6F8296"/></svg></i><span><b>City Gas LPG</b><small>0.6 km away</small></span><em>★ 4.5</em></div>
                      <div class="ez-store"><i class="th th-laundry"><svg viewBox="0 0 40 40"><rect x="8" y="5" width="24" height="30" rx="4" fill="#E8EDF5"/><circle cx="20" cy="22" r="8" fill="#9CC6FF"/><circle cx="20" cy="22" r="5" fill="#E8F2FF"/><circle cx="13" cy="10" r="1.6" fill="#7A8699"/></svg></i><span><b>Sparkle Laundry</b><small>0.8 km away</small></span><em>★ 4.9</em></div>
                      <div class="ez-store"><i class="th th-groc"><svg viewBox="0 0 40 40"><path d="M7 10h4l4 16h16l3-11H13" fill="none" stroke="#E0283E" stroke-width="2.5" stroke-linejoin="round"/><circle cx="17" cy="31" r="2.4" fill="#E0283E"/><circle cx="28" cy="31" r="2.4" fill="#E0283E"/><rect x="16" y="13" width="6" height="7" rx="1" fill="#2EA83A"/><rect x="23" y="11" width="6" height="9" rx="1" fill="#FFBA14"/></svg></i><span><b>Fresh Grocer</b><small>1.1 km away</small></span><em>★ 4.7</em></div>
                    </div>
                  </div>
                  <!-- 2 · Pabili Po -->
                  <div class="ezs ezs-pay">
                    <h4>Checkout</h4>
                    <div class="ez-item"><i class="th th-water"><svg viewBox="0 0 40 40"><path d="M12 10q0-4 4-4h8q4 0 4 4v24q0 2-2 2H14q-2 0-2-2z" fill="#3F7BFF"/><rect x="16" y="2" width="8" height="5" rx="1.5" fill="#2B44B8"/></svg></i><span><b>5-gallon water refill</b><small>Qty <i class="q">−</i><b data-qty>1</b><i class="q" data-tgt="plus">+</i></small></span><em data-line>₱35</em></div>
                    <div class="ez-item"><i class="th th-lpg"><svg viewBox="0 0 40 40"><rect x="16" y="3" width="8" height="6" rx="2" fill="#7A8699"/><rect x="10" y="9" width="20" height="27" rx="8" fill="#8FA3B8"/></svg></i><span><b>LPG tank refill</b><small>Qty <i class="q">−</i><b>1</b><i class="q">+</i></small></span><em>₱1,050</em></div>
                    <div class="ez-item"><i class="th th-water"><svg viewBox="0 0 40 40"><rect x="6" y="12" width="6" height="22" rx="2" fill="#8EC5FF"/><rect x="13" y="12" width="6" height="22" rx="2" fill="#8EC5FF"/><rect x="20" y="12" width="6" height="22" rx="2" fill="#8EC5FF"/><rect x="27" y="12" width="6" height="22" rx="2" fill="#8EC5FF"/><rect x="5" y="20" width="29" height="6" fill="#FFBA14"/></svg></i><span><b>Bottled water <mark>6-pack</mark></b><small>Qty <i class="q">−</i><b>1</b><i class="q">+</i></small></span><em>₱120</em></div>
                    <div class="ez-sum"><p><span>Subtotal</span><span data-sub>₱1,205</span></p><p><span>Delivery fee</span><span>₱49</span></p><p class="tot"><span>Total</span><b data-tot>₱1,254</b></p></div>
                    <small class="ez-lbl">Payment method</small>
                    <div class="ez-pay"><span class="pm-opt" data-tgt="gcash" data-pm="gcash"><b>GCash</b><small>E-wallet</small><i class="ck"></i></span><span class="pm-opt is-sel" data-pm="cod"><b>Cash</b><small>On delivery</small><i class="ck"></i></span></div>
                    <div class="ez-place" data-tgt="place">Place order</div>
                    <div class="ez-toast"><i></i>Order placed! Salamat po.</div>
                  </div>
                  <!-- 3 · Dito Lang -->
                  <div class="ezs ezs-track">
                    <div class="ez-map">
                      <svg viewBox="0 0 240 200" preserveAspectRatio="xMidYMid slice">
                        <rect width="240" height="200" fill="#EEF1F6"/>
                        <path d="M-10 150 L250 30" stroke="#fff" stroke-width="22"/>
                        <path d="M40 -10 L120 210" stroke="#fff" stroke-width="16"/>
                        <path d="M150 -10 L230 210" stroke="#fff" stroke-width="12"/>
                        <path d="M20 40 h70 v40 h-70z M150 120 h70 v60 h-70z" fill="#FBE5A8" opacity=".9"/>
                        <path d="M60 170 h60 v40 h-60z M170 10 h60 v30 h-60z" fill="#DCEFD9"/>
                        <path class="mp-base" d="M52 150 L104 126 L196 86" pathLength="1"/>
                        <path class="mp-fill" data-mp d="M52 150 L104 126 L196 86" pathLength="1"/>
                        <g transform="translate(52 150)"><circle r="9" fill="#3F5EE3"/><circle r="3.5" fill="#fff"/></g>
                        <g transform="translate(196 86)"><circle r="10" fill="#E0283E"/><path d="M-4 1 0-3 4 1v4h-8z" fill="#fff"/></g>
                        <text x="38" y="172" font-size="9" font-weight="700" fill="#052755">Store</text>
                        <text x="183" y="72" font-size="9" font-weight="700" fill="#052755">Home</text>
                        <g data-mp-rider><circle r="11" fill="#fff" stroke="#3F5EE3" stroke-width="2"/><path d="M-6 3a2.5 2.5 0 1 0 0 .1M6 3a2.5 2.5 0 1 0 0 .1M-6 3h4l2-5h3l3 5M0-2l-1-3h-3" fill="none" stroke="#052755" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></g>
                      </svg>
                    </div>
                    <div class="ez-steps"><span class="st" data-st="0"><i></i>Order placed</span><span class="st" data-st="1"><i></i>Preparing</span><span class="st" data-st="2"><i></i>On the way</span><span class="st" data-st="3"><i></i>Delivered</span></div>
                    <div class="ez-rider"><span class="av">MC</span><span><small>Your rider: Mark C.</small><b data-ez-eta>Arriving in 12 mins</b></span></div>
                  </div>
                </div>
              </div>
              <div class="ez-hand" data-ez-hand>
                <svg viewBox="0 0 220 360">
                  <rect x="38" y="292" width="156" height="90" rx="20" fill="#3F5EE3"/>
                  <rect x="34" y="282" width="164" height="26" rx="12" fill="#2B44B8"/>
                  <path d="M52 172 C50 150 60 140 74 140 L150 150 C176 155 186 176 183 206 L176 262 C172 286 150 300 120 300 L82 300 C60 300 48 282 48 260 Z" fill="url(#skin)"/>
                  <rect x="98" y="126" width="36" height="56" rx="18" fill="#B9794A"/>
                  <rect x="130" y="134" width="33" height="52" rx="16.5" fill="#AD6E40"/>
                  <rect x="157" y="147" width="29" height="46" rx="14.5" fill="#A2663A"/>
                  <path d="M104 160 c8 4 18 4 26 0 M136 166 c7 4 16 4 22 0 M162 176 c6 3 13 3 18 0" stroke="#8E5630" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".55"/>
                  <path d="M58 182 L60 40 C60 22 70 12 79 12 C89 12 98 22 98 40 L99 172 Z" fill="url(#skin)"/>
                  <path d="M68 28 C68 19 90 19 90 28 L89 44 C82 47 76 47 69 44 Z" fill="#E2B08A" opacity=".85"/>
                  <path d="M66 96 c8 3 18 3 26 0 M65 132 c9 3 19 3 28 0" stroke="#8E5630" stroke-width="2.5" fill="none" stroke-linecap="round" opacity=".5"/>
                  <path d="M58 246 C66 214 92 198 120 194 C136 192 146 204 138 216 C130 226 112 230 96 240 C86 246 78 256 70 262 Z" fill="#A86B3E"/>
                </svg>
              </div>
              <span class="ez-touch" data-ez-touch></span>
            </div>
          </div>
        </div>
      </div>

      <p class="ez-outro reveal"><span lang="tl">Hanap Mo?</span> <em lang="tl">Dito Lang.</em></p>
    </section>

    <!-- ============ 3i. THE PABILI PO ECOSYSTEM → MISSION (pinned loop, hub floods into the mission) ============ -->
    <section class="eco" id="ecosystem" aria-labelledby="eco-title">
      <div class="eco-track" data-eco>
        <span class="eco-anchor" id="mission" aria-hidden="true"></span>
        <div class="eco-sticky">
          <div class="container eco-grid">
            <div class="eco-copy">
              <p class="eco-kicker">The Pabili Po ecosystem</p>
              <h2 id="eco-title">When local businesses grow, <span>communities benefit.</span></h2>
              <p class="eco-lead">Every business that joins gives neighbours more choice, and every order keeps money circulating close to home. <span lang="tl">Ikot lang nang ikot</span>, and the whole barangay grows with it.</p>
              <div class="eco-now" data-eco-now>
                <div class="en-top"><span class="en-num" data-now-num>01</span><span class="en-of">/ 06</span><span class="en-bar"><i data-now-bar></i></span></div>
                <p class="en-t" data-now-t>More local businesses</p>
                <p class="en-d" data-now-d>Sari-sari stores, carinderias, refilling stations and shops open their doors online.</p>
              </div>
            </div>

            <div class="eco-stage" aria-hidden="true">
              <div class="eco-ring" data-eco-ring>
                <i class="eco-floor"></i>
                <svg class="eco-svg" viewBox="0 0 100 100">
                  <circle class="eco-base" cx="50" cy="50" r="42" />
                  <circle class="eco-arc" data-eco-arc cx="50" cy="50" r="42" pathLength="1" transform="rotate(-90 50 50)" />
                </svg>
                <span class="eco-pkt" data-eco-pkt><i></i></span>
                <div class="eco-node" style="--k:0; --c:#3F5EE3; --c2:#7A93FF; --e:#2B44B8" data-d="Sari-sari stores, carinderias, refilling stations and shops open their doors online.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M3 10l1.5-5h15L21 10M4 10v10h16V10M3 10a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0M9 20v-5h6v5"/></svg></span><b>More local businesses</b></span>
                </div>
                <div class="eco-node" style="--k:1; --c:#FFBA14; --c2:#FFD36B; --e:#B87A00; --fg:#052755" data-d="Neighbours find more of what they need without leaving the barangay.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></span><b>More choices</b></span>
                </div>
                <div class="eco-node" style="--k:2; --c:#1670DB; --c2:#6FB4FF; --e:#0E5FC0" data-d="Shoppers who never walked past your store can now find it, order and come back.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M16 3.5a4 4 0 010 7.5M22 21a7 7 0 00-4-6.3"/></svg></span><b>More customers</b></span>
                </div>
                <div class="eco-node" style="--k:3; --c:#E0283E; --c2:#FF7A88; --e:#A51628" data-d="Every order is income for a local family, a rider and the suppliers behind them.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2"/></svg></span><b>More orders</b></span>
                </div>
                <div class="eco-node" style="--k:4; --c:#1B7F28; --c2:#72D67C; --e:#14601E" data-d="Sales data and POS tools help owners restock smarter, hire and expand.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8M14 7h7v7"/></svg></span><b>More business growth</b></span>
                </div>
                <div class="eco-node" style="--k:5; --c:#2B44B8; --c2:#6E86F0; --e:#1A2E86" data-d="Success stories bring the next store on board, and the loop starts again, bigger.">
                  <span class="en-in"><span class="en-tok" data-extrude="5,1.8"><svg viewBox="0 0 24 24"><path d="M12 21a9 9 0 100-18 9 9 0 000 18zM12 8v8M8 12h8"/></svg></span><b>More businesses join</b></span>
                </div>
              </div>
              <div class="eco-hub" data-eco-hub>
                <span class="eh-pulse"></span><span class="eh-pulse p2"></span>
                <span class="eh-face">
                  <img src="/assets/logo.webp" alt="" width="1750" height="690" loading="lazy" />
                  <b>A stronger business ecosystem</b>
                </span>
              </div>
            </div>
          </div>

          <!-- the hub opens up into the mission panel -->
          <div class="eco-mission" data-eco-mission>
            <div class="container em-in">
              <p class="em-kicker">One platform. More possibilities.</p>
              <h2 class="em-title">Bringing businesses and customers together, <span>all in one place.</span></h2>
              <p class="em-lead">Pabili Po makes it easier for businesses to go online, showcase what they offer and connect with more customers. From everyday essentials to food, goods and services, we're building one platform that puts more of what people need within reach.</p>
              <ul class="em-chips" role="list">
                <li>One app.</li><li>More businesses.</li><li>More choices.</li><li>More convenience.</li>
              </ul>
              <!-- TODO: point this to the Mission & Vision page -->
              <a class="btn-card btn-card-yellow em-btn" href="#">
                <small>Why we do this</small>
                <span>Discover Our Mission &amp; Vision <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 4. COMMUNITY / SOCIAL PROOF ============ -->
    <!-- PLACEHOLDER TESTIMONIALS: replace names, quotes and places with real, consented stories before launch. -->
    <section class="community" id="community" aria-labelledby="community-title" data-comm>
      <div class="container comm-head">
        <div>
          <p class="comm-kicker reveal"><span lang="tl">Gawang lokal, suportang lokal</span></p>
          <h2 id="community-title" class="reveal" style="--i:1">Real people. <span>Real neighbourhoods.</span></h2>
        </div>
        <p class="comm-lead reveal" style="--i:2">Store owners, shoppers and riders who keep their community market moving, one <i lang="tl">pabili</i> at a time.</p>
      </div>

      <div class="container">
        <figure class="comm-feature reveal">
          <span class="qmark" aria-hidden="true">“</span>
          <blockquote>Before, only my <span lang="tl">suki</span> from our street bought from me. Now I get orders from the next barangay, and the POS keeps my inventory in check.</blockquote>
          <figcaption>
            <span class="av av-y" aria-hidden="true">ND</span>
            <span><b>Nena Dela Cruz</b><small>Sari-sari store owner · Quezon City</small></span>
            <span class="role r-merchant">Merchant</span>
          </figcaption>
          <div class="cf-art" aria-hidden="true">
            <span class="cf-chip c1"><i></i>New order · Brgy. 5</span>
            <span class="cf-chip c2"><i></i>Stock updated</span>
            <span class="cf-chip c3"><i></i>₱ Paid via QR</span>
          </div>
        </figure>
      </div>

      <div class="mq" data-mq>
        <div class="mq-row" style="--dur:62s">
          <div class="mq-shift" data-mq-shift="1">
            <ul class="mq-track" role="list">
              <li class="rv"><span class="role r-buyer">Shopper</span><blockquote>I order groceries on my lunch break and they're at the gate when I get home. <span lang="tl">Sobrang</span> convenient.</blockquote><p class="rv-by"><span class="av av-b" aria-hidden="true">RM</span><span><b>Ria Mendoza</b><small>Working mom · Marikina</small></span></p></li>
              <li class="rv"><span class="role r-rider">Rider</span><blockquote>Flexible hours, fair pay, and I deliver to neighbours I actually know.</blockquote><p class="rv-by"><span class="av av-r" aria-hidden="true">JR</span><span><b>Jun Reyes</b><small>Rider partner · Pasig</small></span></p></li>
              <li class="rv"><span class="role r-merchant">Merchant</span><blockquote>Our lunch rush used to be chaos. Now orders come in organized and paid. <span lang="tl">Mas maayos na ang lahat.</span></blockquote><p class="rv-by"><span class="av av-g" aria-hidden="true">CB</span><span><b>Carlo Bautista</b><small>Carinderia owner · Cebu City</small></span></p></li>
              <li class="rv"><span class="role r-buyer">Shopper</span><blockquote>No more waiting by the door for the water delivery. I can see exactly when the rider is coming.</blockquote><p class="rv-by"><span class="av av-y" aria-hidden="true">LS</span><span><b>Liza Santos</b><small>Retiree · Las Piñas</small></span></p></li>
            </ul>
          </div>
        </div>
        <div class="mq-row mq-rev" style="--dur:70s">
          <div class="mq-shift" data-mq-shift="-1">
            <ul class="mq-track" role="list">
              <li class="rv"><span class="role r-merchant">Merchant</span><blockquote>My regulars message me on Pabili Po now instead of five different apps. I don't miss orders anymore.</blockquote><p class="rv-by"><span class="av av-b" aria-hidden="true">MA</span><span><b>Mely Aquino</b><small>Water refilling station · Bulacan</small></span></p></li>
              <li class="rv"><span class="role r-buyer">Shopper</span><blockquote>I found a laundry shop two streets away that I never knew existed. <span lang="tl">Suki</span> na ako ngayon.</blockquote><p class="rv-by"><span class="av av-r" aria-hidden="true">PG</span><span><b>Paolo Garcia</b><small>Student · Manila</small></span></p></li>
              <li class="rv"><span class="role r-rider">Rider</span><blockquote>Short trips, clear addresses, and customers who are ready at the gate. That's a good day.</blockquote><p class="rv-by"><span class="av av-g" aria-hidden="true">AT</span><span><b>Arnel Torres</b><small>Rider partner · Davao City</small></span></p></li>
              <li class="rv"><span class="role r-merchant">Merchant</span><blockquote>I stopped writing <span lang="tl">utang</span> and sales in a notebook. Everything is on the POS now.</blockquote><p class="rv-by"><span class="av av-y" aria-hidden="true">GR</span><span><b>Gina Ramos</b><small>Mini grocery owner · Iloilo City</small></span></p></li>
            </ul>
          </div>
        </div>
      </div>
    </section>


    <!-- ============ 5. FINAL CTA ============ -->
    <section class="final-cta" id="get-started" aria-labelledby="cta-title" data-cta>
      <canvas class="cta-fx" data-particles aria-hidden="true"></canvas>
      <div class="cta-glow" aria-hidden="true"></div>

      <div class="cta-float" aria-hidden="true">
        <span class="ct ct1" style="--dx:-260px; --dy:120px; --rot:-40deg; --pz:-70; --c:#FFBA14; --c2:#FFD86B; --e:#B87A00"><span class="ct-bob"><span class="ct-tok" data-extrude="7,2"><svg viewBox="0 0 24 24"><path d="M3 10l1.5-5h15L21 10M4 10v10h16V10M3 10a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0M9 20v-5h6v5"/></svg></span></span></span>
        <span class="ct ct2" style="--dx:260px; --dy:140px; --rot:36deg; --pz:-110; --c:#E0283E; --c2:#FF7A88; --e:#A51628"><span class="ct-bob"><span class="ct-tok" data-extrude="7,2"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2"/></svg></span></span></span>
        <span class="ct ct3" style="--dx:-220px; --dy:-90px; --rot:28deg; --pz:90; --c:#2EA83A; --c2:#72D67C; --e:#1E7A28"><span class="ct-bob"><span class="ct-tok" data-extrude="7,2"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span></span></span>
        <span class="ct ct4" style="--dx:240px; --dy:-110px; --rot:-30deg; --pz:120; --c:#FFFFFF; --c2:#FFFFFF; --e:#AFC0F5"><span class="ct-bob"><span class="ct-tok ct-peso" data-extrude="7,2"><b>₱</b></span></span></span>
        <span class="ct ct5" style="--dx:-160px; --dy:200px; --rot:50deg; --pz:-40; --c:#1A85FF; --c2:#7DBBFF; --e:#0E5FC0"><span class="ct-bob"><span class="ct-tok" data-extrude="7,2"><svg viewBox="0 0 24 24"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h3l3-7h4l2 7M12 10l-2-3H7"/></svg></span></span></span>
        <span class="ct ct6" style="--dx:180px; --dy:220px; --rot:-44deg; --pz:60; --c:#FF4757; --c2:#FF9AA4; --e:#B81D30"><span class="ct-bob"><span class="ct-tok" data-extrude="7,2"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/></svg></span></span></span>
      </div>

      <div class="container final-inner">
        <p class="cta-kicker reveal"><span lang="tl">Tara, sabay tayong umasenso.</span></p>
        <h2 id="cta-title" class="reveal" style="--i:1">Every local business deserves the chance to <span>reach more customers.</span></h2>
        <p class="final-lead reveal" style="--i:2">Whether you're stocking up for the week or opening your doors to the whole barangay, Pabili Po brings your community market online.</p>
        <div class="cta-row reveal" style="--i:3">
          <a class="btn-card btn-card-yellow" href="#shop" id="shop">
            <small>I want to shop</small>
            <span>Explore Pabili Po <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </a>
          <a class="btn-card btn-card-white" href="#business" id="business">
            <small>I own a business</small>
            <span>Put My Business Online <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </a>
        </div>
        <ul class="cta-trust reveal" style="--i:4" role="list">
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l4 4 10-10"/></svg>No transaction commissions</li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l4 4 10-10"/></svg>Online store + POS in one</li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l4 4 10-10"/></svg>Built for Philippine SMEs</li>
        </ul>
      </div>
    </section>
  </main>
@endsection
