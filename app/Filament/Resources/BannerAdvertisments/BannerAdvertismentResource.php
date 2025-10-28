<?php

namespace App\Filament\Resources\BannerAdvertisments;

use App\Filament\Resources\BannerAdvertisments\Pages\CreateBannerAdvertisment;
use App\Filament\Resources\BannerAdvertisments\Pages\EditBannerAdvertisment;
use App\Filament\Resources\BannerAdvertisments\Pages\ListBannerAdvertisments;
use App\Filament\Resources\BannerAdvertisments\Schemas\BannerAdvertismentForm;
use App\Filament\Resources\BannerAdvertisments\Tables\BannerAdvertismentsTable;
use App\Models\BannerAdvertisment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BannerAdvertismentResource extends Resource
{
    protected static ?string $model = BannerAdvertisment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Banner Advertisment';

    public static function form(Schema $schema): Schema
    {
        return BannerAdvertismentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannerAdvertismentsTable::configure($table);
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
            'index' => ListBannerAdvertisments::route('/'),
            'create' => CreateBannerAdvertisment::route('/create'),
            'edit' => EditBannerAdvertisment::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
