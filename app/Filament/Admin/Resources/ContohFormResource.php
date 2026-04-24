<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ContohFormResource\Pages;
use App\Filament\Admin\Resources\ContohFormResource\RelationManagers;
use App\Models\ContohForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\HtmlString;

class ContohFormResource extends Resource
{
    protected static ?string $model = ContohForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama')
                            ->required()
                            ->extraInputAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>'))
                            ->maxLength(255),
                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ])
                            ->required()
                            ->extraInputAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->required()
                            ->extraAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        TextInput::make('kategori')
                            ->label('Kategori')
                            ->required()
                            ->extraInputAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->extraInputAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        FileUpload::make('gambar')
                            ->label('Gambar')
                            ->disk('public')
                            ->directory('contoh-form/gambar')
                            ->required()
                            ->extraAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        FileUpload::make('dokumen')
                            ->label('Dokumen')
                            ->disk('public')
                            ->directory('contoh-form/dokumen')
                            ->required()
                            ->extraAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        Toggle::make('is_admin')
                            ->label('Is Admin')
                            ->required()
                            ->extraAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                        Textarea::make('content')
                            ->label('Content')
                            ->required()
                            ->extraAttributes(['style' => 'border-color:red'])
                            ->helperText(new HtmlString('<small style="color:red">data wajib diisi</small>')),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis_kelamin'),
                Tables\Columns\TextColumn::make('kategori')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->date()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('gambar')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('dokumen')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_admin')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContohForms::route('/'),
            'create' => Pages\CreateContohForm::route('/create'),
            'edit' => Pages\EditContohForm::route('/{record}/edit'),
        ];
    }
}
