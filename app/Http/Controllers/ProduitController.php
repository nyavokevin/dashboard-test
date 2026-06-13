<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Http\Resources\ProductResource;
use App\Repository\Interfaces\ProductRepositoryInterface;
use App\Services\ProductService;
use Inertia\Inertia;
use Inertia\Response;

class ProduitController extends Controller
{
    public function __construct(protected ProductRepositoryInterface $productRepository, protected ProductService $productService)
    {
    }

    public function index(): Response
    {
        return Inertia::render('Products/Index', [
            'products' => ProductResource::collection($this->productRepository->paginate(10)),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Products/Create');
    }

    public function store(StoreProduitRequest $request)
    {
        $this->productService->createProductWithStock($request->validated(), 1);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(int $id): Response
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            abort(404);
        }

        return Inertia::render('Products/Show', [
            'product' => (new ProductResource($product))->resolve(),
        ]);
    }

    public function edit(int $id): Response
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            abort(404);
        }

        return Inertia::render('Products/Edit', [
            'product' => (new ProductResource($product))->resolve(),
        ]);
    }

    public function update(UpdateProduitRequest $request, int $id)
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            abort(404);
        }

        $product->update($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(int $id)
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            abort(404);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
