<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\PhpFlasher;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    use PhpFlasher;

    public function index($id)
    {
        $group_ids = Auth::check() ? Auth::user()->getGroups() : [1];

        $data = Product::singleProduct($id)->get()->first();

        //products got from recommended products to send to details page to be displayed.
        $recommended_products = $this->recommendedProducts($id);

        return view('pages.default.detailspage', compact('data', 'recommended_products'));
    }

    /**
     * Display a listing of recommended products to current product.
     */
    public function recommendedProducts($id)
    {
        //ensuring product exist in database
        $current_product = Product::findOrfail($id);

        //find 3 recommended products in the similar category and is currently active.

        $recommended_products = Product::whereNot('id', $current_product->id)
            ->where('category', $current_product->category)
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        //send recommended products to index page to be displayed.
        return $recommended_products;
    }
}
