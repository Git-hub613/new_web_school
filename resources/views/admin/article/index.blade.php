<x-app-layout>
     <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>Articles</h4>
                    <a class="btn btn-success" href="{{route("admin.article.create")}}">Add new</a>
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
                            <th>Views</th>
                            <th>Status</th>
                            <th>image</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            @if ($articles)
                            @foreach ($articles as $i => $article )
                             <tr>
                                <td>{{++$i}}</td>
                                <td>{{$article->title}}</td>
                                <td>{{$article->views}}</td>
                                <td>{{$article->status}}</td>
                               <td> <img class="w-40" src="/{{$article->image}}" alt="image_name"></td>
                               <td class="flex items-center gap-4"><a href="{{route("admin.article.edit",$article->id)}}" class="hover:cursor-pointer text-blue-700"><i class="fa-solid fa-pen-to-square"></i>Edit</a>
                                <form action="{{route("admin.article.destroy",$article->id)}}" method="post">
                                    @csrf
                                    @method("Delete");
                                    <div class="text-red-700 mb-3">
                                        <i class="fa-solid fa-trash"></i>
                                        <input type="submit" value="Delete">
                                        </div>
                                </form>
                            </td>
                            </tr>
                            @endforeach

                            @endif
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
</x-app-layout>
