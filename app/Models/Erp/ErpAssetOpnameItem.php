<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpAssetOpnameItem extends ErpModel
{
    protected $table = 'erp_asset_opname_items';

    public function opname(): BelongsTo
    {
        return $this->belongsTo(ErpAssetOpname::class, 'opname_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ErpAsset::class, 'asset_id');
    }
}
