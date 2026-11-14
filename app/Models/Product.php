<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    // Columnas autorizadas para asignación masiva (CREATE y UPDATE)
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'categoria',
        'image_path',
        'disponible',
    ];

    // Conversión automática de tipos de datos al leer/escribir en la BD
    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    /**
     * Relación uno a muchos (Inversa): Un producto pertenece a una categoría.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación muchos a muchos con Order (Pedidos).
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class)
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }
}
