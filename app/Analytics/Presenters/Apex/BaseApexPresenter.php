<?php

namespace App\Analytics\Presenters\Apex;

abstract class BaseApexPresenter
{
    protected function defaultOptions(): array
    {
        return [

            'chart' => [
                'toolbar' => [
                    'show' => false
                ],
                'zoom' => [
                    'enabled' => false
                ]
            ],

            'dataLabels' => [
                'enabled' => false
            ],

            'legend' => [
                'position' => 'top'
            ],

            'grid' => [
                'borderColor' => '#f1f5f9'
            ],

            'stroke' => [
                'curve' => 'smooth',
                'width' => 3
            ],

            'tooltip' => [
                'shared' => true
            ]

        ];
    }

    protected function mergeOptions(array $chart): array
    {
        return array_replace_recursive(
            $this->defaultOptions(),
            $chart
        );
    }
}