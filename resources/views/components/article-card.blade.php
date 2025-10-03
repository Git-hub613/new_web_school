 @props(['articles'])
<a href="{{route("article",$articles->slug)}}" class="flex gap-2 shadow-md hover:shadow-xl">
                 <div>
                    <img class="w-[170px] h-[90px] object-cover rounded-l-md" src="{{asset($articles->image)}}" alt="{{$articles->title}}">
                 </div>
                 <div>
                    <h1 class="line-clamp-2 w-[200px] object-cover text-xl font-light">{{$articles->title}}</h1>
                    <p class="font-bold">{{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from($articles->created_at)->toNepaliDate()}}</p>
                 </div>   </a>
