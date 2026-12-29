<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Modules\Lang\Actions\MergeEditedTranslationsAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\Lang\Actions\WriteTranslationFileAction;
use Modules\Lang\Filament\Resources\TranslationFileResource\Pages\EditTranslationFile;
use Modules\Lang\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Aprire un file di lingua nel pannello e salvare non deve cambiare nulla oltre al testo modificato (#1314): i testi
 * vuoti diventavano `null`, le chiavi con un punto si spezzavano in livelli e i gruppi vuoti sparivano.
 */
beforeEach(function (): void {
    app()->setLocale('it');
    session()->put('locale', 'it');
    $this->fileName = 'panel_shape_'.uniqid();
    $this->path = module_path('Lang', 'lang/it/'.$this->fileName.'.php');
    $this->content = [
        'navigation' => ['sort' => 10, 'searchable' => true],
        'title' => 'Prima',
        'tooltip' => '',
        'description.required' => 'Obbligatoria',
        'actions' => [],
        // Chiave uguale a un file di lingua di Laravel: l'etichetta tradotta sarebbe un array.
        'validation' => 'Regole',
        'righe' => "Una\nDue",
    ];
    File::put($this->path, "<?php\n\nreturn ".var_export($this->content, true).";\n");

    $user = User::factory()->create();
    Role::findOrCreate('super-admin', 'web');
    $user->assignRole('super-admin');
    $this->actingAs($user);
    Filament::setCurrentPanel(Filament::getPanel('lang::admin'));
});

afterEach(function (): void {
    File::delete($this->path);
    File::delete(File::glob(storage_path('app/backups/translations/*'.$this->fileName.'.php')));
});

test('salvare senza modifiche lascia il file identico, tipi compresi', function (): void {
    Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->call('save')
        ->assertHasNoErrors();

    Assert::assertSame($this->content, File::getRequire($this->path));
});

test('cambia solo il testo modificato, anche sotto una chiave con il punto', function (): void {
    Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->assertSet('data.content.description%2Erequired', 'Obbligatoria')
        ->set('data.content.description%2Erequired', 'Serve')
        ->set('data.content.navigation.sort', '20')
        ->set('data.content.title', '')
        ->call('save')
        ->assertHasNoErrors();

    $expected = array_replace($this->content, ['description.required' => 'Serve', 'title' => '']);
    $expected['navigation']['sort'] = 20;
    Assert::assertSame($expected, File::getRequire($this->path));
});

test('un file che contiene codice non si riscrive e il motivo si legge nel pannello', function (): void {
    $source = "<?php\n\nreturn array_merge(['title' => 'Prima'], []);\n";
    File::put($this->path, $source);

    Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->set('data.content.title', 'Dopo')
        ->call('save')
        ->assertNotified(__('lang::translation_file.notifications.not_saved'));

    Assert::assertSame($source, File::get($this->path));
});

test('se la lingua cambia in un\'altra scheda si salva comunque il file aperto', function (): void {
    $page = Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->set('data.content.title', 'Dopo');

    app()->setLocale('en');
    $page->call('save')->assertHasNoErrors();

    Assert::assertSame(array_replace($this->content, ['title' => 'Dopo']), File::getRequire($this->path));
    Assert::assertFileDoesNotExist(module_path('Lang', 'lang/en/'.$this->fileName.'.php'));
});

test('se qualcun altro ha cambiato il file il salvataggio si ferma e non lo sovrascrive', function (): void {
    $page = Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->set('data.content.title', 'Mio');
    $other = "<?php\n\nreturn ".var_export(['title' => 'Di un altro'] + $this->content, true).";\n";
    File::put($this->path, $other);

    $page->call('save')->assertNotified(__('lang::translation_file.notifications.not_saved'));

    Assert::assertSame($other, File::get($this->path));
});

test('due salvataggi di seguito nella stessa pagina riescono', function (): void {
    Livewire::test(EditTranslationFile::class, ['record' => 'lang::'.$this->fileName])
        ->set('data.content.title', 'Uno')
        ->call('save')
        ->set('data.content.title', 'Due')
        ->call('save')
        ->assertHasNoErrors();

    Assert::assertStringContainsString("'title' => 'Due'", File::get($this->path));
});

test('un file con nomi di classe e solo dati', function (): void {
    File::put($this->path, "<?php\n\nuse Modules\\Lang\\Models\\Post;\n\nreturn [Post::class => 'Articolo', \\stdClass::class => 'Vuoto'];\n");
    Assert::assertNull(WriteTranslationFileAction::codeLine($this->path));

    File::put($this->path, "<?php\n\nreturn ['a' => PHP_EOL];\n");
    Assert::assertSame(3, WriteTranslationFileAction::codeLine($this->path));
});

test('raccogliere una chiave mancante in un file con codice non fa cadere la pagina', function (): void {
    config(['lang.save_missing_translations' => true]);
    $source = "<?php\n\nreturn array_merge(['title' => 'Prima'], []);\n";
    File::put($this->path, $source);

    app(SaveTransAction::class)->execute('lang::'.$this->fileName.'.nuova', 'Nuova');

    Assert::assertSame($source, File::get($this->path));
});

test('quello che il form non restituisce resta com\'era', function (): void {
    Assert::assertSame(
        ['a' => 'x', 'vuoto' => '', 'gruppo' => ['b' => 'nuovo'], 'spento' => false],
        app(MergeEditedTranslationsAction::class)->execute(
            ['a' => 'x', 'vuoto' => '', 'gruppo' => ['b' => 'c'], 'spento' => true],
            ['vuoto' => null, 'gruppo' => ['b' => 'nuovo'], 'spento' => '0', 'estranea' => 'no'],
        ),
    );
});
