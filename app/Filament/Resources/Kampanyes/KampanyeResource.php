<?php

namespace App\Filament\Resources\Kampanyes;

use App\Filament\Resources\Kampanyes\Pages\CreateKampanye;
use App\Filament\Resources\Kampanyes\Pages\EditKampanye;
use App\Filament\Resources\Kampanyes\Pages\ListKampanyes;
use App\Filament\Resources\Kampanyes\Schemas\KampanyeForm;
use App\Filament\Resources\Kampanyes\Tables\KampanyesTable;
use App\Models\Kampanye;
use App\Models\Kategori;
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

class KampanyeResource extends Resource
{
    protected static ?string $model = Kampanye::class;

    protected static ?string $recordTitleAttribute = 'judul_kampanye';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('pengguna_id')
                    ->relationship('pengguna', 'name')
                    ->required(),

                Select::make('kategori_id')
                    ->label('Kategori')
                    ->options(
                        Kategori::query()
                            ->pluck('nama_kategori', 'kategori_id')
                    )
                    ->searchable()
                    ->required(),

                TextInput::make('judul_kampanye')->required(),
                Textarea::make('deskripsi_kampanye')->required(),

                TextInput::make('target_dana')
                    ->numeric()
                    ->required(),

                DateTimePicker::make('tanggal_mulai')->required(),
                DateTimePicker::make('tanggal_selesai')->required(),

                Select::make('status_kampanye')
                    ->options([
                        'aktif' => 'Aktif',
                        'selesai' => 'Selesai',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_kampanye')
                    ->label('Judul Kampanye')
                    ->searchable(),

                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori'),

                TextColumn::make('target_dana')
                    ->money('IDR'),

                TextColumn::make('dana_terkumpul')
                    ->money('IDR'),

                TextColumn::make('status_kampanye')
                    ->badge(),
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
            'index' => ListKampanyes::route('/'),
            'create' => CreateKampanye::route('/create'),
            'edit' => EditKampanye::route('/{record}/edit'),
        ];
    }
}
