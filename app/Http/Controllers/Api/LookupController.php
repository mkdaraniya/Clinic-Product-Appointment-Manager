<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;

class LookupController extends BaseController
{
    /**
     * Get a list of categories.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function categories()
    {
        $categories = Category::whereNull('parent_id')
            ->pluck('name', 'id');

        return $this->successResponse($categories);
    }

    /**
     * Get a list of subcategories, optionally filtered by category ID.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function subcategories(Request $request, $category)
    {
        $sub = Category::where('parent_id', $category)
            ->pluck('name', 'id');

        return $this->successResponse($sub);
    }

    public function clinicians()
    {
        $clinicians = User::where('role', 'clinician')->pluck('name', 'id');

        return $this->successResponse($clinicians);
    }
}
