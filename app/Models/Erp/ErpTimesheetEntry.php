<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpTimesheetEntry extends ErpModel
{
    protected $table = 'erp_timesheet_entries';

    public function timesheet(): BelongsTo
    {
        return $this->belongsTo(ErpTimesheet::class, 'timesheet_id');
    }
}
