<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoteResource\Pages;
use App\Filament\Resources\VoteResource\RelationManagers;
use App\Models\Vote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VoteResource extends Resource
{
    protected static ?string $model = Vote::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('nominee_id')
                    ->relationship('nominee', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('edition_id')
                    ->relationship('edition', 'year')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('voter_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('voter_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('voter_phone')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('verified_at'),
                Forms\Components\TextInput::make('ip_address')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\Select::make('source')
                    ->options([
                        'user' => 'Public user',
                        'admin' => 'Admin added',
                    ])
                    ->disabled()
                    ->dehydrated(),
                Forms\Components\Select::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'suspicious' => 'Suspicious / warning',
                        'rejected' => 'Rejected',
                    ])
                    ->default('valid')
                    ->required()
                    ->helperText('Mark suspicious or rejected if the vote looks like a bot or is invalid.'),
                Forms\Components\Textarea::make('reason')
                    ->label('Admin warning / notes')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('e.g. Duplicate email attempt, invalid phone, bot suspected…'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nominee.name')
                    ->label('Nominee')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('edition.year')
                    ->label('Edition')
                    ->sortable(),
                Tables\Columns\TextColumn::make('voter_name')
                    ->label('Voter Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('voter_email')
                    ->label('Voter Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('voter_phone')
                    ->label('Voter Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'valid',
                        'warning' => 'suspicious',
                        'danger' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('reason')
                    ->label('Warning')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->colors([
                        'gray' => 'admin',
                        'info' => 'user',
                    ])
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('ip_address')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('verified_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Voted At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('edition')
                    ->relationship('edition', 'year'),
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'suspicious' => 'Suspicious',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListVotes::route('/'),
            'create' => Pages\CreateVote::route('/create'),
            'edit' => Pages\EditVote::route('/{record}/edit'),
        ];
    }
}
