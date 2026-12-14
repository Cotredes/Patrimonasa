<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'name', 'slug', 'description', 'notes', 'details', 'is_favorite', 'archived_at'];

    protected function casts(): array
    {
        return ['details' => 'array', 'is_favorite' => 'boolean', 'archived_at' => 'datetime'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function photos()
    {
        return $this->hasMany(AssetPhoto::class)->orderBy('position');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class)->orderBy('due_date');
    }

    /**
     * Nombre en español de cada dato guardado en «details», en el orden en que se muestran.
     */
    public const DETAIL_LABELS = [
        'address' => 'Dirección',
        'town' => 'Localidad',
        'province' => 'Provincia',
        'postal_code' => 'Código postal',
        'location' => 'Dónde está',
        'holder' => 'Titular',
        'cadastral_reference' => 'Referencia catastral',
        'plot' => 'Polígono y parcela',
        'land_use' => 'Uso del terreno',
        'surface' => 'Superficie',
        'brand' => 'Marca',
        'model' => 'Modelo',
        'registration' => 'Matrícula',
        'vin' => 'Bastidor / n.º de serie',
        'year' => 'Año',
        'color' => 'Color',
        'acquired_at' => 'Fecha de adquisición',
    ];

    /**
     * Datos rellenos listos para mostrar: [etiqueta => valor], sin el enlace del mapa.
     */
    public function readableDetails(): array
    {
        $details = $this->details ?? [];
        $out = [];
        foreach (self::DETAIL_LABELS as $key => $label) {
            if (! isset($details[$key]) || $details[$key] === '') {
                continue;
            }
            $value = $details[$key];
            if ($key === 'acquired_at') {
                try {
                    $value = Carbon::parse($value)->format('d/m/Y');
                } catch (\Throwable) {
                    // Si la fecha no se entiende, se muestra tal cual.
                }
            }
            $out[$label] = $value;
        }

        return $out;
    }

    public function getCoverPhotoAttribute()
    {
        return $this->photos->firstWhere('is_cover', true) ?: $this->photos->first();
    }
}
