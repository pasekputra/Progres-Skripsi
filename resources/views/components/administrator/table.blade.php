{{-- Pemakaian:
<x-administrator.table>
    <x-slot:head><th class="px-4 py-3">Nama</th></x-slot:head>
    <tr><td class="px-4 py-3">...</td></tr>
</x-administrator.table>

Tabel dengan banyak kolom: beri lebar minimum agar di HP bisa digeser ke samping
(bukan menyempit sampai teksnya patah-patah):
<x-administrator.table min="min-w-[760px]"> ... </x-administrator.table>
--}}
@props(['min' => 'min-w-full'])

<div class="overflow-hidden rounded-xl border border-orange-100 bg-white shadow-sm">
    @if ($min !== 'min-w-full')
        <p class="border-b border-orange-100 bg-orange-50/60 px-4 py-1.5 text-[11px] text-orange-700 lg:hidden">Geser ke samping untuk melihat kolom lainnya &rarr;</p>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full {{ $min }} divide-y divide-orange-100 text-left text-sm">
            @isset($head)
                <thead class="bg-orange-50 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    <tr>{{ $head }}</tr>
                </thead>
            @endisset
            <tbody class="divide-y divide-gray-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>