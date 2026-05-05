<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChemicalReactionType extends Model
{
    protected $fillable = [
        'name_uz',
        'name_ru',
        'name_en',
        'name_kaa',
        'formula',
        'color_hex',
        'icon_color_hex',
        'order',
    ];
}
