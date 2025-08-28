<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RiskResource\Pages;
use App\Filament\Resources\RiskResource\RelationManagers;
use App\Models\Risk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RiskResource extends Resource
{
    protected static ?string $model = Risk::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Risk Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required(),
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('category')
                    ->maxLength(255),
                Forms\Components\Select::make('likelihood')
                    ->options([
                        1 => '1 - Very Low',
                        2 => '2 - Low',
                        3 => '3 - Medium',
                        4 => '4 - High',
                        5 => '5 - Very High',
                    ])
                    ->required(),
                Forms\Components\Select::make('impact')
                    ->options([
                        1 => '1 - Very Low',
                        2 => '2 - Low',
                        3 => '3 - Medium',
                        4 => '4 - High',
                        5 => '5 - Very High',
                    ])
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        'identified' => 'Identified',
                        'assessed' => 'Assessed',
                        'treated' => 'Treated',
                        'monitored' => 'Monitored',
                        'closed' => 'Closed',
                    ])
                    ->required(),
                Forms\Components\Select::make('treatment_option')
                    ->options([
                        'mitigate' => 'Mitigate',
                        'accept' => 'Accept',
                        'transfer' => 'Transfer',
                        'avoid' => 'Avoid',
                    ]),
                Forms\Components\Textarea::make('treatment_plan')
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('review_date'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->searchable(),
                Tables\Columns\TextColumn::make('likelihood'),
                Tables\Columns\TextColumn::make('impact'),
                Tables\Columns\TextColumn::make('score')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('treatment_option'),
                Tables\Columns\TextColumn::make('review_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRisks::route('/'),
            'create' => Pages\CreateRisk::route('/create'),
            'view' => Pages\ViewRisk::route('/{record}'),
            'edit' => Pages\EditRisk::route('/{record}/edit'),
        ];
    }
}