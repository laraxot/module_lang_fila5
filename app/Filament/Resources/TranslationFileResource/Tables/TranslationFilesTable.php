<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\TranslationFileResource\Tables;

use Filament\Actions\BulkAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Lang\Filament\Resources\TranslationFileResource;
use Modules\Lang\Models\TranslationFile;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class TranslationFilesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<TranslationFile>
     */
    protected static string $model = TranslationFile::class;

    /**
     * Nessuna azione di massa: l'unica di base e' l'eliminazione, che qui non elimina niente.
     *
     * @see TranslationFileResource::canDelete()
     *
     * @return array<string, BulkAction>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [];
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'key' => TextColumn::make('key')->searchable()->sortable()->wrap(),
            'path' => TextColumn::make('path')->searchable()->sortable()->wrap()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('lang::translation_files.table.empty_heading'))
            ->emptyStateDescription(__('lang::translation_files.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
