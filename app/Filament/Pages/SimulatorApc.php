<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class SimulatorApc extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';
    protected static ?string $navigationGroup = 'Persidangan PPSM & APC';
    protected static ?string $navigationLabel = 'Simulator Saringan APC (Vue.js)';
    protected static ?string $title = 'Simulator & Kalkulator Saringan APC';
    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    protected static string $view = 'filament.pages.simulator-apc';
}
