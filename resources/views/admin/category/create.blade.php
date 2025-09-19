<x-app-layout>
    <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>category</h4>
                    <a href="{{route('admin.category.index')}}" class="btn btn-success">Go Back</a>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.category.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-2 gap-5">
                            <div class="my-2">
                                <label class="font-medium" for="title">Title</label>
                                <input type="text" id="title" name="title" class="form-control rounded-md" value="{{old("title")}}">
                                @error('title')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label class="font-medium" for="slug">Slug</label>
                                <input type="text" id="slug" name="slug" class="form-control rounded-md" value="{{old("slug")}}">
                                @error('slug')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                        </div>
                        <input type="submit" value="save record" class="btn btn-primary">
                    </form>
                  </div>
                </div>
              </div>
            </div>
</x-app-layout>
