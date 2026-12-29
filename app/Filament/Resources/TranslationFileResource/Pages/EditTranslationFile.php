<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\TranslationFileResource\Pages;

use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Locked;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
use Modules\Lang\Actions\MergeEditedTranslationsAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\Lang\Actions\WriteTranslationFileAction;
use Modules\Lang\Filament\Actions\LocaleSwitcherRefresh;
use Modules\Lang\Filament\Resources\TranslationFileResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use RuntimeException;
use Throwable;

class EditTranslationFile extends XotBaseEditRecord
{
    protected static string $resource = TranslationFileResource::class;

    /** File aperto: la lingua della sessione puo' cambiare prima del salvataggio, il file da scrivere no. */
    #[Locked]
    public ?string $editedPath = null;

    /** Impronta del file all'apertura: diversa al salvataggio, vuol dire che lo ha cambiato qualcun altro. */
    #[Locked]
    public ?string $editedHash = null;

    /**
     * @return array<string>
     */
    public function getTranslatableLocales(): array
    {
        return app(GetTranslatableLocalesAction::class)->execute();
    }

    protected function getHeaderActions(): array
    {
        return array_merge(
            ['locale-switcher' => LocaleSwitcherRefresh::make('lang')],
            parent::getHeaderActions(),
        );
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $path = $this->record->path ?? null;
        if (\is_string($path) && File::exists($path)) {
            $this->editedPath = $path;
            $this->editedHash = File::hash($path) ?: null;
            $line = WriteTranslationFileAction::codeLine($path);
            if ($line !== null) {
                // Detto subito: scoprirlo al salvataggio vuol dire aver scritto per niente.
                Notification::make()
                    ->warning()
                    ->persistent()
                    ->title(__('lang::translation_file.notifications.read_only'))
                    ->body(__('lang::translation_file.notifications.contains_code', ['file' => basename($path), 'line' => $line]))
                    ->send();
            }
        }
        if (\is_array($data['content'] ?? null)) {
            $data['content'] = app(MergeEditedTranslationsAction::class)->toFormState($data['content']);
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $key = $this->record->key ?? null;
        if (! \is_string($key) || $this->editedPath === null) {
            return $data;
        }
        if (! File::exists($this->editedPath) || File::hash($this->editedPath) !== $this->editedHash) {
            $this->stopSave(__('lang::translation_file.notifications.changed_meanwhile'));
        }

        // Un file senza testi non ha campi: il form non restituisce `content`.
        $edited = \is_array($data['content'] ?? null) ? $data['content'] : [];
        $panelLocale = app()->getLocale();

        try {
            $content = File::getRequire($this->editedPath);
            if (! \is_array($content)) {
                throw new RuntimeException(__('lang::translation_file.notifications.unreadable'));
            }

            // `persist()` scrive nella lingua corrente: qui serve quella del file aperto (`lang/<lingua>/nome.php`).
            app()->setLocale(basename(\dirname($this->editedPath)));
            app(SaveTransAction::class)->persist(
                $key,
                app(MergeEditedTranslationsAction::class)->execute($content, $edited),
            );
        } catch (Throwable $e) {
            app()->setLocale($panelLocale);
            report($e);
            $this->stopSave($e->getMessage());
        }
        app()->setLocale($panelLocale);
        $this->editedHash = File::hash($this->editedPath) ?: null;

        return $data;
    }

    private function stopSave(string $reason): never
    {
        Notification::make()
            ->danger()
            ->persistent()
            ->title(__('lang::translation_file.notifications.not_saved'))
            ->body($reason)
            ->send();

        throw new Halt;
    }

    protected function afterSave(): void
    {
        // Ricarica il record per aggiornare i dati
        if (is_object($this->record)) {
            $this->record->refresh();
        }
    }
}
