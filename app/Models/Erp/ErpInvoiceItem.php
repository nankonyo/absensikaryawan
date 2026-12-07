<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpInvoiceItem extends ErpModel
{
    protected $table = 'erp_invoice_items';

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(ErpInvoice::class, 'invoice_id');
    }
}
