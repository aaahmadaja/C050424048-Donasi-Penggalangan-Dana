<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Login')
                    ->required()
                    ->live(onBlur: True)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('nama_donatur', $state)),

                TextInput::make('nama_donatur')
                    ->label('Nama Donatur')
                    ->required(),

                TextInput::make('email')
                    ->label('Email Donatur')
                    ->email()
                    ->required(),

                Select::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'owner' => 'Owner',
                        'user'  => 'User',
                    ])
                    ->required(),

                TextInput::make('password')
                    ->password()
                    ->revealable() // tombol mata
                    ->label('Password')
                    ->helperText('Kosongkan jika tidak ingin mengubah password')
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nama_donatur')
                    ->label('Nama Donatur')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('email_pengguna')
                    ->label('Email Donatur')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'admin' => 'danger',
                        'owner' => 'warning',
                        'user'  => 'success',
                        default => 'gray',
                    }),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
