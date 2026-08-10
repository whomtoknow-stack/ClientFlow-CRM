<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientRemark extends Model
{
    protected $fillable = ['client_id', 'remark'];
}