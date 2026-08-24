<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use HasFactory;

    protected $attributes = [
        'status' => 'pending',
    ];

    protected $fillable = [
        'user_id',
        'hash',
        'transfer_group_id',
        'transaction_type',
        'transfer_type',
        'account_number',
        'swift_code',
        'account_type',
        'bank_country',
        'routing_number',
        'receipient_name',
        'receipient_bank',
        'amount',
        'description',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
