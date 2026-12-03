<?php
  $currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEOULPIXEL</title>
    <meta name="description" content="What we keep about you, why we keep it, and what you can ask us to do with it.">
    <link rel="icon" href="./assets/logos/mark-amber.svg" type="image/svg+xml">
    <link rel="icon" href="./assets/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="./assets/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="./assets/devcss/mainBase.css">
    <script>try{var n=performance.getEntriesByType('navigation')[0];if(!(n&&n.type==='back_forward')&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('door-in')}catch(e){}</script>
    <script>if(location.protocol!=='file:')document.head.appendChild(document.createElement('style')).textContent='@media not (prefers-reduced-motion:reduce){@view-transition{navigation:auto}}'</script>
  </head>
  <body data-page="home" data-no-magpie>
     <header>
   <nav class="nav" aria-label="Main">
     <div class="nav-links">
       <a class="nav-link" href="shop.html" data-nav="shop">Shop</a>
       <a class="nav-link" href="design-services.html" data-nav="services">Services</a>
       <a class="nav-link" href="about.html" data-nav="about">About</a>
       <a class="nav-link" href="faq.html" data-nav="faq">FAQ</a>
       <a class="nav-link" href="contact.html" data-nav="contact">Contact</a>
     </div>
     <a class="logo" href="index.html" aria-label="Seoulpixel home">
       <span class="logo-seal" lang="ko" aria-hidden="true">
         <span>서</span>
         <span>울</span>
         <span>픽</span>
         <span>셀</span>
       </span>
       <span class="logo-wm" aria-hidden="true">SEOULPIXEL</span>
     </a>
     <div class="nav-actions">
       <div class="cur cur-div">
         <button type="button" class="cur-btn" aria-haspopup="listbox" aria-expanded="true" aria-label="Currency">
           <i></i>
           <span data-cur-label="">USD</span>
           <svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
             <path d="M1.5 3.5 5 7l3.5-3.5"></path>
           </svg>
         </button>
         <ul class="cur-list" role="listbox" aria-label="Currency" data-currency="">
           <li role="option" tabindex="-1" data-v="USD" aria-selected="true">
             <b>USD</b>
             <span>US dollar</span>
           </li>
           <li role="option" tabindex="-1" data-v="AUD" aria-selected="false">
             <b>AUD</b>
             <span>Australian dollar</span>
           </li>
           <li role="option" tabindex="-1" data-v="CAD" aria-selected="false">
             <b>CAD</b>
             <span>Canadian dollar</span>
           </li>
           <li role="option" tabindex="-1" data-v="EUR" aria-selected="false">
             <b>EUR</b>
             <span>Euro</span>
           </li>
           <li role="option" tabindex="-1" data-v="GBP" aria-selected="false">
             <b>GBP</b>
             <span>Pound sterling</span>
           </li>
           <li role="option" tabindex="-1" data-v="GBP" aria-selected="false">
             <b>vij</b>
             <span>Pound sterling</span>
           </li>
         </ul>
       </div>
       <a href="log-in.html" data-auth="out">Sign in</a>
       <a href="account-library.html" data-auth="in">Account</a>
       <a class="nav-cart" href="cart.html">
         <span class="d">Cart ( <span data-cart-count>0</span>) </span>
         <span class="m" aria-hidden="true">( <span data-cart-count>0</span>) </span>
       </a>
       <button type="button" class="nav-burger" data-menu-open aria-expanded="false" aria-controls="menu">Menu <i></i>
       </button>
     </div>
   </nav>
   <div class="menu" id="menu" role="dialog" aria-modal="true" aria-label="Menu">
     <div class="menu-top">
       <a class="logo" href="index.html" aria-label="Seoulpixel home">
         <span class="logo-seal" lang="ko" aria-hidden="true">
           <span>서</span>
           <span>울</span>
           <span>픽</span>
           <span>셀</span>
         </span>
         <span class="logo-wm" aria-hidden="true">SEOULPIXEL</span>
       </a>
       <button type="button" class="menu-close" data-menu-close>Close <svg viewBox="0 0 14 14" aria-hidden="true">
           <path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" fill="none" />
         </svg>
       </button>
     </div>
     <div class="menu-lattice" aria-hidden="true"></div>
     <div class="menu-pane">
       <div class="menu-links">
         <a href="shop.html" data-nav="shop">Shop</a>
         <a href="design-services.html" data-nav="services">Services</a>
         <a href="about.html" data-nav="about">About</a>
         <a href="faq.html" data-nav="faq">FAQ</a>
         <a href="contact.html" data-nav="contact">Contact</a>
       </div>
       <div class="menu-account" data-auth="out">
         <div class="menu-btns">
           <a class="ink-btn s" href="log-in.html">Sign in</a>
           <a class="ink-btn s w" href="sign-up.html">Sign up</a>
         </div>
         <button type="button" class="menu-cur" data-menu-cur>
           <span class="caps">Currency</span>
           <b data-cur-label>USD</b>
         </button>
       </div>
       <div class="menu-card menu-signed" data-auth="in">
         <div class="who">
           <b data-user-name>John Smith</b>
           <span data-user-email>john@example.com</span>
         </div>
         <hr>
         <div class="acct">
           <a href="account-library.html">Your library</a>
           <a href="account-orders.html">Orders</a>
           <a href="account-details.html">Account details</a>
         </div>
         <hr>
         <div class="foot-row">
           <button type="button" class="menu-cur" data-menu-cur>
             <span class="caps">Currency</span>
             <b data-cur-label>USD</b>
           </button>
           <button type="button" class="ink-btn s w" data-signout>Log out</button>
         </div>
       </div>
       <div class="menu-card menu-curs">
         <p class="caps">Choose a currency</p>
         <ul class="cur-list" role="listbox" aria-label="Currency"></ul>
       </div>
     </div>
   </div>
 </header>
    <main>

  


  
  