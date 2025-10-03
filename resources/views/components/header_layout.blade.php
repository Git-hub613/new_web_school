<header class="sticky top-0 z-40 bg-white">
    <div class="flex items-center container justify-between">
        <div>
            <img class="w-[100px] object-cover" src="{{asset($company->logo)}}" alt="logo">
        </div>
        <div>
            <h1 class="text-xl">
                {{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from(now())->toNepaliDate()}}
            </h1>
            <img class="w-[200px]" src="https://jawaaf.com/frontend/images/redline.png" alt="dot-image">
        </div>
    </div>
     <div class="bg-[var(--primary-light)] w-full h-[60px] flex items-center">
       <div class="container flex items-center justify-between">
         <div class="flex gap-5">
             <a class="text-white text-2xl font-medium hover:text-[red]" href="{{route("home")}}">गृहपृष्ठ</a>
        @foreach ($categories as $category)
        <a href="{{route("category",$category->slug)}}" class="text-white text-2xl font-medium hover:text-[red]">{{$category->title}}</a>

        @endforeach
        </div>
        <div class="flex items-center justify-between relative ">
            <input type="search" class="rounded-md" name="search" id="search" placeholder="search by editor"> <i class="fa-solid absolute text-black top-3 right-3 fa-magnifying-glass"></i>

        </div>
       </div>

    </div>
</header>
