<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    // Mass Assignment Protection: hanya kolom ini yang boleh diisi lewat create()/update()
    protected $fillable = [
        'name',
    ];

    /**
     * Satu kota bisa memiliki banyak event.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
