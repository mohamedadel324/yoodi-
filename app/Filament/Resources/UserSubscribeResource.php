<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserSubscribeResource\Pages;
use App\Filament\Resources\UserSubscribeResource\RelationManagers;
use App\Models\UserSubscribe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class UserSubscribeResource extends Resource
{
    protected static ?string $model = UserSubscribe::class;
    protected static ?string $pluralModelLabel  = 'أنظمة اشتراك المستخدمين';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_user_subscribe_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_user_subscribe_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->required()
                    ->label('اسم المستخدم')
                    ->relationship('user', 'name'),
                Forms\Components\Select::make('plan_id')
                    ->required()
                    ->label('اسم الخطة')
                    ->relationship('plan', 'name'),
                Forms\Components\TextInput::make('subscription_time')
                    ->required()
                    ->label('وقت الاشتراك')
                    ->maxLength(255),
                Forms\Components\TextInput::make('sub_days')
                    ->required()
                    ->label('أيام الاشتراك')
                    ->maxLength(255),
                Forms\Components\TextInput::make('meals_count')
                    ->required()
                    ->label('عدد الوجبات')
                    ->maxLength(255),

                Forms\Components\TextInput::make('weight')
                    ->required()
                    ->label('الوزن')
                    ->maxLength(255),
                Forms\Components\TextInput::make('notes')
                    ->required()
                    ->label('ملاحظات')
                    ->maxLength(255),
                Forms\Components\TextInput::make('total_price')
                    ->required()
                    ->label('السعر الإجمالي')
                    ->maxLength(255),
                // Forms\Components\TextInput::make('status')
                //     ->required()
                //     ->maxLength(255)
                //     ->default('pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               Tables\Columns\TextColumn::make('user.name')
    ->numeric()
    ->label('رقم المستخدم')
    ->sortable(),

Tables\Columns\TextColumn::make('plan.name')
    ->numeric()
    ->label('رقم الخطة')
    ->sortable(),

Tables\Columns\TextColumn::make('subscription_time')
    ->searchable()
    ->label('وقت الاشتراك'),

Tables\Columns\TextColumn::make('sub_days')
    ->searchable()
    ->label('أيام الاشتراك'),

Tables\Columns\TextColumn::make('meals_count')
    ->searchable()
    ->label('عدد الوجبات'),


Tables\Columns\TextColumn::make('weight')
    ->searchable()
    ->label('الوزن'),

Tables\Columns\TextColumn::make('notes')
    ->searchable()
    ->label('ملاحظات'),

Tables\Columns\TextColumn::make('total_price')
    ->searchable()
    ->label('السعر الإجمالي'),

// Tables\Columns\TextColumn::make('status')
//     ->searchable()
//     ->label('الحالة'),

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
            'index' => Pages\ListUserSubscribes::route('/'),
            'create' => Pages\CreateUserSubscribe::route('/create'),
            'edit' => Pages\EditUserSubscribe::route('/{record}/edit'),
        ];
    }
}
