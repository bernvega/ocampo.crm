<?php

namespace App\Analytics\Presenters\Apex;

use App\Analytics\DTOs\BucketAdvisorActivityDTO;
use Illuminate\Support\Collection;

/**
 * Convierte la actividad por asesor en el payload que consume ApexCharts.
 *
 * No implementa ChartPresenter porque ese contrato está pensado para series
 * temporales (puntos con fecha); aquí el eje categórico son los asesores.
 */
class ApexStackedBarChartPresenter
{
    /**
     * @param  Collection<int, BucketAdvisorActivityDTO>  $activity
     * @return array{categories: array<int, array<string, int|string>>, series: array<int, array<string, array<int>|string>>, meta: array<string, int>}
     */
    public function present(Collection $activity): array
    {
        $advisors = $this->sortAdvisors($activity);

        $categories = [];
        $workedAccounts = [];
        $remainingManagements = [];

        foreach ($advisors as $advisor) {
            $remaining = max($advisor->managements - $advisor->workedAccounts, 0);

            $categories[] = [
                'label' => $advisor->name,
                'workedAccounts' => $advisor->workedAccounts,
                'managements' => $advisor->managements,
                'remainingManagements' => $remaining,
            ];

            $workedAccounts[] = $advisor->workedAccounts;
            $remainingManagements[] = $remaining;
        }

        return [
            'categories' => $categories,

            'series' => [
                [
                    'name' => 'Cuentas trabajadas',
                    'data' => $workedAccounts,
                ],
                [
                    'name' => 'Gestiones restantes',
                    'data' => $remainingManagements,
                ],
            ],

            // Totales de todos los asesores, no solo de los ejes visibles.
            'meta' => [
                'totalWorkedAccounts' => (int) $activity->sum('workedAccounts'),
                'totalManagements' => (int) $activity->sum('managements'),
            ],
        ];
    }

    /**
     * @param  Collection<int, BucketAdvisorActivityDTO>  $activity
     * @return Collection<int, BucketAdvisorActivityDTO>
     */
    private function sortAdvisors(Collection $activity): Collection
    {
        return $activity
            ->sortBy([
                ['managements', 'desc'],
                ['workedAccounts', 'desc'],
            ])
            ->values();
    }
}
