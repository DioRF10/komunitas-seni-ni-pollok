<?php

namespace App\Services;

use App\Models\WorkshopRegistration;

class WorkshopInvoiceExpiry
{
    /** Mark unpaid Xendit invoices as expired after their 24-hour validity. */
    public function expireOverdue(): int
    {
        return WorkshopRegistration::query()
            ->where('status_pembayaran', 'pending')
            ->whereHas('workshop', fn ($query) => $query->where('biaya', '>', 0))
            ->where('created_at', '<=', now()->subHours(24))
            ->update(['status_pembayaran' => 'expired']);
    }
}
