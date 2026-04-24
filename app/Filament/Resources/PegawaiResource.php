<?php

namespace App\Filament\Resources;

// Tambahkan import untuk sub-folder Pages
use App\Filament\Resources\PegawaiResource\Pages;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Import Components Form
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

// Import Columns Table
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationLabel = 'Pegawai';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nama')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true), // Supaya email tidak duplikat

            TextInput::make('no_hp')
                ->label('No. Handphone')
                ->required(),

            Textarea::make('alamat')
                ->rows(3),

            Radio::make('jenis_kelamin')
                ->options([
                    'Laki-laki' => 'Laki-laki',
                    'Perempuan' => 'Perempuan',
                ])
                ->inline() // Biar hemat tempat ke samping
                ->required(),

            DatePicker::make('tanggal_lahir')
                ->label('Tanggal Lahir')
                ->native(false)
                ->displayFormat('d/m/Y')
                ->required(),

            TextInput::make('jabatan')
                ->required(),

            DatePicker::make('tanggal_masuk')
                ->label('Tanggal Masuk Kerja')
                ->native(false)
                ->displayFormat('d/m/Y')
                ->required(),

            TextInput::make('gaji')
                ->numeric()
                ->prefix('Rp') // Menambah awalan Rupiah
                ->required(),

            FileUpload::make('foto_ktp')
                ->label('Foto e-KTP')
                ->image()
                ->directory('ktp')
                ->acceptedFileTypes(['image/jpeg', 'image/png'])
                ->required(),

            FileUpload::make('foto')
                ->label('Foto Profil')
                ->image()
                ->directory('foto'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama')
                ->searchable()
                ->sortable(),

            TextColumn::make('jabatan')
                ->sortable(),

            TextColumn::make('email'),

            TextColumn::make('no_hp')
                ->label('No. HP'),

            TextColumn::make('jenis_kelamin')
                ->toggleable(isToggledHiddenByDefault: true), // Disembunyikan, bisa dimunculkan di menu kolom

            TextColumn::make('tanggal_lahir')
                ->date('d/m/Y')
                ->toggleable(isToggledHiddenByDefault: true),

            ImageColumn::make('foto_ktp')
                ->label('KTP'),

            ImageColumn::make('foto')
                ->label('Profil')
                ->circular(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }
}