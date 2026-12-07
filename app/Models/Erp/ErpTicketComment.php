<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpTicketComment extends ErpModel
{
    protected $table = 'erp_ticket_comments';

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(ErpTicket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
