<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpAssetDisposal extends ErpModel
{
    protected $table = 'erp_asset_disposals';

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ErpAsset::class, 'asset_id');
    }
}
