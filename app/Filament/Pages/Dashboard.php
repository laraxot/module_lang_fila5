<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBaseDashboard;

/** Dashboard Lang: sezioni reali del pannello da XotBaseDashboard (#1315 lotto A); la vista dichiarata prima era vuota. */
class Dashboard extends XotBaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';
}
