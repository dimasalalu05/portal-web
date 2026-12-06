{{-- Wrapping Section Pilihan Redaksi --}}
<section>

    <x-ui.underline margin='mt-[0%]' padding='pt-5' weight='border-b-2' />

    {{-- Header Section --}}
    <div class="flex justify-between mt-3">
        <h1 class="text-[#202321] text-[27px] font-bold">Pilihan Redaksi</h1>
        <a href="#" class="text-red-500 font-semibold mt-2 hover:underline">
            kurasi hari ini
        </a>
    </div>

    {{-- News List --}}
    <div class="flex flex-col">
        @foreach ($posts as $index => $post)
            @if ($index === 0)
                {{-- First News --}}
                <x-news.news-card-large :post="$post" titleSize="lg" :showCategory="true" />

                <x-ui.underline margin='mt-[0%]' padding='pt-5' weight="border-b-1" />
            @else
                {{-- Second News --}}
                <x-news.news-card-list :post="$post" titleSize="md" :showCategory="true" />

                <x-ui.underline margin='mt-[0%]' padding='pt-5' weight="border-b-1" />
            @endif
        @endforeach
    </div>
</section>
