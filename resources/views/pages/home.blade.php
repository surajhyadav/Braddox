@extends('app')

@section('title', 'Braddox - Home')

@section('content')

    
        <!-- main-header end -->

        <!-- Mobile Menu  -->
        
        <!-- End Mobile Menu -->


        <!-- banner-section -->
        <section class="banner-section centred p_relative">
            <div class="banner-carousel owl-theme owl-carousel owl-dots-none">
                <div class="slide-item p_relative pt_190 pb_220">
                    <div class="image-layer p_absolute" style="background-image:url(assets/images/banner/banner-1.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box p_relative d_block z_5">
                            <h3 class="p_relative d_iblock fw_normal fs_24 lh_30 color-white pb_3 mb_25">Braddox</h3>
                            <h1 class="color-white d_block fs_85 lh_90 mb_45 fw_exbold">Overseas<br />Job consultation</h1>
                            <div class="btn-box clearfix">
                                <a href="/apply" class="theme-btn btn-one">Apply Now</a>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="slide-item p_relative pt_190 pb_220">
                    <div class="image-layer p_absolute" style="background-image:url(assets/images/banner/banner-2.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box p_relative d_block z_5">
                            <h3 class="p_relative d_iblock fw_normal fs_24 lh_30 color-white pb_3 mb_25">Jobs in all Categories</h3>
                            <h1 class="color-white d_block fs_85 lh_90 mb_45 fw_exbold">Placements in<br/> Worldwide</h1>
                            <div class="btn-box clearfix">
                                <a href="/apply" class="theme-btn btn-one">Apply Now</a>
                            </div>
                        </div> 
                    </div>
                </div>
                {{-- <div class="slide-item p_relative pt_190 pb_220">
                    <div class="image-layer p_absolute" style="background-image:url(assets/images/banner/banner-3.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box p_relative d_block z_5">
                            <h3 class="p_relative d_iblock fw_normal fs_24 lh_30 color-white pb_3 mb_25">Easy & Fast Visa Process</h3>
                            <h1 class="color-white d_block fs_85 lh_90 mb_45 fw_exbold">Providing Value <br /> for Visa Categories</h1>
                            <div class="btn-box clearfix">
                                <a href="book.html" class="theme-btn btn-one">discover more</a>
                            </div>
                        </div> 
                    </div>
                </div> --}}
            </div>
        </section>
        <!-- banner-section end -->


        <!-- feature-section -->

        {{-- <section class="feature-section p_relative pt_120">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 pl_150 pt_35 pr_30 pb_30">
                                <div class="icon-box p_absolute centred fs_65 color-white"><i class="flaticon-passport"></i></div>
                                <h4 class="p_relative d_block fs_20 lh_30 mb_18"><a href="/apply" class="d_iblock black-color hov-color">Categories of Job We Offer</a></h4>
                                <p class="mb_8 lh_30">Lorem ipsum is dolo sit amet, conse ctetur.</p>
                                <div class="link"><a href="/jobs" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 pl_150 pt_35 pr_30 pb_30">
                                <div class="icon-box p_absolute centred fs_65 color-white"><i class="flaticon-passport-1"></i></div>
                                <h4 class="p_relative d_block fs_20 lh_30 mb_18"><a href="/apply" class="d_iblock black-color hov-color">Apply for Overseas Job</a></h4>
                                <p class="mb_8 lh_30">Lorem ipsum is dolo sit amet, conse ctetur.</p>
                                <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 pl_150 pt_35 pr_30 pb_30">
                                <div class="icon-box p_absolute centred fs_65 color-white"><i class="flaticon-file"></i></div>
                                <h4 class="p_relative d_block fs_20 lh_30 mb_18"><a href="/apply" class="d_iblock black-color hov-color">Study & Work in Europe</a></h4>
                                <p class="mb_8 lh_30">Lorem ipsum is dolo sit amet, conse ctetur.</p>
                                <div class="link"><a href="/study" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- feature-section end -->


        <!-- about-section -->
        <section class="about-section p_relative pt_110">
            <div class="pattern-layer p_absolute l_0" style="background-image: url(assets/images/shape/shape-1.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_1">
                            <div class="content-box p_relative d_block mr_70 pb_90">
                                <div class="sec-title p_relative d_block mb_40">
                                    <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">Braddox - Overseas Manpower Consultancy</span>
                                    <h2 class="p_relative d_block lh_55 fw_exbold">
                                         Your Overseas Job Starts Here.    
                                    </h2>
                                </div>
                                <div class="text p_relative d_block mb_30">
                                    <h5 class="fs_18 fw_medium theme-color mb_35">
                                        Empowering Global Talent. Connecting Overseas Opportunities
                                    </h5>

                                    <p>
                                        At Braddox, we specialize in bridging the gap between skilled professionals and top-tier employers across the UAE, Europe, Asia and the Worldwide region. As a trusted overseas manpower consultancy.
                                    </p>
                                </div>
                                <ul class="list-style-one clearfix p_relative d_block">
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">95% success rates</li>
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">Free consultation</li>
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">Easy & fast process</li>
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">Expert immigration agents</li>
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">Affordable fees</li>
                                    <li class="p_relative d_iblock fs_16 lh_25 fw_sbold black-color mb_15 pull-left">Over 8 years experience</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image_block_1">
                            <div class="image-box p_relative d_block pl_70">
                                <figure class="image p_relative d_block image-1 b_radius_10 tran_5">
                                    {{-- <img src="assets/images/resource/about-1.jpg" alt=""> --}}
                                    <video  height="300px" loop autoplay muted style="border-radius: 10px;">
                                        <source src="assets/video/braddox.mp4" type="video/mp4">
                                    </video>

                                    {{-- <audio autoplay loop>
                                        <source src="theme/web/assets/img/bg.mp3" type="audio/mp3">
                                    </audio> --}}
                                </figure>
                                <figure class="image image-2 p_absolute r_120 b_radius_10 wow slideInRight animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                    {{-- <img src="assets/images/resource/about-2.jpg" alt=""> --}}
                                    
                                </figure>
                                {{-- <div class="text p_absolute t_160 b_radius_10 b_shadow_7 bg-white pt_35 pr_40 pb_35 pl_110">
                                    <div class="icon-box p_absolute l_30 t_30 fs_65 theme-color">
                                        <i class="flaticon-customer-service"></i>
                                    </div>
                                    <h5 class="d_block fs_18">Meet Our Expert Agents</h5>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-section end -->


        <!-- service-section -->
        <section class="service-section p_relative pt_175 pb_110">
            <div class="pattern-layer p_absolute l_170" style="background-image: url(assets/images/shape/shape-2.png);"></div>
            <div class="bg-layer p_absolute l_0 t_0"></div>
            <div class="auto-container">
                <div class="inner-container p_relative pb_60 mb_50">
                    <div class="sec-title p_relative d_block mb_40 centred">
                        <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">What we’re offering</span>
                        <h2 class="p_relative d_block lh_55 fw_exbold">Job Categories</h2>
                    </div>
                    <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/cons.jpg" alt="" style="height: 202px">
                                    </figure>

                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Construction</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/oill.avif" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Oil & Gas</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/engin.avif" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Engineering</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/logicstic.jpeg" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Logistic & Supply Chain</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/petro.jpg" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Petrochemical</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/fire.webp" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Fire & Safety</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/map.jpg" alt="" style="height: 202px">
                                    </figure>

                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">MEP</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/beau.jpeg" alt="" style="height: 202px">
                                    </figure>
                                    
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Beauty & Wellness</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                </div>
                <div class="more-text centred mt-3">Click to View all Job categories. <a href="/jobs" class="d_iblock fw_sbold theme-color">Click here</a></div>
                </div>
                
            </div>
        </section>
        <!-- service-section end -->


        <!-- country-section -->
       <section class="country-section bg-color-1 pt_120 pb_120">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-5 col-md-12 col-sm-12 title-column">
                        <div class="sec-title p_relative d_block mb_40 light mr_60">
                            <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">choose country</span>
                            <h2 class="p_relative d_block lh_55 fw_exbold color-white">Apply for Study & Work in Europe</h2>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-12 col-sm-12 inner-column">
                        <div class="inner-content centred">
                            <div class="four-item-carousel owl-carousel owl-theme owl-nav-none">
                                 <div class="single-item p_relative d_block">
                                    <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/place-4.jpg" alt=""></figure>
                                    <!--<div class="flag p_absolute t_40"><img src="assets/images/icons/flag-4.png" alt=""></div>-->
                                    <div class="text p_absolute pb_30 l_0 b_0 r_0 z_1">
                                        <h3 class="d_block fs_24 lh_30"><a href="#" class="color-white hov-color">United Kingdom</a></h3>
                                    </div>
                                </div>
                                 <div class="single-item p_relative d_block">
                                    <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/place-3.jpg" alt=""></figure>
                                    <!--<div class="flag p_absolute t_40"><img src="assets/images/icons/flag-3.png" alt=""></div>-->
                                    <div class="text p_absolute pb_30 l_0 b_0 r_0 z_1">
                                        <h3 class="d_block fs_24 lh_30"><a href="#" class="color-white hov-color">Germany</a></h3>
                                    </div>
                                </div>

                                <div class="single-item p_relative d_block">
                                    <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/place-1.jpg" alt=""></figure>
                                    <!--<div class="flag p_absolute t_40"><img src="assets/images/icons/flag-1.png" alt=""></div>-->
                                    <div class="text p_absolute pb_30 l_0 b_0 r_0 z_1">
                                        <h3 class="d_block fs_24 lh_30"><a href="#" class="color-white hov-color">Ireland</a></h3>
                                    </div>
                                </div>
                                <div class="single-item p_relative d_block">
                                    <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/place-2.jpg" alt=""></figure>
                                    <!--<div class="flag p_absolute t_40"><img src="assets/images/icons/flag-2.png" alt=""></div>-->
                                    <div class="text p_absolute pb_30 l_0 b_0 r_0 z_1">
                                        <h3 class="d_block fs_24 lh_30"><a href="#" class="color-white hov-color">France</a></h3>
                                    </div>
                                </div>
                               
                               
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- country-section end -->


        <!-- testimonial-section -->
        <section class="testimonial-section p_relative pt_110 pb_100 bg-color-2">
            <div class="pattern-layer p_absolute l_0 t_0" style="background-image: url(assets/images/shape/shape-3.png);"></div>
            <div class="auto-container">
                <div class="sec-title p_relative d_block mb_50 centred">
                    <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">how we can help</span>
                    <h2 class="p_relative d_block lh_55 fw_exbold">What They’re Saying</h2>
                </div>
                <div class="three-item-carousel owl-carousel owl-theme owl-nav-none">
                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    
                                Braddox changed my life! Within three months, they helped me secure a warehouse job in Poland with a great salary and free accommodation. The visa process was smooth and fully guided. Highly recommended for anyone looking to work in Europe!

                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-1.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Rohit Kumar</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">Warehouse Associate (Poland)</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    I had applied for multiple jobs in Dubai but never got a real response until I contacted Braddox. Their team not only helped me polish my CV but also scheduled interviews with top companies. I'm now working in Dubai as an Administrative Assistant with full benefits. Thank you, Braddox!
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-2.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Fatima Sheikh</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">Admin Assistant (Dubai)</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    Braddox made my dream of working in Europe come true. I’m currently employed as a hotel receptionist in Germany. From documentation to training support, their service was truly world-class.
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-3.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Sandeep Singh</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">Hotel Receptionist (Germany)</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    I was looking for a skilled job opportunity abroad and Braddox helped me land a position as an Electrician in Canada. The process was transparent and the support was professional from start to finish.
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-1.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Harpreet Gill</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">Electrician (Canada)</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    Braddox is more than a consultancy—they’re a career partner. I’ve now worked in two countries thanks to them. Their global connections and genuine advice helped me grow personally and professionally.
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-2.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Neha Patil</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">International Logistics Coordinator</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    It’s hard to find a consultancy that actually delivers what they promise. Braddox guided me like family—from choosing the right country to post-arrival support. I am forever thankful.
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-2.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Mohammed Azhar</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">Construction Supervisor (UAE)</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-block-one">
                        <div class="inner-box p_relative d_block bg-white pt_50 pr_40 pb_50 pl_50 b_radius_10">
                            <div class="quote"><span>“</span></div>
                            <ul class="rating clearfix p_relative d_block mb_15">
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                                <li class="p_relative d_iblock pull-left fs_13 lh_20 mr_3"><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="text p_relative d_block mb_20">
                                <p>
                                    I first went to Europe on a student visa and Braddox helped me transition into full-time employment legally. Their network and immigration knowledge are top-notch!
                                </p>
                            </div>
                            <div class="author-box p_relative d_block pl_100 pt_13 pb_14">
                                {{-- <figure class="author-thumb p_absolute l_0 t_0 b_radius_50"><img src="assets/images/resource/testimonial-2.jpg" alt=""></figure> --}}
                                <h5 class="d_block fs_18 lh_30 theme-color">Sneha Raj</h5>
                                <span class="designation d_block fs_14 lh_20 fw_medium">HR Executive (Netherlands)</span>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- testimonial-section end -->


        <!-- coaching-section -->

        {{-- <section class="coaching-section p_relative sec-pad">
            <div class="outer-container p_relative">
                <div class="sec-title p_relative d_block mb_50 centred">
                    <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">how we can help</span>
                    <h2 class="p_relative d_block lh_55 fw_exbold">Immigration Training</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 coaching-block">
                        <div class="coaching-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block">
                                <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/coaching-1.jpg" alt=""></figure>
                                <div class="text p_absolute pl_50 b_45 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30"><a href="coaching-details.html" class="p_relative pt_16 d_iblock color-white hov-color">Citizenship Test</a></h3>
                                </div>
                                <div class="overlay-content p_absolute pl_50 pr_40 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30 mb_2"><a href="coaching-details.html" class="p_relative pt_16 d_iblock color-white hov-color">Citizenship Test</a></h3>
                                    <p class="fs_16 lh_30 color-white mb_8">Nullam volutpat iaculis lacus, id auctor ex hendrerit id</p>
                                    <div class="link"><a href="coaching-details.html" class="p_relative d_iblock fs_14 fw_sbold theme-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 coaching-block">
                        <div class="coaching-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block">
                                <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/coaching-2.jpg" alt=""></figure>
                                <div class="text p_absolute pl_50 b_45 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30"><a href="coaching-details-2.html" class="p_relative pt_16 d_iblock color-white hov-color">Toefl</a></h3>
                                </div>
                                <div class="overlay-content p_absolute pl_50 pr_40 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30 mb_2"><a href="coaching-details-2.html" class="p_relative pt_16 d_iblock color-white hov-color">Toefl</a></h3>
                                    <p class="fs_16 lh_30 color-white mb_8">Nullam volutpat iaculis lacus, id auctor ex hendrerit id</p>
                                    <div class="link"><a href="coaching-details-2.html" class="p_relative d_iblock fs_14 fw_sbold theme-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 coaching-block">
                        <div class="coaching-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block">
                                <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/coaching-3.jpg" alt=""></figure>
                                <div class="text p_absolute pl_50 b_45 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30"><a href="coaching-details-3.html" class="p_relative pt_16 d_iblock color-white hov-color">Take Ielts</a></h3>
                                </div>
                                <div class="overlay-content p_absolute pl_50 pr_40 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30 mb_2"><a href="coaching-details-3.html" class="p_relative pt_16 d_iblock color-white hov-color">Take Ielts</a></h3>
                                    <p class="fs_16 lh_30 color-white mb_8">Nullam volutpat iaculis lacus, id auctor ex hendrerit id</p>
                                    <div class="link"><a href="coaching-details-3.html" class="p_relative d_iblock fs_14 fw_sbold theme-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 coaching-block">
                        <div class="coaching-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block">
                                <figure class="image-box p_relative d_block b_radius_10"><img src="assets/images/resource/coaching-4.jpg" alt=""></figure>
                                <div class="text p_absolute pl_50 b_45 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30"><a href="coaching-details-4.html" class="p_relative pt_16 d_iblock color-white hov-color">PTE Coaching</a></h3>
                                </div>
                                <div class="overlay-content p_absolute pl_50 pr_40 z_1 tran_5">
                                    <h3 class="p_relative d_iblock fs_24 lh_30 mb_2"><a href="coaching-details-4.html" class="p_relative pt_16 d_iblock color-white hov-color">PTE Coaching</a></h3>
                                    <p class="fs_16 lh_30 color-white mb_8">Nullam volutpat iaculis lacus, id auctor ex hendrerit id</p>
                                    <div class="link"><a href="coaching-details-4.html" class="p_relative d_iblock fs_14 fw_sbold theme-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- coaching-section end -->


        <!-- cta-section -->
        <section class="cta-section p_relative">
            <div class="bg-layer bg-color-2 p_absolute l_0 b_0"></div>
            <div class="auto-container">
                <div class="inner-container p_relative d_block theme-color-bg b_radius_10 pt_85 pb_75 pl_60 clearfix">
                    <div class="pattern-layer p_absolute l_0 t_0" style="background-image: url(assets/images/shape/shape-4.png);"></div>
                    {{-- <figure class="image-box p_absolute t_0 r_0"><img src="assets/images/resource/cta-1.jpg" alt=""></figure> --}}
                    <div class="text pull-left">
                        <h2 class="d_block fw_exbold color-white">Are you Looking for Job <br />Apply Now.</h2>
                    </div>
                    <div class="btn-box pull-right mt_5">
                        <a href="/apply" class="theme-btn">Apply for Job</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- cta-section end -->


        <!-- news-section -->
        {{-- <section class="news-section p_relative sec-pad">
            <div class="bg-layer p_absolute l_0 t_0 bg-color-2"></div>
            <div class="auto-container">
                <div class="sec-title p_relative d_block mb_50 centred">
                    <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">News & Updates</span>
                    <h2 class="p_relative d_block lh_55 fw_exbold">Recent Blog Posts</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                        <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 tran_5">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <a href="blog-details.html"><i class="fas fa-link"></i></a>
                                        <img src="assets/images/news/news-1.jpg" alt="">
                                    </figure>
                                    <span class="post-date p_absolute r_30 b_0 w_120 fs_12 color-white fw_sbold z_1">20 Sep, 2021</span>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_30 pl_30">
                                    <h3 class="d_block fs_22 lh_30 mb_5"><a href="blog-details.html" class="d_iblock black-color hov-color">Top reasons for australian working visa rejection</a></h3>
                                    <ul class="post-info clearfix p_relative d_block tran_5">
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium mr_25"><a href="blog-details.html" class="d_iblock hov-color">By Admin</a></li>
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium"><a href="blog-details.html" class="d_iblock hov-color">2 Comments</a></li>
                                    </ul>
                                    <div class="link p_absolute l_30 b_30"><a href="blog-details.html" class="p_relative d_iblock fs_14 fw_medium theme-color">Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                        <div class="news-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 tran_5">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <a href="blog-details.html"><i class="fas fa-link"></i></a>
                                        <img src="assets/images/news/news-2.jpg" alt="">
                                    </figure>
                                    <span class="post-date p_absolute r_30 b_0 w_120 fs_12 color-white fw_sbold z_1">20 Sep, 2021</span>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_30 pl_30">
                                    <h3 class="d_block fs_22 lh_30 mb_5"><a href="blog-details.html" class="d_iblock black-color hov-color">Canada federal skilled worker program</a></h3>
                                    <ul class="post-info clearfix p_relative d_block tran_5">
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium mr_25"><a href="blog-details.html" class="d_iblock hov-color">By Admin</a></li>
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium"><a href="blog-details.html" class="d_iblock hov-color">5 Comments</a></li>
                                    </ul>
                                    <div class="link p_absolute l_30 b_30"><a href="blog-details.html" class="p_relative d_iblock fs_14 fw_medium theme-color">Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                        <div class="news-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block b_radius_10 tran_5">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <a href="blog-details.html"><i class="fas fa-link"></i></a>
                                        <img src="assets/images/news/news-3.jpg" alt="">
                                    </figure>
                                    <span class="post-date p_absolute r_30 b_0 w_120 fs_12 color-white fw_sbold z_1">20 Sep, 2021</span>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_30 pl_30">
                                    <h3 class="d_block fs_22 lh_30 mb_5"><a href="blog-details.html" class="d_iblock black-color hov-color">Aliqum mullam blandit tempor sapien gravida</a></h3>
                                    <ul class="post-info clearfix p_relative d_block tran_5">
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium mr_25"><a href="blog-details.html" class="d_iblock hov-color">By Admin</a></li>
                                        <li class="p_relative d_iblock float_left fs_14 fw_medium"><a href="blog-details.html" class="d_iblock hov-color">3 Comments</a></li>
                                    </ul>
                                    <div class="link p_absolute l_30 b_30"><a href="blog-details.html" class="p_relative d_iblock fs_14 fw_medium theme-color">Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- news-section end -->


        <!-- clients-section -->
        <section class="clients-section p_relative pt_120 pb_120 border-top">
            <div class="auto-container">
                <div class="five-item-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                    <div class="clients-logo-box">
                        <a href="/apply"><img src="assets/images/clients/bblogo.png" alt="" style="width: 60%; height: 125px; "></a>
                    </div>
                    <div class="clients-logo-box">
                        <a href="/apply"><img src="assets/images/clients/sies.svg" alt="" style="width: 60%; height: 125px; "></a>
                    </div>
                    <div class="clients-logo-box">
                        <a href="/apply"><img src="assets/images/clients/gsk.jpg" alt="" style="width: 60%; height: 125px; "></a>
                    </div>
                    <div class="clients-logo-box">
                        <a href="/apply"><img src="assets/images/clients/DT.svg" alt="" style="width: 60%; height: 125px; "></a>
                    </div>
                    <div class="clients-logo-box">
                        <a href="/apply"><img src="assets/images/clients/livi-logo.svg" alt="" style="width: 60%; height: 125px; "></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- clients-section end -->


     
@endsection