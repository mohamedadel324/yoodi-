<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderMealResource\Pages;
use App\Filament\Resources\OrderMealResource\RelationManagers;
use App\Models\OrderMeal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class OrderMealResource extends Resource
{
    protected static ?string $model = OrderMeal::class;
    
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_order_meal_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_order_meal_panel;
    }
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel  = 'طلبات الوجبات';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
Forms\Components\Select::make('user_id')
    ->required()
    ->disabled()
    ->label('المستخدم')
    ->relationship('user', 'name')
    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} - {$record->phone}"),
                        Forms\Components\ViewField::make('user_id')
                    ->view('components.map-button'),
                Forms\Components\Select::make('meal_id')
                    ->required()
                    ->disabled()
                    ->columnSpanFull()
                    ->label('الوجبة')
                    ->relationship('meal', 'name'),
                    
                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->disabled()
                    ->label('الملاحظات')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->sortable(),
                Tables\Columns\TextColumn::make('meal.name')
                    ->label('الوجبة')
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
                Tables\Actions\EditAction::make()
                    ->label('أظهار الوجبة'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make(),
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
            'index' => Pages\ListOrderMeals::route('/'),
            'create' => Pages\CreateOrderMeal::route('/create'),
            'edit' => Pages\EditOrderMeal::route('/{record}/edit'),
        ];
    }
}
