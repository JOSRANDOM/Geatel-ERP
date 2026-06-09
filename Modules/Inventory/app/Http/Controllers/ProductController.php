<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Modules\Inventory\Http\Requests\StoreProductRequest;
use Modules\Inventory\Http\Requests\UpdateProductRequest;
use Modules\Inventory\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Inventory/Products/Index', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventory/Products/Create');
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());

        return redirect()->route('tenant.products.index')
            ->with('success', 'Producto creado.');
    }

    public function edit(Product $product)
    {
        return Inertia::render('Inventory/Products/Edit', ['product' => $product]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('tenant.products.index')
            ->with('success', 'Producto actualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('tenant.products.index')
            ->with('success', 'Producto eliminado.');
    }
}
