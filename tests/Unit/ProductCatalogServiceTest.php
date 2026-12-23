<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\ProductCatalogService;
use Illuminate\Http\Request;
use Modules\Purchase\Entities\PurchaseProduct;
use Tests\TestCase;

class ProductCatalogServiceTest extends TestCase
{
    public function test_fill_shared_attributes_populates_product_and_purchase_product_consistently(): void
    {
        $service = new ProductCatalogService;

        $request = Request::create('/products', 'POST', [
            'name' => 'Organic Fertilizer 50kg',
            'wholesale_price' => null,
            'price_per_box' => 120.5,
            'employee_price' => 95.0,
            'shelf_life_days' => '180',
            'tax' => [1, 2],
            'description' => '<p>High yield</p>',
            'specification' => 'NPK 16-16-8',
            'product_source' => 'Local',
            'brand' => 'Craveva',
            'product_grade' => 'A',
            'hsn_sac_code' => '3105',
            'sku' => 'ORG-50',
            'purchase_allow' => 'no',
            'downloadable' => 'true',
            'category_id' => 3,
            'sub_category_id' => 7,
        ]);

        $coreProduct = new Product;
        $purchaseProduct = new PurchaseProduct;

        $service->fillSharedAttributes($coreProduct, $request);
        $service->fillSharedAttributes($purchaseProduct, $request);

        foreach ([$coreProduct, $purchaseProduct] as $model) {
            $this->assertSame('Organic Fertilizer 50kg', $model->name);
            $this->assertSame(0, $model->wholesale_price);
            $this->assertSame(120.5, $model->price_per_box);
            $this->assertSame(95.0, $model->employee_price);
            $this->assertSame(180, $model->shelf_life_days);
            $this->assertSame('[1,2]', $model->taxes);
            $this->assertSame('NPK 16-16-8', $model->specification);
            $this->assertSame('ORG-50', $model->sku);
            $this->assertTrue($model->allow_purchase);
            $this->assertTrue($model->downloadable);
            $this->assertSame(3, $model->category_id);
            $this->assertSame(7, $model->sub_category_id);
        }
    }

    public function test_preserve_downloadable_when_missing_keeps_existing_flag(): void
    {
        $service = new ProductCatalogService;
        $product = new PurchaseProduct;
        $product->downloadable = true;

        $request = Request::create('/purchase-products/1', 'PUT', [
            'name' => 'Updated Product',
            'purchase_allow' => 'yes',
        ]);

        $service->fillSharedAttributes($product, $request, preserveDownloadableWhenMissing: true);

        $this->assertTrue($product->downloadable);
        $this->assertFalse($product->allow_purchase);
    }

    public function test_ajax_and_vue_requests_do_not_redirect_to_purchase_products(): void
    {
        $service = new ProductCatalogService;

        $ajaxRequest = Request::create('/account/products', 'GET', [], [], [], [
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        ]);
        $this->assertFalse($service->shouldRedirectStaffToPurchaseProducts($ajaxRequest));

        config(['ui.vue_modules.product' => true]);
        $normalRequest = Request::create('/account/products', 'GET');
        $this->assertFalse($service->shouldRedirectStaffToPurchaseProducts($normalRequest));
    }
}
