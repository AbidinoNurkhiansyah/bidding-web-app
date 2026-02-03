<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    const CREATED_AT = 'date_created';
    const UPDATED_AT = null;

    protected $fillable = [
        'date_created',
        'category_id',
        'name',
        'qty',
        'oem',
        'description',
        'start_bid',
        'regular_price',
        'bid_end_datetime',
        'img_fname',
        'id_winner',
        'email',
        'email_winner',
        'NoIDPartNo',
        'editor',
        'quotation_no',
        'quo_temp',
        'delivery_date',
        'status',
        'otb_stat',
    ];

    protected $casts = [
        'date_created' => 'datetime',
        'bid_end_datetime' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    public function getImageUrlAttribute()
    {
        if (!$this->img_fname) {
            return 'https://placehold.co/600x400?text=No+Image';
        }

        $path = $this->img_fname;

        // Ensure path starts with gbr/ if it doesn't already and isn't a full URL
        if (!str_starts_with($path, 'gbr/') && !str_starts_with($path, 'http')) {
            $path = 'gbr/' . $path;
        }

        // Check if file exists on disk
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        // If file doesn't exist, return a nice placeholder with the filename for debugging
        return 'https://placehold.co/600x400?text=Missing:+' . urlencode(basename($path));
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'product_id');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'id_winner');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_no', 'u_files');
    }
}
