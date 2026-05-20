<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Component;

class Leaderboard extends Component
{
    public string $category;

    public string $boardName;
    public string $tableName;

    public string $timeframe = 'alltime';

    public string $view;

    public function setTimeframe(string $timeframe): void
    {
        $this->timeframe = $timeframe;
        $this->dispatch('pg:eventRefresh-' . $this->tableName);
    }

    public function isTimeframe(string $timeframe): bool
    {
        return $this->timeframe === $timeframe;
    }

    public function setTableName(string $tableName): void {
        $this->tableName = $tableName;
    }

    public function isTableName(string $tableName): bool
    {
        return $this->tableName === $tableName;
    }

    public function setTableAndBoard(string $tableName, string $boardName): void
    {
        $this->tableName = $tableName;
        $this->boardName = $boardName;
    }

    public function render(): View
    {
        return view($this->view);
    }
}
