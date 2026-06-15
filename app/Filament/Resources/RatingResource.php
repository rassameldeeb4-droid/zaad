<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RatingResource\Pages;
use App\Models\Rating;
use Filament\Actions;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RatingResource extends Resource
{
    protected static ?string $model = Rating::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationLabel = 'التقييمات';

    protected static ?string $pluralModelLabel = 'التقييمات';

    protected static ?string $modelLabel = 'تقييم';

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'الإحصائيات';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('#'),
                Tables\Columns\TextColumn::make('user.name')->label('المستخدم'),
                Tables\Columns\TextColumn::make('order.service.name_ar')->label('الخدمة'),
                Tables\Columns\TextColumn::make('overall')->label('التقييم العام')->numeric(2),
                Tables\Columns\TextColumn::make('service_quality')->label('جودة الخدمة'),
                Tables\Columns\TextColumn::make('comment')->label('التعليق')->limit(50),
                Tables\Columns\TextColumn::make('created_at')->label('التاريخ')->dateTime('Y/m/d'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRatings::route('/'),
        ];
    }
}






