<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'position', 'is_archived'];

    /**
     * Iconos que se pueden elegir para una categoría: clave guardada => [dibujo, nombre].
     * Son emojis porque se reconocen de un vistazo en cualquier móvil u ordenador.
     */
    public const ICONS = [
        'home' => ['🏠', 'Casa'],
        'map' => ['🌳', 'Terreno'],
        'key' => ['🔑', 'Garaje o trastero'],
        'building' => ['🏢', 'Local o nave'],
        'car' => ['🚗', 'Vehículo'],
        'tractor' => ['🚜', 'Maquinaria'],
        'boat' => ['⛵', 'Barco'],
        'tools' => ['🧰', 'Herramientas'],
        'jewel' => ['💍', 'Joyas'],
        'art' => ['🖼️', 'Cuadros y arte'],
        'furniture' => ['🛋️', 'Muebles'],
        'archive' => ['📦', 'Otros'],
    ];

    public static function emojiFor(?string $icon): string
    {
        return self::ICONS[$icon][0] ?? self::ICONS['archive'][0];
    }

    public function getEmojiAttribute(): string
    {
        return self::emojiFor($this->icon);
    }

    protected function casts(): array
    {
        return ['is_archived' => 'boolean'];
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
