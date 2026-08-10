<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'company', 'email', 'phone',
        'source', 'service', 'status', 'follow_up_date',
    ];

    protected $casts = [
        'follow_up_date' => 'date',
    ];

    public function ClientRemarks()
    {
        return $this->hasMany(ClientRemark::class)->latest();
    }

    public function latestRemark()
    {
        return $this->hasOne(ClientRemark::class)->latest();
    }
}