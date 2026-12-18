<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\Plan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RevenueReport extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Laporan pendapatan';

    protected static ?string $title = 'Laporan Pendapatan';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.revenue-report';

    public ?array $filters = [];

    public function mount(): void
    {
        $this->form->fill([
            'from' => now()->startOfMonth()->toDateString(),
            'until' => now()->toDateString(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->statePath('filters')->columns(2)->schema([
            DatePicker::make('from')->label('Dari')->required()->live(),
            DatePicker::make('until')->label('Sampai')->required()->live(),
        ]);
    }

    protected function range(): array
    {
        return [
            Carbon::parse($this->filters['from'] ?? now()->startOfMonth())->startOfDay(),
            Carbon::parse($this->filters['until'] ?? now())->endOfDay(),
        ];
    }

    protected function paidQuery()
    {
        [$from, $until] = $this->range();

        return Order::where('status', Order::STATUS_PAID)->whereBetween('paid_at', [$from, $until]);
    }

    public function getViewData(): array
    {
        $orders = $this->paidQuery()->with('plan', 'voucher')->get();

        return [
            'gross' => $orders->sum('subtotal'),
            'discount' => $orders->sum('discount'),
            'net' => $orders->sum('total'),
            'count' => $orders->count(),
            'byPlan' => Plan::orderBy('sort')->get()->map(fn ($p) => [
                'name' => $p->name,
                'count' => $orders->where('plan_id', $p->id)->count(),
                'total' => $orders->where('plan_id', $p->id)->sum('total'),
            ]),
            'byDay' => $orders->groupBy(fn ($o) => $o->paid_at->toDateString())->map(fn ($g) => ['count' => $g->count(), 'total' => $g->sum('total')])->sortKeysDesc(),
            'byVoucher' => $orders->whereNotNull('voucher_id')->groupBy(fn ($o) => $o->voucher->code)->map(fn ($g) => ['count' => $g->count(), 'discount' => $g->sum('discount')]),
        ];
    }

    public function export(): StreamedResponse
    {
        $orders = $this->paidQuery()->with('plan', 'user', 'voucher')->orderBy('paid_at')->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal bayar', 'No. order', 'Klien', 'Paket', 'Subtotal', 'Diskon', 'Total', 'Voucher', 'Metode']);
            foreach ($orders as $o) {
                fputcsv($out, [$o->paid_at->format('Y-m-d H:i'), $o->number, $o->user->email, $o->plan->name, $o->subtotal, $o->discount, $o->total, $o->voucher?->code, $o->payment_type]);
            }
            fclose($out);
        }, 'laporan-pendapatan-'.now()->format('Ymd').'.csv');
    }
}
