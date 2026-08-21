<?php

namespace App\Actions\Models;

use Illuminate\Database\Eloquent\Model;

class ReorderRecords
{
    /**
     * Move a record up or down within its sort_order sequence.
     *
     * @param  class-string<Model>  $modelClass
     */
    public function handle(string $modelClass, int $id, string $direction): bool
    {
        $record = $modelClass::query()->ordered()->findOrFail($id);

        $neighbourQuery = $modelClass::query()->ordered()->where($record->getQualifiedKeyName(), '!=', $record->getKey());

        if ($direction === 'up') {
            $neighbour = $neighbourQuery->where($record->qualifyColumn('sort_order'), '<', $record->sort_order)
                ->orderByDesc('sort_order')
                ->first();
        } else {
            $neighbour = $neighbourQuery->where($record->qualifyColumn('sort_order'), '>', $record->sort_order)
                ->orderBy('sort_order')
                ->first();
        }

        if (! $neighbour) {
            return false;
        }

        [$record->sort_order, $neighbour->sort_order] = [$neighbour->sort_order, $record->sort_order];

        $record->save();
        $neighbour->save();

        return true;
    }
}
