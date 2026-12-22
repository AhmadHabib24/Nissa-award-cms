<?php

namespace App\Filament\Pages;

use App\Support\VotingSettings;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageVotingSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static ?string $navigationLabel = 'Voting display';

    protected static ?string $title = 'Website voting display';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.manage-voting-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'website_voting_public' => VotingSettings::isPublicVisible(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Public website')
                    ->description('Control whether visitors see live vote counts and can submit votes from the home page and Vote page.')
                    ->schema([
                        Toggle::make('website_voting_public')
                            ->label('Show vote counts & allow public voting')
                            ->helperText('When off, vote totals are hidden and Vote buttons are locked (admin-added votes in the panel are unchanged).')
                            ->default(true),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        VotingSettings::setPublicVisible((bool) ($state['website_voting_public'] ?? false));

        Notification::make()
            ->title('Voting display updated')
            ->success()
            ->send();
    }
}