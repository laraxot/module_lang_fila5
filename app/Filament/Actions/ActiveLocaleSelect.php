<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Actions;

use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;

/**
 * Tendina con la lingua dei campi traducibili che si stanno leggendo o scrivendo; non cambia la lingua del pannello
 * (quello lo fa LocaleSwitcherRefresh).
 *
 * LangServiceProvider disegna ogni azione senza record come pulsante: qui il pulsante copriva la tendina e «Locale» non
 * faceva niente. Si rimette la vista della tendina.
 *
 * @see LocaleSwitcherRefresh
 */
class ActiveLocaleSelect extends LocaleSwitcher
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->view = self::SELECT_VIEW;
        $this->label(__('lang::hardcoded_ui.content_language'));
    }
}
