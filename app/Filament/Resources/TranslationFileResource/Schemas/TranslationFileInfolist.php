<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\TranslationFileResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\FontFamily;
use Illuminate\Support\Str;
use Modules\Lang\Models\TranslationFile;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function Safe\json_encode;

class TranslationFileInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'id' => TextEntry::make('id'),
            'name' => TextEntry::make('name'),
            'path' => TextEntry::make('path')
                ->formatStateUsing(static fn (string $state): string => Str::after($state, base_path().'/')),
            'content' => TextEntry::make('content')
                // Un file e' un albero di chiavi: come elenco separato da virgole non si leggeva.
                ->state(static fn (TranslationFile $record): string => json_encode($record->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->fontFamily(FontFamily::Mono)
                ->extraAttributes(['style' => 'white-space: pre-wrap'])
                ->columnSpanFull(),
        ];
    }
}
