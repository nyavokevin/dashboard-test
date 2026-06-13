<?php

namespace App\Services;

use App\Repository\Interfaces\ProductRepositoryInterface;
use App\Repository\Interfaces\StockProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductService
{
    protected $productRepository;
    protected $stockProductRepository;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        StockProductRepositoryInterface $stockProductRepository
    ) {
        $this->productRepository = $productRepository;
        $this->stockProductRepository = $stockProductRepository;
    }

    public function createProductWithStock(array $productData, int $initialStock = 0): ?object
    {

        return DB::transaction(function () use ($productData, $initialStock) {
            // Create the product
            $product = $this->productRepository->create($productData);

            // Create the stock entry for the product
            $this->stockProductRepository->create([
                'produit_id' => $product->id,
                'quantity' => $initialStock,
            ]);

            return $product;
        });
    }

    public function  updateStockProduct(int $productId, int $stockChange = 0): ?object
    {
        return DB::transaction(function () use ($productId, $stockChange) {
            // Update the stock entry for the product
            $stockEntry = $this->stockProductRepository->findByProductId($productId);

            if (! $stockEntry) {
                throw new Throwable('Stock entry not found for product');
            }

            $newQuantity = max(0, $stockEntry->quantity + $stockChange);
            $this->stockProductRepository->update($stockEntry->id, ['quantity' => $newQuantity]);

            return $this->productRepository->find($productId);
        });
    }
}
            