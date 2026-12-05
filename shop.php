<?php include 'includes/header.php'; ?>

    <style>
      .shop-hero {

        overflow: visible;
        z-index: unset;
      }
    </style>

    <main id="main" tabindex="-1">
      <section class="shop-hero" aria-labelledby="shop-h">
        <div class="shop-sheet v" data-r="rise">
          <img class="shop-end l" src="assets/img/scroll-end-left.png" width="86" height="1180" alt="">
          <img class="shop-end r" src="assets/img/scroll-end-left.png" width="86" height="1180" alt="">
          <span class="shop-seal" lang="ko" aria-hidden="true">
            <span>상</span>
            <span>점</span>
          </span>
          <h1 class="shop-h v" id="shop-h" data-l="">
            <span class="ln">
              <span style="--d: 0s;">The shop.</span>
            </span>
          </h1>
          <p class="shop-lead v" data-r="" style="--d:.35s">E-books, video courses, software, templates and audiobooks.
            Bought once, kept for good.</p>
        </div>
        <span class="shop-perch landed" data-perch="" aria-hidden="true">
          <img class="pie-landed" src="./assets/img/magpie-landed.png" alt="" width="436" height="606">
        </span>
      </section>
      <i class="tear shop-tear" style="--tear:var(--grey)"></i>
      <section class="shop-body t_shop dif_botom_pad" aria-label="Resources">
        <div class="shop-index">
          <div class="shop-group shop-cats-wrap v" data-r="" style="--d:.2s">
            <p class="caps">Categories</p>
            <div class="shop-cats" role="group" aria-label="Categories">
              <button type="button" class="shop-cat" data-cat="" style="--c:var(--ink)" aria-pressed="true">
                <i aria-hidden="true"></i>
                <span>
                  <b>All resources</b>
                  <small lang="ko">모두</small>
                </span>
              </button>
              <button type="button" class="shop-cat" data-cat="e-books" style="--c:var(--red)" aria-pressed="false">
                <i aria-hidden="true"></i>
                <span>
                  <b>E-books</b>
                  <small lang="ko">전자책</small>
                </span>
              </button>
              <button type="button" class="shop-cat" data-cat="video-courses" style="--c:var(--wood)"
                aria-pressed="false">
                <i aria-hidden="true"></i>
                <span>
                  <b>Video courses</b>
                  <small lang="ko">강의</small>
                </span>
              </button>
              <button type="button" class="shop-cat" data-cat="software" style="--c:var(--text)" aria-pressed="false">
                <i aria-hidden="true"></i>
                <span>
                  <b>Software</b>
                  <small lang="ko">소프트웨어</small>
                </span>
              </button>
              <button type="button" class="shop-cat" data-cat="templates" style="--c:var(--wash)" aria-pressed="false">
                <i aria-hidden="true"></i>
                <span>
                  <b>Templates</b>
                  <small lang="ko">템플릿</small>
                </span>
              </button>
              <button type="button" class="shop-cat" data-cat="audiobooks" style="--c:var(--wood-lt)"
                aria-pressed="false">
                <i aria-hidden="true"></i>
                <span>
                  <b>Audiobooks</b>
                  <small lang="ko">오디오북</small>
                </span>
              </button>
            </div>
          </div>
          <div class="shop-group shop-subs-wrap v" data-r="" style="--d:.3s">
            <p class="caps">Subject</p>
            <div class="shop-chips" role="group" aria-label="Subject">
              <button type="button" class="shop-chip" data-sub="Plugin" aria-pressed="false">Plugin</button>
              <button type="button" class="shop-chip" data-sub="WordPress" aria-pressed="false">WordPress</button>
              <button type="button" class="shop-chip" data-sub="Tips and tricks" aria-pressed="false">Tips and
                tricks</button>
              <button type="button" class="shop-chip" data-sub="Development" aria-pressed="false">Development</button>
              <button type="button" class="shop-chip" data-sub="Design" aria-pressed="false">Design</button>
              <button type="button" class="shop-chip" data-sub="HTML" aria-pressed="false">HTML</button>
            </div>
          </div>
        </div>
        <div class="shop-products">
          <div class="shop-tools v" data-r="" style="--d:.1s">
            <div class="field shop-search">
              <label class="field-box">
                <svg class="field-icon" viewBox="0 0 16 16" fill="none" stroke="#5C615D" stroke-width="1.4"
                  aria-hidden="true">
                  <path d="M12 7A5 5 0 1 1 2 7a5 5 0 0 1 10 0ZM10.5 10.5 14 14"></path>
                </svg>
                <span class="field-copy">
                  <span class="vh">Search by title</span>
                  <input class="field-input" type="search" name="q" placeholder="Search" autocomplete="off">
                </span>
              </label>
            </div>
            <div class="field shop-sort">
              <div class="field-box field-select">
                <span class="field-copy">
                  <span class="field-value">Best sellers</span>
                </span>
                <svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true">
                  <path d="M1.8 4.2 6 8.4l4.2-4.2"></path>
                </svg>
                <select data-select="" name="sort" aria-label="Sort" tabindex="-1" aria-hidden="true"
                  style="pointer-events: none;">
                  <option value="best">Best sellers</option>
                  <option value="low">Price low to high</option>
                  <option value="high">Price high to low</option>
                  <option value="new">Newest</option>
                </select>
                <button type="button" class="vh-btn" aria-haspopup="listbox" aria-expanded="false"
                  style="position: absolute; inset: 0px; width: 100%; opacity: 0;"></button>
                <ul class="cur-list" role="listbox">
                  <li role="option" tabindex="-1" data-v="best" aria-selected="true">
                    <b>Best sellers</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="low" aria-selected="false">
                    <b>Price low to high</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="high" aria-selected="false">
                    <b>Price high to low</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="new" aria-selected="false">
                    <b>Newest</b>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="shop-drops" data-r="" style="--d:.2s">
            <div class="field shop-drop">
              <div class="field-box field-select">
                <span class="field-copy">
                  <span class="field-label vh">Categories</span>
                  <span class="field-value ph">All resources</span>
                </span>
                <svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true">
                  <path d="M1.8 4.2 6 8.4l4.2-4.2"></path>
                </svg>
                <select data-select="" name="cat" class="shop-cat-sel" tabindex="-1" aria-hidden="true"
                  style="pointer-events: none;">
                  <option value="">All resources</option>
                  <option value="e-books">E-books</option>
                  <option value="video-courses">Video courses</option>
                  <option value="software">Software</option>
                  <option value="templates">Templates</option>
                  <option value="audiobooks">Audiobooks</option>
                </select>
                <button type="button" class="vh-btn" aria-haspopup="listbox" aria-expanded="false"
                  aria-label="Categories" style="position: absolute; inset: 0px; width: 100%; opacity: 0;"></button>
                <ul class="cur-list" role="listbox">
                  <li role="option" tabindex="-1" data-v="" aria-selected="true">
                    <b>All resources</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="e-books" aria-selected="false">
                    <b>E-books</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="video-courses" aria-selected="false">
                    <b>Video courses</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="software" aria-selected="false">
                    <b>Software</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="templates" aria-selected="false">
                    <b>Templates</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="audiobooks" aria-selected="false">
                    <b>Audiobooks</b>
                  </li>
                </ul>
              </div>
            </div>
            <div class="field shop-drop">
              <div class="field-box field-select">
                <span class="field-copy">
                  <span class="field-label vh">Subject</span>
                  <span class="field-value ph">All subjects</span>
                </span>
                <svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true">
                  <path d="M1.8 4.2 6 8.4l4.2-4.2"></path>
                </svg>
                <select data-select="" name="subject" class="shop-sub-sel" tabindex="-1" aria-hidden="true"
                  style="pointer-events: none;">
                  <option value="">All subjects</option>
                  <option>Plugin</option>
                  <option>WordPress</option>
                  <option>Tips and tricks</option>
                  <option>Development</option>
                  <option>Design</option>
                  <option>HTML</option>
                </select>
                <button type="button" class="vh-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Subject"
                  style="position: absolute; inset: 0px; width: 100%; opacity: 0;"></button>
                <ul class="cur-list" role="listbox">
                  <li role="option" tabindex="-1" data-v="" aria-selected="true">
                    <b>All subjects</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Plugin" aria-selected="false">
                    <b>Plugin</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="WordPress" aria-selected="false">
                    <b>WordPress</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Tips and tricks" aria-selected="false">
                    <b>Tips and tricks</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Development" aria-selected="false">
                    <b>Development</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Design" aria-selected="false">
                    <b>Design</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="HTML" aria-selected="false">
                    <b>HTML</b>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <!-- <div class="shop-rack rack" id="shop-rack" aria-live="polite">

            <div class="desktop_nonet">

              <div style="display: flex; flex-direction: column;gap: 32px;">
                <div class="rack-row">
                  <div class="beam" aria-hidden="true">
                    <i></i>
                  </div>
                  <div class="rack-cards">
                    <article class="pcard v" data-id="122" style="--d: 0s;">
                      <i class="pcard-pin" aria-hidden="true"></i>
                      <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                      </svg>
                      <div class="pcard-swing">
                        <div class="pcard-paper">
                          <span class="cover">
                            <img src="./assets/img/covers/122.jpg" width="1200" height="675"
                              alt="Cover of Click &amp; Drag Graphics 2.0" loading="lazy" decoding="async">
                          </span>
                          <div class="pcard-body">
                            <div>
                              <p class="pcard-cat">Software</p>
                              <h3 class="pcard-title">
                                <a href="product.html?id=122">Click &amp; Drag Graphics 2.0</a>
                              </h3>
                            </div>
                            <div class="pcard-rule"></div>
                            <div class="pcard-row">
                              <span class="price" data-price="122">€56.02</span>
                              <button type="button" class="addseal" data-add="122"
                                aria-label="Add Click &amp; Drag Graphics 2.0 to cart" aria-pressed="false">
                                <b aria-hidden="true">+</b>
                                <span>Add to cart</span>
                              </button>
                            </div>
                          </div>
                        </div>
                        <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                          <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                          <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                          <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                          <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                        </svg>
                      </div>
                    </article>

                  </div>



                </div>


                <div class="rack-row">
                  <div class="beam" aria-hidden="true">
                    <i></i>
                  </div>
                  <div class="rack-cards">
                    <article class="pcard v" data-id="043" style="--d: 0.14s;">
                      <i class="pcard-pin" aria-hidden="true"></i>
                      <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                      </svg>
                      <div class="pcard-swing">
                        <div class="pcard-paper">
                          <span class="cover">
                            <img src="./assets/img/covers/043.jpg" width="1200" height="675"
                              alt="Cover of 25 Web Design Articles" loading="lazy" decoding="async">
                          </span>
                          <div class="pcard-body">
                            <div>
                              <p class="pcard-cat">Templates</p>
                              <h3 class="pcard-title">
                                <a href="product.html?id=043">25 Web Design Articles</a>
                              </h3>
                            </div>
                            <div class="pcard-rule"></div>
                            <div class="pcard-row">
                              <span class="price" data-price="043">€32.80</span>
                              <button type="button" class="addseal" data-add="043"
                                aria-label="Add 25 Web Design Articles to cart" aria-pressed="false">
                                <b aria-hidden="true">+</b>
                                <span>Add to cart</span>
                              </button>
                            </div>
                          </div>
                        </div>
                        <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                          <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                          <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                          <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                          <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                        </svg>
                      </div>
                    </article>

                  </div>
                </div>



                <div class="rack-row">
                  <div class="beam" aria-hidden="true">
                    <i></i>
                  </div>
                  <div class="rack-cards">
                    <article class="pcard v" data-id="025" style="--d: 0.28s;">
                      <i class="pcard-pin" aria-hidden="true"></i>
                      <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                      </svg>
                      <div class="pcard-swing">
                        <div class="pcard-paper">
                          <span class="cover">
                            <img src="./assets/img/covers/025.jpg" width="1200" height="675"
                              alt="Cover of HTML 101 Kickstart" loading="lazy" decoding="async">
                          </span>
                          <div class="pcard-body">
                            <div>
                              <p class="pcard-cat">Video courses</p>
                              <h3 class="pcard-title">
                                <a href="product.html?id=025">HTML 101 Kickstart</a>
                              </h3>
                            </div>
                            <div class="pcard-rule"></div>
                            <div class="pcard-row">
                              <span class="price" data-price="025">€77.54</span>
                              <button type="button" class="addseal" data-add="025"
                                aria-label="Add HTML 101 Kickstart to cart" aria-pressed="false">
                                <b aria-hidden="true">+</b>
                                <span>Add to cart</span>
                              </button>
                            </div>
                          </div>
                        </div>
                        <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                          <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                          <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                          <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                          <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                        </svg>
                      </div>
                    </article>

                  </div>
                </div>

              </div>

            </div>






            <div class="mobile_nonet">
              <div class="rack-row">
                <div class="beam" aria-hidden="true">
                  <i></i>
                </div>
                <div class="rack-cards">
                  <article class="pcard v" data-id="122" style="--d: 0s;">
                    <i class="pcard-pin" aria-hidden="true"></i>
                    <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                      <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                    </svg>
                    <div class="pcard-swing">
                      <div class="pcard-paper">
                        <span class="cover">
                          <img src="./assets/img/covers/122.jpg" width="1200" height="675"
                            alt="Cover of Click &amp; Drag Graphics 2.0" loading="lazy" decoding="async">
                        </span>
                        <div class="pcard-body">
                          <div>
                            <p class="pcard-cat">Software</p>
                            <h3 class="pcard-title">
                              <a href="product.html?id=122">Click &amp; Drag Graphics 2.0</a>
                            </h3>
                          </div>
                          <div class="pcard-rule"></div>
                          <div class="pcard-row">
                            <span class="price" data-price="122">€56.02</span>
                            <button type="button" class="addseal" data-add="122"
                              aria-label="Add Click &amp; Drag Graphics 2.0 to cart" aria-pressed="false">
                              <b aria-hidden="true">+</b>
                              <span>Add to cart</span>
                            </button>
                          </div>
                        </div>
                      </div>
                      <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                        <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                        <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                        <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                        <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                      </svg>
                    </div>
                  </article>
                  <article class="pcard v" data-id="043" style="--d: 0.14s;">
                    <i class="pcard-pin" aria-hidden="true"></i>
                    <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                      <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                    </svg>
                    <div class="pcard-swing">
                      <div class="pcard-paper">
                        <span class="cover">
                          <img src="./assets/img/covers/043.jpg" width="1200" height="675"
                            alt="Cover of 25 Web Design Articles" loading="lazy" decoding="async">
                        </span>
                        <div class="pcard-body">
                          <div>
                            <p class="pcard-cat">Templates</p>
                            <h3 class="pcard-title">
                              <a href="product.html?id=043">25 Web Design Articles</a>
                            </h3>
                          </div>
                          <div class="pcard-rule"></div>
                          <div class="pcard-row">
                            <span class="price" data-price="043">€32.80</span>
                            <button type="button" class="addseal" data-add="043"
                              aria-label="Add 25 Web Design Articles to cart" aria-pressed="false">
                              <b aria-hidden="true">+</b>
                              <span>Add to cart</span>
                            </button>
                          </div>
                        </div>
                      </div>
                      <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                        <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                        <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                        <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                        <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                      </svg>
                    </div>
                  </article>
                  <article class="pcard v" data-id="025" style="--d: 0.28s;">
                    <i class="pcard-pin" aria-hidden="true"></i>
                    <svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                      <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                    </svg>
                    <div class="pcard-swing">
                      <div class="pcard-paper">
                        <span class="cover">
                          <img src="./assets/img/covers/025.jpg" width="1200" height="675"
                            alt="Cover of HTML 101 Kickstart" loading="lazy" decoding="async">
                        </span>
                        <div class="pcard-body">
                          <div>
                            <p class="pcard-cat">Video courses</p>
                            <h3 class="pcard-title">
                              <a href="product.html?id=025">HTML 101 Kickstart</a>
                            </h3>
                          </div>
                          <div class="pcard-rule"></div>
                          <div class="pcard-row">
                            <span class="price" data-price="025">€77.54</span>
                            <button type="button" class="addseal" data-add="025"
                              aria-label="Add HTML 101 Kickstart to cart" aria-pressed="false">
                              <b aria-hidden="true">+</b>
                              <span>Add to cart</span>
                            </button>
                          </div>
                        </div>
                      </div>
                      <svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                        <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                        <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                        <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                        <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                      </svg>
                    </div>
                  </article>
                </div>
              </div>
            </div>



          </div> -->


          <div class="shop-rack rack" id="shop-rack" aria-live="polite">
            <div class="rack-row">
              <div class="beam" aria-hidden="true"><i></i></div>
              <div class="rack-cards">
                <article class="pcard v" data-id="122" style="--d: 0s;"><i class="pcard-pin" aria-hidden="true"></i><svg
                    class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/122.jpg" width="1200"
                          height="675" alt="Cover of Click &amp; Drag Graphics 2.0" loading="lazy"
                          decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Software</p>
                          <h3 class="pcard-title"><a href="product.html?id=122">Click &amp; Drag Graphics 2.0</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="122">$58.97</span><button type="button"
                            class="addseal" data-add="122" aria-label="Add Click &amp; Drag Graphics 2.0 to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard v" data-id="043" style="--d: 0.14s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/043.jpg" width="1200"
                          height="675" alt="Cover of 25 Web Design Articles" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Templates</p>
                          <h3 class="pcard-title"><a href="product.html?id=043">25 Web Design Articles</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="043">$34.53</span><button type="button"
                            class="addseal" data-add="043" aria-label="Add 25 Web Design Articles to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard v" data-id="025" style="--d: 0.28s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/025.jpg" width="1200"
                          height="675" alt="Cover of HTML 101 Kickstart" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Video courses</p>
                          <h3 class="pcard-title"><a href="product.html?id=025">HTML 101 Kickstart</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="025">$81.62</span><button type="button"
                            class="addseal" data-add="025" aria-label="Add HTML 101 Kickstart to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
              </div>
            </div>
            <div class="rack-row">
              <div class="beam" aria-hidden="true"><i></i></div>
              <div class="rack-cards">
                <article class="pcard v" data-id="046" style="--d: 0s;"><i class="pcard-pin" aria-hidden="true"></i><svg
                    class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/046.jpg" width="1200"
                          height="675" alt="Cover of Smart Web Design Tips" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">E-books</p>
                          <h3 class="pcard-title"><a href="product.html?id=046">Smart Web Design Tips</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="046">$21.01</span><button type="button"
                            class="addseal" data-add="046" aria-label="Add Smart Web Design Tips to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard v" data-id="001" style="--d: 0.14s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/001.jpg" width="1200"
                          height="675" alt="Cover of Learning Gutenberg" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Video courses</p>
                          <h3 class="pcard-title"><a href="product.html?id=001">Learning Gutenberg</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="001">$37.66</span><button type="button"
                            class="addseal" data-add="001" aria-label="Add Learning Gutenberg to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard v" data-id="007" style="--d: 0.28s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/007.jpg" width="1200"
                          height="675" alt="Cover of WP Video Focus" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Software</p>
                          <h3 class="pcard-title"><a href="product.html?id=007">WP Video Focus</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="007">$28.25</span><button type="button"
                            class="addseal" data-add="007" aria-label="Add WP Video Focus to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
              </div>
            </div>
            <div class="rack-row">
              <div class="beam" aria-hidden="true"><i></i></div>
              <div class="rack-cards">
                <article class="pcard" data-id="009" style="--d: 0s;"><i class="pcard-pin" aria-hidden="true"></i><svg
                    class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/009.jpg" width="1200"
                          height="675" alt="Cover of Kickstart Genesis Framework For WordPress" loading="lazy"
                          decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Templates</p>
                          <h3 class="pcard-title"><a href="product.html?id=009">Kickstart Genesis Framework For
                              WordPress</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="009">$20.64</span><button type="button"
                            class="addseal" data-add="009"
                            aria-label="Add Kickstart Genesis Framework For WordPress to cart" aria-pressed="false"><b
                              aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard" data-id="098" style="--d: 0.14s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/098.jpg" width="1200"
                          height="675" alt="Cover of Content Management Systems" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">E-books</p>
                          <h3 class="pcard-title"><a href="product.html?id=098">Content Management Systems</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="098">$21.97</span><button type="button"
                            class="addseal" data-add="098" aria-label="Add Content Management Systems to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard" data-id="005" style="--d: 0.28s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/005.jpg" width="1200"
                          height="675" alt="Cover of Writing Tips Made Easy" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">E-books</p>
                          <h3 class="pcard-title"><a href="product.html?id=005">Writing Tips Made Easy</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="005">$9.42</span><button type="button"
                            class="addseal" data-add="005" aria-label="Add Writing Tips Made Easy to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
              </div>
            </div>
            <div class="rack-row">
              <div class="beam" aria-hidden="true"><i></i></div>
              <div class="rack-cards">
                <article class="pcard" data-id="112" style="--d: 0s;"><i class="pcard-pin" aria-hidden="true"></i><svg
                    class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/112.jpg" width="1200"
                          height="675" alt="Cover of Your Guide To Landing Pages" loading="lazy"
                          decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">E-books</p>
                          <h3 class="pcard-title"><a href="product.html?id=112">Your Guide To Landing Pages</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="112">$29.48</span><button type="button"
                            class="addseal" data-add="112" aria-label="Add Your Guide To Landing Pages to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard" data-id="117" style="--d: 0.14s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/117.jpg" width="1200"
                          height="675" alt="Cover of Web Icons Pack" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Templates</p>
                          <h3 class="pcard-title"><a href="product.html?id=117">Web Icons Pack</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="117">$21.97</span><button type="button"
                            class="addseal" data-add="117" aria-label="Add Web Icons Pack to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
                <article class="pcard" data-id="114" style="--d: 0.28s;"><i class="pcard-pin"
                    aria-hidden="true"></i><svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none"
                    aria-hidden="true">
                    <path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"></path>
                  </svg>
                  <div class="pcard-swing">
                    <div class="pcard-paper"><span class="cover"><img src="assets/img/covers/114.jpg" width="1200"
                          height="675" alt="Cover of Color Slider v1.0" loading="lazy" decoding="async"></span>
                      <div class="pcard-body">
                        <div>
                          <p class="pcard-cat">Software</p>
                          <h3 class="pcard-title"><a href="product.html?id=114">Color Slider v1.0</a></h3>
                        </div>
                        <div class="pcard-rule"></div>
                        <div class="pcard-row"><span class="price" data-price="114">$40.81</span><button type="button"
                            class="addseal" data-add="114" aria-label="Add Color Slider v1.0 to cart"
                            aria-pressed="false"><b aria-hidden="true">+</b><span>Add to cart</span></button></div>
                      </div>
                    </div><svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true">
                      <rect x="5" width="2" height="12" fill="#B32A2A"></rect>
                      <path d="M3 16H9L12 34H0Z" fill="#B32A2A"></path>
                      <path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"></path>
                      <circle cx="6" cy="14" r="4" fill="#B32A2A"></circle>
                    </svg>
                  </div>
                </article>
              </div>
            </div>
          </div>
          <p class="shop-empty lead" hidden="">No resources match that search.</p>
          <nav class="pager shop-pager" aria-label="Pages">
            <p class="pager-count caps" aria-live="polite">Showing 12 of 133</p>
            <div class="pager-pages">
              <button type="button" class="tab" data-page="1" aria-current="page" aria-label="Page 1">1</button>
              <button type="button" class="tab" data-page="2" aria-label="Page 2">2</button>

              <span aria-hidden="true">…</span>
              <button type="button" class="tab" data-page="12" aria-label="Page 12">12</button>
            </div>
            <button type="button" class="seal-link shop-next">
              <b lang="ko" aria-hidden="true">
                <span>다</span>
                <span>음</span>
              </b>Next page </button>
          </nav>
        </div>
      </section>
      <img class="pie-landed desktop_nonet" src="./assets/img/footer_phoott.png" alt="" style="background: #FFF;">
    </main>
    <script>
      (function () {
        var C = window.CATALOGUE,
          $ = function (s, r) {
            return (r || document).querySelector(s);
          };
        var SPINE = {
          '': 'var(--ink)',
          'e-books': 'var(--red)',
          'video-courses': 'var(--wood)',
          'software': 'var(--text)',
          'templates': 'var(--wash)',
          'audiobooks': 'var(--wood-lt)'
        };
        var cats = [{
          name: 'All resources',
          slug: '',
          kr: '모두'
        }].concat(C.categories);
        var q = new URLSearchParams(location.search);
        var st = {
          cat: cats.some(function (c) {
            return c.slug === q.get('cat');
          }) ? q.get('cat') : '',
          sub: C.subjects.indexOf(q.get('subject')) > -1 ? q.get('subject') : '',
          q: q.get('q') || '',
          sort: ['best', 'low', 'high', 'new'].indexOf(q.get('sort')) > -1 ? q.get('sort') : 'best',
          page: Math.max(1, parseInt(q.get('page'), 10) || 1)
        };
        var catBox = $('.shop-cats'),
          chipBox = $('.shop-chips'),
          rackEl = $('#shop-rack'),
          pager = $('.shop-pager');
        var catSel = $('.shop-cat-sel'),
          subSel = $('.shop-sub-sel');
        var search = $('.shop-search input'),
          sort = $('.shop-sort select'),
          empty = $('.shop-empty');
        var count = $('.pager-count', pager),
          pagesEl = $('.pager-pages', pager),
          nextBtn = $('.shop-next');

        catBox.innerHTML = cats.map(function (c) {
          return '<button type="button" class="shop-cat" data-cat="' + c.slug + '" style="--c:' + SPINE[c.slug] +
            '"><i aria-hidden="true"></i><span><b>' + c.name + '</b><small lang="ko">' + c.kr +
            '</small></span></button>';
        }).join('');
        chipBox.innerHTML = C.subjects.map(function (s) {
          return '<button type="button" class="shop-chip" data-sub="' + s + '">' + s + '</button>';
        }).join('');
        search.value = st.q;
        sort.value = st.sort;
        sort.dispatchEvent(new Event('change'));

        function perPage() {
          return innerWidth <= 820 ? 6 : 12;
        }

        function list() {
          var name = st.cat ? cats.filter(function (c) {
            return c.slug === st.cat;
          })[0].name : '';
          var term = st.q.trim().toLowerCase();
          var out = C.resources.filter(function (r) {
            return (!name || r.cat === name) && (!st.sub || r.subjects.indexOf(st.sub) > -1) && (!term || r.title
              .toLowerCase().indexOf(term) > -1);
          });
          var by = {
            best: function (a, b) {
              return a.rank - b.rank;
            },
            low: function (a, b) {
              return a.usd - b.usd || a.rank - b.rank;
            },
            high: function (a, b) {
              return b.usd - a.usd || a.rank - b.rank;
            },
            'new': function (a, b) {
              return b.id < a.id ? -1 : 1;
            }
          };
          return out.sort(by[st.sort]);
        }

        function syncUrl() {
          var p = new URLSearchParams();
          if (st.cat) p.set('cat', st.cat);
          if (st.sub) p.set('subject', st.sub);
          if (st.q.trim()) p.set('q', st.q.trim());
          if (st.sort !== 'best') p.set('sort', st.sort);
          if (st.page > 1) p.set('page', st.page);
          var s = p.toString();
          try {
            history.replaceState(null, '', location.pathname + (s ? '?' + s : ''));
          } catch (e) {}
        }

        function compact(cur, total) {
          if (total <= 5) return sp.pages(cur, total);
          var a = cur <= 2 ? [1, 2, 3] : cur >= total - 1 ? [total - 2, total - 1] : [cur - 1, cur, cur + 1];
          var out = [];
          if (a[0] > 1) {
            out.push(1);
            if (a[0] > 2) out.push('…');
          }
          out = out.concat(a.filter(function (n) {
            return n < total;
          }));
          if (out[out.length - 1] < total - 1) out.push('…');
          out.push(total);
          return out;
        }
        var lastPer = perPage();

        function render(jump) {
          var items = list(),
            per = perPage(),
            total = Math.max(1, Math.ceil(items.length / per));
          st.page = Math.min(st.page, total);
          var slice = items.slice((st.page - 1) * per, st.page * per);
          sp.rack(rackEl, slice.map(function (r) {
            return r.id;
          }));
          rackEl.hidden = !slice.length;
          empty.hidden = !!slice.length;
          count.textContent = 'Showing ' + slice.length + ' of ' + items.length;
          pagesEl.innerHTML = (innerWidth <= 820 ? compact(st.page, total) : sp.pages(st.page, total)).map(function (
            n) {
            return n === '…' ? '<span aria-hidden="true">…</span>' :
              '<button type="button" class="tab" data-page="' + n + '"' + (n === st.page ?
                ' aria-current="page"' : '') + ' aria-label="Page ' + n + '">' + n + '</button>';
          }).join('');
          pagesEl.parentNode.hidden = !slice.length;
          if (st.page >= total) nextBtn.setAttribute('aria-disabled', 'true');
          else nextBtn.removeAttribute('aria-disabled');
          [].forEach.call(catBox.children, function (b) {
            b.setAttribute('aria-pressed', String(b.getAttribute('data-cat') === st.cat));
          });
          [].forEach.call(chipBox.children, function (b) {
            b.setAttribute('aria-pressed', String(b.getAttribute('data-sub') === st.sub));
          });
          catSel.value = st.cat;
          subSel.value = st.sub;
          syncUrl();
          if (jump) {
            var top = rackEl.closest('.shop-body').getBoundingClientRect().top + scrollY - (parseFloat(
              getComputedStyle(document.documentElement).getPropertyValue('--nav-h')) || 0) - 16;
            if (scrollY > top) scrollTo(0, top);
          }
          if (window.sp && sp.remeasure) sp.remeasure();
        }
        catBox.addEventListener('click', function (e) {
          var b = e.target.closest('.shop-cat');
          if (!b) return;
          st.cat = b.getAttribute('data-cat');
          st.page = 1;
          render(true);
        });
        chipBox.addEventListener('click', function (e) {
          var b = e.target.closest('.shop-chip');
          if (!b) return;
          var s = b.getAttribute('data-sub');
          st.sub = st.sub === s ? '' : s;
          st.page = 1;
          render(true);
        });
        catSel.addEventListener('change', function () {
          if (catSel.value !== st.cat) {
            st.cat = catSel.value;
            st.page = 1;
            render(true);
          }
        });
        subSel.addEventListener('change', function () {
          if (subSel.value !== st.sub) {
            st.sub = subSel.value;
            st.page = 1;
            render(true);
          }
        });
        var t = 0;
        search.addEventListener('input', function () {
          clearTimeout(t);
          t = setTimeout(function () {
            st.q = search.value;
            st.page = 1;
            render(false);
          }, 160);
        });
        search.closest('form') || search.addEventListener('keydown', function (e) {
          if (e.key === 'Enter') e.preventDefault();
        });
        sort.addEventListener('change', function () {
          if (sort.value !== st.sort) {
            st.sort = sort.value;
            st.page = 1;
            render(false);
          }
        });
        pagesEl.addEventListener('click', function (e) {
          var b = e.target.closest('[data-page]');
          if (!b) return;
          st.page = +b.getAttribute('data-page');
          render(true);
        });
        nextBtn.addEventListener('click', function () {
          if (nextBtn.getAttribute('aria-disabled')) return;
          st.page++;
          render(true);
        });
        addEventListener('resize', function () {
          var p = perPage();
          if (p !== lastPer) {
            st.page = Math.floor((st.page - 1) * lastPer / p) + 1;
            lastPer = p;
            render(false);
          }
        });
        render(false);
      })();
    </script>







<?php include 'includes/footer.php'; ?>