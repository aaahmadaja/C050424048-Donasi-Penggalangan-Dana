<?php

namespace App\Filament\Resources\Donasis;

use App\Filament\Resources\Donasis\Pages\CreateDonasi;
use App\Filament\Resources\Donasis\Pages\EditDonasi;
use App\Filament\Resources\Donasis\Pages\ListDonasis;
use App\Filament\Resources\Donasis\Schemas\DonasiForm;
use App\Filament\Resources\Donasis\Tables\DonasisTable;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Donatur;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;


class DonasiResource extends Resource
{
    protected static ?string $model = Donasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('kampanye_id')
                    ->label('Kampanye')
                    ->options(
                        Kampanye::query()
                            ->pluck('judul_kampanye', 'kampanye_id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('donatur_id')
                    ->label('Donatur')
                    ->options(
                        Donatur::query()
                            ->pluck('nama_donatur', 'donatur_id')
                    )
                    ->searchable()
                    ->required(),

                TextInput::make('jumlah')
                    ->numeric()
                    ->required(),

                DateTimePicker::make('tanggal_donasi')
                    ->default(now())
                    ->required(),

                Textarea::make('pesan')->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kampanye.judul_kampanye')
                    ->label('Kampanye'),
                TextColumn::make('donatur.nama_donatur')
                    ->label('Donatur'),
                TextColumn::make('jumlah')->money('IDR'),
                TextColumn::make('tanggal_donasi')->dateTime(),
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
            'index' => ListDonasis::route('/'),
            'create' => CreateDonasi::route('/create'),
            'edit' => EditDonasi::route('/{record}/edit'),
        ];
    }
}
