<?php

namespace Tests\Unit;

use App\Models\CustomField;
use App\Models\CustomFieldGroup;
use App\Models\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Purchase\Entities\PurchaseProduct;
use Tests\TestCase;

class CustomFieldLogicTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('custom_fields');
        Schema::dropIfExists('custom_field_groups');

        Schema::create('custom_field_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('name');
            $table->string('model')->nullable();
        });

        Schema::create('custom_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('custom_field_group_id')->nullable();
            $table->string('label');
            $table->string('name');
            $table->string('type')->default('text');
            $table->string('required')->default('no');
            $table->text('values')->nullable();
            $table->boolean('export')->default(false);
            $table->string('visible')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }

    public function test_custom_field_group_filters_by_enabled_modules(): void
    {
        $enabledModules = ['clients', 'invoices', 'products'];

        $this->assertTrue(CustomFieldGroup::isEnabledForModules('App\\Models\\ClientDetails', $enabledModules));
        $this->assertTrue(CustomFieldGroup::isEnabledForModules('App\\Models\\Invoice', $enabledModules));
        $this->assertTrue(CustomFieldGroup::isEnabledForModules('App\\Models\\Product', $enabledModules));

        $this->assertFalse(CustomFieldGroup::isEnabledForModules('Modules\\Purchase\\Entities\\PurchaseOrder', $enabledModules));
        $this->assertFalse(CustomFieldGroup::isEnabledForModules('App\\Models\\DeliveryOrder', $enabledModules));
        $this->assertFalse(CustomFieldGroup::isEnabledForModules('App\\Models\\Project', $enabledModules));

        // Unknown / platform groups (e.g. Company for Super Admin) remain allowed
        $this->assertTrue(CustomFieldGroup::isEnabledForModules('App\\Models\\Company', $enabledModules));
    }

    public function test_generate_unique_slug_ignores_current_field_id_on_update(): void
    {
        $groupId = CustomFieldGroup::withoutGlobalScopes()->insertGetId([
            'company_id' => 1,
            'name' => 'Client',
            'model' => 'App\\Models\\ClientDetails',
        ]);

        $fieldId = CustomField::withoutGlobalScopes()->insertGetId([
            'company_id' => 1,
            'custom_field_group_id' => $groupId,
            'label' => 'Tax Code',
            'name' => 'tax-code',
            'type' => 'text',
        ]);

        // Updating the same field keeps the exact same slug instead of appending -1
        $this->assertSame('tax-code', CustomField::generateUniqueSlug('Tax Code', $groupId, $fieldId));

        // Creating a second field with the same label appends -1
        $this->assertSame('tax-code-1', CustomField::generateUniqueSlug('Tax Code', $groupId));
    }

    public function test_custom_field_group_relation_is_belongs_to(): void
    {
        $field = new CustomField;

        $this->assertInstanceOf(BelongsTo::class, $field->customFieldGroup());
        $this->assertInstanceOf(BelongsTo::class, $field->fieldGroup());
    }

    public function test_purchase_product_shares_product_custom_field_model(): void
    {
        $this->assertSame(Product::CUSTOM_FIELD_MODEL, PurchaseProduct::CUSTOM_FIELD_MODEL);
    }

    public function test_no_deprecated_guzzle_json_encode_or_broken_blade_data_id_remains(): void
    {
        $tenantController = file_get_contents(app_path('Http/Controllers/CustomFieldController.php'));
        $superAdminController = file_get_contents(app_path('Http/Controllers/SuperAdmin/CustomFieldController.php'));
        $trait = file_get_contents(app_path('Traits/CustomFieldsTrait.php'));

        $this->assertStringNotContainsString('\\GuzzleHttp\\json_encode', (string) $tenantController);
        $this->assertStringNotContainsString('\\GuzzleHttp\\json_encode', (string) $superAdminController);
        $this->assertStringNotContainsString('{{ $permission->id }}', (string) $superAdminController);
        $this->assertStringNotContainsString('CONCAT("field_"', (string) $trait);
    }
}
