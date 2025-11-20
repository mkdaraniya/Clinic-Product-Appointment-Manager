<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    /**
     * Server-side DataTables endpoint.
     * Accepts DataTables server side params and returns JSON.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Product::class);
        $user = $request->user();

        $params = [
            'draw'          => (int) $request->input('draw', 0),
            'start'         => (int) $request->input('start', 0),
            'length'        => (int) $request->input('length', 10),
            'search'        => $request->input('search.value'),
            'orderColumnIdx' => (int) $request->input('order.0.column', 0),
            'orderDir'      => $request->input('order.0.dir', 'desc'),
            'columns'       => $request->input('columns', []),
            'categoryId'    => $request->input('category_id'),
        ];

        $query = Product::with(['category', 'subcategory']);

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        // Filters
        if (!empty($params['categoryId'])) {
            $query->where('category_id', $params['categoryId']);
        }

        if (!empty($params['search'])) {
            $search = $params['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%")
                    ->orWhere('quantity', 'like', "%{$search}%")

                    // Category name search
                    ->orWhereHas('category', function ($cat) use ($search) {
                        $cat->where('name', 'like', "%{$search}%");
                    })

                    // Subcategory name search
                    ->orWhereHas('subcategory', function ($subcat) use ($search) {
                        $subcat->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $recordsTotal = $query->count();

        $orderColumn = 'id'; // Default order column
        if (
            isset($params['columns'][$params['orderColumnIdx']]['data']) &&
            !empty($params['columns'][$params['orderColumnIdx']]['data'])
        ) {
            $orderColumn = $params['columns'][$params['orderColumnIdx']]['data'];
        }

        $items = $query->orderBy($orderColumn, $params['orderDir'])
            ->skip($params['start'])
            ->take($params['length'])
            ->get();

        return response()->json([
            'draw'            => (int) $params['draw'],
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data'            => $items,
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $this->authorize('create', Product::class);
        try {
            $user = $request->user();
            $product = new Product($request->validated());
            $product->user_id = $user->id;
            $product->save();

            return $this->successResponse($product, 'Product created.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create product: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        $product = Product::with(['category', 'subcategory'])->find($id);
        if (!$product) {
            return $this->errorResponse('Product not exist', 404);
        }

        $this->authorize('view', $product);
        return $this->successResponse($product);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(ProductUpdateRequest $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->errorResponse('Product not exist', 404);
        }

        $this->authorize('update', $product);
        try {
            $product->update($request->validated());
            return $this->successResponse($product, 'Product updated.');
        } catch (\Exception $e) {
            return $this->errorResponse('Something went wrong while updating product.', 500);
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->errorResponse('Product not exist', 404);
        }

        $this->authorize('delete', $product);
        $product->delete();
        return $this->successResponse(null, 'Product deleted.');
    }
}
