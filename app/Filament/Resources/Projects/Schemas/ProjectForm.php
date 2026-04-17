<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('project_title')
                    ->required(),
                TextInput::make('project_type'),
                TextInput::make('client_name'),
                TextInput::make('role'),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                Toggle::make('is_ongoing')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('technologies')
                    ->columnSpanFull(),
                TextInput::make('project_url')
                    ->url(),
                TextInput::make('github_url')
                    ->url(),
                TextInput::make('thumbnail'),
            ]);
    }
}
