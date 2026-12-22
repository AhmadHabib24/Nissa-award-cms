<?php

namespace App\Filament\Resources\VoteResource\Pages;

use App\Filament\Resources\VoteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVote extends EditRecord
{
    protected static string $resource = VoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('markValid')
                ->label('Mark valid')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->action(fn () => $this->record->update(['status' => 'valid', 'reason' => null]))
                ->visible(fn () => $this->record->status !== 'valid'),
            Actions\Action::make('markSuspicious')
                ->label('Flag suspicious')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('reason')
                        ->label('Warning note')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->record->update([
                        'status' => 'suspicious',
                        'reason' => $data['reason'],
                    ]);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
