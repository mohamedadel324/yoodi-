<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MealResource\Pages;
use App\Filament\Resources\MealResource\RelationManagers;
use App\Models\Meal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MealResource extends Resource
{
    protected static ?string $model = Meal::class;
    protected static ?string $pluralModelLabel  = 'الوجبات';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_meal_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_meal_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('plan_id')
                    ->label('الخطة')
                    ->relationship('plan', 'name')
                    ->searchable()
                    ->columnSpanFull()
                    ->preload(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->placeholder('أسم الوجبة')
                    ->columnSpanFull()
                    ->label('أسم الوجبة')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->placeholder('صورة الوجبة')
                    ->columnSpanFull()
                    ->label('صورة الوجبة')
                    ->imageEditor()
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->label('الوصف')
                    ->placeholder('الوصف')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('calories')
                    ->required()
                    ->numeric()
                    ->placeholder('السعرات الحرارية')
                    ->label('السعرات الحرارية'),
                Forms\Components\TextInput::make('protien')
                    ->required()
                    ->placeholder('البروتين لكل 100 جرام')
                    ->numeric()
                    ->label('البروتين لكل 100 جرام'),
                Forms\Components\TextInput::make('carbs')
                    ->required()
                    ->placeholder('الكربوهيدرات لكل 100 جرام')
                    ->numeric()
                    ->label('الكربوهيدرات لكل 100 جرام'),
                Forms\Components\TextInput::make('fat')
                    ->required()
                    ->placeholder('الدهون لكل 100 جرام')
                    ->numeric()
                    ->label('الدهون لكل 100 جرام'),
                Forms\Components\TextInput::make('fiber')
                    ->required()
                    ->placeholder('الألياف لكل 100 جرام')
                    ->numeric()
                    ->columnSpanFull()
                    ->label('الألياف لكل 100 جرام'),
                Forms\Components\Toggle::make('is_active')
                    ->label('إظهار الوجبة')
                    ->default(false)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('أسم الوجبة')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('صورة الوجبة'),
                Tables\Columns\TextColumn::make('calories')
                    ->numeric()
                    ->sortable()
                    ->label('السعرات الحرارية'),
                Tables\Columns\TextColumn::make('protien')
                    ->numeric()
                    ->sortable()
                    ->label('البروتين لكل 100 جرام'),
                Tables\Columns\TextColumn::make('carbs')
                    ->numeric()
                    ->sortable()
                    ->label('الكربوهيدرات لكل 100 جرام'),
                Tables\Columns\TextColumn::make('fat')
                    ->numeric()
                    ->sortable()
                    ->label('الدهون لكل 100 جرام'),
                Tables\Columns\TextColumn::make('fiber')
                    ->numeric()
                    ->sortable()
                    ->label('الألياف لكل 100 جرام'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()    
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاريخ الإنشاء'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('إظهار الوجبة'),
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
            'index' => Pages\ListMeals::route('/'),
            'create' => Pages\CreateMeal::route('/create'),
            'edit' => Pages\EditMeal::route('/{record}/edit'),
        ];
    }
}
