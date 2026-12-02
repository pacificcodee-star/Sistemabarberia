<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;

use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    use BelongsToBusiness;

    protected $fillable = ['title', 'image_path', 'sort_order', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
