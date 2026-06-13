<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStockProduitRequest;
use App\Models\StockProduit;
use App\Repository\Interfaces\StockProductRepositoryInterface;
use App\Services\ProductService;
use Inertia\Inertia;
use Inertia\Response;

class StockProduitController extends Controller
{
    public function __construct(protected StockProductRepositoryInterface $stockProductRepository, protected ProductService $productService )
    {
    }

    public function index(): Response
    {
        $stockProduits = StockProduit::query()
            ->with('produit:id,name')
            ->orderBy('id')
            ->get(['id', 'produit_id', 'quantity']);

        return Inertia::render('StockProduits/Index', [
            'stockProduits' => $stockProduits->map(fn (StockProduit $stockProduit) => [
                'id' => $stockProduit->id,
                'product' => $stockProduit->produit?->name ?? 'Unknown product',
                'quantity' => $stockProduit->quantity,
            ]),
        ]);
    }

    public function update(UpdateStockProduitRequest $request, int $stock_produit)
    {
        $stockProduit = $this->stockProductRepository->find($stock_produit);

        if (! $stockProduit) {
            abort(404);
        }

        $stockProduit->update($request->validated());

        $this->productService->updateStockProduct($stockProduit->produit_id, $request->input('quantity') - $stockProduit->quantity);


        return redirect()->route('stock-produits.index')
            ->with('success', 'Stock quantity updated successfully.');
    }
}
