<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Actions;

use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\App;
use Modules\Lang\Actions\GetDefaultTranslatableLocaleAction;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
use Modules\Lang\Actions\ListLocaleOptionsAction;
use Modules\Xot\Filament\Actions\XotBaseAction;

/**
 * Pulsante «Lingua: IT» delle pagine delle traduzioni: sceglie la lingua del pannello, quindi anche i file di lingua che
 * si vedono, e ricarica la pagina.
 */
class LocaleSwitcherRefresh extends XotBaseAction
{
    public string $fullUrl = '#';

    public string $lang = '';

    protected function setUp(): void
    {
        parent::setUp();
        $languageOptions = app(ListLocaleOptionsAction::class)->execute(app(GetTranslatableLocalesAction::class)->execute());
        $lang = session()->get('locale');
        if (! is_string($lang)) {
            $lang = app(GetDefaultTranslatableLocaleAction::class)->execute('it');
        }
        app()->setLocale($lang);
        $this->lang = app()->getLocale();
        $this->fullUrl = request()->fullUrl();
        $this->label(__('lang::hardcoded_ui.panel_language', ['locale' => mb_strtoupper($this->lang)]))
            ->icon('heroicon-o-language')
            ->schema([
                Select::make('locale')
                    ->label(__('lang::hardcoded_ui.select_language'))
                    ->options($languageOptions)
                    ->default($this->lang)
                    ->live()
                    ->required(),
            ])
            ->action(function (array $data) {
                $this->applyLocale(self::normalizeLocale($data['locale'] ?? null));

                return redirect(request()->header('Referer'));
            })
            ->modalHeading(__('lang::hardcoded_ui.change_language'))
            ->color('gray');
    }

    /**
     * Coerce l'input form (mixed) a una locale stringa.
     *
     * Scopo: tenere il bordo Filament separato dal contratto di dominio
     * {@see applyLocale()}. Fallback `en` se il valore non e' stringa.
     */
    public static function normalizeLocale(mixed $raw): string
    {
        return \is_string($raw) ? $raw : 'en';
    }

    /**
     * Applica la lingua scelta a sessione e applicazione.
     *
     * Scopo: un solo contratto di dominio — una stringa locale — non un blob form.
     * Estratto dalla closure di `->action()` per renderlo verificabile senza montare
     * Filament ne' simulare una richiesta HTTP.
     */
    public function applyLocale(string $locale): void
    {
        session()->put('locale', $locale);
        App::setLocale($locale);
    }
}
