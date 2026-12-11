<?php /** Decorative gold/blue light trails for dark heroes (from the brand palette image). */ ?>
<svg class="hero-trails" viewBox="0 0 1440 520" preserveAspectRatio="none" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="tr-gold" x1="0" x2="1"><stop offset="0" stop-color="#F5C542" stop-opacity="0"/><stop offset=".45" stop-color="#F5C542" stop-opacity=".85"/><stop offset="1" stop-color="#F5C542" stop-opacity="0"/></linearGradient>
    <linearGradient id="tr-blue" x1="0" x2="1"><stop offset="0" stop-color="#4C9BFF" stop-opacity="0"/><stop offset=".5" stop-color="#4C9BFF" stop-opacity=".7"/><stop offset="1" stop-color="#4C9BFF" stop-opacity="0"/></linearGradient>
  </defs>
  <g fill="none" stroke-linecap="round">
    <path d="M-40 470 C 260 300, 560 520, 900 360 S 1360 220, 1500 300" stroke="url(#tr-gold)" stroke-width="2"/>
    <path d="M-40 500 C 300 340, 600 540, 940 390 S 1380 260, 1500 340" stroke="url(#tr-blue)" stroke-width="1.5"/>
    <path d="M-40 440 C 240 280, 520 470, 860 330 S 1340 200, 1500 260" stroke="url(#tr-blue)" stroke-width="1" opacity=".6"/>
    <path d="M-40 520 C 340 380, 660 560, 980 420 S 1400 300, 1500 380" stroke="url(#tr-gold)" stroke-width="1" opacity=".5"/>
  </g>
</svg>
