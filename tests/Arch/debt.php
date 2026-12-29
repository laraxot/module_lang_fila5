<?php

declare(strict_types=1);

/*
 * Debito di architettura di Modules\Lang: classi che oggi violano una regola di Modules/Xot/tests/Arch/ArchitectureTest.php.
 * Misurato il 2026-11-18. Solo in discesa: chi corregge una classe la toglie, chi aggiunge una voce lo spiega nella PR.
 * Ogni voce deve stare nel namespace di questo pacchetto (lo verifica ArchitectureTest).

 * ADR: Modules/Xot/docs/adr/0020-architecture-tests-pest-arch.md
 */

return [
    // funzioni di debug o deprecate (dd, dump, print_r, var_export, debug_backtrace…)
    'php' => [
        'Modules\Lang\Actions\CleanPlaceholderTranslationsAction',
        'Modules\Lang\Actions\Filament\AutoLabelAction',
        // `var_export()` scrive i valori nel file PHP delle traduzioni: e' il suo mestiere, non un residuo di debug.
        'Modules\Lang\Actions\ReadTranslationFileAction',
    ],
    // md5/sha1/uniqid/rand/extract nel codice di produzione: quasi sempre usi non crittografici (chiavi di cache, id), da rivedere uno per uno; factory e seeder sono esclusi a parte
    'security' => [
        // `tempnam()` crea il file in un colpo solo, leggibile solo dal processo: qui e' l'uso giusto.
        'Modules\Lang\Actions\WriteTranslationFileAction',
        'Modules\Lang\View\Components\LanguageSwitcher',
    ],
];
