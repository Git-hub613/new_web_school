<x-layout>
    <section class="mt-8">
        <div class="container grid grid-cols-3 ">
            <div class="col-span-2 space-y-6">
                <div class="space-y-6">
                    <div class="flex items-center gap-2 ">
                        <div class="flex items-center gap-1">
                            <i class="fa-solid fa-calendar-days"></i>
                    <p> प्रकाशित मितिः {{Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from(now())->toNepaliDate()}}</p>
                        </div>
                   <div class="flex items-center gap-1">
                     <span>|</span>
                    <i class="fa-solid fa-street-view"></i>
                    <p> {{$article->views}} पटक पढिएको </p>
                   </div>
                    </div>
                    <div>
                        <h1 class="text-3xl font-semibold">{{$article->title}}</h1>
                    </div>
                </div>
                <div>
                    <img src="{{asset($article->image)}}" alt="{{$article->slug}}">
                </div>
                <div class="text-2xl font-medium">
                    {!!$article->content!!}
                </div>
            </div>
            <div>
                <div class="fb-page" data-href="https://www.facebook.com/roshan.sardar.722837" data-tabs="" data-width="" data-height="" data-small-header="false" data-adapt-container-width="false" data-hide-cover="false" data-show-facepile="false"></div>
            </div>
        </div>
    </section>
</x-layout>
