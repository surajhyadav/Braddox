

     @include('admin.layouts.header')
       
        
        @include('admin.layouts.sidebar')
    
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
          
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="border-bottom text-center pb-4">
                          <img src="{{ asset('../assets2/images/faces/user.png') }}" alt="profile" class="img-lg rounded-circle mb-3" />
                          <p>Application by - {{ $application->name }} </p>
                          <div class="d-flex justify-content-between">
                            <a href="tel:{{$application->contact}}" class="btn btn-gradient-success">Call Application</a>
                            <a href="mailto:{{$application->email}}" class="btn btn-gradient-success">Send Mail</a>
                          </div>
                        </div>
                       
                        <div class="py-4">
                          <p class="clearfix">
                            <span class="float-start"> Date & Time </span>
                            <span class="float-end text-muted"> {{ $application->created_at ?? "" }} </span>
                          </p>
                          
                          <p class="clearfix">
                            <span class="float-start"> Reference Code </span>
                            <span class="float-end text-muted"> 
                             {{ $application->reference_code ?? "Not available" }}
                            </span>
                          </p>
                          
                          <p class="clearfix">
                            <span class="float-start"> Phone </span>
                            <span class="float-end text-muted"> {{ $application->contact }} </span>
                          </p>
                          <p class="clearfix">
                            <span class="float-start"> Email </span>
                            <span class="float-end text-muted"> {{ $application->email }} </span>
                          </p>
                          {{-- <p class="clearfix">
                            <span class="float-start"> Job Title </span>
                            <span class="float-end text-muted">
                              {{ $application->job_title }}
                            </span>
                          </p> --}}

                           <p class="clearfix">
                            <span class="float-start"> Job Category </span>
                            <span class="float-end text-muted">
                              {{ $application->job_category }}
                            </span>
                          </p>

                           <p class="clearfix">
                            <span class="float-start"> Position </span>
                            <span class="float-end text-muted">
                              {{ $application->position ?? "" }}
                            </span>
                          </p>

                           <p class="clearfix">
                            <span class="float-start"> Experience </span>
                            <span class="float-end text-muted">
                              {{ $application->experience }}
                            </span>
                          </p>
 
                        </div>

                        <div class="d-grid gap-2">
                          <a href="{{$application->cv}}" target="_blank" class="btn btn-gradient-primary btn-block">Open CV</a>
                        </div>

                        <div class="d-flex align-items-center profile-feed-item">
                           
                            <div class="ms-4 mt-5 text-center">

                              @if ($application->video)
                                  <video width="250" height="320" controls>
                                   <source src="{{ $application->video }}" type="video/mp4">
                                       
                                </video>
                              @else
                                  <p>No Video upload</p>
                              @endif

                                

                              <p class="small text-muted mt-2 mb-0">
                                <span>
                                  <i class="mdi mdi-star me-1"></i>4 </span>
                                <span class="ms-2">
                                  <i class="mdi mdi-comment me-1"></i>11 </span>
                                <span class="ms-2">
                                  <i class="mdi mdi-reply"></i>
                                </span>
                              </p>
                            </div>
                          </div>

                      </div>
                      <div class="col-lg-6">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h3>{{ $application->name }}</h3>
                           
                          </div>
                          
                        </div>
                        <div class="mt-4 py-2 border-top border-bottom">
                          <ul class="nav profile-navbar">
                            
                          </ul>
                        </div>
                        <div class="profile-feed">
                          
                        

                          <div class="d-flex align-items-center profile-feed-item">
                           
                            <div class="ms-4 mt-5 text-center">
                              
                                  @if ($application->cv)
                                       <iframe 
                                        src="{{ $application->cv}}" 
                                        width="100%" 
                                        height="600px"
                                        style="border: none;">
                                    </iframe>
                                  @else
                                      <p>No Resume Uploaded by User</p>
                                  @endif
                              
                                   
                            
                            </div>
                          </div>
                          
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
@include('admin.layouts.footer')
        