<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['ip', 'country', 'country_code', 'city', 'state', 'latitude', 'longitude', 'isp', 'browser', 'os', 'url'])]
class Visitor extends Model
{
    //
}
