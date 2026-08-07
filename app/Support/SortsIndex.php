<?php

namespace App\Support;

use Closure;
use Illuminate\Http\Request;

class SortsIndex
{
    /**
     * Apply server-side sorting to an index query.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  array<string, string|Closure>  $sortable  whitelist: key => column, or key => closure($query, $dir)
     * @param  string  $defaultSort  whitelist key used when ?sort is missing/invalid
     * @param  string  $defaultDir
     */
    public static function apply($query, Request $request, array $sortable, string $defaultSort, string $defaultDir = 'desc')
    {
        $sort = $request->query('sort');
        $dir = strtolower((string) $request->query('dir', $defaultDir));

        if (! is_string($sort) || ! array_key_exists($sort, $sortable)) {
            $sort = $defaultSort;
        }

        if (! in_array($dir, ['asc', 'desc'], true)) {
            $dir = $defaultDir;
        }

        $column = $sortable[$sort];

        if ($column instanceof Closure) {
            $column($query, $dir);
        } else {
            $query->orderBy($column, $dir);
        }

        return $query;
    }
}
