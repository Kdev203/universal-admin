<?php

namespace Kdev203\UniversalAdmin\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    public const STATUSES = ['sent', 'failed', 'blocked', 'pending'];

    protected $table = 'universal_admin_email_logs';

    protected $fillable = [
        'status',
        'to_address',
        'from_address',
        'subject',
        'template',
        'body',
        'error',
    ];
}