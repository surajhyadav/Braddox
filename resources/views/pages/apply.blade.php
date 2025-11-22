@extends('app')

@section('title', 'Braddox - Apply Job')

@section('content')

       

       <h3 class="text-center mt-2">Job Application Form</h3>

        @if(session('success'))
            <p style="color:green; font-size: larger;" class="text-center mt-3">{{ session('success') }}</p>
        @endif
                        

        <!-- service-details -->
        <div class="service-details" style="padding: 60px 0px;">
            <div class="auto-container">
                
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="service-sidebar">
                           
                            <div class="sidebar-widget sidebar-download">
                                <div class="widget-title">
                                    <h4 class="text-center">Watch Video</h4>
                                </div>
                                <div class="widget-content text-center">
                                    
                                        
                                           <video width="250" height="320" controls>
                                            <source src="assets/intro/Braddox.mp4" type="video/mp4">
                                            {{-- Your browser does not support the video tag. --}}
                                            </video>
                                        
                                      
                                            <span  style="position: relative; display: block; font-size: 12px; line-height: 20px; color: rgba(255, 255, 255, 0.7); margin: 0px;">
                                                Uploading Video is Optional, Incase you upload video the video should be in this format.
                                            </span>
                                    
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 content-side">
                        <div class="service-sidebar">
                           
                           
                            {{-- <div class="sidebar-widget sidebar-categories-2">
                                <div class="widget-title">
                                    <h4>Education Coaching</h4>
                                </div>
                                <div class="widget-content">
                                    <ul class="categories-list clearfix">
                                        <li><a href="coaching-details.html">Citizenship Test</a></li>
                                        <li><a href="coaching-details-2.html">TOEFL</a></li>
                                        <li><a href="coaching-details-3.html">Take IELTS</a></li>
                                        <li><a href="coaching-details-4.html">PTE Coaching</a></li>
                                        <li><a href="coaching-details-5.html">Management Test</a></li>
                                        <li><a href="coaching-details-6.html">Skills Exam</a></li>
                                    </ul>
                                </div>
                            </div> --}}

                              


                            <div class="sidebar-widget sidebar-assessment">
                                <div class="widget-title">
                                    <h4>Apply For Job</h4>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="widget-content">
                                    <form id="myForm" action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data" class="assessment-form">
                                        @csrf

                                        <div class="form-group">
                                            <input type="text" name="name" placeholder="Full Name" required="">
                                        </div>

                                        <div class="form-group">
                                            <input type="text" name="contact" placeholder="Contact Number" required="">
                                        </div>

                                        <div class="form-group">
                                            <input type="email" name="email" placeholder="Email address" required="">
                                        </div>

                                        <div class="form-group">
                                            <label for="experience">Do you have experience?</label><br>
                                            <select name="experience" required="" style="background: #ffffff; border-color: #f1f0f7; padding: 10px 10px; width:100%">
                                                <option value="">-- Select Experience --</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="job_category">Job Category</label><br>
                                            <select name="job_category" required="" style="background: #ffffff; border-color: #f1f0f7; padding: 10px 10px; width:100%">
                                                <option value="">-- Select Job Category --</option>
                                                 <option value="Construction">Construction</option>
                                                  <option value="Oil & Gas">Oil & Gas</option>
                                                <option value="Logistic & Supply Chain">Logistic & Supply Chain</option>
                                                 <option value="Healthcare">Healthcare</option>
                                                <option value="Hospitality">Hospitality</option>
                                                <option value="Information Technology">Information Technology</option>
                                                <option value="Beauty & Wellness">Beauty & Wellness</option>
                                               
                                                <option value="Engineering">Engineering</option>
                                                <option value="Fire & Safety">Fire & Safety</option>
                                                <option value="Insulation & Scaffolding">Insulation & Scaffolding</option>
                                                
                                                <option value="MEP">MEP</option>
                                               
                                                <option value="Petrochemical">Petrochemical</option>
                                                <option value="Power Plant">Power Plant</option>

                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <input type="text" name="position" placeholder="Position" >
                                        </div>

                                        {{-- <div class="form-group">
                                            <label>Upload CV/Resume (Upload PDF upto 500KB only)</label>
                                            <input type="file" name="cv" accept=".pdf" style="border: 1px solid white; width: 100%; background: white;"><br>
                                        </div>

                                        <div class="form-group mt-2">

                                            <label>Upload Video</label><br>
                                            <label><i style="color: rgb(248, 73, 73)">Please upload only video of less than 40 sec.</i></label><br>
                                            <marquee>
                                                <strong style="color: green;">Applications with video will be given first priority for selection.</strong>
                                            </marquee>
                                           <input type="file" name="video" accept="video/mp4" style="border: 1px solid white; width: 100%; background: white;"><br>
                                        </div> --}}
                                        
                                         <div class="form-group mt-2">
                                            <input type="text" name="reference_code" placeholder="Reference Code (Optional)">
                                        </div>


                                        <div class="form-group">
                                            <button type="submit" class="theme-btn btn-one"><i class="flaticon-send"></i>Submit Application</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- service-details end -->


                <!-- Modal -->
                <div class="modal fade" id="processingModal" tabindex="-1" aria-labelledby="processingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-white border-0">
                    <div class="modal-body d-flex flex-column justify-content-center align-items-center" style="min-height: 200px;">
                        
                       
                    <div class="spinner-border text-success" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <h5 class="mt-3">Processing, please wait...</h5>
                            </div>
                    </div>
                    </div>
                </div>
                </div>


        


@endsection


      
    