<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'logs';

    protected $primaryKey = 'id';

    protected $fillable = [
        'body',
        'line',
        'file'
    ];
}
