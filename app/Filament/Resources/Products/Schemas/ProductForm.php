<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()->tabs([
                    Tab::make('Nomi')->schema([
                        TextInput::make('name.uz')
                            ->label("O'zbekcha nomi")
                            ->required(),
                        TextInput::make('name.ru')
                            ->label('Название (Русский)')
                            ->required(),
                        TextInput::make('name.en')
                            ->label('Name (English)'),
                        TextInput::make('name.tr')
                            ->label('Adı (Türkçe)'),
                    ]),
                    Tab::make('Tavsif')->schema([
                        Textarea::make('description.uz')
                            ->label("O'zbekcha tavsif")
                            ->rows(4),
                        Textarea::make('description.ru')
                            ->label('Описание (Русский)')
                            ->rows(4),
                        Textarea::make('description.en')
                            ->label('Description (English)')
                            ->rows(4),
                        Textarea::make('description.tr')
                            ->label('Açıklama (Türkçe)')
                            ->rows(4),
                    ]),
                    Tab::make('Rasmlar')->schema([
                        FileUpload::make('images')
                            ->label('Rasmlar')
                            ->multiple()
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->reorderable()
                            ->required(),
                    ]),
                ])->columnSpanFull(),
            ]);
    }
}
