<?php

use App\Livewire\Leaderboard;
use App\Livewire\Leaderboards;
use Illuminate\Support\Facades\Route;

Route::get('/', Leaderboards::class)->name('index');
Route::get('/survival', Leaderboard::class)
    ->defaults('view', 'livewire.survival-leaderboard')
    ->defaults('boardName', 'Balance')
    ->defaults('tableName', 'ajlb_vault_eco_balance')
    ->name('survival');
Route::get('/skyblock', Leaderboard::class)
    ->defaults('view', 'livewire.skyblock-leaderboard')
    ->defaults('boardName', 'Balance')
    ->defaults('tableName', 'ajlb_vault_eco_balance')
    ->name('skyblock');
Route::get('/creative', Leaderboard::class)
    ->defaults('view', 'livewire.creative-leaderboard')
    ->defaults('boardName', 'Blocks Placed')
    ->defaults('tableName', 'ajlb_cmi_user_stats_blocksplaced')
    ->name('creative');
Route::get('/hardcore', Leaderboard::class)
    ->defaults('view', 'livewire.hardcore-leaderboard')
    ->defaults('boardName', 'Deaths')
    ->defaults('tableName', 'ajlb_statistic_deaths')
    ->name('hardcore');
