<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpPurchaseOrderItem extends ErpModel
{
    protected $table = 'erp_purchase_order_items';

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(ErpPurchaseOrder::class, 'purchase_order_id');
    }
}
