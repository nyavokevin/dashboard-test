<?php

namespace App\Repository;

use App\Models\Produit;
use App\Repository\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Produit $model)
    {
        parent::__construct($model);
    }

    // You can implement product-specific methods here if needed
}