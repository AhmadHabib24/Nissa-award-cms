<?php

namespace App\Filament\Resources\VoteResource\Pages;

use App\Filament\Resources\VoteResource;
use App\Models\Category;
use App\Models\Nominee;
use App\Services\AdminVoteService;
use App\Services\VoteExportService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListVotes extends ListRecords
{
    protected static string $resource = VoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export')
                ->label('Export')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->modalHeading('Export votes')
                ->modalDescription('Choose a date range, category, and file format. Only votes within the selected range will be included.')
                ->modalSubmitActionLabel('Export')
                ->form([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\DatePicker::make('date_from')
                                ->label('From date')
                                ->required()
                                ->native(false)
                                ->maxDate(now()),
                            Forms\Components\DatePicker::make('date_to')
                                ->label('To date')
                                ->required()
                                ->native(false)
                                ->maxDate(now())
                                ->afterOrEqual('date_from'),
                        ]),
                    Forms\Components\Select::make('category_id')
                        ->label('Category')
                        ->options(function () {
                            return ['all' => 'All Categories']
                                + Category::query()->orderBy('name')->pluck('name', 'id')->all();
                        })
                        ->default('all')
                        ->required()
                        ->searchable(),
                    Forms\Components\Select::make('format')
                        ->label('File format')
                        ->options([
                            'csv' => 'CSV (.csv)',
                            'xlsx' => 'Excel (.xlsx)',
                        ])
                        ->default('csv')
                        ->required(),
                ])
                ->action(function (array $data, VoteExportService $exportService) {
                    $categoryId = $data['category_id'] === 'all'
                        ? null
                        : (int) $data['category_id'];

                    $votes = $exportService->queryVotes(
                        $data['date_from'],
                        $data['date_to'],
                        $categoryId,
                    );

                    if ($votes->isEmpty()) {
                        Notification::make()
                            ->title('No votes found')
                            ->body('No votes match the selected date range and category.')
                            ->warning()
                            ->send();

                        return;
                    }

                    return $exportService->download(
                        $data['format'],
                        $data['date_from'],
                        $data['date_to'],
                        $categoryId,
                    );
                }),
            Actions\Action::make('increaseVotes')
                ->label('Add votes')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->modalHeading('Add votes for a nominee')
                ->modalDescription('Increase vote count for any nominee. Votes are recorded as valid admin entries.')
                ->modalSubmitActionLabel('Add votes')
                ->form([
                    Forms\Components\Select::make('nominee_id')
                        ->label('Nominee')
                        ->searchable()
                        ->required()
                        ->options(
                            Nominee::query()
                                ->with('category:id,name')
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Nominee $nominee) => [
                                    $nominee->id => sprintf(
                                        '%s (%s)',
                                        $nominee->name,
                                        $nominee->category?->name ?? '-',
                                    ),
                                ])
                                ->all()
                        ),
                    Forms\Components\TextInput::make('count')
                        ->label('Number of votes to add')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(1000)
                        ->default(1)
                        ->required(),
                    Forms\Components\Textarea::make('note')
                        ->label('Internal note (optional)')
                        ->rows(2)
                        ->maxLength(255),
                ])
                ->action(function (array $data, AdminVoteService $adminVoteService): void {
                    $nominee = Nominee::query()->findOrFail($data['nominee_id']);

                    $added = $adminVoteService->addVotes(
                        $nominee,
                        (int) $data['count'],
                        $data['note'] ?? null,
                    );

                    Notification::make()
                        ->title("Added {$added} vote(s)")
                        ->body("Votes for {$nominee->name} have been increased.")
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
