<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources;

use Illuminate\Support\Facades\Config; // Temporaneamente commentato per compatibilità Filament 4.x
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;
<<<<<<< HEAD
use Modules\Lang\Actions\ResolveDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\ResolveTranslatableLocalesAction;
=======
use Modules\Lang\Actions\GetDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
>>>>>>> laraxot/dev
use Modules\Xot\Filament\Resources\XotBaseResource;

abstract class LangBaseResource extends XotBaseResource
{
    use Translatable; // Temporaneamente commentato per compatibilità Filament 4.x

    // Temporaneamente commentato per compatibilità Filament 4.x
    public static function getDefaultTranslatableLocale(): string
    {
<<<<<<< HEAD
        return app(ResolveDefaultTranslatableLocaleAction::class)->execute(Config::string('app.locale', 'it'));
=======
        return app(GetDefaultTranslatableLocaleAction::class)->execute(Config::string('app.locale', 'it'));
>>>>>>> laraxot/dev
    }

    /**
     * @return array<int, string>
     */
    public static function getTranslatableLocales(): array
    {
<<<<<<< HEAD
        return app(ResolveTranslatableLocalesAction::class)->execute();
=======
        return app(GetTranslatableLocalesAction::class)->execute();
>>>>>>> laraxot/dev
    }
}
