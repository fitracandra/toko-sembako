<?php

namespace App\Filament\Resources\PriceAdjustments;

use App\Filament\Resources\PriceAdjustments\Pages\CreatePriceAdjustment;
use App\Filament\Resources\PriceAdjustments\Pages\ListPriceAdjustments;
use App\Filament\Resources\PriceAdjustments\Schemas\PriceAdjustmentForm;
use App\Filament\Resources\PriceAdjustments\Tables\PriceAdjustmentsTable;
use App\Models\PriceAdjustment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PriceAdjustmentResource extends Resource
{
    protected static ?string $model = PriceAdjustment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static ?string $navigationLabel = 'Penyesuaian Harga';

    protected static ?string $modelLabel = 'Penyesuaian Harga';

    protected static ?string $pluralModelLabel = 'Penyesuaian Harga';

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return true;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PriceAdjustmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PriceAdjustmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPriceAdjustments::route('/'),
            'create' => CreatePriceAdjustment::route('/create'),
        ];
    }
}