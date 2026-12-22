<?php

namespace App\Filament\Resources\EditionResource\Pages;

use App\Filament\Resources\EditionResource;
use App\Models\Edition;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateEdition extends CreateRecord
{
    protected static string $resource = EditionResource::class;

    protected function beforeCreate(): void
    {
        $year = (string) ($this->form->getState()['year'] ?? '');

        $existing = Edition::query()->where('year', $year)->first();

        if ($existing) {
            Notification::make()
                ->title("Edition {$year} already exists")
                ->body('Opening the existing edition so you can update venue, date, image, and homepage settings.')
                ->warning()
                ->send();

            $this->redirect(EditionResource::getUrl('edit', ['record' => $existing]), navigate: true);

            $this->halt();
        }
    }
}