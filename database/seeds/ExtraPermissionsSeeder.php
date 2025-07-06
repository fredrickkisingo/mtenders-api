<?php

use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class ExtraPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        //here update all bank permissions to all existing roles
        Role::query()->update([
            'permissions' => DB::raw("JSON_MERGE_PRESERVE(permissions, '" . json_encode(['banks.view', 'banks.store', 'banks.update', 'banks.destroy']) . "')")
        ]);
    }
}
