@extends('app')

@section('title', 'Braddox - Jobs')

@section('content')

<style>
    .border2{
        border: 1px solid gainsboro; border-radius: 12px;
    }
</style>


        <!-- Page Title -->
        <section class="page-title p_relative" style="background-image: url(assets/images/background/hero-1.jpg);">
            <div class="auto-container">
                <div class="content-box p_relative pt_170 pb_170">
                    <h1 class="d_block fs_40 lh_50 color_white fw_exbold color-white">Jobs</h1>
                    <ul class="bread-crumb p_absolute r_0 b_0 d_iblock pl_30 pr_30 bg-white clearfix pt_4 pb_4">
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold pr_13 mr_5"><a href="/" class="color_white hov-color">Home</a></li>
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold">Jobs</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- country-style-two -->
        <section class="country-style-two p_relative pt_120 pb_90">
            <div class="auto-container">
                <div class="sec-title p_relative d_block mb_40 centred">
                        {{-- <span class="p_relative d_block fs_14 lh_20 fw_sbold theme-color mb_7">What we’re offering</span> --}}
                        <h2 class="p_relative d_block lh_55 fw_exbold">Categories We Serve</h2>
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
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Construction</a></h4>
                                   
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
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Engineering</a></h4>
                                   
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
                                        <img src="assets/services/plant.jpg" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Power Plant</a></h4>
                                   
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
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">MEP</a></h4>
                                   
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
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Beauty & Wellness</a></h4>
                                   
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
                                        <img src="assets/services/health.jpg" alt="" style="height: 202px">
                                    </figure>

                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Healthcare</a></h4>
                                   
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
                                        <img src="assets/services/hos.avif" alt="" style="height: 202px">
                                    </figure>

                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Hospitality</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- <div class="col-lg-3 col-md-6 col-sm-12 country-block">
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/mining.webp" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Mining & Resources</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}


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
                        <div class="country-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative d_block centred bg-white mb_30">
                                <div class="image-box p_relative d_block">
                                    <figure class="image p_relative d_block">
                                        <img src="assets/services/IT.webp" alt="" style="height: 202px">
                                    </figure>
                                    
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Information Technology</a></h4>
                                   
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
                                        <img src="assets/services/insu.webp" alt="" style="height: 202px">
                                    </figure>
                                </div>
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="/apply" class="d_iblock black-color hov-color">Insulation & Scaffolding</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>


                {{-- <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Construction</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Hospitality</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Logistic & Supply Chain</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Oil & Gas</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Health Care</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Information Technology</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 country-block">
                        <div class="" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box p_relative border2 d_block centred bg-white mb_30">
                                
                                <div class="lower-content p_relative d_block pt_25 pr_30 pb_20 pl_40">
                                    <h4 class="d_block fs_20 lh_30 mb_12"><a href="#" class="d_iblock black-color hov-color">Study & Work in Europe</a></h4>
                                   
                                    <div class="link"><a href="/apply" class="p_relative d_iblock fs_14 fw_sbold black-color hov-color pl_12"><i class="fa fa-angle-right"></i>Apply Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div> --}}
        </section>
        <!-- country-style-two end -->


@endsection