<?php

namespace App\Repository;

use App\Models\StockProduit;
use App\Repository\Interfaces\StockProductRepositoryInterface;

class StockProductRepository extends BaseRepository implements StockProductRepositoryInterface
{
    public function __construct(StockProduit $model)
    {
        parent::__construct($model);
    }

    public function findByProductId(int $productId): ?object
    {
        return $this->model->where('produit_id', $productId)->first();
    }
}
