<?php

namespace Database\Seeders;

use Cosmos\User\Application\Service\AdminUserData;
use Cosmos\User\Application\Service\SaveAdminUser;
use Cosmos\User\Infrastructure\Persistence\AdminUserRecord;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Development data. Never run in production.
     */
    public function run(SaveAdminUser $save): void
    {
        if (app()->isProduction()) {
            return;
        }

        if (! AdminUserRecord::query()->where('email', 'admin@cosmos.test')->exists()) {
            $save->handle(new AdminUserData(null, 'Admin', 'admin@cosmos.test', roleId: 1, password: 'cosmos123'));
        }
    }
}
