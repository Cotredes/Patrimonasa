<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = ['asset_id', 'document_id', 'title', 'due_date', 'completed'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'completed' => 'boolean'];
    }

    /**
     * Cuándo toca, dicho en palabras: «Hoy», «Mañana», «En 5 días», «Pasó hace 3 días».
     */
    public function whenLabel(): string
    {
        $days = (int) now()->startOfDay()->diffInDays($this->due_date->copy()->startOfDay(), false);

        return match (true) {
            $days === 0 => 'Hoy',
            $days === 1 => 'Mañana',
            $days === -1 => 'Fue ayer',
            $days < 0 => 'Pasó hace '.abs($days).' días',
            default => 'En '.$days.' días',
        };
    }

    /** Pendiente y con fecha pasada o dentro de la próxima semana. */
    public function isUrgent(): bool
    {
        return ! $this->completed && $this->due_date->lte(now()->addDays(7)->endOfDay());
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
