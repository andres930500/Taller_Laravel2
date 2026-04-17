<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    use HasFactory;

    protected $table = 'computers';

    protected $primaryKey = 'id_computer';

    protected $fillable = [
        'category_id',
        'computer_brand',
        'computer_model',
        'barcode',
        'computer_price',
        'computer_ram_size',
        'computer_is_laptop',
    ];

    // Relacion: cada computadora pertenece a una categoria.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}