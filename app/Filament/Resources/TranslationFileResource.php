<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Modules\Lang\Actions\GetDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\CreateTranslationFile;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\EditTranslationFile;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\ListTranslationFiles;
use Modules\Lang\Models\TranslationFile;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Filament\Traits\NotCreatableResourceTrait;

class TranslationFileResource extends XotBaseResource
{
    use NotCreatableResourceTrait;

    protected static ?string $model = TranslationFile::class;

    public static function getDefaultTranslatableLocale(): string
    {
        return app(GetDefaultTranslatableLocaleAction::class)->execute(Config::string('app.locale', 'it'));
    }

    /**
     * @return array<int, string>
     */
    public static function getTranslatableLocales(): array
    {
        return app(GetTranslatableLocalesAction::class)->execute();
    }

    /**
     * L'elenco legge i file di `lang/`: eliminare la riga rispondeva «Eliminato» senza toccare il file, e la riga tornava
     * alla pagina dopo. Vale anche per il super-admin, che salta le policy.
     *
     * @SuppressWarnings("PHPMD.UnusedFormalParameter")
     */
    #[\Override]
    public static function canDelete(Model $record): bool
    {
        return false;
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
