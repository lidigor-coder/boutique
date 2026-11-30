<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductFilter
{
    public function __construct(protected Request $request) {}

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->request->filled('category'), function (Builder $q) {
                $q->whereHas('category', fn($sub) => $sub->where('slug', $this->request->category));
            })
            ->when($this->request->filled('season'), function (Builder $q) {
                $q->whereHas('season', fn($sub) => $sub->where('slug', $this->request->season));
            })
            ->when($this->request->filled('size'), function (Builder $q) {
                $q->whereHas('variants', fn($sub) => $sub->where('size', $this->request->size)->where('stock', '>', 0));
            })
            ->when($this->request->filled('min_price'), fn(Builder $q) => $q->where('price', '>=', $this->request->min_price))
            ->when($this->request->filled('max_price'), fn(Builder $q) => $q->where('price', '<=', $this->request->max_price))
            ->when($this->request->filled('search'), function (Builder $q) {
                $q->where('title', 'like', '%' . $this->request->search . '%');
            });
    }
}
