@extends('app')

@section('title', 'Braddox - Chat Support')

@section('content')

 <!-- Page Title -->
        <section class="page-title p_relative" style="background-image: url(assets/images/background/hero-1.jpg);">
            <div class="auto-container">
                <div class="content-box p_relative pt_170 pb_170">
                    <h1 class="d_block fs_40 lh_50 color_white fw_exbold color-white">Chat Support Jobs</h1>
                    <ul class="bread-crumb p_absolute r_0 b_0 d_iblock pl_30 pr_30 bg-white clearfix pt_4 pb_4">
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold pr_13 mr_5"><a href="/" class="color_white hov-color">Home</a></li>
                        <li class="p_relative d_iblock fs_12 lh_25 color_white fw_sbold">Chat Support Jobs</li>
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
                        <h2 class="p_relative d_block lh_55 fw_exbold">Chat Support Jobs Services </h2>
                    </div>
                    <div class="service-details-content">
                            <div class="content-style-one">
                                <div class="group-title">
                                    {{-- <h2>Recruitment Services:</h2> --}}
                                </div>
                                <div class="text">
                                    <p>
                                        At Braddox, we specialize in providing top-tier recruitment services for chat support roles, ranging from Chat Support Executives to Live Chat Specialists and Customer Experience Associates. Our mission is to match talented professionals with exciting opportunities while offering ongoing support, comprehensive training, and career development programs to ensure success in every new role.
                                    </p>

                                </div>
                            </div>
                            


                            <!-- Job Cards Section -->
                            <section class="job-cards mt-5">
                                <div class="row">
                                    <!-- Chat Support Executive Card -->
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h3 class="card-title">Chat Support Executive</h3>
                                                    {{-- <div class="salary text-success">
                                                        $700 - $800
                                                    </div> --}}
                                                </div>
                                                <p class="card-text">Handle customer inquiries through live chat, resolve technical issues, follow established communication protocols, and escalate complex cases to senior team members</p>
                                                <div class="skills mt-3 mb-4">
                                                    <span class="badge bg-light text-dark me-2">Khmer</span>
                                                    <span class="badge bg-light text-dark me-2">English</span>
                                                    <span class="badge bg-light text-dark me-2">Customer Service</span>
                                                    <span class="badge bg-light text-dark me-2">Full-time</span>
                                                </div>
                                                {{-- <div class="mt-4">
                                                    <a href="#" class="btn btn-primary w-100">Apply Now</a>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Live Chat Specialist Card -->
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h3 class="card-title">Live Chat Specialist</h3>
                                                    {{-- <div class="salary text-success">
                                                        $700 - $800
                                                    </div> --}}
                                                </div>
                                                <p class="card-text">Provide specialized live chat support for e-commerce platforms, assist with order inquiries, process returns, and deliver detailed product information to customers.</p>
                                                <div class="skills mt-3 mb-4">
                                                    <span class="badge bg-light text-dark me-2">E-commerce</span>
                                                    <span class="badge bg-light text-dark me-2">Multi-tasking</span>
                                                    <span class="badge bg-light text-dark me-2">Customer Service</span>
                                                    <span class="badge bg-light text-dark me-2">Full-time</span>
                                                </div>
                                                {{-- <div class="mt-4">
                                                    <a href="#" class="btn btn-primary w-100">Apply Now</a>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Customer Experience Associate Card -->
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h3 class="card-title">Customer Experience Associate</h3>
                                                    {{-- <div class="salary text-success">
                                                        $700 - $800
                                                    </div> --}}
                                                </div>
                                                <p class="card-text">Focus on collecting customer feedback, analyzing chat interactions, improving communication templates, and supporting quality assurance initiatives across all chat channels.</p>
                                                <div class="skills mt-3 mb-4">
                                                    <span class="badge bg-light text-dark me-2">Quality Assurance</span>
                                                    <span class="badge bg-light text-dark me-2">Analytics</span>
                                                    <span class="badge bg-light text-dark me-2">Process Improvement</span>
                                                    <span class="badge bg-light text-dark me-2">Remote</span>
                                                </div>
                                                {{-- <div class="mt-4">
                                                    <a href="#" class="btn btn-primary w-100">Apply Now</a>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <div class="content-style-two mt-5">
                              
                                <h3>Why Choose Braddox for Chat Support Jobs?</h3>
                                <div class="text">
                                    <p>   
                                       Whether you're just starting out in the world of chat support or you're an experienced professional looking for your next career move, Braddox is your go-to partner for finding the right job, with the right support.
                                    </p>

                                    <div class="two-column content-column">
                                        <div class="content-box">
                                            {{-- <h3>Our Visa Benefits</h3> --}}
                                            <ul class=" clearfix">
                                                <li>✅ Expertise in Recruitment: With years of experience in chat support recruitment, Braddox knows exactly what companies look for in candidates. We ensure you are well-prepared to meet their expectations.</li>
                                                <li>✅ Strong Industry Connections: We collaborate with industry leaders across various sectors, opening doors to roles that match your skills and career ambitions.</li>
                                                <li>✅ Ongoing Support: From career counseling to skill development, we’re committed to your long-term success.</li>
                                                
                                            </ul>
                                        </div>
                                     </div>

                                     
                                     
                                </div>
                            </div>

                        </div>  
              
            </div>
        </section>
@endsection