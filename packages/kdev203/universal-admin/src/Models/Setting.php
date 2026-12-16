<?php

namespace Kdev203\UniversalAdmin\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'universal_admin_settings';

    protected $fillable = ['key', 'value'];
}