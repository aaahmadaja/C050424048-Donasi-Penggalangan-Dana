<?php

namespace App\Filament\Resources\Pembayarans;

use App\Filament\Resources\Pembayarans\Pages\CreatePembayaran;
use App\Filament\Resources\Pembayarans\Pages\EditPembayaran;
use App\Filament\Resources\Pembayarans\Pages\ListPembayarans;
use App\Models\Pembayaran;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;  
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    /* =========================
    | FORM
     ========================= */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('id_donasi')
                ->relationship('donasi', 'id_donasi')
                ->label('Donasi')
                ->required()
                ->disabled(fn ($record) =>
                    $record && $record->status_pembayaran === 'berhasil'
                ),

            Select::make('metode_pembayaran')
                ->options([
                    'transfer_bank' => 'Transfer Bank',
                    'e_wallet'      => 'E-Wallet',
                    'kartu_kredit'  => 'Kartu Kredit',
                ])
                ->required()
                ->disabled(fn ($record) =>
                    $record && $record->status_pembayaran === 'berhasil'
                ),

            Select::make('status_pembayaran')
                ->options([
                    'pending'  => 'Pending',
                    'berhasil' => 'Berhasil',
                    'gagal'    => 'Gagal',
                ])
                ->required()
                ->disabled(fn ($record) =>
                    $record && $record->status_pembayaran === 'berhasil'
                ),

            TextInput::make('jumlah_pembayaran')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->disabled(fn ($record) =>
                    $record && $record->status_pembayaran === 'berhasil'
                ),

            DateTimePicker::make('tanggal_pembayaran')
                ->required()
                ->disabled(fn ($record) =>
                    $record && $record->status_pembayaran === 'berhasil'
                ),
        ]);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canViewAny() : bool 
    {
        return auth()->user()->isAdmin();
    }

    public static function canEdit($record): bool
    {
        return $record->status_pembayaran !== 'berhasil';
    }

    public static function canDelete($record): bool
    {
        return $record->status_pembayaran !== 'berhasil';
    }

    /* =========================
    | TABLE
     ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pembayaran_id')
                    ->label('ID Pembayaran')
                    ->sortable(),

                TextColumn::make('id_donasi')
                    ->label('ID Donasi'),

                TextColumn::make('metode_pembayaran'),

                TextColumn::make('jumlah_pembayaran')
                    ->money('IDR', locale: 'id_ID'),

                TextColumn::make('status_pembayaran')
                    ->badge(),

                TextColumn::make('tanggal_pembayaran')
                    ->dateTime(),
            ]);
    }

    /* =========================
    | RELATIONS
     ========================= */
    public static function getRelations(): array
    {
        return [];
    }

    /* =========================
    | PAGES
     ========================= */
    public static function getPages(): array
    {
        return [
            'index'  => ListPembayarans::route('/'),
            'create' => CreatePembayaran::route('/create'),
            'edit'   => EditPembayaran::route('/{record}/edit'),
        ];
    }
}
