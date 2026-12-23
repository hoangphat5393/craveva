<?php

declare(strict_types=1);

namespace App\Services;

use App\Helper\Files;
use App\Models\Product;
use App\Models\ProductFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Shared persistence logic for the `products` table used by both
 * Core ProductController and Modules\Purchase\Http\Controllers\PurchaseProductController.
 */
class ProductCatalogService
{
    /**
     * Populate shared core product attributes from the incoming request.
     */
    public function fillSharedAttributes(
        Model $product,
        Request $request,
        bool $preserveDownloadableWhenMissing = false
    ): void {
        $product->name = $request->name;
        $product->wholesale_price = $request->wholesale_price ?? 0;
        $product->price_per_box = $request->price_per_box;
        $product->employee_price = $request->employee_price;
        $product->shelf_life_days = $request->filled('shelf_life_days') ? (int) $request->shelf_life_days : null;
        $product->expiry_date = Product::parseExpiryDateInput($request->input('expiry_date'));
        $product->taxes = $request->tax ? json_encode($request->tax) : null;
        $product->description = trim_editor($request->description);
        $product->specification = $request->specification;
        $product->product_source = $request->product_source;
        $product->brand = $request->brand;
        $product->product_grade = $request->product_grade;
        $product->hsn_sac_code = $request->hsn_sac_code;
        $product->sku = $request->sku;
        $product->allow_purchase = $request->purchase_allow == 'no';

        if (! $preserveDownloadableWhenMissing || $request->has('downloadable')) {
            $product->downloadable = $request->downloadable == 'true';
        }

        $product->category_id = ($request->category_id) ?: null;
        $product->sub_category_id = ($request->sub_category_id) ?: null;
    }

    /**
     * Upload/replace the optional downloadable file attached to a product.
     */
    public function handleDownloadableFile(Model $product, Request $request, bool $isUpdate = false): void
    {
        if ($request->hasFile('downloadable_file') && $request->downloadable == 'true') {
            Files::deleteFile($product->downloadable_file, ProductFiles::FILE_PATH);
            $product->downloadable_file = Files::uploadLocalOrS3($request->file('downloadable_file'), ProductFiles::FILE_PATH);
        } elseif ($isUpdate && $request->downloadable == 'true' && $product->downloadable_file == null) {
            $product->downloadable = false;
        }
    }

    /**
     * Persist custom fields data consistently under the canonical Product model.
     */
    public function syncCustomFields(Model $product, Request $request): void
    {
        if (! $request->custom_fields_data) {
            return;
        }

        $target = method_exists($product, 'updateCustomFieldData')
            ? $product
            : Product::find($product->getKey());

        if ($target !== null && method_exists($target, 'updateCustomFieldData')) {
            $target->updateCustomFieldData($request->custom_fields_data);
        }
    }

    /**
     * Determine whether an internal staff user hitting Core `/account/products` should be
     * redirected to `/account/purchase-products` so inventory/UOM fields are not bypassed.
     */
    public function shouldRedirectStaffToPurchaseProducts(Request $request): bool
    {
        if ($request->ajax() || $request->expectsJson() || config('ui.vue_modules.product')) {
            return false;
        }

        if (! Route::has('purchase-products.index')) {
            return false;
        }

        if (function_exists('user_roles') && in_array('client', (array) (user_roles() ?? []), true)) {
            return false;
        }

        if (! function_exists('module_enabled') || ! module_enabled('Purchase')) {
            return false;
        }

        return function_exists('user_modules') && in_array('purchase', (array) (user_modules() ?? []), true);
    }
}
