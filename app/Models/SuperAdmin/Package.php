<?php

namespace App\Models\SuperAdmin;

use App\Models\BaseModel;
use App\Models\Company;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\SuperAdmin\Package
 *
 * @property int $id
 * @property int|null $currency_id
 * @property string $name
 * @property string|null $description
 * @property int $max_storage_size
 * @property int $max_file_size
 * @property string $annual_price
 * @property string $monthly_price
 * @property int $billing_cycle
 * @property int $max_employees
 * @property string $sort
 * @property string $module_in_package
 * @property string $stripe_annual_plan_id
 * @property string $stripe_monthly_plan_id
 * @property string|null $razorpay_annual_plan_id
 * @property string|null $razorpay_monthly_plan_id
 * @property string|null $default
 * @property string|null $paystack_monthly_plan_id
 * @property string|null $paystack_annual_plan_id
 * @property int $is_private
 * @property string $storage_unit
 * @property int $is_recommended
 * @property int $is_free
 * @property int $contact_to_buy
 * @property int $is_auto_renew
 * @property string|null $monthly_status
 * @property string|null $annual_status
 * @property string|null $contact_button_text
 * @property string|null $contact_url
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static Builder|Package newModelQuery()
 * @method static Builder|Package newQuery()
 * @method static Builder|Package query()
 * @method static Builder|Package whereAnnualPrice($value)
 * @method static Builder|Package whereAnnualStatus($value)
 * @method static Builder|Package whereBillingCycle($value)
 * @method static Builder|Package whereCreatedAt($value)
 * @method static Builder|Package whereCurrencyId($value)
 * @method static Builder|Package whereDefault($value)
 * @method static Builder|Package whereDescription($value)
 * @method static Builder|Package whereId($value)
 * @method static Builder|Package whereIsAutoRenew($value)
 * @method static Builder|Package whereIsFree($value)
 * @method static Builder|Package whereIsPrivate($value)
 * @method static Builder|Package whereIsRecommended($value)
 * @method static Builder|Package whereMaxEmployees($value)
 * @method static Builder|Package whereMaxFileSize($value)
 * @method static Builder|Package whereMaxStorageSize($value)
 * @method static Builder|Package whereModuleInPackage($value)
 * @method static Builder|Package whereMonthlyPrice($value)
 * @method static Builder|Package whereMonthlyStatus($value)
 * @method static Builder|Package whereName($value)
 * @method static Builder|Package wherePaystackAnnualPlanId($value)
 * @method static Builder|Package wherePaystackMonthlyPlanId($value)
 * @method static Builder|Package whereRazorpayAnnualPlanId($value)
 * @method static Builder|Package whereRazorpayMonthlyPlanId($value)
 * @method static Builder|Package whereSort($value)
 * @method static Builder|Package whereStorageUnit($value)
 * @method static Builder|Package whereStripeAnnualPlanId($value)
 * @method static Builder|Package whereStripeMonthlyPlanId($value)
 * @method static Builder|Package whereUpdatedAt($value)
 *
 * @mixin Eloquent
 *
 * @property-read Collection|Company[] $companies
 * @property-read int|null $companies_count
 * @property-read GlobalCurrency|null $currency
 * @property-read mixed $formatted_annual_price
 * @property-read mixed $formatted_monthly_price
 */
class Package extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = [
        'formatted_annual_price',
        'formatted_monthly_price',
    ];

    /**
     * System-only or unimplemented modules excluded from customer-facing package selection.
     *
     * @var list<string>
     */
    public const EXCLUDED_PACKAGE_MODULES = [
        'settings',
        'dashboards',
        'restApi',
        'discount',
        'developertools',
        'languagepack',
        'cybersecurity',
        'lineintegration',
    ];

    /**
     * Required module dependencies (lowercased module_name => required lowercased module_names).
     *
     * @var array<string, list<string>>
     */
    public const MODULE_DEPENDENCIES = [
        'production' => ['warehouse', 'products'],
        'purchase' => ['warehouse', 'products'],
        'pricing' => ['products', 'clients'],
        'projectroadmap' => ['projects'],
        'einvoice' => ['invoices'],
    ];

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    /**
     * Sellable modules displayed in Super Admin package create/edit/list screens.
     *
     * @return \Illuminate\Support\Collection<int, Module>
     */
    public static function sellableModules()
    {
        $excludedLower = array_map('strtolower', self::EXCLUDED_PACKAGE_MODULES);

        return Module::query()
            ->whereNotIn('module_name', Module::disabledModuleArray())
            ->orderBy('module_name')
            ->get()
            ->reject(fn (Module $module) => in_array(strtolower((string) $module->module_name), $excludedLower, true))
            ->unique(fn (Module $module) => strtolower((string) $module->module_name))
            ->values();
    }

    /**
     * Ensure required dependency modules are included whenever a dependent module is selected.
     *
     * @param  array<int|string, string>  $selectedModules
     * @return array<int|string, string>
     */
    public static function enforceModuleDependencies(array $selectedModules): array
    {
        $selectedLower = [];
        foreach ($selectedModules as $name) {
            if (is_string($name) && $name !== '') {
                $selectedLower[strtolower($name)] = true;
            }
        }

        $missingDeps = [];
        foreach (self::MODULE_DEPENDENCIES as $module => $dependencies) {
            if (isset($selectedLower[$module])) {
                foreach ($dependencies as $dependency) {
                    if (! isset($selectedLower[$dependency])) {
                        $missingDeps[$dependency] = true;
                    }
                }
            }
        }

        if ($missingDeps === []) {
            return $selectedModules;
        }

        $availableModules = Module::query()->get(['id', 'module_name']);
        foreach ($availableModules as $module) {
            $lower = strtolower((string) $module->module_name);
            if (isset($missingDeps[$lower])) {
                $selectedModules[$module->id] = $module->module_name;
                unset($missingDeps[$lower]);
            }
        }

        return $selectedModules;
    }

    /**
     * Module names stored in `module_in_package` JSON (values keyed by module id). Used for Super Admin package list UI.
     *
     * @return list<string>
     */
    public static function normalizedModuleNamesFromPackageJson(?string $json): array
    {
        $decoded = json_decode($json ?? '[]', true);
        if (! is_array($decoded)) {
            return [];
        }

        $names = [];
        foreach ($decoded as $value) {
            if (is_string($value) && $value !== '') {
                $names[] = strtolower($value);
            }
        }

        return array_values(array_unique($names));
    }

    public function formatSizeUnits($bytes)
    {
        if ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2).' GB';
        } elseif ($bytes > 1) {
            $bytes = $bytes.' MB';
        } else {
            $bytes = '0 MB';
        }

        return $bytes;
    }

    /**
     * Convert bytes to megabytes (MB).
     *
     * @param  int  $bytes
     * @return float
     */
    public static function bytesToMB($bytes)
    {
        return round($bytes / 1048576, 2);
    }

    /**
     * Convert bytes to gigabytes (GB).
     *
     * @param  int  $bytes
     * @return float
     */
    public static function bytesToGB($bytes)
    {
        return round($bytes / 1073741824, 2);
    }

    /**
     * Convert bytes to gigabytes (GB) and megabytes (MB).
     *
     * @param  int  $bytes
     * @return string
     */
    public static function bytesToGBMB($bytes)
    {
        $gb = round($bytes / 1073741824, 2);
        $mb = round($bytes / 1048576, 2);

        if ($gb > 0) {
            return $gb.' GB';
        } else {
            return $mb.' MB';
        }
    }

    public function currency()
    {
        return $this->belongsTo(GlobalCurrency::class, 'currency_id')->withTrashed();
    }

    public function getFormattedAnnualPriceAttribute()
    {
        return global_currency_format($this->annual_price, $this->currency_id);
    }

    public function getFormattedMonthlyPriceAttribute()
    {
        return global_currency_format($this->monthly_price, $this->currency_id);
    }
}
