<x-app-layout>
     <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>Company</h4>
                    <a class="btn btn-success" href="{{route("admin.category.create")}}">Add new</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th class="text-center">
                              SN
                            </th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                            <tr>
                                <td>{{$category->id}}</td>
                                <td>{{$category->title}}</td>
                                <td>{{$category->slug}}</td>
                               <td class="flex items-center gap-3"><a href="{{route("admin.category.edit",$category->id)}}" class="hover:cursor-pointer text-blue-800"><i class="fa-solid fa-pen-to-square"></i>Edit</a>
                                <form action="{{route("admin.category.destroy",$category->id)}}" method="post">
                                    @csrf
                                    @method("delete");
                                    <div class="text-red-700 mb-3">
                                        <i class="fa-solid fa-trash"></i>
                                        <input type="submit" value="Delete">
                                    </div>
                                </form>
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
</x-app-layout>
