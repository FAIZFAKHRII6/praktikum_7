<?php

namespace App\Filament\Admin\Resources\ContohFormResource\Pages;

use App\Filament\Admin\Resources\ContohFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\View\View;

class EditContohForm extends EditRecord
{
    protected static string $resource = ContohFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getFooter(): ?View
    {
        return view('filament.custom.ubah-password');
    }
}
