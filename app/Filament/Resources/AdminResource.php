<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminResource\Pages;
use App\Filament\Resources\AdminResource\RelationManagers;
use App\Models\Admin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel  = 'المسؤولين';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_admin_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_admin_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('الاسم')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->label('البريد الإلكتروني')
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required()
                    ->label('كلمة المرور')
                    ->maxLength(255),
                Forms\Components\Toggle::make('can_access_admin_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الإداريين'),
                Forms\Components\Toggle::make('can_access_user_panel')
                    ->required()
                    ->label('الوصول إلى لوحة المستخدمين'),
                Forms\Components\Toggle::make('can_access_payment_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الدفع'),
                Forms\Components\Toggle::make('can_access_plan_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الباقات'),
                Forms\Components\Toggle::make('can_access_report_panel')
                    ->required()
                    ->label('الوصول إلى لوحة التقارير'),
                Forms\Components\Toggle::make('can_access_plan_setting_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الإعدادات'),
                Forms\Components\Toggle::make('can_access_user_subscribe_panel')
                    ->required()
                    ->label('الوصول إلى لوحة اشتراك المستخدمين'),
                Forms\Components\Toggle::make('can_access_promo_code_panel')
                    ->required()
                    ->label('الوصول إلى لوحة البرموكودات'),
                Forms\Components\Toggle::make('can_access_inventory_panel')
                    ->required()
                    ->label('الوصول إلى لوحة المخزن'),
                Forms\Components\Toggle::make('can_access_contact_panel')
                    ->required()
                    ->label('الوصول إلى لوحة رسائل التواصل'),
                Forms\Components\Toggle::make('can_access_order_meal_panel')
                    ->required()
                    ->label('الوصول إلى لوحة طلبات الوجبات'),
                Forms\Components\Toggle::make('can_access_meal_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الوجبات'),
                                    Forms\Components\Toggle::make('can_access_maps_panel')
                    ->required()
                    ->label('الوصول إلى لوحة الخرائط'),
                    
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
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
            'index' => Pages\ListAdmins::route('/'),
            'create' => Pages\CreateAdmin::route('/create'),
            'edit' => Pages\EditAdmin::route('/{record}/edit'),
        ];
    }
}
