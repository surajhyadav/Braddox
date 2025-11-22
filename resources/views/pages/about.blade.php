@extends('app')

@section('title', 'Braddox - About')

@section('content')

        <!-- Page Title -->
        <section class="page-title p_relative" style="background-image: url(assets/images/background/hero-1.jpg);">
            <div class="auto-container">
                <div class="content-box p_relative pt_170 pb_170">
                    <h1 class="d_block fs_40 lh_50 color_white fw_exbold color-white">About Us</h1>
                    <ul class="bread-crumb p_absolute r_0 b_0 d_iblock pl_30 pr_30 bg-white clearfix pt_4 pb_4">
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold pr_13 mr_5"><a href="/" class="color_white hov-color">Home</a></li>
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold">Pages</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- about-style-three -->
        <section class="about-style-three p_relative sec-pad">
            <div class="pattern-layer p_absolute l_0" style="background-image: url(assets/images/shape/shape-1.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                       
                        <div class="content_block_3">
                            <div class="content-box p_relative d_block ml_50">
                                <div class="sec-title p_relative d_block mb_40">
                                    <span class="p_relative d_block fs_14 lh_20 fw_sbold mb_7 theme-color">About us</span>
                                    <h2 class="p_relative d_block lh_55 fw_exbold" style="font-size: 34px">Braddox Overseas LLC.</h2>
                                </div>
                                
                                <div class="text p_relative d_block mb_50">
                                    <p>
                                        Braddox Overseas LLC. is a trusted and experienced manpower consultancy specializing in overseas recruitment, with a strong focus on the worldwide market. With over 8 years of industry expertise, Braddox Overseas LLC has established itself as a reliable bridge between 
                                        skilled professionals and reputable employers across the Worldwide region.
                                    </p><br>
                                    <p>
                                        Our recruitment services span a wide range of industry sectors including Hospitality, Logistics & Supply Chain, Oil & Gas, Construction, IT, and Healthcare, among others. We are committed to delivering high-quality talent solutions tailored to the dynamic needs of our clients 
                                        while providing career-defining opportunities to job seekers
                                    </p><br>
                                    <p>
                                        Driven by integrity, efficiency, and a people-first approach, Braddox Overseas LLC. continues to empower global workforces and contribute to the growth of international industries
                                    </p>
                                </div>
                                {{-- <div class="author-box p_relative d_block pl_100">
                                    <figure class="author-thumb p_absolute l_0 w_75 h_75 b_radius_50">
                                        <img src="assets/images/resource/author-1.jpg" alt="">
                                    </figure>
                                    <div class="signature"><img src="assets/images/icons/signature-1.png" alt=""></div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                         <div class="image_block_1">
                            <div class="image-box p_relative d_block pb_30">
                                <figure class="image p_relative d_block image-1 b_radius_10 tran_5">
                                    <video  height="350px" loop autoplay muted style="border-radius: 10px;">
                                        <source src="assets/video/braddox.mp4" type="video/mp4">
                                    </video>
                                </figure>
                                
                                <div class="text-two centred p_absolute l_30 b_0 theme-color-bg b_radius_10 pt_30 pr_15 pb_30 pl_15">
                                    <h4 class="fs_20 lh_30 color-white">We have 8+ years of experiences</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-style-three end -->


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


     
        <!-- team-section end -->


        <!-- cta-section -->
       
        <!-- cta-section end -->


     
@endsection