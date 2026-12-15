<?php

namespace Database\Seeders;

use App\Domain\Identity\Actions\RbacAction;
use Illuminate\Database\Seeder;

class RbacBaselineSeeder extends Seeder
{
    public function run(RbacAction $rbac): void
    {
        $rbac->ensureBaselineCatalog();
    }
}
