<?php

namespace App\Filament\Resources\Assets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('asset_tag'),
                TextInput::make('serial_number')
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('location_id')
                    ->relationship('location', 'name')
                    ->required(),
                Select::make('employee_id')
                    ->relationship('employee', 'name'),
                TextInput::make('name'),
                TextInput::make('brand'),
                TextInput::make('model'),
                Select::make('status')
                    ->options([
            'available' => 'Available',
            'assigned' => 'Assigned',
            'maintenance' => 'Maintenance',
            'broken' => 'Broken',
        ])
                    ->default('available')
                    ->required(),
                DateTimePicker::make('last_seen_at'),
                TextInput::make('hardware_specs'),
            ]);
    }
}
