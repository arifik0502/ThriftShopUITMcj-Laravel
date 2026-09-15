<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Original: my-products.php (list/edit/delete) + create-product.php
 * (create form). my-product.php was a stripped-down, view-only duplicate
 * of my-products.php with no update handler and has been dropped — it
 * added no functionality that isn't already covered here.
 *
 * Also fixed: the original exposed deletion via a plain GET link
 * (`my-products.php?delete=5`), a state-changing action with no CSRF
 * protection at all (a link or <img> on another site could trigger it
 * for a logged-in seller). destroy() below is a POST route covered by
 * Laravel's CSRF middleware like every other form on the site.
 */
class MyProductController extends Controller
{
    public function index(): View
    {
        $products = Auth::user()->products()->with('category')->latest()->get();

        return view('seller.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('seller.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = ImageUploader::store($request->file('image'), 'products', 'product_'.Auth::id());
        }

        $product = Auth::user()->products()->create([
            ...$request->validated(),
            'image' => $imageName,
        ]);

        Log::info('Product created', ['user_id' => Auth::id(), 'product_id' => $product->id]);

        return redirect()->route('my-products.index')->with('status', 'Product created successfully!');
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $imageName = $product->image;

        if ($request->hasFile('image')) {
            $imageName = ImageUploader::store($request->file('image'), 'products', 'product_'.Auth::id());
            ImageUploader::delete($product->image, 'products', '');
        }

        $product->update([
            ...$request->validated(),
            'image' => $imageName,
        ]);

        Log::info('Product updated', ['user_id' => Auth::id(), 'product_id' => $product->id]);

        return redirect()->route('my-products.index')->with('status', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless($product->user_id === Auth::id(), 403);

        ImageUploader::delete($product->image, 'products', '');
        $product->delete();

        Log::info('Product deleted', ['user_id' => Auth::id(), 'product_id' => $product->id]);

        return redirect()->route('my-products.index')->with('status', 'Product deleted successfully!');
    }
}
