<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\TranslationFileResource\Pages;

use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Livewire\Attributes\Locked;
use Modules\Lang\Actions\GetTranslatableLocalesAction;
use Modules\Lang\Actions\MergeEditedTranslationsAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\Lang\Filament\Actions\LocaleSwitcherRefresh;
use Modules\Lang\Filament\Resources\TranslationFileResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Throwable;

class EditTranslationFile extends XotBaseEditRecord
{
    protected static string $resource = TranslationFileResource::class;

    /** Lingua del file aperto. */
    #[Locked]
    public ?string $editedLocale = null;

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
        $this->editedLocale = app()->getLocale();
        if (\is_array($data['content'] ?? null)) {
            $data['content'] = app(MergeEditedTranslationsAction::class)->toFormState($data['content']);
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $key = $this->record->key ?? null;
        $content = $this->record->content ?? null;
        if (! \is_string($key)) {
            return $data;
        }
        // Un file che non si carica arriva senza testi: «Salvato» sarebbe falso.
        if (! \is_array($content)) {
            $this->stopSave(__('lang::translation_file.notifications.unreadable'));
        }

        // La lingua sta nella sessione: cambiata in un'altra scheda, i testi di questa finirebbero nel file dell'altra.
        if ($this->editedLocale !== null && $this->editedLocale !== app()->getLocale()) {
            $this->stopSave(__('lang::translation_file.notifications.locale_changed', [
                'locale' => mb_strtoupper($this->editedLocale),
            ]));
        }

        // Un file senza testi non ha campi: il form non restituisce `content`.
        $edited = \is_array($data['content'] ?? null) ? $data['content'] : [];

        try {
            app(SaveTransAction::class)->persist(
                $key,
                app(MergeEditedTranslationsAction::class)->execute($content, $edited),
            );
        } catch (Throwable $e) {
            report($e);
            $this->stopSave($e->getMessage());
        }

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
