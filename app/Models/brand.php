<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'logo_url'
          ];
  

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


   // public function brand()
   // {
    //    return $this->belongsTo(Brand::class);
   // }

// Relationship
public function products(): HasMany
{
    return $this->hasMany(Product::class)->select('id', 'name', 'price','image_url');
}

public function scopeIsActive($query)
{
    return $query->where('is_active', true);
}

public function scopeWithProduct($query)
{
    return $query->with('product:id,name,price,image_url');
}


}
