<x-layout>
    <section class="my-10">
        <div class="container grid grid-cols-3">
            <a href="{{route("article",$latest_article->slug)}}" class="col-span-2">
                <div>
                    <img class="w-[1000px] h-[500px]" src="{{asset($latest_article->image)}}" alt="{{$latest_article->slug}}">
                </div>
                <div>
                    <h1 class="text-3xl font-semibold my-2">{{$latest_article->title}}</h1>
                    <p class="text-xl font-medium">{{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from($latest_article->created_at)->toNepaliDate()}}</p>
                </div>
            </a>
            <div class="">
                 <div class="col-span-1 ml-4 space-y-5">
                <div>
                        <h1 class="text-xl font-semibold text-[var(--primary-light)] border-l-4 border-[var(--primary-light)] p-2 bg-[var(--background-primary)]">ट्रेन्डिङ</h1>
                 </div>
                 <div>
                 </div>
                @foreach ($tranding_article as $article)
                <x-article-card :articles="$article" />
                @endforeach
            </div>
            </div>
        </div>
        <div class="container grid grid-cols-3">
           <div class="flex col-span-2 my-3 gap-6">
            @foreach ($latest_articles as $articles)
           <x-article-card :articles="$articles" />
           @endforeach
           </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div>
             @foreach ($categories as $category)
             <div>
                <h1 class="text-3xl scroll-me-96 font-semibold text-[var(--primary-light)]">{{$category->title}}</h1>
                <img class="w-[100px] object-cover" src="https://jawaaf.com/frontend/images/redline.png" alt="jawaaf-image">
             </div>
             <div class="grid grid-cols-3 gap-8">
                <div>
                    <x-first-card :first="$first_article" />
                </div>
                @foreach ($category->articles as $article)
              <div>
                <x-article-card :articles="$article" />
             </div>
             @endforeach
             </div>
             @endforeach
            </div>
        </div>
    </section>
</x-layout>
