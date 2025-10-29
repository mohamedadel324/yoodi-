<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $label  = 'المدفوعات';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel  = 'المدفوعات';
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_payment_panel;
    }    
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_payment_panel;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('المستخدم')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->disabled()
                    ->preload(),
                Forms\Components\Select::make('plan_id')
                    ->label('الخطة')
                    ->relationship('plan', 'name')
                    ->searchable()
                    ->preload()

                    ->disabled()
                    ,
                Forms\Components\TextInput::make('invoice_id')
                    ->required()
                    ->disabled()
                    ->maxLength(255),
                Forms\Components\TextInput::make('payment_status')
                    ->required()
                    ->disabled()

                    ->placeholder('حالة الدفع')
                    ->maxLength(255),
                Forms\Components\TextInput::make('payment_amount')
                    ->required()
                    ->disabled()

                    ->placeholder('مبلغ الدفع')
                    ->maxLength(255),
                Forms\Components\TextInput::make('payment_method')
                    ->required()
                    ->disabled()
                    ->placeholder('طريقة الدفع')
                    ->maxLength(255),
                Forms\Components\DatePicker::make('payment_date')
                    ->disabled()
                    ->placeholder('تاريخ الدفع')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               Tables\Columns\TextColumn::make('user.name')
    ->numeric()
    ->label('اسم المستخدم')
    ->sortable(),

Tables\Columns\TextColumn::make('plan.name')
    ->numeric()
    ->label('اسم الخطة')
    ->sortable(),

Tables\Columns\TextColumn::make('invoice_id')
    ->searchable()
    ->label('رقم الفاتورة'),

Tables\Columns\TextColumn::make('payment_status')
    ->searchable()
    ->label('حالة الدفع'),

Tables\Columns\TextColumn::make('payment_amount')
    ->searchable()
    ->label('مبلغ الدفع'),

Tables\Columns\TextColumn::make('payment_method')
    ->searchable()
    ->label('طريقة الدفع'),

Tables\Columns\TextColumn::make('payment_date')
    ->date()
    ->label('تاريخ الدفع')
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
                Tables\Actions\EditAction::make()->label('أظهار'),
            ])
            ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                     
                    ExportBulkAction::make()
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
