<x-filament-panels::page>
    @php $idr = fn ($n) => 'Rp'.number_format((int) $n, 0, ',', '.'); @endphp

    <x-filament::section>
        <div class="flex flex-wrap items-end gap-4">
            <div class="flex-1">{{ $this->form }}</div>
            <x-filament::button wire:click="export" icon="heroicon-o-arrow-down-tray" color="gray">Ekspor CSV</x-filament::button>
        </div>
    </x-filament::section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem">
        @foreach ([['Order lunas', $count], ['Penjualan kotor', $idr($gross)], ['Diskon voucher', $idr($discount)], ['Pendapatan bersih', $idr($net)]] as [$label, $value])
            <x-filament::section>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold">{{ $value }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem">
        <x-filament::section heading="Per paket">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500"><th class="py-1">Paket</th><th>Order</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                    @foreach ($byPlan as $row)
                        <tr class="border-t border-gray-100 dark:border-white/10"><td class="py-2">{{ $row['name'] }}</td><td>{{ $row['count'] }}</td><td class="text-right">{{ $idr($row['total']) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </x-filament::section>
        <x-filament::section heading="Pemakaian voucher">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500"><th class="py-1">Kode</th><th>Dipakai</th><th class="text-right">Total diskon</th></tr></thead>
                <tbody>
                    @forelse ($byVoucher as $code => $row)
                        <tr class="border-t border-gray-100 dark:border-white/10"><td class="py-2 font-mono">{{ $code }}</td><td>{{ $row['count'] }}</td><td class="text-right">{{ $idr($row['discount']) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-center text-gray-500">Tidak ada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-filament::section>
    </div>

    <x-filament::section heading="Harian">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-gray-500"><th class="py-1">Tanggal</th><th>Order</th><th class="text-right">Pendapatan</th></tr></thead>
            <tbody>
                @forelse ($byDay as $day => $row)
                    <tr class="border-t border-gray-100 dark:border-white/10"><td class="py-2">{{ \Illuminate\Support\Carbon::parse($day)->translatedFormat('d M Y') }}</td><td>{{ $row['count'] }}</td><td class="text-right">{{ $idr($row['total']) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-filament::section>
</x-filament-panels::page>
