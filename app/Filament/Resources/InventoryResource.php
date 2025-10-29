<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventoryResource\Pages;
use App\Filament\Resources\InventoryResource\RelationManagers;
use App\Models\Inventory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class InventoryResource extends Resource
{
    protected static ?string $model = Inventory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel  = 'إدارة المخزون';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_inventory_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_inventory_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('الاسم')
                    ->maxLength(255),
                Forms\Components\TextInput::make('quantity')
                    ->required()
                    ->label('الكمية')
                    ->numeric(),
                    Forms\Components\Select::make('unit')
                    ->required()
                    ->options([
                        'جرام' => 'جرام',
                        'كيلو جرام' => 'كيلو جرام',
                        'لتر' => 'لتر',
                        'مل' => 'مل',
                        'قطعة' => 'قطعة',
                        'حبة' => 'حبة',
                        'كيسة' => 'كيسة',
                    ])
                    ->columnSpanFull()
                    ->label('الوحدة'),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->label('الوصف')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('consumption')
                    ->numeric()
                    ->required()
                    ->columnSpanFull()
                    ->label('الاستهلاك'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('الوحدة')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric() 
                    ->label('الكمية')
                    ->sortable(),
                Tables\Columns\TextColumn::make('consumption')
                    ->numeric()
                    ->label('الاستهلاك')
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListInventories::route('/'),
            'create' => Pages\CreateInventory::route('/create'),
            'edit' => Pages\EditInventory::route('/{record}/edit'),
        ];
    }
}
