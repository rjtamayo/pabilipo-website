<?php

namespace App\Filament\Resources\SitePages\Pages;

use App\Filament\Resources\SitePages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('View page')->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url(fn () => $this->getRecord()->url(), shouldOpenInNewTab: true),
            DeleteAction::make()->visible(fn () => PageResource::canDelete($this->getRecord())),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Slug and status are admin-only; ignore them for anyone else even if posted.
        if (! auth()->user()?->isAdmin()) {
            unset($data['slug'], $data['is_enabled']);
        }

        return $data;
    }
}
