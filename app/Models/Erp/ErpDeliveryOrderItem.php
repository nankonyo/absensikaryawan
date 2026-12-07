<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpDeliveryOrderItem extends ErpModel
{
    protected $table = 'erp_delivery_order_items';

    public function deliveryOrder(): BelongsTo
    {
        return $this->belongsTo(ErpDeliveryOrder::class, 'delivery_order_id');
    }
}
