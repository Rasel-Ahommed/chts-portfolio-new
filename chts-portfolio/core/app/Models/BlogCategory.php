<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use GlobalStatus;

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
