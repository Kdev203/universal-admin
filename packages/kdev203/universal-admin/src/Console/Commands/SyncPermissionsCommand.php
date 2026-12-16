<?php

namespace Kdev203\UniversalAdmin\Console\Commands;

use Illuminate\Console\Command;
use Kdev203\UniversalAdmin\Support\PermissionRegistry;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'universal-admin:sync-permissions';

    protected $description = 'Sync permissions from config/universal-admin.php modules to the database';

    public function handle(): int
    {
        PermissionRegistry::sync();

        $this->info('Permissions synced (' . count(PermissionRegistry::names()) . ' total).');

        return self::SUCCESS;
    }
}