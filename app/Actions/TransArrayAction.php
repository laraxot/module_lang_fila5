<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Support\Arr;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Action per la traduzione di elementi di una collezione.
<<<<<<< HEAD
=======
 *
 * @see docs/contracts/trans-array-action.md
 *
 * @contract docs/contracts/trans-array-action.md
>>>>>>> laraxot/dev
 */
class TransArrayAction
{
    use QueueableAction;

    public ?string $transKey;

    /**
<<<<<<< HEAD
     * Esegue la traduzione di una collezione.
=======
     * Traduce ogni elemento di un array, conservandone le chiavi.
>>>>>>> laraxot/dev
     *
     * @param  array<int|string, mixed>  $array
     * @return array<int|string, string>
     */
    public function execute(array $array, ?string $transKey): array
    {
<<<<<<< HEAD
        if ($transKey === null) {
            $result = Arr::map($array, SafeStringCastAction::cast(...));
            if (is_array($result)) {
                $stringResult = [];
                foreach ($result as $key => $value) {
                    $stringResult[$key] = is_string($value) ? $value : '';
                }

                return $stringResult;
            }

            return [];
=======
        // Arr::map conserva le chiavi e sia cast() sia trans() restituiscono gia' string:
        // nessun filtro a valle serve.
        if ($transKey === null) {
            return Arr::map($array, SafeStringCastAction::cast(...));
>>>>>>> laraxot/dev
        }

        $this->transKey = $transKey;

<<<<<<< HEAD
        $result = Arr::map($array, $this->trans(...));
        if (is_array($result)) {
            $stringResult = [];
            foreach ($result as $key => $value) {
                $stringResult[$key] = is_string($value) ? $value : '';
            }

            return $stringResult;
        }

        return [];
=======
        return Arr::map($array, $this->trans(...));
>>>>>>> laraxot/dev
    }

    /**
     * Traduce un singolo elemento.
     *
     * @param  mixed  $item  L'elemento da tradurre
     * @return string L'elemento tradotto o l'elemento originale se la traduzione non esiste
     */
    public function trans(mixed $item): string
    {
        // Converte l'item in stringa se non lo è già
        if (! \is_string($item)) {
            $item = SafeStringCastAction::cast($item);
        }

        if ($item === '' || $item === '0' || $this->transKey === null) {
            return $item;
        }

        // Prima prova la traduzione diretta
        $key = $this->transKey.'.'.$item.'.label';

        $trans = trans($key);

        // Se la traduzione esiste ed è una stringa, la restituisce
        if ($trans !== $key && \is_string($trans)) {
            return $trans;
        }

        // Seconda prova: sostituisce i punti con underscore
        $itemWithUnderscore = str_replace('.', '_', $item);
        $keyWithUnderscore = $this->transKey.'.'.$itemWithUnderscore;
        $transWithUnderscore = trans($keyWithUnderscore);

        // Se la traduzione con underscore esiste ed è una stringa, la restituisce
        if ($transWithUnderscore !== $keyWithUnderscore && \is_string($transWithUnderscore)) {
            return $transWithUnderscore;
        }

        // Se nessuna traduzione è stata trovata, restituisce l'elemento originale
        return $item;
    }
}
