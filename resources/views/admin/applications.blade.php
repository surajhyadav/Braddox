
      @include('admin.layouts.header')
       
        
        @include('admin.layouts.sidebar')

        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            
            
            
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Total Applications</h4>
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

                          @foreach ($applications as $request)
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
        