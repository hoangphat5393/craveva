<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\SuperAdmin\Package;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PackageModuleLogicTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Schema::create('modules', function ($table): void {
            $table->increments('id');
            $table->string('module_name');
            $table->string('description')->nullable();
            $table->boolean('is_superadmin')->default(false);
            $table->timestamps();
        });

        $rows = [
            'settings',
            'dashboards',
            'restApi',
            'discount',
            'developertools',
            'languagepack',
            'cybersecurity',
            'lineintegration',
            'clients',
            'products',
            'projects',
            'invoices',
            'warehouse',
            'purchase',
            'production',
            'pricing',
            'projectroadmap',
            'einvoice',
        ];

        foreach ($rows as $name) {
            DB::table('modules')->insert(['module_name' => $name]);
        }
    }

    public function test_sellable_modules_exclude_system_and_scaffold_modules(): void
    {
        $names = Package::sellableModules()
            ->pluck('module_name')
            ->map(fn ($name) => strtolower((string) $name))
            ->all();

        foreach (['settings', 'dashboards', 'restapi', 'discount', 'developertools', 'languagepack', 'cybersecurity', 'lineintegration'] as $excluded) {
            $this->assertNotContains($excluded, $names);
        }

        foreach (['clients', 'products', 'projects', 'invoices', 'warehouse', 'purchase', 'production', 'pricing'] as $sellable) {
            $this->assertContains($sellable, $names);
        }
    }

    public function test_enforce_module_dependencies_adds_required_modules(): void
    {
        $productionId = DB::table('modules')->where('module_name', 'production')->value('id');
        $roadmapId = DB::table('modules')->where('module_name', 'projectroadmap')->value('id');
        $einvoiceId = DB::table('modules')->where('module_name', 'einvoice')->value('id');
        $pricingId = DB::table('modules')->where('module_name', 'pricing')->value('id');

        $result = Package::enforceModuleDependencies([
            $productionId => 'production',
            $roadmapId => 'projectroadmap',
            $einvoiceId => 'einvoice',
            $pricingId => 'pricing',
        ]);

        $lowerValues = array_map('strtolower', array_values($result));

        $this->assertContains('warehouse', $lowerValues);
        $this->assertContains('products', $lowerValues);
        $this->assertContains('clients', $lowerValues);
        $this->assertContains('projects', $lowerValues);
        $this->assertContains('invoices', $lowerValues);
    }
}
