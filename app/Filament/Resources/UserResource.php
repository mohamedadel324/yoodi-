<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Hash;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use App\Models\Setting;
use \App\Models\UserSubscribe;
class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $pluralModelLabel  = 'المستخدمين';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function shouldRegisterNavigation(): bool
    {
        return auth('admin')->user()->can_access_user_panel;
    }
    public static function canViewAny(): bool
    {
        return auth('admin')->user()->can_access_user_panel;
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('الاسم')
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->required()
                    ->label('رقم الهاتف')
                    ->maxLength(255),
                                    Forms\Components\TextInput::make('total_paused_duration')
                    ->required()
                    ->label('عدد الايام الموقوفة')
                    ->maxLength(255),
                    Forms\Components\ViewField::make('user_id')
                    ->view('components.map-button'),

                Forms\Components\FileUpload::make('profile_image')
                    ->image()
                    ->label('صورة البروفايل')
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('subscription_end_date')->label('معاد انتهاء الاشتراك'),
                Forms\Components\DatePicker::make('subscription_start_date')->label('معاد بداية الاشتراك'),
Forms\Components\Select::make('status')
    ->required()
    ->label('الحالة')
    ->options([
        'موقوف مؤقتا' => 'موقوف مؤقتا',
        'مفعل' => 'مفعل',
    ]),

                TextInput::make('password')
                ->columnSpanFull()
                ->password()->label('تغيير كلمة السر')
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                                Tables\Columns\TextColumn::make('id')

                                ->label('رقم المشترك')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                ->label('الاسم')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                ->label('رقم الهاتف')
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                ->label('العنوان')
                ->getStateUsing(fn (User $record) => 'أضغط هنا للذهاب للعنوان')
                ->action(function (User $record): void {
                    $address = json_decode($record->address, true);
                    $url = sprintf('https://www.google.com/maps/search/?api=1&query=%s,%s', $address['lat'], $address['lng']);
                    redirect()->away($url);
                })
                ->searchable(),
                Tables\Columns\TextColumn::make('carb')
                ->label('وزن الكربوهيدرات')
                    ->sortable()
                    ->getStateUsing(function (User $record) {
                        $userSubscribe = UserSubscribe::where('user_id', $record->id)->first();
                        return $userSubscribe ? $userSubscribe->carb_weight : 'لا يوجد';
                    }),
                Tables\Columns\TextColumn::make('protein')
                ->label('وزن البروتين')
                    ->sortable()
                    ->getStateUsing(function (User $record) {
                        $userSubscribe = UserSubscribe::where('user_id', $record->id)->first();
                        return $userSubscribe ? $userSubscribe->protein_weight : 'لا يوجد';
                    }),
                    Tables\Columns\TextColumn::make('plan_name')
                    ->label('اسم الخطة')
                        ->sortable()
                        ->getStateUsing(function (User $record) {
                            $userSubscribe = UserSubscribe::where('user_id', $record->id)->first();
                            return $userSubscribe && $userSubscribe->plan ? $userSubscribe->plan->name : 'لا يوجد';
                        }),
                Tables\Columns\TextColumn::make('subscription_end_date')
                ->label('موعد نهاية الاشتراك')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subscription_start_date')
                ->label('موعد بداية الاشتراك')
                    ->date()
                    ->sortable(),
Tables\Columns\ViewColumn::make('today')
    ->label('وجبات ')
    ->view('components.dynamic-checkbox-column'),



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
Tables\Filters\SelectFilter::make('address_price')
    ->options(function () {
        $setting = Setting::first();
        $shapes = json_decode($setting->mapLayers[0]['shape'] ?? '[]', true);
        return collect($shapes)->pluck('price', 'price')->toArray();
    })
    ->query(function (Builder $query, array $data) {
        if (!isset($data['value'])) {
            return $query;
        }

        $setting = Setting::first();
        $shapes = json_decode($setting->mapLayers[0]['shape'] ?? '[]', true);
        $selectedShape = collect($shapes)->firstWhere('price', $data['value']);

        if ($selectedShape && isset($selectedShape['paths'])) {
            $query->whereJsonContains('address->price', $data['value']);
        }

        return $query;
    })
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
