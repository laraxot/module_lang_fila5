<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources;

use Illuminate\Support\Facades\Config;
<<<<<<< HEAD
use Modules\Lang\Actions\ResolveDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\ResolveTranslatableLocalesAction;
=======
use Modules\Lang\Actions\GetDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
>>>>>>> laraxot/dev
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\CreateTranslationFile;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\EditTranslationFile;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\ListTranslationFiles;
use Modules\Lang\Models\TranslationFile;
use Modules\Xot\Filament\Resources\XotBaseResource;

class TranslationFileResource extends XotBaseResource
{
    protected static ?string $model = TranslationFile::class;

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

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListTranslationFiles::route('/'),
            'create' => CreateTranslationFile::route('/create'),
            // 'view' => Pages\ViewTranslationFile::route('/{record}'),
            'edit' => EditTranslationFile::route('/{record}/edit'),
        ];
    }
}
