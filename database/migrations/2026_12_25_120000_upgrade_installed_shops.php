<?php

use Database\Seeders\ShopAccessSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * For a shop that was installed before the tables were corrected. A new one gets all this from its tables and from db:seed.
 * لمتجر ثُبّت قبل تصحيح الجداول. أما المتجر الجديد فيأخذ ذلك من جداوله ومن البيانات الأولى
 */
class UpgradeInstalledShops extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // A slug is text, and a cover image is the path of a file. Both were number columns, so nothing could be saved.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE categories MODIFY slug VARCHAR(255) NOT NULL, MODIFY cover_image VARCHAR(255) NULL');
            DB::statement('ALTER TABLE products MODIFY cover_image VARCHAR(255) NULL');
            DB::statement('ALTER TABLE posts MODIFY cover_image VARCHAR(255) NULL');
        }

        if (DB::table('permissions')->exists()) {
            (new ShopAccessSeeder)->run();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // The number columns could not hold a single real value, so there is nothing to go back to.
    }
}
