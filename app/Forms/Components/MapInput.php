<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Field;

class MapInput extends Field
{
    protected string $view = 'forms.components.map-input';
    public function getValue(): string {
        $value = parent::getValue();
        return $value;
    }
}
