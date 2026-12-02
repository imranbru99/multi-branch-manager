<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BranchResource\Pages;
use App\Models\Branch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Branches';

    protected static ?string $modelLabel = 'Multi Branch Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Branch')->required()->maxLength(180),
                Forms\Components\TextInput::make('city')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('manager')->label('Manager')->required()->maxLength(180),
                Forms\Components\Toggle::make('open')->label('Open'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Branch')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('manager')->label('Manager')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('open')->label('Open')->boolean(),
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
