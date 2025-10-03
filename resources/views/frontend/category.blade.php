<x-layout>
    <section>
        <div class="container">
            <h1 class="mt-10 text-2xl font-semibold text-[var(--primary-light)]">{{$category->title}}</h1>
        </div>
 <div class="grid grid-cols-3 container space-y-5">
    @foreach ($category->articles as $article)
    <div class="col-span-2 flex gap-3 border rounded-md hover:shadow-lg">
     <div>
        <a href="{{route("article",$article->title)}}"> <img class="w-[800px] rounded-l-lg h-[290px] object-cover" src="{{asset($article->image)}}" alt="{{$article->slug}}"></a>
     </div>
     <div class="space-y-4">
      <h1 class="text-3xl font-semibold w-[500px] object-cover">{{$article->title}}</h1>
      <div class="text-1xl font-medium line-clamp-2 w-[500px] object-cover">{!! $article->content !!}</div>
      <div class="flex items-center gap-4">
       <div class="flex items-center gap-1">
         <i class="fa-solid fa-calendar-days"></i>
        <p>
                {{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from($article->created_at)->toNepaliDate()}}
        </p>
       </div>
       <div class="flex items-center gap-1">
        <i class="fa-solid fa-street-view"></i>
        <p>{{$article->views}} पटक पढिएको</p>
       </div>
      </div>
      <div>
        <a href="{{route("article",$article->slug)}}" class="flex mt-4 ml-4 items-center gap-1 text-[var(--primary-light)]">
            <i class="fa-regular fa-hand-pointer"></i>
            <h2>पुरा पढ्नुहोस् </h2>
        </a>
      </div>
     </div>
    </div>

    @endforeach
 </div>
    </section>
</x-layout>
