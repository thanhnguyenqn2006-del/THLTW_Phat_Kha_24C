<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class ApiController extends Controller
{
    /**
     * Generate a unique slug for a model table from input name/title/slug.
     */
    protected function uniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $counter = 1;

        while (
            $modelClass::query()
                ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Apply a case-insensitive LIKE keyword filter across multiple columns.
     */
    protected function applyKeyword(Builder $query, Request $request, array $columns): Builder
    {
        $keyword = trim((string) $request->query('keyword', $request->query('search', '')));
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($columns, $keyword) {
            foreach ($columns as $index => $column) {
                if ($index === 0) {
                    $q->where($column, 'like', "%{$keyword}%");
                } else {
                    $q->orWhere($column, 'like', "%{$keyword}%");
                }
            }
        });
    }
    /**
     * Resolve requested page size from `per_page` or `limit` query parameters.
     */
    protected function resolvePerPage(Request $request, int $default = 12, int $max = 100): int
    {
        $raw = $request->query('per_page', $request->query('limit', $default));
        $perPage = filter_var($raw, FILTER_VALIDATE_INT);

        if ($perPage === false || $perPage <= 0) {
            return $default;
        }

        return min($perPage, $max);
    }

    /**
     * Find a single model matching either numeric ID or slug within the given query scope.
     */
    protected function findByIdOrSlug(Builder $query, string $idOrSlug): ?Model
    {
        if (ctype_digit($idOrSlug)) {
            $byId = (clone $query)->where('id', (int) $idOrSlug)->first();
            if ($byId !== null) {
                return $byId;
            }
        }

        return (clone $query)->where('slug', $idOrSlug)->first();
    }

    /**
     * Build a standard JSON success response.
     */
    protected function successResponse(mixed $data, string $message = 'Thành công', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Build a standard JSON paginated response.
     */
    protected function paginatedResponse(LengthAwarePaginator $paginator, string $message = 'Thành công'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * Build a standard JSON error response.
     */
    protected function errorResponse(string $message, int $status = 404): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
        ], $status);
    }
}
