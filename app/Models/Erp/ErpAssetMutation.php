<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpAssetMutation extends ErpModel
{
    protected $table = 'erp_asset_mutations';

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ErpAsset::class, 'asset_id');
    }
}
