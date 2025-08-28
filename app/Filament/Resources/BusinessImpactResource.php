<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessImpactResource\Pages;
use App\Filament\Resources\BusinessImpactResource\RelationManagers;
use App\Models\BusinessImpact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BusinessImpactResource extends Resource
{
    protected static ?string $model = BusinessImpact::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Business Effectiveness';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required(),
                Forms\Components\TextInput::make('process_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('process_description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('rto_hours')
                    ->numeric(),
                Forms\Components\TextInput::make('rpo_hours')
                    ->numeric(),
                Forms\Components\TextInput::make('financial_impact_per_hour')
                    ->numeric(),
                Forms\Components\Select::make('priority')
                    ->options([
                        1 => '1 - Critical',
                        2 => '2 - High',
                        3 => '3 - Medium',
                        4 => '4 - Low',
                        5 => '5 - Very Low',
                    ]),
                Forms\Components\Textarea::make('critical_resources')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('dependencies')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('process_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rto_hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rpo_hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('financial_impact_per_hour')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('priority'),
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
            'index' => Pages\ListBusinessImpacts::route('/'),
            'create' => Pages\CreateBusinessImpact::route('/create'),
            'view' => Pages\ViewBusinessImpact::route('/{record}'),
            'edit' => Pages\EditBusinessImpact::route('/{record}/edit'),
        ];
    }
}