<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplianceRequirementResource\Pages;
use App\Filament\Resources\ComplianceRequirementResource\RelationManagers;
use App\Models\ComplianceRequirement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ComplianceRequirementResource extends Resource
{
    protected static ?string $model = ComplianceRequirement::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationGroup = 'Governance & Compliance';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('framework_id')
                    ->relationship('framework', 'name')
                    ->required(),
                Forms\Components\TextInput::make('clause')
                    ->maxLength(255),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\Select::make('frequency')
                    ->options([
                        'annual' => 'Annual',
                        'semi-annual' => 'Semi-Annual',
                        'quarterly' => 'Quarterly',
                        'monthly' => 'Monthly',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('framework.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('clause')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('frequency')
                    ->searchable(),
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
            'index' => Pages\ListComplianceRequirements::route('/'),
            'create' => Pages\CreateComplianceRequirement::route('/create'),
            'view' => Pages\ViewComplianceRequirement::route('/{record}'),
            'edit' => Pages\EditComplianceRequirement::route('/{record}/edit'),
        ];
    }
}