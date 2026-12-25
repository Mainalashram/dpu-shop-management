<?php

namespace Database\Seeders;

use App\Models\Config;
use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Permissions for the pages of the shop: categories, products and posts.
 * It finds what is already there, so it also works in a shop that is in use.
 * صلاحيات صفحات المتجر: التصنيفات والمنتجات والمقالات. لا يكرر الموجود، فيصلح أيضًا لمتجر مستعمل
 */
class ShopAccessSeeder extends Seeder
{
    public function run()
    {
        // Whoever registers may only look. The start settings gave every new account the role of an administrator.
        // من يسجّل حسابًا يشاهد فقط، وكانت الإعدادات الأولى تجعل كل حساب جديد مديرًا
        $members = Role::firstOrCreate(['name' => 'Members'], ['label' => 'New accounts, may only look']);
        Config::where('default_role_id', '2')->update(['default_role_id' => $members->id]);

        $managers = Role::whereIn('name', ['Developer', 'Administrators'])->pluck('id')->all();

        $actions = ['show' => 'View', 'create' => 'Add', 'edit' => 'Edit', 'destroy' => 'Delete'];

        foreach (['category' => 'Categories', 'product' => 'Products', 'post' => 'Posts'] as $item => $title) {
            $group = PermissionGroup::firstOrCreate(['name' => $title]);

            foreach ($actions as $action => $label) {
                $permission = Permission::firstOrCreate(
                    ['name' => "$action-$item"],
                    ['permission_group_id' => $group->id, 'label' => $label.' '.ucfirst($item)]
                );

                $permission->roles()->syncWithoutDetaching($action === 'show' ? [...$managers, $members->id] : $managers);
            }
        }
    }
}
