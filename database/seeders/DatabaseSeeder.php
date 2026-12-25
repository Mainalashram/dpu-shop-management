<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Model::unguard();

        Schema::disableForeignKeyConstraints();

        $this->command->info('Initializing...');
        $this->command->info('Deleting tables...');

        DB::table('configs')->truncate();
        DB::table('role_user')->truncate();
        DB::table('permission_role')->truncate();        
        DB::table('permissions')->truncate();
        DB::table('permission_groups')->truncate();
        DB::table('roles')->truncate();        
        DB::table('users')->truncate();

        $this->command->info('Deleted tables!');
        $this->command->info('Creating Tables...');
        
        $this->call([
            ConfigTableSeeder::class,
            PermissionRoleTablesSeeder::class,
            RoleUserTablesSeeder::class,
            ShopAccessSeeder::class,
        ]);

        $oldDate = Carbon::create(2022, 05, 15, 10, 0, 0);

        DB::table('users')->update(['created_at' => $oldDate, 'updated_at' => $oldDate]);
        DB::table('roles')->update(['created_at' => $oldDate, 'updated_at' => $oldDate]);
        DB::table('configs')->update(['created_at' => $oldDate, 'updated_at' => $oldDate]);
        DB::table('permissions')->update(['created_at' => $oldDate, 'updated_at' => $oldDate]);
        DB::table('permission_groups')->update(['created_at' => $oldDate, 'updated_at' => $oldDate]);

        $this->command->info('Finished!');

        Schema::enableForeignKeyConstraints();
    }
}