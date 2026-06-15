<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\ViewField;
use Illuminate\Support\Facades\Storage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'الخدمات';

    protected static ?string $pluralModelLabel = 'الخدمات';

    protected static ?string $modelLabel = 'خدمة';

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'إدارة الخدمات';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات الخدمة')
                    ->schema([
                        Forms\Components\TextInput::make('name_ar')
                            ->label('اسم الخدمة (عربي)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('name_en')
                            ->label('اسم الخدمة (إنجليزي)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description_ar')
                            ->label('الوصف (عربي)')
                            ->required()
                            ->rows(3),
                        Forms\Components\Textarea::make('description_en')
                            ->label('الوصف (إنجليزي)')
                            ->rows(3),
                        Forms\Components\TextInput::make('slug')
                            ->label('الرابط المختصر')
                            ->required()
                            ->unique(ignoreRecord: true),
                        ViewField::make('image')
                            ->label('صورة الخدمة')
                            ->view('filament.forms.components.service-image-field'),
                        Forms\Components\Select::make('icon')
                            ->label('أيقونة الخدمة')
                            ->options([
                                'bi-heart-pulse' => 'قلب',
                                'bi-stethoscope' => 'سماعة طبيب',
                                'bi-eye' => 'عين',
                                'bi-droplet' => 'قطرة',
                                'bi-lungs' => 'رئة',
                                'bi-bandaid' => 'ضمادة',
                                'bi-capsule' => 'كبسولة',
                                'bi-plus-circle' => 'صليب أحمر',
                                'bi-activity' => 'نشاط حيوي',
                                'bi-heart' => 'قلب',
                                'bi-person-wheelchair' => 'كرسي متحرك',
                                'bi-hospital' => 'مستشفى',
                                'bi-shield-plus' => 'درع صحي',
                                'bi-clipboard-pulse' => 'حالة مرضية',
                                'bi-ear' => 'أذن',
                                'bi-teeth' => 'أسنان',
                                'bi-syringe' => 'إبرة',
                                'bi-thermometer' => 'ميزان حرارة',
                            ])
                            ->searchable()
                            ->native(false),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('ترتيب العرض')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                    ])->columns(2),
                Section::make('الموظفين المسؤولين')
                    ->schema([
                        Forms\Components\CheckboxList::make('employees')
                            ->label('اختر الموظفين المسؤولين عن هذه الخدمة')
                            ->relationship('employees', 'name', fn ($query) => $query->where('role', 'employee'))
                            ->columns(2)
                            ->gridDirection('row'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(asset('images/no-service.svg')),
                Tables\Columns\TextColumn::make('name_ar')
                    ->label('الاسم')
                    ->searchable()
                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                    ->size('lg')
                    ->url(fn ($record) => ServiceResource::getUrl('edit', ['record' => $record])),
                Tables\Columns\TextColumn::make('icon')
                    ->label('الأيقونة')
                    ->formatStateUsing(fn ($state) => $state ? '<i class="bi ' . $state . '" style="font-size:1.5rem;color:#26C6C5"></i>' : '')
                    ->html(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),
                Tables\Columns\TextColumn::make('orders_count')
                    ->label('عدد الطلبات')
                    ->counts('orders'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}







