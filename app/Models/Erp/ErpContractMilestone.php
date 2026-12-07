<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpContractMilestone extends ErpModel
{
    protected $table = 'erp_contract_milestones';

    public function contract(): BelongsTo
    {
        return $this->belongsTo(ErpContract::class, 'contract_id');
    }
}
