<?php

namespace App\Filament\Books;

use App\Filament\Books\ClientBillingLawyerRecordResource\Pages;
use App\Models\ClientBillingLawyerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientBillingLawyerRecordResource extends Resource
{
    protected static ?string $model = ClientBillingLawyerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Client Billing Lawyer';

    protected static ?string $modelLabel = 'Client Billing Lawyer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('matter_code')->label('Matter')->required()->maxLength(180),
                Forms\Components\TextInput::make('client_name')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matter_code')->label('Matter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('client_name')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
