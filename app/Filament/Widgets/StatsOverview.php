<?php

namespace App\Filament\Widgets;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $idr = fn ($n) => 'Rp'.number_format((int) $n, 0, ',', '.');
        $paid = Order::where('status', Order::STATUS_PAID);

        $trend = collect(range(6, 0))->map(fn ($d) => (int) Order::where('status', 'paid')->whereDate('paid_at', now()->subDays($d))->sum('total'))->all();

        return [
            Stat::make('Pendapatan bulan ini', $idr((clone $paid)->where('paid_at', '>=', now()->startOfMonth())->sum('total')))
                ->description('Total: '.$idr((clone $paid)->sum('total')))
                ->chart($trend)->color('success'),
            Stat::make('Order lunas', (clone $paid)->count())
                ->description(Order::where('status', 'pending')->count().' menunggu pembayaran'),
            Stat::make('Undangan live', Invitation::where('status', 'published')->where('active_until', '>', now())->count())
                ->description(Invitation::count().' total undangan'),
            Stat::make('Klien', User::where('role', 'client')->count())
                ->description(User::where('role', 'client')->where('created_at', '>=', now()->subDays(7))->count().' baru minggu ini'),
        ];
    }
}
