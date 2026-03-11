<?php

declare(strict_types=1);

namespace Indra\RevisorFilament\Tests\Resources\PageResource\Pages;

use Indra\RevisorFilament\Filament\ViewVersion;
use Indra\RevisorFilament\Tests\Resources\PageResource;
use Indra\RevisorFilament\Filament\RevertAction;

class ViewPageVersion extends ViewVersion
{
    protected static string $resource = PageResource::class;

    public function getHeaderActions(): array
    {
        return [
            RevertAction::make(),
        ];
    }
}
