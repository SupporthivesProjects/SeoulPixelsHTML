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
        <script src="./assets/site-assest/catalogue.js"></script>
        <script src="./assets/site-assest/site.js"></script>
        <script src="./assets/site-assest/home.js"></script>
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
                headerTop.classList.add("on","on");
            });

            clsBtn.addEventListener("click", function () {
                munuBtn.classList.remove("is-active");
                bodycls.classList.remove("menu-open","menu-open");
                headerTop.classList.remove("on","on");
            });

            // for currency 
            const curBtn = document.querySelector(".cur-btn");
            const curList = document.querySelector(".cur-div");

            curBtn.addEventListener("click", function () {
                curList.classList.toggle("on","on");
            });
            document.addEventListener("click", function (event) {
                if (!curList.contains(event.target) && !curBtn.contains(event.target)) {
                    curList.classList.remove("on","on");
                }
            });
        </script>
        <span class="icur lt" aria-hidden="true" style="transform: translate3d(149.3px, 456.7px, 0px);"></span>
   </body>
    </html>