<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Support;

use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;

/**
 * Fa leggere a `LangConfigData::make()` un file tenant finto: il contenitore risolve
 * GetTenantConfigArrayAction, quindi basta sostituirla. Nessun file scritto in `config/{tenant}`.
 */
final class FakeTenantLangConfig
{
    /**
     * @param  array<string, mixed>  $config  contenuto di `config/{tenant}/lang.php`
     */
    public static function bind(array $config): void
    {
        app()->instance(GetTenantConfigArrayAction::class, new class($config) extends GetTenantConfigArrayAction
        {
            /**
             * @param  array<string, mixed>  $config
             */
<<<<<<< HEAD
            public function __construct(private readonly array $config) {}
=======
            public function __construct(private readonly array $config)
            {
            }
>>>>>>> laraxot/dev

            /**
             * @return array<string, mixed>
             */
            public function execute(string $name): array
            {
                return $name === 'lang' ? $this->config : [];
            }
        });
    }
}
