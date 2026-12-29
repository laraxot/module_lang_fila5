<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Translation\Translator;
use Spatie\QueueableAction\QueueableAction;

use function Safe\date;
use function Safe\rename;

/**
 * Sostituisce un file di lingua: copia di sicurezza, controllo della sintassi, scrittura atomica.
 * Ci passa ogni salvataggio dal pannello di traduzione (`SaveTransAction::persist()`).
 *
 * @see docs/wiki/topics/translation-files.md
 * @see docs/contracts/operazioni-generali.md
 *
 * @contract docs/contracts/operazioni-generali.md
 */
class WriteTranslationFileAction
{
    use QueueableAction;

    /**
     * Scrive il contenuto in un file di traduzione con backup automatico.
     *
     * @param  string  $filePath  Percorso del file di traduzione
     * @param  array<array-key, mixed>  $translations  Traduzioni da scrivere
     * @return bool True se il file è stato scritto con successo
     */
    public function execute(string $filePath, array $translations): bool
    {
        // Converte le traduzioni in formato PHP
        $readAction = app(ReadTranslationFileAction::class);
        $phpContent = $readAction->toPhp($translations);

        // Verifica la sintassi PHP prima di scrivere
        $this->validatePhpSyntax($phpContent);

        $this->assertPlainData($filePath);
        $this->createBackup($filePath);

        if (! $this->putTranslationFile($filePath, $phpContent)) {
            throw new \Exception("Impossibile scrivere il file: {$filePath}");
        }

        // Pulisci la cache delle traduzioni
        $this->clearTranslationCache();

        return true;
    }

    /**
     * Scrive il file in modo atomico: prima un file temporaneo nella stessa cartella,
     * poi rename(). Un file di lingua scritto a meta' (disco pieno, processo interrotto)
     * e' PHP non valido e manda in 500 ogni pagina che lo carica; con il rename chi legge
     * vede o il file vecchio o quello nuovo, mai una via di mezzo.
     * La cartella della lingua viene creata se manca (prima traduzione di un nuovo locale).
     */
    protected function putTranslationFile(string $filePath, string $phpContent): bool
    {
        File::ensureDirectoryExists(\dirname($filePath));
        // rename() tiene i permessi del file nuovo: si riportano quelli del file sostituito.
        $mode = File::exists($filePath) ? File::chmod($filePath) : null;

        // Il suffisso non finisce in `.php`: il loader delle traduzioni non lo carica mai.
        $tempFile = $filePath.'.tmp'.Str::random(16);
        try {
            if ($this->writeLangTempContents($tempFile, $phpContent) === false) {
                return false;
            }

            if (\is_string($mode)) {
                File::chmod($tempFile, (int) octdec($mode));
            }

            rename($tempFile, $filePath);
        } finally {
            // Dopo il rename non c'e' piu'; se la scrittura e' fallita non deve restare fra i file di lingua.
            File::delete($tempFile);
        }

        // Con OPcache il `require` successivo darebbe ancora il file vecchio.
        if (\function_exists('opcache_invalidate')) {
            opcache_invalidate($filePath, true);
        }

        return true;
    }

    /**
     * Scrive il contenuto nel file temporaneo; separato per poter simulare un disco che rifiuta la scrittura.
     */
    protected function writeLangTempContents(string $tempFile, string $phpContent): int|bool
    {
        return File::put($tempFile, $phpContent);
    }

    private function assertPlainData(string $filePath): void
    {
        $line = self::codeLine($filePath);
        if ($line !== null) {
            throw new \RuntimeException(__('lang::translation_file.notifications.contains_code', [
                'file' => basename($filePath),
                'line' => $line,
            ]));
        }
    }

    /**
     * Riga del primo pezzo di codice, null se il file contiene solo dati. Un file che unisce altri file o chiama
     * funzioni (`merge_translation_files()`, `route()`) non si riscrive dai valori: al posto del codice resterebbe la
     * sua fotografia di oggi. `Classe::class` e' un dato: vale sempre lo stesso testo.
     */
    public static function codeLine(string $filePath): ?int
    {
        if (! File::exists($filePath)) {
            return null;
        }

        $tokens = array_values(array_filter(
            \PhpToken::tokenize(File::get($filePath)),
            static fn (\PhpToken $token): bool => ! $token->isIgnorable(),
        ));
        $inImport = false;
        foreach ($tokens as $index => $token) {
            if ($token->is(T_USE)) {
                $inImport = true;
            }
            if ($inImport) {
                $inImport = $token->text !== ';';

                continue;
            }

            $isName = $token->is([T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED]);
            $isLiteral = \in_array(mb_strtolower($token->text), ['strict_types', 'true', 'false', 'null'], true);
            $isClassName = ($tokens[$index + 1] ?? null)?->is(T_DOUBLE_COLON) === true
                && ($tokens[$index + 2] ?? null)?->is(T_CLASS) === true;
            if ($token->is([T_VARIABLE, T_INCLUDE, T_REQUIRE, T_INCLUDE_ONCE, T_REQUIRE_ONCE, T_DIR])
                || ($isName && ! $isLiteral && ! $isClassName)) {
                return $token->line;
            }
        }

        return null;
    }

    /**
     * Copia il file prima di sostituirlo. Il nome della copia porta il percorso dal progetto (modulo e lingua:
     * `it/actions.php` esiste in quasi tutti i moduli) e un suffisso casuale, cosi' due salvataggi nello stesso
     * secondo non si sovrascrivono. Se la copia non riesce il file originale non si tocca.
     */
    private function createBackup(string $filePath): void
    {
        if (! File::exists($filePath)) {
            return;
        }

        $backupDir = storage_path('app/backups/translations');
        File::ensureDirectoryExists($backupDir);

        $origin = Str::of($filePath)->after(base_path())->ltrim('/\\')->replace(['/', '\\'], '__')->toString();
        $backupPath = $backupDir.'/'.date('Y-m-d_H-i-s').'_'.Str::random(6).'_'.$origin;

        if (! File::copy($filePath, $backupPath)) {
            throw new \RuntimeException("Copia di sicurezza non riuscita, file non modificato: {$filePath}");
        }
    }

    /**
     * Controlla la sintassi nel processo corrente. Prima lanciava `PHP_BINARY -l`: sotto PHP-FPM quel binario e'
     * `php-fpm`, che non ha `-l`, quindi dal pannello ogni salvataggio sarebbe stato rifiutato.
     *
     * @throws \Exception Se la sintassi PHP non è valida
     */
    private function validatePhpSyntax(string $phpContent): void
    {
        try {
            \PhpToken::tokenize($phpContent, TOKEN_PARSE);
        } catch (\ParseError $error) {
            throw new \Exception("Sintassi PHP non valida: {$error->getMessage()}", previous: $error);
        }
    }

    /**
     * Fa rileggere le traduzioni dal disco. Solo quelle: svuotare la cache dell'applicazione toglierebbe anche
     * sessioni, limiti di richieste e dati di altri moduli.
     */
    private function clearTranslationCache(): void
    {
        $loader = app()->bound('translation.loader') ? app('translation.loader') : null;
        if (\is_object($loader) && method_exists($loader, 'flush')) {
            $loader->flush();
        }

        $translator = app()->bound('translator') ? app('translator') : null;
        if ($translator instanceof Translator) {
            $translator->setLoaded([]);
        }
    }
}
