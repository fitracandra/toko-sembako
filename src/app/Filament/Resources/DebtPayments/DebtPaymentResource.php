<?php

namespace App\Filament\Resources\DebtPayments;

use App\Filament\Resources\DebtPayments\Pages\CreateDebtPayment;
use App\Filament\Resources\DebtPayments\Pages\ListDebtPayments;
use App\Filament\Resources\DebtPayments\Schemas\DebtPaymentForm;
use App\Filament\Resources\DebtPayments\Tables\DebtPaymentsTable;
use App\Models\DebtPayment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DebtPaymentResource extends Resource
{
    protected static ?string $model = DebtPayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Pembayaran Piutang';

    protected static ?string $modelLabel = 'Pembayaran Piutang';

    protected static ?string $pluralModelLabel = 'Pembayaran Piutang';

    protected static ?string $recordTitleAttribute = 'id';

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
        return DebtPaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DebtPaymentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDebtPayments::route('/'),
            'create' => CreateDebtPayment::route('/create'),
        ];
    }
}