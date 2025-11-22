
      @include('admin.layouts.header')
       
        
        @include('admin.layouts.sidebar')

        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <div class="card-body">
                    <img src="../assets2/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Request <i class="mdi mdi-chart-line mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{ $total_count }}</h2>
                    <h6 class="card-text">Increased by 60%</h6>
                  </div>
                </div>
              </div>
              
            </div>
            
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Recent Tickets</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th> Name </th>
                            <th> Email </th>
                            {{-- <th> Status </th> --}}
                            <th> Time </th>
                            <th> Open </th>
                          </tr>
                        </thead>
                        <tbody>

                          @foreach ($requests as $request)
                          <tr>
                            <td>
                              <img src="../assets2/images/faces/user.png" class="me-2" alt="image">
                              {{ $request->name }}
                            </td>
                            <td> {{ $request->email }}</td>
                            <td>{{ $request->created_at->format('d M Y, h:i A') }} </td>
                            <td>
                              {{-- <label class="badge badge-gradient-success">View</label> --}}
                              <a href="{{ route('admin.application.show', $request->id) }}" class="badge badge-gradient-success" style="text-decoration: none">View</a>
                            </td>
                          </tr>
                              
                          @endforeach
                          
                         
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
         
          @include('admin.layouts.footer')
        