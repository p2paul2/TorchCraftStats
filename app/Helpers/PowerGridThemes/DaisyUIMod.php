<?php

namespace App\Helpers\PowerGridThemes;

use PowerComponents\LivewirePowerGrid\Themes\DaisyUI;

class DaisyUIMod extends DaisyUI
{
    public string $name = 'daisyui';

    public function cols(): array
    {
        return [
            'div' => 'select-none flex justify-center items-center gap-1 !text-base-content',
        ];
    }
}
