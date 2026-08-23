<?php

namespace App\Filament\Widgets;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Trip;
use Filament\Widgets\ChartWidget;

class StatisticsChart extends ChartWidget
{
    protected ?string $heading = 'System Statistics';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Count',
                    'data' => [
                        Admin::count(),
                        Customer::count(),
                        Driver::count(),
                        Trip::count(),
                    ],
                    'backgroundColor' => [
                        '#6366f1',
                        '#f59e0b',
                        '#22c55e',
                        '#ef4444',
                    ],
                ],
            ],

            'labels' => [
                'Admins',
                'Customers',
                'Drivers',
                'Trips',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
    protected function getMaxHeight(): ?string
    {
        return '275px';
    }
}
