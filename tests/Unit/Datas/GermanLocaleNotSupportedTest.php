<?php

declare(strict_types=1);

use Modules\Lang\Actions\ListLocaleOptionsAction;
use Modules\Lang\Datas\LangConfigData;
use Modules\Lang\Tests\TestCase;

uses(TestCase::class)->group('no-lang-db');

// Issue #1315 (lotto D): il tedesco e' incompleto (143 file lang contro 203 it) ed e'
// dichiarato non supportato. Config sito, editor traduzioni e selettori devono restare
// coerenti: finche' de non raggiunge la parita' di chiavi con it, non va offerto in UI.
test('german is not a supported locale until lang parity with italian', function (): void {
    $supported = config('laravellocalization.supportedLocales');
    $supported = is_array($supported) ? array_keys($supported) : [];

    expect($supported)->toBe(['en', 'it'])
        ->and(LangConfigData::from([])->supported_locales)->toBe(['it', 'en'])
        ->and((new ListLocaleOptionsAction)->execute())->not->toHaveKey('de');
});
