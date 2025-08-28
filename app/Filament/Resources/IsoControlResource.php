<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IsoControlResource\Pages;
use App\Filament\Resources\IsoControlResource\RelationManagers;
use App\Models\IsoControl;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IsoControlResource extends Resource
{
    protected static ?string $model = IsoControl::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'ISO Control Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required(),
                Forms\Components\TextInput::make('clause')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\Select::make('control_type')
                    ->options([
                        'preventive' => 'Preventive',
                        'detective' => 'Detective',
                        'corrective' => 'Corrective',
                    ]),
                Forms\Components\Select::make('implementation_status')
                    ->options([
                        'planned' => 'Planned',
                        'implemented' => 'Implemented',
                        'operational' => 'Operational',
                        'ineffective' => 'Ineffective',
                    ]),
                Forms\Components\Textarea::make('implementation_evidence')
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('implementation_date'),
                Forms\Components\DatePicker::make('review_date'),
                Forms\Components\Select::make('effectiveness_rating')
                    ->options([
                        1 => '1 - Very Poor',
                        2 => '2 - Poor',
                        3 => '3 - Average',
                        4 => '4 - Good',
                        5 => '5 - Excellent',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('clause')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('control_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('implementation_status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('implementation_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('review_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('effectiveness_rating'),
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
            'index' => Pages\ListIsoControls::route('/'),
            'create' => Pages\CreateIsoControl::route('/create'),
            'view' => Pages\ViewIsoControl::route('/{record}'),
            'edit' => Pages\EditIsoControl::route('/{record}/edit'),
        ];
    }
}