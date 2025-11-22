<div class="boxed_wrapper">


        <!-- preloader -->
        <div class="loader-wrap">
            <div class="preloader">
                <div class="preloader-close">x</div>
                <div id="handle-preloader" class="handle-preloader">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="b" class="letters-loading">
                                B
                            </span>
                            <span data-text-preloader="r" class="letters-loading">
                                R
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                A
                            </span>
                            <span data-text-preloader="d" class="letters-loading">
                                D
                            </span>
                            <span data-text-preloader="d" class="letters-loading">
                                D
                            </span>
                            <span data-text-preloader="o" class="letters-loading">
                                O
                            </span>
                            <span data-text-preloader="x" class="letters-loading">
                                X
                            </span>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
        <!-- preloader end -->


        <!-- main header -->
        <header class="main-header">
            <div class="auto-container">
                <!-- header-top -->
                <div class="header-top">
                    <div class="top-inner clearfix">
                        <div class="left-column pull-left">
                            <ul class="info-list clearfix">
                                <li><i class="fas fa-phone-square" style="color: white"></i><a href="tel:+971 569584404" style="color: white">+971 569584404</a></li>
                                <li ><i class="fas fa-envelope" style="color: white"></i><a href="mailto:jobs@braddox.ae" style="color: white">jobs@braddox.ae</a></li>
                            </ul>
                        </div>
                        <div class="right-column pull-right">
                            {{-- <ul class="social-links clearfix" style="disp">
                                <li><a href="#"><i class="fab fab fa-twitter" style="color: white"></i></a></li>
                                <li><a href="#"><i class="fab fab fa-linkedin" style="color: white"></i></a></li>
                                <li><a href="#"><i class="fab fab fa-instagram" style="color: white"></i></a></li>
                            </ul> --}}
                            <div class="btn-box"><a href="/apply">Apply For Job</a></div>
                        </div>
                    </div>
                </div>

                <!-- header-lower -->
                <div class="header-lower">
                    <div class="outer-box clearfix">
                        <div class="logo-box">
                            <figure class="logo"><a href="/"><img src="assets/images/logo.jpeg" alt="" style="max-width: 70%"></a></figure>
                        </div>
                        <div class="menu-area clearfix">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                            </div>
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                   <ul class="navigation clearfix">
                                        <li class="{{ Request::is('/') ? 'current' : '' }}"><a href="/">Home</a></li>
                                        
                                        <li class="{{ Request::is('about') ? 'current' : '' }}"><a href="/about">About Us</a></li>
                                        
                                        <li class="{{ Request::is('jobs') ? 'current' : '' }}"><a href="/jobs">Jobs</a></li>
                                        
                                        <li class="{{ Request::is('clients') ? 'current' : '' }}"><a href="/clients">Clients</a></li>
                                        
                                        <li class="{{ Request::is('services') ? 'current' : '' }} dropdown"><a href="/services">Services</a>
                                        
                                            <ul>
                                                {{-- <li><a href="service.html">Our Services</a></li> --}}
                                                <li><a href="/recruitment">Recruitment Services</a></li>
                                                <li><a href="/placement">Placement Services</a></li>
                                                {{-- <li><a href="service-details-3.html">Staffing Solutions</a></li> --}}
                                                {{-- <li><a href="service-details-4.html">Training and Development</a></li>
                                                <li><a href="service-details-5.html">Visa and Immigration Services</a></li> --}}
                                                <li><a href="/outsource">Outsourcing Services</a></li>
                                                <li><a href="/payroll">Third Party Payroll </a></li>
                                                <li><a href="/chatsupport">Chat Support Jobs</a></li>
                                            </ul>

                                        </li>
                                        
                                         <li class="{{ Request::is('study') ? 'current' : '' }}"><a href="/study">Study & Work in Europe</a></li>
                                        
                                        <li class="{{ Request::is('contact') ? 'current' : '' }}"><a href="/contact">Contact</a></li>
                                    </ul>
                                </div>
                            </nav>
                            <div class="nav-right clearfix pull-right">
                                  <div class="btn-box"><a href="/apply">APPLY JOB</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="logo-box pull-left">
                            <figure class="logo"><a href="/"><img src="assets/images/logo.jpeg" alt="" style="max-width: 45%"></a></figure>
                        </div>
                        <div class="menu-area clearfix pull-right">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                            <div class="nav-right clearfix">
                               <div class="btn-box"><a href="/apply">APPLY JOB</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Menu  -->
         <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="#">
                    <img src="assets/images/logo.jpeg" alt="" title="">
                </a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
                <div class="contact-info">
                    <h4>Contact Info</h4>
                    <ul>
                        <li>Tamani Arts Building - Al Asayel St - Business Bay - Dubai - United Arab Emirates</li>
                        <li><a href="tel:+8801682648101">+971 569584404</a></li>
                        <li><a href="mailto:info@example.com">jobs@braddox.ae</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        {{-- <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                        <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                        <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                        <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                        <li><a href="#"><span class="fab fa-youtube"></span></a></li> --}}
                    </ul>
                </div>
            </nav>
        </div>
        <!-- End Mobile Menu -->