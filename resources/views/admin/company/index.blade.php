<x-app-layout>
     <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>Company</h4>
                   @if (!$companies)
                    <a class="btn btn-success" href="{{route("admin.company.create")}}">Add</a>
                   @endif
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th class="text-center">
                              SN
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>logo</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @if ($companies)
                                <td>{{$companies->id}}</td>
                                <td>{{$companies->name}}</td>
                                <td>{{$companies->email}}</td>
                                <td>{{$companies->phone}}</td>
                               <td> <img class="w-20" src="/{{$companies->logo}}" alt="{{$companies->name}}"></td>
                               <td><a href="{{route("admin.company.edit",$companies->id)}}" class="hover:cursor-pointer">Edit</a></td>
                                @endif
                            </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
</x-app-layout>
