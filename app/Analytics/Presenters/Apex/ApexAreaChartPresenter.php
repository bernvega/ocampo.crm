<?php

namespace App\Analytics\Presenters\Apex;

use App\Analytics\DTOs\Charts\ChartDTO;
use App\Analytics\Presenters\Contracts\ChartPresenter;

class ApexAreaChartPresenter implements ChartPresenter
{
    public function present(ChartDTO $chart): array
    {
        $categories = $this->buildCategories($chart);

        $series = $this->buildSeries($chart);

        return [

            'categories' => $categories,

            'series' => $series

        ];
    }

    private function buildCategories(ChartDTO $chart): array {

        $series = $chart->series->first();

        if (!$series) {
            return [];
        }

        return $series->points
            ->map(fn($point) => [
                'label' => $point->label,
                'tooltip' => $point->tooltip
            ])
            ->values()
            ->toArray();            
    }

    private function buildSeries(ChartDTO $chart): array {

        return $chart->series
            ->map(function ($series) {
                return [
                    'name' => $series->name,
                    'data' => $series->points
                        ->pluck('value')
                        ->values()
                        ->toArray()
                ];

            })
            ->values()
            ->toArray();
    }

    private function buildValues(ChartDTO $chart): array {

        return $chart->series
            ->map(function ($series) {
                return [
                    'name' => $series->name,
                    'data' => $series->points
                        ->pluck('value')
                        ->values()
                        ->toArray()
                ];

            })
            ->values()
            ->toArray();
    }


}