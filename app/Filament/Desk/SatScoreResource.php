<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SatScoreResource\Pages;
use App\Models\SatScore;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SatScoreResource extends Resource
{
    protected static ?string $model = SatScore::class;

    protected static ?string $navigationIcon = 'heroicon-o-face-smile';

    protected static ?string $navigationLabel = 'Satisfaction';

    protected static ?string $modelLabel = 'Customer Satisfaction';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('customer')->label('Customer')->required()->maxLength(180),
                Forms\Components\TextInput::make('score')->label('Score')->numeric(),
                Forms\Components\Textarea::make('words')->label('Their words')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer')->label('Customer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('score')->label('Score')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('words')->label('Their words')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
