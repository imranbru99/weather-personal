<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SkyNoteResource\Pages;
use App\Models\SkyNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkyNoteResource extends Resource
{
    protected static ?string $model = SkyNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-cloud';

    protected static ?string $navigationLabel = 'Sky';

    protected static ?string $modelLabel = 'Weather Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('place')->label('Place')->required()->maxLength(180),
                Forms\Components\TextInput::make('condition')->label('Condition')->required()->maxLength(180),
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Toggle::make('changed_plan')->label('Changed a plan'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('place')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('condition')->label('Condition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('changed_plan')->label('Changed a plan')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
