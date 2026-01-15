<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $table = 'quotation';
    protected $primaryKey = 'Id';

    const CREATED_AT = 'date_created';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'rev',
        'quotation_no',
        'status',
        'u_files',
        'po_no',
        'delivery',
        'remark',
        'PR_No',
        'poFiles',
    ];

    protected $casts = [
        'date_created' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'Id_user');
    }
}
