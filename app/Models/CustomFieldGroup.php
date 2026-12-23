<?php

namespace App\Models;

use App\Traits\HasCompany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * App\Models\CustomFieldGroup
 *
 * @property int $id
 * @property string $name
 * @property string|null $model
 *
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereModel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereName($value)
 *
 * @property int|null $company_id
 * @property-read Company|null $company
 *
 * @method static \Illuminate\Database\Eloquent\Builder|CustomFieldGroup whereCompanyId($value)
 *
 * @property-read Collection|CustomField[] $customField
 * @property-read int|null $custom_field_count
 *
 * @mixin \Eloquent
 */
class CustomFieldGroup extends BaseModel
{
    use HasCompany;

    const ALL_FIELDS = [
        ['name' => 'Client', 'model' => ClientDetails::CUSTOM_FIELD_MODEL],
        ['name' => 'Employee', 'model' => EmployeeDetails::CUSTOM_FIELD_MODEL],
        ['name' => 'Project', 'model' => Project::CUSTOM_FIELD_MODEL],
        ['name' => 'Invoice', 'model' => Invoice::CUSTOM_FIELD_MODEL],
        ['name' => 'Estimate', 'model' => Estimate::CUSTOM_FIELD_MODEL],
        ['name' => 'Task', 'model' => Task::CUSTOM_FIELD_MODEL],
        ['name' => 'Expense', 'model' => Expense::CUSTOM_FIELD_MODEL],
        ['name' => 'Lead', 'model' => Lead::CUSTOM_FIELD_MODEL],
        ['name' => 'Deal', 'model' => Deal::CUSTOM_FIELD_MODEL],
        ['name' => 'Product', 'model' => Product::CUSTOM_FIELD_MODEL],
        ['name' => 'Order', 'model' => Order::CUSTOM_FIELD_MODEL],
        ['name' => 'Purchase Order', 'model' => 'Modules\\Purchase\\Entities\\PurchaseOrder'],
        ['name' => 'Delivery Order', 'model' => DeliveryOrder::CUSTOM_FIELD_MODEL],
        ['name' => 'Inventory', 'model' => 'Modules\\Purchase\\Entities\\PurchaseInventory'],
        ['name' => 'Event', 'model' => Event::CUSTOM_FIELD_MODEL],
        ['name' => 'Ticket', 'model' => Ticket::CUSTOM_FIELD_MODEL],
        ['name' => 'Time Log', 'model' => ProjectTimeLog::CUSTOM_FIELD_MODEL],
        ['name' => 'Contract', 'model' => Contract::CUSTOM_FIELD_MODEL],
    ];

    /**
     * Map each CustomFieldGroup model FQCN to the user_modules() slug required to use it.
     *
     * @var array<string, string>
     */
    public const MODEL_TO_MODULE = [
        ClientDetails::CUSTOM_FIELD_MODEL => 'clients',
        EmployeeDetails::CUSTOM_FIELD_MODEL => 'employees',
        Project::CUSTOM_FIELD_MODEL => 'projects',
        Invoice::CUSTOM_FIELD_MODEL => 'invoices',
        Estimate::CUSTOM_FIELD_MODEL => 'estimates',
        Task::CUSTOM_FIELD_MODEL => 'tasks',
        Expense::CUSTOM_FIELD_MODEL => 'expenses',
        Lead::CUSTOM_FIELD_MODEL => 'leads',
        Deal::CUSTOM_FIELD_MODEL => 'leads',
        Product::CUSTOM_FIELD_MODEL => 'products',
        Order::CUSTOM_FIELD_MODEL => 'orders',
        'Modules\\Purchase\\Entities\\PurchaseOrder' => 'purchase',
        DeliveryOrder::CUSTOM_FIELD_MODEL => 'purchase',
        'Modules\\Purchase\\Entities\\PurchaseInventory' => 'purchase',
        Event::CUSTOM_FIELD_MODEL => 'events',
        Ticket::CUSTOM_FIELD_MODEL => 'tickets',
        ProjectTimeLog::CUSTOM_FIELD_MODEL => 'timelogs',
        Contract::CUSTOM_FIELD_MODEL => 'contracts',
    ];

    /**
     * Determine whether a custom field group's model is allowed for the given enabled module slugs.
     *
     * @param  array<int, string>  $enabledModules
     */
    public static function isEnabledForModules(?string $modelFqcn, array $enabledModules): bool
    {
        if ($modelFqcn === null || $modelFqcn === '' || ! isset(self::MODEL_TO_MODULE[$modelFqcn])) {
            return true;
        }

        $requiredModule = self::MODEL_TO_MODULE[$modelFqcn];
        $normalized = array_map('strtolower', $enabledModules);

        return in_array(strtolower($requiredModule), $normalized, true);
    }

    public $timestamps = false;

    public function customField(): HasMany
    {
        return $this->HasMany(CustomField::class);
    }

    /**
     * Label for Custom Fields settings UI (module dropdown, grouped headings).
     * Quotation uses model Estimate; show "Quotation" via app.quotation_ui.singular without renaming DB group.
     */
    public static function settingsModuleLabel(?string $groupName, ?string $modelFqcn = null): string
    {
        if ($groupName === null || $groupName === '') {
            return '';
        }

        if ($modelFqcn === Estimate::CUSTOM_FIELD_MODEL || $groupName === 'Estimate') {
            return __('app.quotation_ui.singular');
        }

        return __('app.'.Str::camel($groupName));
    }

    public static function customFieldsDataMerge($model)
    {
        $customFields = CustomField::exportCustomFields($model);

        $customFieldsDataMerge = [];

        foreach ($customFields as $customField) {
            $customFieldsData = [
                $customField->name => [
                    'data' => $customField->name,
                    'name' => $customField->name,
                    'title' => str($customField->label)->__toString(),
                    'visible' => (! is_null($customField['visible'])) ? $customField['visible'] : false,
                    'exportable' => (! is_null($customField['export'])) ? $customField['export'] : false,
                    'orderable' => false,
                    // Avoid DataTables warning TN/4 when a row JSON omits this key (e.g. after redraw/delete, stateSave drift).
                    'defaultContent' => '',
                ],
            ];

            $customFieldsDataMerge = array_merge($customFieldsDataMerge, $customFieldsData);
        }

        return $customFieldsDataMerge;
    }

    /**
     * Get the custom field group's name.
     */
    protected function fields(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->customField->sortBy('sort_order')->map(function ($item) {
                    if (in_array($item->type, ['select', 'radio'])) {
                        $item->values = json_decode($item->values);

                        return $item;
                    }

                    return $item;
                });
            },
        );
    }
}
