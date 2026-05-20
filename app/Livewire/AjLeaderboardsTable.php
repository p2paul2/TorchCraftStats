<?php

namespace App\Livewire;

use App\Helpers\PowerGridThemes\DaisyUIMod;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Reactive;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

class AjLeaderboardsTable extends PowerGridComponent
{

    public string $sortField = 'value';
    public string $sortDirection = 'desc';

    #[Reactive]
    public string $timeframe;

    #[Reactive]
    public string $name;
    public string $connectionName;

    #[Reactive]
    public string $dbTableName;

    public function customThemeClass(): ?string
    {
        return DaisyUIMod::class;
    }

    public function setUp(): array
    {
        return [
            Powergrid::header()->showSearchInput(),
            Powergrid::footer()
                ->showPerPage(perPageValues: [10, 25, 50, 100])
                ->showRecordCount(),
        ];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('rank', function ($item) {
                if ($item->rank <= 3) {
                    $color = $item->rank == 1 ? 'rgb(255,196,0)' : ($item->rank == 2 ? 'rgb(92,95,110)' : 'rgb(151, 121, 108)');

                    return '<span class="inline-block rounded box-border border-transparent text-white transition-all shadow-sm align-top py-1" style="background-color: '.$color.'; min-width: 1.75rem; height: 1.75rem;">
                                    <b>' . $item->rank . '</b>
                                </span>';
                }
                return '<span class="text-base align-middle py-1" style="min-width: 1.75rem; height: 1.75rem;">'.$item->rank.'</span>';
            })
            ->add('id')
            ->add('namecache', function ($item) {
                return "<span class='inline-flex items-center gap-2 justify-center'>
                <img class='w-8 h-8 rounded-full object-cover object-center' alt='player head' src='https://minotar.net/avatar/{$item->id}' />
                <span class='leading-none'>{$item->namecache}</span>
            </span>";
            })
            ->add('value')
            ->add('value_formatted', fn ($model) => is_numeric($model->value) ? number_format(floatval($model->value)) : $model->value);
    }

    public function columns(): array
    {
        return [
            Column::make('Rank', 'rank')
                ->headerAttribute('text-center')
                ->bodyAttribute('text-center'),

            Column::make('Player', 'namecache', 'namecache')
                ->searchable()
                ->sortable()
                ->headerAttribute('text-center')
                ->bodyAttribute('text-center'),

            Column::make('Amount', 'value_formatted', 'value')
                ->searchable()
                ->sortable()
                ->headerAttribute('text-center')
                ->bodyAttribute('text-center'),
        ];
    }

    public function datasource(): ?Builder
    {
        $columns = match ($this->timeframe) {
            'weekly' => 'id, namecache, weekly_delta as value, ROW_NUMBER() OVER(ORDER BY value DESC) as rank',
            'monthly' => 'id, namecache, monthly_delta as value, ROW_NUMBER() OVER(ORDER BY value DESC) as rank',
            default => 'id, namecache, value, ROW_NUMBER() OVER(ORDER BY value DESC) as rank',
        };
        return DB::connection($this->connectionName)->table($this->dbTableName)->selectRaw($columns);
    }
}
