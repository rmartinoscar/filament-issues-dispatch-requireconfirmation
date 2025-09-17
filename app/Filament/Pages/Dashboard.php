<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\Attributes\On;

class Dashboard extends BaseDashboard
{
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components(array_merge(parent::content($schema)->getComponents(), [
                Section::make('Test zone')
                    ->schema([
                        Action::make('action')
                            ->requiresConfirmation()
                            ->action(fn () => $this->trigger()),
                        TextEntry::make('action_textentry')
                            ->hiddenLabel()
                            ->state('This will ask for confirmation before sending the Notification'),
                        Action::make('action_dispatch')
                            ->requiresConfirmation()
                            ->action(fn () => $this->dispatch('trigger')),
                        TextEntry::make('action_dispatch_textentry')
                            ->hiddenLabel()
                            ->state('This will ask for confirmation before sending the Notification'),
                        Action::make('dispatch')
                            ->requiresConfirmation()
                            ->dispatch('trigger'),
                        TextEntry::make('trigger_textentry')
                            ->hiddenLabel()
                            ->state('This will send the Notification without asking for confirmation'),
                    ]),
            ]));
    }

    #[On('trigger')]
    public function trigger(): void
    {
        Notification::make()->title('success')->send();
    }
}
