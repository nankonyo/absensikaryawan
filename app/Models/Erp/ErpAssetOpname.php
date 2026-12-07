<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\HasMany;

class ErpAssetOpname extends ErpModel
{
    protected $table = 'erp_asset_opnames';

    public function items(): HasMany
    {
        return $this->hasMany(ErpAssetOpnameItem::class, 'opname_id');
    }
}
