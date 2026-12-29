<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Unit;

use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Il selettore lingua usava classi DaisyUI che nessun build contiene: pallino del <li>, triangolo di
 * <summary> e menu nel flusso della pagina. La radice era un <li> fuori da una lista (#1315, story 6215).
 */
it('ha una radice valida e nasconde i marcatori senza dipendere da DaisyUI', function (): void {
    $blade = file_get_contents(module_path('Lang', 'resources/views/components/language-switcher.blade.php'));
    $markup = preg_replace('/\{\{--.*?--\}\}/s', '', $blade);

    Assert::assertMatchesRegularExpression('/^\s*(<\?php.*?\?>\s*)?<div class="language-switcher-container/s', $markup);
    Assert::assertStringContainsString('[&::-webkit-details-marker]:hidden', $markup);
    Assert::assertStringContainsString('list-none', $markup);
    foreach (['btn btn-ghost', 'dropdown-content', ' menu '] as $daisy) {
        Assert::assertStringNotContainsString($daisy, $markup);
    }
});
