<x-app-layout>
    <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>article update</h4>
                    <a href="{{route('admin.article.index')}}" class="btn btn-success">Go Back</a>
                  </div>
                  <div class="card-body">
                    <form action="{{route("admin.article.update",$article->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method("PATCH");
                        <div class="form-group">
                      <label for="categories">Categories</label>
                      <select class="form-control select2" name="categories[]" id="categories" multiple="">
                        @foreach ($categories as $category)
                        <option value="{{$category->id}}" {{$article->categories->contains($category->id)? "selected" : ""}}>{{$category->title}}</option>
                        @endforeach
                      </select>
                     </div>
                           <div class="grid grid-cols-2 gap-7">
                            <div class="my-2">
                                <label class="font-medium" for="title"></label>
                                <input type="text" id="title" name="title" class="form-control rounded-md" value="{{$article->title}}">
                                @error('title')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label class="font-medium" for="slug">Slug</label>
                                <input type="text" id="slug" name="slug" class="form-control rounded-md" value="{{$article->slug}}">
                                @error('slug')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                           </div>
                           <div>
                             <div class="my-2">
                                <label for="content">content</label>
                               <textarea name="content" id="content" class="form-control summernote">{{$article->content}}</textarea>
                                @error('content')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label for="meta_keywords">
                                    Meta_keywords
                                </label>
                                <input type="text" id="meta_keywords" name="meta_keywords" value="{{$article->meta_keywords}}" class="form-control rounded-md">
                                @error('meta_keywords')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label for="meta_description">Meta_description</label>
                                <input type="text" id="meta_description" name="meta_description" value="{{$article->meta_description}}" class="form-control rounded-md">
                                @error('meta_description')
                                    <span class="text-red-700">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="my-2">
                                <label for="image">upload Image</label>
                            <input type="file" onchange="document.querySelector('#upload-image').src=window.URL.createObjectURL(this.files[0])" name="image" id="image" class="form-control border rounded-md">
                            <img src="/{{$article->image}}" id="upload-image" class="w-28" alt="image-logo">
                            </div>
                           </div>
                        <input type="submit" value="save record" class="btn btn-primary">
                    </form>
                  </div>
                </div>
              </div>
            </div>
</x-app-layout>
