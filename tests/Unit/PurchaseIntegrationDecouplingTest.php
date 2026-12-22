<?php

namespace Tests\Unit;

use App\Contracts\PurchaseIntegrationContract;
use App\Models\CustomFieldGroup;
use App\Services\DefaultPurchaseIntegration;
use App\Support\CompanyDocumentTerms;
use Modules\Purchase\Imports\InventoryImport;
use Modules\Purchase\Services\ModulePurchaseIntegration;
use Tests\TestCase;

class PurchaseIntegrationDecouplingTest extends TestCase
{
    public function test_default_purchase_integration_returns_safe_fallbacks(): void
    {
        $service = new DefaultPurchaseIntegration;

        $this->assertFalse($service->canCreateSalesDo());
        $this->assertNull($service->getShippedSalesDoPrefill(1));
        $this->assertSame(0.0, $service->getNetStockAdjustmentForProduct(1));
        $this->assertSame([], $service->getOverInvoicedSalesDoProducts(1, 1, [], []));
        $this->assertNull($service->hasShippedSalesDoForOrder(1, 1));
        $this->assertTrue($service->getProductsByIds([])->isEmpty());
        $this->assertNull($service->inventoryImportClass());
    }

    public function test_container_binds_module_purchase_integration_when_purchase_module_is_loaded(): void
    {
        $resolved = app(PurchaseIntegrationContract::class);

        $this->assertInstanceOf(ModulePurchaseIntegration::class, $resolved);
        $this->assertSame(InventoryImport::class, $resolved->inventoryImportClass());
    }

    public function test_company_document_terms_accepts_generic_purchase_setting_object(): void
    {
        $setting = (object) ['purchase_terms' => '  Net 30 days  '];

        $this->assertSame('Net 30 days', CompanyDocumentTerms::resolvePurchaseOrderTerms($setting));
        $this->assertSame('Net 30 days', CompanyDocumentTerms::resolveGrnTerms($setting));
        $this->assertSame('', CompanyDocumentTerms::resolvePurchaseOrderTerms(null));
    }

    public function test_custom_field_group_retains_purchase_model_strings_without_importing_entities(): void
    {
        $models = array_column(CustomFieldGroup::ALL_FIELDS, 'model');

        $this->assertContains('Modules\\Purchase\\Entities\\PurchaseOrder', $models);
        $this->assertContains('Modules\\Purchase\\Entities\\PurchaseInventory', $models);
    }

    public function test_refactored_core_files_have_no_direct_purchase_module_imports(): void
    {
        $files = [
            app_path('Http/Controllers/InvoiceController.php'),
            app_path('Models/CustomFieldGroup.php'),
            app_path('Support/CompanyDocumentTerms.php'),
            app_path('Traits/ImportExcel.php'),
            resource_path('views/orders/ajax/show.blade.php'),
        ];

        foreach ($files as $file) {
            $contents = file_get_contents($file);
            $this->assertIsString($contents);
            $this->assertDoesNotMatchRegularExpression('/use\s+Modules\\\\Purchase\\\\/', $contents, "Found direct Purchase import in {$file}");
            $this->assertDoesNotMatchRegularExpression('/\\\\Modules\\\\Purchase\\\\/', $contents, "Found direct Purchase FQCN call in {$file}");
        }
    }
}
