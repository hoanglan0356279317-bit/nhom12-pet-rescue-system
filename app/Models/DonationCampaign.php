<?php

namespace App\Models;

use App\Models\Concerns\HasCode;
use Illuminate\Database\Eloquent\Model;

class DonationCampaign extends Model
{
    use HasCode;

    protected static string $codePrefix = 'CD';

    protected $fillable = [
        'title', 'description', 'image_path', 'target_amount',
        'raised_amount', 'start_date', 'end_date', 'status',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'campaign_id');
    }

    public function scopeRunning($query)
    {
        return $query->where('status', 'dang_chay');
    }
}