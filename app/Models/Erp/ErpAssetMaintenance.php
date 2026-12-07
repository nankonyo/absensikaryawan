<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpAssetMaintenance extends ErpModel
{
    protected $table = 'erp_asset_maintenances';

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ErpAsset::class, 'asset_id');
    }
}
