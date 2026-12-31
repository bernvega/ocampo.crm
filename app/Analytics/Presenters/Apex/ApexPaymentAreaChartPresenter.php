<?php

namespace App\Analytics\Presenters\Apex;

use Illuminate\Support\Collection;

class ApexPaymentAreaChartPresenter
{
    /**
     * @param Collection<int, \App\Analytics\DTOs\BucketPaymentDayDTO> $payments
     */
    public function present(Collection $payments): array
    {
        return [
            'categories' => $payments->map(fn ($payment) => [
                'label' => $payment->date->format('d/m'),
                'tooltip' => $payment->date->format('d/m/Y'),
            ])->values()->toArray(),
            'series' => [[
                'name' => 'Pagos reales',
                'data' => $payments->pluck('amount')->values()->toArray(),
            ], [
                'name' => 'Cuotas programadas',
                'data' => $payments->pluck('scheduledAmount')->values()->toArray(),
            ]],
            'meta' => [
                'totalPayments' => (float) $payments->sum('amount'),
                'totalScheduled' => (float) $payments->sum('scheduledAmount'),
            ],
        ];
    }
}
