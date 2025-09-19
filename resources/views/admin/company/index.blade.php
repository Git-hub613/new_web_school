<x-app-layout>
     <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>Company</h4>
                   @if (!$company)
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
                            @if ($company)
                            <tr>
                                <td>{{$company->id}}</td>
                                <td>{{$company->name}}</td>
                                <td>{{$company->email}}</td>
                                <td>{{$company->phone}}</td>
                               <td> <img class="w-20" src="/{{$company->logo}}" alt="{{$company->name}}"></td>
                               <td class="flex items-center gap-4"><a href="{{route("admin.company.edit",$company->id)}}" class="hover:cursor-pointer text-blue-700"><i class="fa-solid fa-pen-to-square"></i>Edit</a>
                                <form action="{{route("admin.company.destroy",$company->id)}}" method="post">
                                    @csrf
                                    @method("delete");
                                    <div class="text-red-700 mb-3">
                                        <i class="fa-solid fa-trash"></i>
                                        <input type="submit" value="Delete">
                                        </div>
                                </form>
                            </td>
                            </tr>
                            @endif
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
</x-app-layout>
