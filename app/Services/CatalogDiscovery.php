<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

final class CatalogDiscovery
{
    public const SHARE_EVENT = 'catalog.share.event';

    public const MODELS = ['dish' => Dish::class, 'food' => Food::class, 'restaurant' => Restaurant::class];

    public function withEngagement(Builder $query, ?User $user): Builder
    {
        $query->withCount('favorites');
        if ($user) {
            $query->withExists(['favorites as is_favorited' => fn ($favorites) => $favorites->where('user_id', $user->id)]);
        }

        if (config('catalog_features.show_share_stats') && ! ($query->getModel() instanceof Food)) {
            $table = $query->getModel()->getTable();
            $path = self::connectionFor($query)->getDriverName() === 'sqlite'
                ? '(? || '.$table.'.id)'
                : 'concat(?, '.$table.'.id)';
            $query->addSelect([
                'shares_count' => ActivityLog::selectRaw('count(*)')
                    ->where('route_name', self::SHARE_EVENT)
                    ->whereRaw("path = {$path}", [$table.'/']),
            ]);
        }

        return $query;
    }

    public function loadFavorites(Collection $items, ?User $user): Collection
    {
        $items->loadCount('favorites');
        if ($user) {
            $items->loadExists(['favorites as is_favorited' => fn ($favorites) => $favorites->where('user_id', $user->id)]);
        }

        return $items;
    }

    public function matchName(Builder $query, string $term): Builder
    {
        $term = self::foldVietnamese(trim($term));
        $pattern = strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $connection = self::connectionFor($query);
        $field = match ($connection->getDriverName()) {
            'sqlite' => 'catalog_fold(name)',
            'mysql', 'mariadb' => "(replace(lower(convert(name using utf8mb4)), 'đ', 'd') collate utf8mb4_unicode_ci)",
            default => 'normalized_name',
        };
        if ($connection->getDriverName() === 'sqlite') {
            // Compare the original name because legacy iconv results depend on the host locale.
            $connection->getPdo()->sqliteCreateFunction('catalog_fold', self::foldVietnamese(...), 1);
            $connection->getReadPdo()->sqliteCreateFunction('catalog_fold', self::foldVietnamese(...), 1);
        }

        return $query->whereRaw("{$field} like ? escape '!'", ['%'.$pattern.'%'])
            ->selectRaw("case when {$field} = ? then 0 when {$field} like ? escape '!' then 1 else 2 end as name_rank", [$term, $pattern.'%']);
    }

    private static function foldVietnamese(string $value): string
    {
        return strtolower(Str::ascii($value, 'vi'));
    }

    private static function connectionFor(Builder $query): Connection
    {
        $connection = $query->getConnection();
        if (! $connection instanceof Connection) {
            throw new \LogicException('Catalog search requires a Laravel database connection.');
        }

        return $connection;
    }

    public function sort(Builder $query, string $sort, array $options): Builder
    {
        if ($sort === 'shares' && config('catalog_features.show_share_stats')) {
            $query->orderByDesc('shares_count');
        } elseif (isset($options[$sort])) {
            $query->orderBy(...$options[$sort]);
        } else {
            $query->orderByDesc('favorites_count');
        }

        return $query->orderBy('name')->orderBy('id');
    }
}
