<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\Pages;

use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;
use Modules\Lang\Filament\Actions\ActiveLocaleSelect;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

abstract class LangBaseEditRecord extends XotBaseEditRecord
{
    use Translatable;

    protected static string $resource; // = SectionResource::class;

    protected function getHeaderActions(): array
    {
        return array_merge(
            ['locale-switcher' => ActiveLocaleSelect::make()],
            parent::getHeaderActions(),
        );
    }
}
