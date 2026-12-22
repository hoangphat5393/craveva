<?php

namespace App\Observers;

use App\Contracts\WarehouseIntegrationContract;
use App\Models\CreditNoteItem;

class CreditNoteItemObserver
{
    public function created(CreditNoteItem $item): void
    {
        app(WarehouseIntegrationContract::class)->postInboundForCreditNoteItem($item);
    }
}
