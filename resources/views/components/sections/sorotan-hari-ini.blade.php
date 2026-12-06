{{-- Wrapping Section For Sorotan Hari Ini --}}
<section class="">
    {{-- Header Section --}}
    <div class="text-[#C52E2B] text-xs font-bold mt-3 mb-3">
        <a href="#">SOROTAN HARI INI</a>
    </div>

    {{-- Hot News --}}
    <div>
        @foreach ($posts as $index => $post)
            @if ($index === 0)
                <x-news.news-card-large :post="$post" titleSize="xl" :showName="true" :showCategory="false"
                    :showExcerpt="true" />
            @endif
        @endforeach

    </div>
</section>
