
      @include('admin.layouts.header')
       
        
        @include('admin.layouts.sidebar')

        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
           
            <button class="btn btn-primary" onclick="exportTableToExcel('myTable', 'braddox_data')">Download Excel</button>
            <div class="row mt-3">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">All Applications</h4>
                    
                    <div class="table-responsive">
                          <table id="myTable" class="table" border="1">
                          <tbody>
                          <tr>
                          <th>Sr No.</th>
                           <th>Name</th> 
                           <th>Email</th> 
                           <th>Phone Number</th> 
                           <th>Experience</th> 
                           <th>Job Category</th> 
                           <th>Position</th> 
                           <th>Reference code</th> 
                           <th>Resume/CV Link</th> 
                           <th>Video Link</th>
                           <th>Date & Time </th>
                          </tr>
                        </thead>
                        <tbody>

                          @foreach ($data as $key => $data)
                          <tr>
                            <td>{{$key+1}}</td>
                            <td>
                              {{ $data->name }}                  
                               </td>
                            <td> {{ $data->email }}</td>
                            <td> {{ $data->contact }}</td>           
                            <td> {{ $data->experience }}</td>
                            <td> {{ $data->job_category }}</td>
                            <td> {{ $data->position }}</td>                   
                            <td> {{ $data->reference_code }}</td>
                            <td> {{ $data->cv }}</td>
                            <td> {{ $data->video }}</td>
                           <td>{{ $data->created_at->format('d M Y, h:i A') }} </td>
                            
                            {{-- <td>
                             
                              <a href="{{ route('admin.application.show', $data->id) }}" class="badge badge-gradient-success" style="text-decoration: none">View</a>
                            </td> --}}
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

           <script>
                function exportTableToExcel(tableID, filename = '') {
                    const dataType = 'application/vnd.ms-excel';
                    const tableSelect = document.getElementById(tableID);
                    const tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
                    
                    // Specify filename
                    filename = filename ? filename + '.xls' : 'excel_data.xls';
                    
                    // Create download link element
                    const downloadLink = document.createElement("a");
                    document.body.appendChild(downloadLink);
                    
                    if (navigator.msSaveOrOpenBlob) {
                        // For IE
                        const blob = new Blob(['\ufeff', tableHTML], { type: dataType });
                        navigator.msSaveOrOpenBlob(blob, filename);
                    } else {
                        // For other browsers
                        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
                        downloadLink.download = filename;
                        downloadLink.click();
                    }
                }
            </script>
         
          @include('admin.layouts.footer')
        