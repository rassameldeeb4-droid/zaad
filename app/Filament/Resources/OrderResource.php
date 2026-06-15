<?php

namespace App\Filament\Resources;

use App\Enums\OrderPriority;
use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Actions;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Form;
use Filament\Forms\Components\ViewField;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'الطلبات';

    protected static ?string $pluralModelLabel = 'الطلبات';

    protected static ?string $modelLabel = 'طلب';

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'إدارة الطلبات';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات الطلب')
                    ->schema([
                        Forms\Components\CheckboxList::make('services')
                            ->label('الخدمات')
                            ->relationship('services', 'name_ar')
                            ->required()
                            ->columns(2),
                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options(OrderStatus::class)
                            ->required(),
                        Forms\Components\Select::make('priority')
                            ->label('الأولوية')
                            ->options(OrderPriority::class)
                            ->required(),
                        Forms\Components\Select::make('assigned_employee_id')
                            ->label('الموظف المسؤول')
                            ->relationship('assignedEmployee', 'name')
                            ->options(\App\Models\User::where('role', 'employee')->pluck('name', 'id')),
                    ])->columns(2),
                Section::make('بيانات المريض')
                    ->schema([
                        Forms\Components\TextInput::make('patient_name')
                            ->label('اسم المريض')
                            ->required(),
                        Forms\Components\TextInput::make('patient_phone')
                            ->label('رقم الهاتف')
                            ->required(),
                        Forms\Components\TextInput::make('patient_age')
                            ->label('العمر')
                            ->numeric(),
                        Forms\Components\Select::make('patient_gender')
                            ->label('النوع')
                            ->options(['male' => 'ذكر', 'female' => 'أنثى']),
                        Forms\Components\Textarea::make('address')
                            ->label('العنوان'),
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات'),
                        Forms\Components\TextInput::make('latitude')
                            ->label('خط العرض'),
                        Forms\Components\TextInput::make('longitude')
                            ->label('خط الطول'),
                    ])->columns(2),
                Section::make('المرفقات')
                    ->schema([
                        ViewField::make('attachments')
                            ->view('filament.forms.components.order-attachments-field'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\IconColumn::make('attachments_exist')
                    ->label('مرفقات')
                    ->boolean()
                    ->trueIcon('heroicon-o-paper-clip')
                    ->falseIcon('')
                    ->trueColor('success')
                    ->getStateUsing(fn ($record) => $record->attachments()->count() > 0),
                Tables\Columns\TextColumn::make('patient_name')
                    ->label('المريض')
                    ->searchable(),
                Tables\Columns\TextColumn::make('services.name_ar')
                    ->label('الخدمات')
                    ->badge(),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge(),
                Tables\Columns\TextColumn::make('priority')
                    ->label('الأولوية')
                    ->badge()
                    ->color(fn ($state) => match ($state->value) {
                        'emergency' => 'danger',
                        'urgent' => 'warning',
                        'normal' => 'gray',
                    }),
                Tables\Columns\TextColumn::make('assignedEmployee.name')
                    ->label('الموظف'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime('Y/m/d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('خط العرض'),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('خط الطول'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options(OrderStatus::class),
                Tables\Filters\SelectFilter::make('priority')
                    ->label('الأولوية')
                    ->options(OrderPriority::class),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}







