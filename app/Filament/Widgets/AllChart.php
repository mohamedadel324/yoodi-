<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Inventory;
class AllChart extends ChartWidget
{
    protected static ?string $heading = 'المخزون';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '500px';


    public function getColumns(): int | string | array
{
    return [
        'md' => 4,
        'xl' => 5,
    ];
}
    protected function getData(): array
    {
        $inventory = Inventory::all();
        $data = [];
        $labels = [];

        foreach ($inventory as $item) {
            $data[] = $item->quantity; // Assuming 'quantity' is a field in the Inventory model
            $labels[] = $item->name; // Assuming 'name' is a field in the Inventory model
        }

        return [
            'datasets' => [
                [
                    'label' => 'المخزون',
                    'data' => $data,
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#9BD0F5',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
