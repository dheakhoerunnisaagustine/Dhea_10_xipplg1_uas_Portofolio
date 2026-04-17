<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class ProfilesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('user_id')
                    ->required()
                    ->numeric(),

                TextInput::make('username')
                    ->required(),

                // ✅ FOTO PROFILE (SUDAH DIPERBAIKI)
                FileUpload::make('photo_profile')
                    ->image()
                    ->directory('profile')
                    ->disk('public')
                    ->imagePreviewHeight('150')
                    ->loadingIndicatorPosition('left')
                    ->label('Foto Profile'),

                TextInput::make('short_bio'),

                TextArea::make('professional_vission'),

                TextInput::make('mission'),

                TextInput::make('location')
                    ->required(),

                DatePicker::make('date_of_birth')
                    ->required(),

            ]);
    }
}