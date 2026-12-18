<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Pendapatan 12 bulan terakhir';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $start = now()->startOfMonth()->subMonths(11);
        $rows = Order::where('status', Order::STATUS_PAID)
            ->where('paid_at', '>=', $start)
            ->get(['paid_at', 'total'])
            ->groupBy(fn ($o) => $o->paid_at->format('Y-m'))
            ->map->sum('total');

        $labels = [];
        $values = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = $month->locale('id')->translatedFormat('M y');
            $values[] = (int) ($rows[$month->format('Y-m')] ?? 0);
        }

        return [
            'datasets' => [[
                'label' => 'Pendapatan (Rp)',
                'data' => $values,
                'backgroundColor' => '#e11d48',
                'borderColor' => '#e11d48',
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
