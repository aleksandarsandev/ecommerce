<?php

namespace App\Domain\ProductCatalog\Services;

use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class MarketplaceSearchService
{
    public function search(array $filters): LengthAwarePaginator
    {
        $query = Product::query()
            ->active()
            ->with('vendor')
            ->whereNull('deleted_at');

        if (!empty($filters['keyword'])) {
            $query->where('name', 'like', '%' . $filters['keyword'] . '%');
        }

        if (!empty($filters['vendor_id'])) {
            $query->where('vendor_id', $filters['vendor_id']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(12);
    }
}
