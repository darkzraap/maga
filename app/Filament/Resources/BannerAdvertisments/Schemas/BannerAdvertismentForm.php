<?php

namespace App\Filament\Resources\BannerAdvertisments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BannerAdvertismentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('link')
                    ->required(),
                TextInput::make('type')
                    ->required(),
                FileUpload::make('thumbnail')
                    ->disk('public')
                    ->directory('banneradvertisment')
                    ->image()
                    ->required(),
                Select::make('is_active')
                    ->options(['active' => 'Active', 'not_active' => 'Not active'])
                    ->default('not_active')
                    ->required(),
            ]);
    }
}
