<?php

namespace App\Models;

use App\Models\Concerns\HasCode;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasCode;

    protected static string $codePrefix = 'UH';

    protected $fillable = [
        'user_id', 'campaign_id', 'donor_name', 'is_anonymous', 'amount', 'message',
        'txn_ref', 'vnpay_transaction_no', 'vnpay_response_code', 'bank_code',
        'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean', 'paid_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaign()
    {
        return $this->belongsTo(DonationCampaign::class, 'campaign_id');
    }
}