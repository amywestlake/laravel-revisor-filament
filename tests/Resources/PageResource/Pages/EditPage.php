<?php

declare(strict_types=1);

namespace Indra\RevisorFilament\Tests\Resources\PageResource\Pages;

use Indra\RevisorFilament\Filament\EditRecord;
use Indra\RevisorFilament\Tests\Resources\PageResource;
use Indra\RevisorFilament\Filament\PublishAction;
use Indra\RevisorFilament\Filament\UnPublishAction;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PublishAction::make(),
            UnPublishAction::make(),
        ];
    }
}
