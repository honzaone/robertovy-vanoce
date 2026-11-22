<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'prize', 'marketing_consent'])]
class ContestEntry extends Model
{
    protected function casts(): array
    {
        return ['marketing_consent' => 'boolean'];
    }
}
