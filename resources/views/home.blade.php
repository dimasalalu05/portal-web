<x-layouts.layout>
    <div class="lg:col-span-2">
        <x-sections.sorotan-hari-ini :posts="$pilihanRedaksi" />
    </div>

    <div class="lg:col-span-1">
        <x-sections.pilihan-redaksi :posts="$pilihanRedaksi" />
    </div>
</x-layouts.layout>
