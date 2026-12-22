<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ProductionIntegrationContract
{
    /**
     * Whether the active tenant may access Production features.
     */
    public function isTenantAllowed(): bool;

    /**
     * Whether Production is enabled for a specific company ID.
     */
    public function isEnabledForCompanyId(int $companyId): bool;

    /**
     * Fetch posted production batch outputs for a company (for FG ledger backfill).
     *
     * @return Collection<int, mixed>
     */
    public function getPostedBatchOutputsForCompany(int $companyId): Collection;

    /**
     * Whether Production BOM tables and module are available.
     */
    public function isBomModuleAvailable(): bool;

    /**
     * Fetch production BOMs for the Estimate form selector.
     *
     * @return Collection<int, mixed>
     */
    public function getBomsForEstimateForm(int $companyId): Collection;

    /**
     * Build costed BOM component lines for an Estimate form.
     *
     * @return array{error: string|null, lines: list<array<string, mixed>>}
     */
    public function getBomLinesForEstimateForm(int $productionBomId, int $companyId): array;
}
