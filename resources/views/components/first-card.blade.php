 @props(['first'])
<a href="{{route("article",$first->slug)}}" class="flex gap-2 shadow-md hover:shadow-xl">
                 <div>
                    <img class="w-[400px] h-[200px] object-cover rounded-l-md" src="{{asset($first->image)}}" alt="{{$first->title}}">
                 </div>
                 <div>
                    <h1 class="line-clamp-2 w-[200px] object-cover text-xl font-light">{{$first->title}}</h1>
                    <p class="font-bold">{{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from($first->created_at)->toNepaliDate()}}</p>
                 </div>   </a>
