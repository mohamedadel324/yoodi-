<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlanSettingResource\Pages;
use App\Filament\Resources\PlanSettingResource\RelationManagers;
use App\Models\PlanSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlanSettingResource extends Resource
{
    protected static ?string $model = PlanSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel  = 'إعدادات الباقات';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_plan_setting_panel;
    }
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_plan_setting_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Repeater::make('subscription_time')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('الجملة فالاختيار')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('time')
                            ->required()
                            ->numeric()
                            ->label('المدة باليوم')
                            ->prefix('يوم'),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->label('السعر')
                            ->prefix('ريال'),
                    ])
                    ->columnSpanFull()->label('اختيارات مدة الإشتراك')    ->addActionLabel('أضافة اختيار اخر')                    ,
                Forms\Components\Repeater::make('meals_count')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('الجملة فالاختيار')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('count')
                            ->required()
                            ->numeric()
                            ->label('عدد الوجبات')
                            ->prefix('وجبة'),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->label('السعر')
                            ->prefix('ريال'),
                    ])
                    ->columnSpanFull()->label('اختيارات عدد الوجبات')    ->addActionLabel('أضافة اختيار اخر')                    ,
                Forms\Components\Repeater::make('delivery_way')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('الجملة فالاختيار')
                            ->maxLength(255),
                    ])
                    ->columnSpanFull()->label('اختيارات طريقة التوصيل')    ->addActionLabel('أضافة اختيار اخر')                    ,

                    Forms\Components\Repeater::make('carb_weight')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('الجملة فالاختيار')

                            ->maxLength(255),
                            Forms\Components\TextInput::make('weight')
                            ->required()
                            ->label('الوزن')
                            ->maxLength(255),
                            Forms\Components\TextInput::make('price')
                            ->required()
                            ->label('السعر')
                            ->maxLength(255),
                    ])
                    ->columnSpanFull()->label('اختيارات وزن الكربوهيدرات ')    ->addActionLabel('أضافة اختيار اخر')                    ,
                    Forms\Components\Repeater::make('protein_weight')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->label('الجملة فالاختيار')

                            ->maxLength(255),
                            Forms\Components\TextInput::make('weight')
                            ->required()
                            ->label('الوزن')
                            ->maxLength(255),
                            Forms\Components\TextInput::make('price')
                            ->required()
                            ->label('السعر')
                            ->maxLength(255),
                    ])
                    ->columnSpanFull()->label('اختيارات وزن البروتين ')    ->addActionLabel('أضافة اختيار اخر')                    ,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => Pages\ListPlanSettings::route('/'),
            'create' => Pages\CreatePlanSetting::route('/create'),
            'edit' => Pages\EditPlanSetting::route('/{record}/edit'),
        ];
    }
}
