<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Modules\Lang\Actions\SaveTransAction;
use Modules\Lang\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\glob;

uses(TestCase::class);

/*
 * Il salvataggio dal pannello di traduzione riscrive un file che ogni pagina carica (#1314): prima della
 * sostituzione resta una copia riconoscibile, e il resto della cache dell'applicazione non viene toccato.
 */
beforeEach(function (): void {
    app()->setLocale('it');
    $this->fileName = 'panel_save_'.uniqid();
    $this->path = module_path('Lang', 'lang/it/'.$this->fileName.'.php');
    File::put($this->path, "<?php\n\nreturn ['navigation' => ['sort' => 10], 'title' => 'Prima'];\n");
});

afterEach(function (): void {
    File::delete($this->path);
    File::delete(File::glob(storage_path('app/backups/translations/*'.$this->fileName.'.php')));
});

test('ogni salvataggio dal pannello lascia una copia con modulo e lingua', function (): void {
    app(SaveTransAction::class)->persist('lang::'.$this->fileName.'.title', 'Dopo');
    app(SaveTransAction::class)->persist('lang::'.$this->fileName.'.title', 'Ancora');

    $copies = glob(storage_path('app/backups/translations/*_Modules__Lang__lang__it__'.$this->fileName.'.php'));
    $titles = array_map(static fn (string $copy): mixed => data_get(File::getRequire($copy), 'title'), $copies);
    sort($titles);

    Assert::assertSame(['Dopo', 'Prima'], $titles);
    Assert::assertSame(['navigation' => ['sort' => 10], 'title' => 'Ancora'], File::getRequire($this->path));
});

test('il salvataggio mostra subito il testo nuovo e non svuota la cache dell\'applicazione', function (): void {
    Cache::put('altro-modulo', 'resta');
    Assert::assertSame('Prima', trans('lang::'.$this->fileName.'.title'));

    app(SaveTransAction::class)->persist('lang::'.$this->fileName.'.title', 'Dopo');

    Assert::assertSame('Dopo', trans('lang::'.$this->fileName.'.title'));
    Assert::assertSame('resta', Cache::get('altro-modulo'));
});
