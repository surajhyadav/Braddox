@extends('app')

@section('title', 'Braddox - Jobs')

@section('content')





        <!-- Page Title -->
        <section class="page-title p_relative" style="background-image: url(assets/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="content-box p_relative pt_170 pb_170">
                    <h1 class="d_block fs_40 lh_50 color_white fw_exbold color-white">Study & Work in Europe</h1>
                    <ul class="bread-crumb p_absolute r_0 b_0 d_iblock pl_30 pr_30 bg-white clearfix pt_4 pb_4">
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold pr_13 mr_5"><a href="/" class="color_white hov-color">Home</a></li>
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold">Study & Work in Europe</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- country-details -->
        <div class="service-details country-details">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="service-sidebar">
                            <div class="sidebar-widget sidebar-categories">
                                <ul class="categories-list clearfix">
                                    <li><a href="#">Study & Work in Europe<i class="flaticon-right-arrow"></i></a></li>
                                   
                                </ul>
                            </div>
                            {{-- <div class="sidebar-widget sidebar-download">
                                <div class="widget-title">
                                    <h4>Related Downloads</h4>
                                </div>
                                <div class="widget-content">
                                    <ul class="download-list clearfix">
                                        <li>
                                            <i class="flaticon-pdf"></i>
                                            <h4><a href="#">Business Visa Brochure</a></h4>
                                            <span>Download the file</span>
                                        </li>
                                        <li>
                                            <i class="flaticon-pdf"></i>
                                            <h4><a href="#">Visa Application Form</a></h4>
                                            <span>Download the file</span>
                                        </li>
                                    </ul>
                                </div>
                            </div> --}}
                            {{-- <div class="sidebar-widget sidebar-assessment">
                                <div class="widget-title">
                                    <h4>Free Online Assessment</h4>
                                </div>
                                <div class="widget-content">
                                    <form action="https://azim.commonsupport.com/Vistpro/service-details.html" method="post" class="assessment-form">
                                        <div class="form-group">
                                            <input type="text" name="name" placeholder="Full Name" required="">
                                        </div>
                                        <div class="form-group">
                                            <input type="email" name="email" placeholder="Email address" required="">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="phone" placeholder="Phone" required="">
                                        </div>
                                        <div class="form-group">
                                            <textarea name="message" placeholder="Message"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="theme-btn btn-one"><i class="flaticon-send"></i>Send Message</button>
                                        </div>
                                    </form>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="service-details-content">
                            <div class="content-style-one">
                                <figure class="image-box"><img src="assets/images/study.webp" alt=""></figure>
                                <div class="group-title">
                                    <h2>Study, Work, Live in Europe</h2>
                                </div>
                                <div class="text">
                                    <h3>Open Doors to Global Opportunities with Braddox.</h3>
                                    <p>
                                        At Braddox, we empower individuals to pursue education and build rewarding careers in Europe.
                                         Whether you’re planning to study, looking for job opportunities, or want to settle abroad, we offer 
                                         a complete end-to-end 
                                        solution tailored to your goals.
                                    </p>
                                </div>
                            </div>
                            <div class="content-style-two">
                                {{-- <div class="inner-box">
                                    <div class="row clearfix">
                                        <div class="col-lg-4 col-md-6 col-sm-12 column">
                                            <div class="single-item">
                                                <div class="icon-box"><i class="flaticon-document"></i></div>
                                                <h4>Fill In The <br />Required Form</h4>
                                                <p>Nunc quam arc pretium quis lobortis sem consequat conse tetur diam nunc bibend.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12 column">
                                            <div class="single-item">
                                                <div class="icon-box"><i class="flaticon-file"></i></div>
                                                <h4>Submit Your <br />Original Documents</h4>
                                                <p>Nunc quam arc pretium quis lobortis sem consequat conse tetur diam nunc bibend.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12 column">
                                            <div class="single-item">
                                                <div class="icon-box"><i class="flaticon-travel-1"></i></div>
                                                <h4>Get The Visa <br />Resource Material</h4>
                                                <p>Nunc quam arc pretium quis lobortis sem consequat conse tetur diam nunc bibend.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                <h3>🎯 Why Choose Europe?</h3>
                                <div class="text">
                                    <p>Europe is a top destination for international students and skilled workers because of:</p>
                                     <div class="two-column content-column">
                                        <div class="content-box">
                                            {{-- <h3>Our Visa Benefits</h3> --}}
                                            <ul class=" clearfix">
                                                <li>✅ Quality Education – Globally ranked universities with modern infrastructure and diverse programs.</li>
                                                <li>✅ Affordable Living – Many European countries offer low-cost or even free tuition and living support.</li>
                                                <li>✅ Part-Time Work Options – Students can work 20 hours/week in most countries to support their expenses.</li>
                                                <li>✅  Post-Study Visas – Extended work permits available after graduation in countries like Germany, Ireland, and Netherlands.</li>
                                                {{-- <li>Cillum dolore fugiat nulla excepteur</li> --}}
                                                <li>✅ Permanent Residency Pathways – With the right planning, many European countries offer a route to PR.</li>
                                            </ul>
                                        </div>
                                     </div>
                                </div>
                            </div>
                            <div class="two-column">
                                <div class="row align-items-center clearfix">
                                    {{-- <div class="col-lg-6 col-md-6 col-sm-12 image-column">
                                        <figure class="image-box"><img src="assets/images/resource/country-4.jpg" alt=""></figure>
                                    </div> --}}
                                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                                        <div class="content-box">
                                            <h3>🌐 Countries We Help You With</h3>
                                            <ul class=" clearfix">
                                                <li>✅ Germany – Engineering, IT, healthcare, and management opportunities</li>
                                                <li>✅ Poland – Affordable education and high job demand</li>
                                                <li>✅ France – Strong business and hospitality sectors</li>
                                                <li>✅ Ireland – Leading in IT, finance, and life sciences</li>
                                                <li>✅ Netherlands, Lithuania, Finland, Czech Republic – Emerging study and work hubs for global talent</li>
                                                {{-- <li>Sint occaecat cupidatat non proident</li> --}}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="text">
                                    <h3>💼 Braddox End-to-End Support</h3>
                                    <p>
                                        Our team assists you with:
                                    </p>
                                    <div class="two-column content-column">
                                        <div class="content-box">
                                            {{-- <h3>Our Visa Benefits</h3> --}}
                                            <ul class=" clearfix">
                                                <li>✅ Career Counselling & Country Selection</li>
                                                <li>✅ University Applications & Course Guidance</li>
                                                <li>✅ Job Matching & Resume Support</li>
                                                <li>✅ Visa Filing & Documentation Preparation</li>
                                                {{-- <li>Cillum dolore fugiat nulla excepteur</li> --}}
                                                <li>✅ Accommodation, Travel & Post-Arrival Support</li>
                                            </ul>
                                        </div>
                                     </div>
                                </div>
                            </div>
                            {{-- <div class="accordion-content">
                                <h3>Frequently asked Questions</h3>
                                <ul class="accordion-box">
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">
                                            <div class="icon-outer"></div>
                                            <h5>How long does it take for a Student Visa to process?</h5>
                                        </div>
                                        <div class="acc-content current">
                                            <p>Ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt labore dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate.</p>
                                        </div>
                                    </li>
                                    <li class="accordion block">
                                        <div class="acc-btn">
                                            <div class="icon-outer"></div>
                                            <h5>What is the fee structure for visa submission?</h5>
                                        </div>
                                        <div class="acc-content">
                                            <p>Ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt labore dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate.</p>
                                        </div>
                                    </li>
                                    <li class="accordion block">
                                         <div class="acc-btn">
                                            <div class="icon-outer"></div>
                                            <h5>What are the important things to know as a Student Visa applicant?</h5>
                                        </div>
                                        <div class="acc-content">
                                            <p>Ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt labore dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- country-details end -->


   
@endsection