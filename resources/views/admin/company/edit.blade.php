<x-app-layout>
    <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h4>Company</h4>
                    <a href="{{route('admin.company.index')}}" class="btn btn-success">Go Back</a>
                  </div>
                  <div class="card-body">
                    <form action="{{route("admin.company.update",$company->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-2 gap-5">
                            <div class="my-2">
                                <label class="font-medium" for="name">Enter Your Name</label>
                                <input type="text" id="name" name="name" class="form-control rounded-md" value="{{$company->name}}">
                                @error('name')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label class="font-medium" for="email">Enter Your Email</label>
                                <input type="email" id="email" name="email" class="form-control rounded-md" value="{{$company->email}}">
                                @error('email')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control rounded-md" value="{{$company->phone}}">
                                @error('phone')
                                <span class="text-red-700">{{$message}}</span>

                                @enderror
                            </div>
                            <div class="my-2">
                                <label for="facebook">facebook</label>
                                <input type="text" id="facebook" name="facebook" class="form-control rounded-md">
                            </div>
                            <div class="my-2">
                                <label for="instagram">Instagram</label>
                                <input type="text" id="instagram" name="instagram" class="form-control rounded-md">
                            </div>
                            <div class="my-2">
                                <label for="logo">upload Image</label>
                            <input type="file" onchange="document.querySelector('#output').src=window.URL.createObjectURL(this.files[0])" name="logo" id="logo" class="form-control border rounded-md">
                            <img class="w-20" id="output" src="/{{$company->logo}}" alt="{{$company->name}}">
                            @error('image')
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
