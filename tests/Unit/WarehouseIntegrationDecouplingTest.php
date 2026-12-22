<?php

namespace Tests\Unit;

use App\Contracts\WarehouseIntegrationContract;
use App\Exceptions\WarehouseOperationException;
use App\Models\Order;
use App\Services\DefaultWarehouseIntegration;
use Illuminate\Http\Request;
use Modules\Warehouse\Exceptions\WarehouseBusinessException;
use Modules\Warehouse\Imports\WarehouseImport;
use Modules\Warehouse\Services\ModuleWarehouseIntegration;
use Tests\TestCase;

class WarehouseIntegrationDecouplingTest extends TestCase
{
    public function test_default_warehouse_integration_returns_safe_fallbacks(): void
    {
        $service = new DefaultWarehouseIntegration;
        $request = Request::create('/invoices', 'POST');

        $this->assertFalse($service->isInvoiceStockEnabled(1));
        $this->assertTrue($service->validateInvoiceHasResolvableWarehouse($request));
        $this->assertSame([], $service->validateInvoiceLinesAgainstWarehouse($request));
        $this->assertSame('invoice', $service->salesOutboundMode(1));
        $this->assertNull($service->orderCompletionBlockingMessage(new Order));
        $this->assertTrue($service->getActiveWarehousesForCompany(1)->isEmpty());
        $this->assertNull($service->resolveWarehouseIdByCodeOrName(1, 'WH-1', 'Main'));
        $this->assertSame([], $service->sellableUnits(1, 1));
        $this->assertNull($service->productUnitQuantityHint(1, 1, 2.0));
        $this->assertNull($service->warehouseImportClass());
    }

    public function test_container_binds_module_warehouse_integration_when_warehouse_module_is_loaded(): void
    {
        $resolved = app(WarehouseIntegrationContract::class);

        $this->assertInstanceOf(ModuleWarehouseIntegration::class, $resolved);
        $this->assertSame(WarehouseImport::class, $resolved->warehouseImportClass());
    }

    public function test_warehouse_business_exception_extends_core_warehouse_operation_exception(): void
    {
        $exception = new WarehouseBusinessException('Insufficient stock');

        $this->assertInstanceOf(WarehouseOperationException::class, $exception);
        $this->assertSame('Insufficient stock', $exception->getMessage());
    }

    public function test_refactored_core_files_have_no_direct_warehouse_module_imports(): void
    {
        $files = [
            app_path('Http/Controllers/InvoiceController.php'),
            app_path('Http/Controllers/OrderController.php'),
            app_path('Http/Controllers/ClientController.php'),
            app_path('Http/Controllers/Api/Integrations/AiIntegrationOrdersController.php'),
            app_path('Observers/InvoiceObserver.php'),
            app_path('Observers/CreditNoteObserver.php'),
            app_path('Observers/CreditNoteItemObserver.php'),
            app_path('Services/Integrations/AiOrderWebhookOrderCreationService.php'),
            app_path('Services/ClientImportProcessor.php'),
            app_path('Support/DocumentLineUnitPricing.php'),
            app_path('Support/OrderProductUnitPrice.php'),
            app_path('Traits/ImportExcel.php'),
            resource_path('views/estimates/partials/bom-lines.blade.php'),
        ];

        foreach ($files as $file) {
            $contents = file_get_contents($file);
            $this->assertIsString($contents);
            $this->assertDoesNotMatchRegularExpression('/use\s+Modules\\\\Warehouse\\\\/', $contents, "Found direct Warehouse import in {$file}");
            $this->assertDoesNotMatchRegularExpression('/\\\\Modules\\\\Warehouse\\\\/', $contents, "Found direct Warehouse FQCN call in {$file}");
        }
    }
}
