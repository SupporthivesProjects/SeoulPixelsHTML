          </main>
            <footer class="foot" data-ground="ink">
                <div class="foot-bg" aria-hidden="true"></div>
                <div class="foot-in">
                    <div class="foot-cols">
                    <div class="foot-brand">
                        <a class="logo dark" href="index.php" aria-label="Seoulpixel home">
                        <span class="logo-seal" lang="ko" aria-hidden="true">
                            <span>서</span>
                            <span>울</span>
                            <span>픽</span>
                            <span>셀</span>
                        </span>
                        <span class="logo-wm" aria-hidden="true">SEOULPIXEL</span>
                        </a>
                        <p>Tools for designers who care about craft.</p>
                        <p>24 Fenwick Street, Birmingham B3 2QD, United Kingdom</p>
                    </div>
                    <div class="foot-col">
                        <h2 class="foot-h">Shop</h2>
                        <a href="shop.php?cat=e-books">E-books</a>
                        <a href="shop.php?cat=video-courses">Video courses</a>
                        <a href="shop.php?cat=software">Software</a>
                        <a href="shop.php?cat=templates">Templates</a>
                        <a href="shop.php?cat=audiobooks">Audiobooks</a>
                    </div>
                    <div class="foot-col">
                        <h2 class="foot-h">Studio</h2>
                        <a href="design-services.php?service=ui">User interface</a>
                        <a href="design-services.php?service=ux">User experience</a>
                        <a href="design-services.php?service=illustration">Illustration</a>
                        <a href="design-services.php?service=e-commerce">E-commerce</a>
                        <a href="design-services.php?service=ab-testing">AB testing</a>
                    </div>
                    <div class="foot-col">
                        <h2 class="foot-h">Company</h2>
                        <a href="about.php">About</a>
                        <a href="faq.php">FAQ</a>
                        <a href="contact.php">Contact</a>
                        <a href="log-in.php" data-auth="out">Sign in</a>
                        <a href="account-library.php" data-auth="in">Account</a>
                        <a href="cart.php">Cart</a>
                    </div>
                    <div class="foot-pay">
                        <h2 class="foot-h">We take</h2>
                        <span>
                        <img src="./assets/img/visa.svg" width="32" height="32" alt="Visa">
                        <img src="./assets/img/mastercard.svg" width="32" height="32" alt="Mastercard">
                        </span>
                    </div>
                    </div>
                    <div class="foot-rule"></div>
                    <div class="foot-bot">
                    <p>© 2026 Seoulpixel. All rights reserved.</p>
                    <div class="foot-legal">
                        <a href="terms.php">Terms</a>
                        <a href="privacy.php">Privacy</a>
                    </div>
                    </div>
                </div>
            </footer>
        </div>
        
        <div class="hm-pie" id="pie" aria-hidden="true"><img data-s="pl" src="assets/img/magpie-perch-left.png" width="259" height="360" alt=""><img data-s="pr" src="assets/img/magpie-perch-right.png" width="338" height="360" alt=""><img data-s="pb" src="assets/img/magpie-perch-back.png" width="273" height="360" alt=""><img data-s="ld" src="assets/img/magpie-landing.png" width="495" height="360" alt=""><img data-s="fu" src="assets/img/magpie-flap-up.png" width="551" height="360" alt=""><img data-s="fd" src="assets/img/magpie-flap-down.png" width="562" height="360" alt=""><img data-s="st" src="assets/img/magpie-stand.png" width="755" height="360" alt=""></div>

        <script src="uiframe/js/jquery.min.js"></script>
        <script src="uiframe/js/bootstrap.bundle.min.js"></script>
        <script src="uiframe/js/popper.min.js"></script>
        <script src="uiframe/js/slick.js"></script>
        <script src="uiframe/js/owl.carousel.js"></script>
        <script src="uiframe/js/swiper-bundle.min.js"></script>
        <script src="uiframe/js/flickity.pkgd.min.js"></script>   
        <script src="uiframe/js/aos.js"></script>
        <script src="./uiframe/js/home-js.js"></script>
        <script src="assets/site-assest/catalogue.js"></script>
        <script src="assets/site-assest/site.js"></script>
        <script>
        (function () {
        var sp = window.sp, D = document, B = D.body;
        if (!sp) return;
        var RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
        var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };
        var hero = D.querySelector('.ab-perch'), shelfP = D.querySelector('.ab-shelf-perch'), what = D.querySelector('.ab-what');
        var frames = [].slice.call(D.querySelectorAll('.ab-frame img'));

        function drift() {
            if (RM) return;
            var vh = innerHeight;
            frames.forEach(function (im) {
            var f = im.parentNode, r = f.getBoundingClientRect();
            if (r.bottom < -40 || r.top > vh + 40) return;
            var p = clamp((r.top + r.height / 2 - vh / 2) / (vh / 2 + r.height / 2), -1, 1);
            im.style.translate = '0 ' + (p * r.height * 0.07).toFixed(1) + 'px';
            });
        }

        var PIE = { up: ['flap-up', 1.531, 0.58, 0.62, 0.79], down: ['flap-down', 1.5625, 0.58, 0.60, 0.79], land: ['landing', 1.376, 0.70, 0.94, 0.88] };
        var FEET = [0.34, 0.56];
        var bird = null, imgs = {}, shown = '', raf = 0, on = false, at = hero, mode = 'sit';
        function foot(p) { var r = p.getBoundingClientRect(); return [r.left + scrollX + r.width * FEET[0], r.top + scrollY + r.height * FEET[1], r.height]; }
        function build() {
            if (bird) return;
            bird = D.createElement('div'); bird.className = 'pie'; bird.setAttribute('aria-hidden', 'true');
            Object.keys(PIE).forEach(function (k) { var im = D.createElement('img'); im.src = 'assets/img/magpie-' + PIE[k][0] + '.png'; im.alt = ''; bird.appendChild(im); imgs[k] = im; });
            B.appendChild(bird);
        }
        function draw(k, x, y, h, flip) {
            if (shown !== k) { if (shown) imgs[shown].classList.remove('s'); imgs[k].classList.add('s'); shown = k; }
            var s = PIE[k], hh = h / 1.11 * s[4], w = hh * s[1], im = imgs[k];
            im.style.width = w.toFixed(1) + 'px';
            im.style.transformOrigin = (s[2] * w).toFixed(1) + 'px ' + (s[3] * hh).toFixed(1) + 'px';
            im.style.transform = 'translate3d(' + (x - s[2] * w).toFixed(1) + 'px,' + (y - s[3] * hh).toFixed(1) + 'px,0)' + (flip ? ' scaleX(-1)' : '');
        }
        function sitNow(p) {
            cancelAnimationFrame(raf);
            hero.classList.toggle('landed', p === hero); shelfP.classList.toggle('landed', p === shelfP);
            at = p; mode = 'sit';
            if (bird) { bird.remove(); bird = null; imgs = {}; shown = ''; }
        }
        function fly(to) {
            var fromEl = at, a = foot(fromEl);
            fromEl.classList.remove('landed');
            build(); mode = 'fly'; at = to;
            var g0 = foot(to), d0 = Math.hypot(g0[0] - a[0], g0[1] - a[1]);
            var dur = clamp(d0 * 1.15, 850, 1700), t0 = performance.now(), flip = g0[0] < a[0];
            cancelAnimationFrame(raf);
            (function step(t) {
            var k = clamp((t - t0) / dur, 0, 1), e = k < 0.5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2, g = foot(to);
            var lift = Math.min(180, d0 * 0.22), cx = (a[0] + g[0]) / 2, cy = Math.min(a[1], g[1]) - lift;
            var x = (1 - e) * (1 - e) * a[0] + 2 * (1 - e) * e * cx + e * e * g[0];
            var y = (1 - e) * (1 - e) * a[1] + 2 * (1 - e) * e * cy + e * e * g[1];
            var h = a[2] + (g[2] - a[2]) * e;
            if (k < 1) { draw(k > 0.9 ? 'land' : (Math.floor(t / 105) % 2 ? 'up' : 'down'), x, y, h, flip); raf = requestAnimationFrame(step); }
            else { sitNow(to); check(); }
            })(t0);
        }
        function want() {
            return what.getBoundingClientRect().top < innerHeight * 0.62 ? shelfP : hero;
        }
        function check() {
            if (!on || mode === 'fly') return;
            var w = want();
            if (w === at) return;
            if (RM) sitNow(w); else fly(w);
        }

        var tk = 0;
        function tick() { if (!tk) tk = requestAnimationFrame(function () { tk = 0; drift(); check(); }); }
        if (hero && shelfP && what && !B.hasAttribute('data-no-magpie')) {
            D.addEventListener('sp:landed', function () { if (!on && hero.classList.contains('landed')) { on = true; at = hero; check(); } });
            if (hero.classList.contains('landed')) { on = true; at = hero; check(); }
        }
        addEventListener('scroll', tick, { passive: true });
        addEventListener('resize', tick);
        D.addEventListener('sp:remeasure', tick);
        drift();
        })();
        </script>
        <script>
            $(document).ready(function () {
            $("#menuBtn").click(function () {
                $(this).toggleClass("is-active");
                $("#nav").toggleClass("header-is-active");
                $("#header-top").toggleClass("header-active");
            });
        });
        </script>
        <script>
            window.addEventListener('scroll', function() {
                var content = document.querySelector('header');
                var scrollPosition = window.scrollY;
                if (scrollPosition > 10) {
                    content.classList.add("header-scroll", "solid")
                } else {
                    content.classList.remove("header-scroll", "solid")
                }
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll("img").forEach(function (img) {
                    if (!img.hasAttribute("loading")) {
                        img.setAttribute("loading", "lazy");
                    }
                });
            });
            AOS.init();
        </script>
        <script>
            (function () {
                document.querySelector('.fq-list').addEventListener('click', function (e) {
                    var b = e.target.closest('.fq-q button'); if (!b) return;
                    var row = b.closest('.fq-row'), open = !row.classList.contains('open');
                    row.classList.toggle('open', open);
                    b.setAttribute('aria-expanded', String(open));
                    setTimeout(function () { if (window.sp && sp.remeasure) sp.remeasure(); }, 520);
                });
            })();
        </script>
        <script>
            const munuBtn = document.querySelector(".nav-burger");
            const clsBtn = document.querySelector(".menu-close");
            const bodycls = document.querySelector("body");
            const headerTop = document.getElementById("menu");

            munuBtn.addEventListener("click", function () {
                this.classList.add("is-active");
                bodycls.classList.add("menu-open","menu-open");
                headerTop.classList.add("on");
            });

            clsBtn.addEventListener("click", function () {
                munuBtn.classList.remove("is-active");
                bodycls.classList.remove("menu-open","menu-open");
                headerTop.classList.remove("on");
            });

            // for currency 
            const curBtn = document.querySelector(".cur-btn");
            const curList = document.querySelector(".cur-div");

            curBtn.addEventListener("click", function () {
                curList.classList.toggle("on");
            });
            document.addEventListener("click", function (event) {
                if (!curList.contains(event.target) && !curBtn.contains(event.target)) {
                    curList.classList.remove("on");
                }
            });
        </script>
        <span class="icur lt" aria-hidden="true" style="transform: translate3d(149.3px, 456.7px, 0px);"></span>
   </body>
    </html>