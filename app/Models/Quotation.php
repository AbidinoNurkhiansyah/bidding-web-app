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
        'Id_user',
        'rev',
        'quotation_no',
        'u_files',
        'status',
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

    public function products()
    {
        // Based on the legacy code, products are linked to quotations by having
        // quotation_no = quotation.u_files OR quo_temp = quotation.quotation_no
        // This is a loose relationship, but let's define it.
        return $this->hasMany(Product::class, 'quotation_no', 'u_files');
    }
}
