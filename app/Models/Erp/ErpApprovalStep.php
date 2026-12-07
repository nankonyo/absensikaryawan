<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpApprovalStep extends ErpModel
{
    protected $table = 'erp_approval_steps';

    public function approvalRequest(): BelongsTo
    {
        return $this->belongsTo(ErpApprovalRequest::class, 'approval_request_id');
    }

    public function actedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'acted_by');
    }
}
