<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Riporta nel contenuto di un file di lingua i soli testi cambiati nel form del pannello.
 *
 * Il form non restituisce il file com'era: un testo vuoto torna `null` (e `trans()` stamperebbe la chiave grezza),
 * un gruppo vuoto non torna affatto, numeri e booleani tornano testo. Qui comanda il file: struttura, ordine e tipi
 * restano i suoi.
 *
 * @see docs/translation-file-editor.md
 */
class MergeEditedTranslationsAction
{
    use QueueableAction;

    /**
     * Chiave del file come segmento del percorso di un campo: nello stato del form il punto separa i livelli, e
     * `description.required` diventerebbe un gruppo.
     */
    public static function fieldKey(int|string $key): string
    {
        return str_replace('.', '%2E', (string) $key);
    }

    /**
     * Il contenuto come lo vuole il form: chiavi senza punti e solo testi, perché un booleano (`'searchable' => true`)
     * in un campo di testo non passa la convalida.
     *
     * @param  array<array-key, mixed>  $content
     * @return array<array-key, mixed>
     */
    public function toFormState(array $content): array
    {
        $state = [];
        foreach ($content as $key => $value) {
            $state[self::fieldKey($key)] = is_array($value)
                ? $this->toFormState($value)
                : SafeStringCastAction::cast($value);
        }

        return $state;
    }

    /**
     * @param  array<array-key, mixed>  $original
     * @param  array<array-key, mixed>  $edited
     * @return array<array-key, mixed>
     */
    public function execute(array $original, array $edited): array
    {
        foreach ($original as $key => $value) {
            $field = self::fieldKey($key);
            if (! array_key_exists($field, $edited)) {
                continue;
            }

            if (is_array($value)) {
                $original[$key] = is_array($edited[$field]) ? $this->execute($value, $edited[$field]) : $value;

                continue;
            }

            $text = SafeStringCastAction::cast($edited[$field]);
            if ($text === SafeStringCastAction::cast($value)) {
                continue;
            }
            // L'ordine di menu resta un numero: `'sort' => 20`, non `'20'`.
            $original[$key] = match (true) {
                is_int($value) && (string) (int) $text === $text => (int) $text,
                is_bool($value) && in_array($text, ['', '0', '1'], true) => $text === '1',
                default => $text,
            };
        }

        return $original;
    }
}
