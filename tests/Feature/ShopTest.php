<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Providers\AuthServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * The home page, then categories, products and posts: saving, pictures and permissions. The last tests are about the accounts.
 * The tests use a database in memory and a folder of their own, so they never touch the data of a real shop.
 * تستعمل الاختبارات قاعدة بيانات في الذاكرة ومجلدًا خاصًا بها، فلا تمس بيانات متجر حقيقي
 */
class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // The permissions are read when the application starts, and at that moment the database was still empty.
        (new AuthServiceProvider($this->app))->boot();

        $this->app->instance('path.public', $this->folder());
    }

    protected function tearDown(): void
    {
        // Not public_path(): after a failed start that would still be the real folder.
        // لا يُحذف هنا إلا مجلد الاختبارات، حتى لو فشل بدء الاختبار
        File::deleteDirectory($this->folder());

        parent::tearDown();
    }

    /**
     * Laravel calls this for every database that is not in memory, to empty it. After "php artisan config:cache" that
     * would be the database of the shop.
     * يُستدعى لكل قاعدة ليست في الذاكرة ليفرغها، فيتوقف الاختبار هنا كي لا تُفرغ قاعدة المتجر
     */
    protected function refreshTestDatabase()
    {
        $this->fail('These tests would empty a real database. Run "php artisan config:clear" first.');
    }

    private function folder()
    {
        return storage_path('framework/testing/public');
    }

    public function test_guests_are_sent_to_the_login_page()
    {
        foreach (['/', '/categories', '/products', '/posts/create'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
    }

    public function test_the_home_page_shows_the_real_numbers_of_the_shop()
    {
        $this->actingAs($this->administrator());
        $this->get('/home')->assertOk()->assertSee('<h3>0</h3>', false)->assertSee('Nothing here yet.');

        [$books, $games] = [$this->category('Books'), $this->category('Games')];
        foreach (['Novel', 'Atlas', 'Old map'] as $title) {
            $this->post('/products', $this->fields($books, $title));
        }
        $this->post('/products', $this->fields($games, 'Chess'));
        $this->post('/posts', $this->fields($books, 'Opening hours'));
        Product::where('title', 'Old map')->firstOrFail()->delete();

        $this->get('/home')->assertOk()
            ->assertSeeInOrder(['<h3>3</h3>', 'Products', '<h3>2</h3>', 'Categories', '<h3>1</h3>', 'Posts', '<h3>'.User::count().'</h3>', 'Users'], false)
            ->assertSeeInOrder(['Chess', 'Atlas', 'Novel', 'Products by Category', 'Books', '<b>2</b>/3', 'Games', '<b>1</b>/3', 'Opening hours'], false)
            ->assertDontSee('Old map')->assertDontSee('Nothing here yet.');
    }

    public function test_the_home_page_shows_only_what_the_account_may_open()
    {
        $this->category('Books');
        $visitor = $this->visitor();

        $this->actingAs($visitor)->get('/home')->assertOk()
            ->assertSee('Your account has no role yet')->assertDontSee('Latest Products')->assertDontSee('Books');

        $visitor->roles()->attach(Role::where('name', 'Members')->value('id'));

        $this->actingAs($visitor->fresh())->get('/home')->assertOk()
            ->assertSee('Latest Products')->assertSee('Books')->assertSee('Latest Posts')
            ->assertDontSee('Your account has no role yet')->assertDontSee('small-box bg-red');
    }

    public function test_a_category_can_be_added_and_changed()
    {
        $this->actingAs($this->administrator());

        $this->post('/categories', ['title' => 'Books & Çay', 'content' => 'To read', 'cover_image' => $this->picture()])
            ->assertRedirect('/categories');

        $category = Category::firstOrFail();
        $this->assertSame('books-cay', $category->slug);
        $this->assertFileExists(public_path($category->cover_image));

        $this->get("/categories/$category->id/edit")->assertOk()->assertSee('To read');
        $this->put("/categories/$category->id", ['title' => 'Novels', 'content' => 'To read'])->assertRedirect('/categories');
        $this->assertSame('novels', $category->fresh()->slug);
    }

    /**
     * @dataProvider items
     */
    public function test_a_product_or_post_can_be_added_changed_and_deleted($page, $model)
    {
        $this->actingAs($this->administrator());
        [$old, $new] = [$this->category('Old'), $this->category('New')];

        $this->get("/$page/create")->assertOk()->assertSee('Old');
        $this->post("/$page", $this->fields($old, 'First'))->assertRedirect("/$page");

        $item = $model::firstOrFail();
        $this->assertSame(['First', $old->id, $this->administrator()->id], [$item->title, (int) $item->category_id, (int) $item->user_id]);
        $this->assertNull($item->cover_image);

        $this->get("/$page/$item->id/edit")->assertOk()->assertSee('First');
        $this->put("/$page/$item->id", $this->fields($new, 'Second'))->assertRedirect("/$page");
        $this->get("/$page")->assertOk()->assertSee('Second')->assertSee('New')->assertDontSee('First');

        // The row stays in the database, only the pages do not show it any more.
        $this->delete("/$page/$item->id")->assertRedirect("/$page");
        $this->assertSoftDeleted($item);
        $this->get("/$page")->assertDontSee('Second');
    }

    public function test_a_picture_stays_until_a_new_one_replaces_it()
    {
        $this->actingAs($this->administrator());
        $category = $this->category('Books');

        $this->post('/products', $this->fields($category, 'Book') + ['cover_image' => $this->picture()]);
        $product = Product::firstOrFail();
        $first = $product->cover_image;
        $this->assertFileExists(public_path($first));

        $this->put("/products/$product->id", $this->fields($category, 'Book'));
        $this->assertSame($first, $product->fresh()->cover_image);

        $this->put("/products/$product->id", $this->fields($category, 'Book') + ['cover_image' => $this->picture()]);
        $this->assertFileExists(public_path($product->fresh()->cover_image));
        $this->assertFileDoesNotExist(public_path($first));
    }

    public function test_wrong_data_is_refused_and_nothing_is_saved()
    {
        $this->actingAs($this->administrator());
        $category = $this->category('Books');

        $this->post('/products', ['cover_image' => UploadedFile::fake()->create('program.php')] + $this->fields($category, ''))
            ->assertSessionHasErrors(['title', 'cover_image']);

        $category->delete();
        $this->post('/products', $this->fields($category, 'Book'))->assertSessionHasErrors('category_id');

        $this->assertSame(0, Product::count());
        $this->assertSame([], glob(public_path('uploads/*')));
    }

    public function test_products_stay_visible_when_their_category_is_deleted()
    {
        $this->actingAs($this->administrator());
        $category = $this->category('Books');
        $this->post('/products', $this->fields($category, 'Novel'));

        $this->delete("/categories/$category->id")->assertRedirect('/categories');

        $this->get('/products')->assertOk()->assertSee('Novel')->assertSee('No category');
    }

    public function test_an_account_without_permissions_is_refused_everywhere()
    {
        $category = $this->category('Books');
        $this->actingAs($this->visitor());

        foreach (['categories', 'products', 'posts'] as $page) {
            $this->get("/$page")->assertForbidden();
            $this->get("/$page/create")->assertForbidden();
        }

        $this->post('/products', $this->fields($category, 'Book'))->assertForbidden();
        $this->delete("/categories/$category->id")->assertForbidden();
        $this->assertSame([1, 0], [Category::count(), Product::count()]);
    }

    public function test_a_new_account_may_look_but_not_change_anything()
    {
        $category = $this->category('Books');

        $this->post('/register', ['name' => 'Visitor', 'email' => 'visitor@example.com', 'password' => 'long-password', 'password_confirmation' => 'long-password'])
            ->assertRedirect('/home');
        $this->assertSame(['Members'], auth()->user()->roles->pluck('name')->all());

        $this->get('/categories')->assertOk()->assertSee('Books')
            ->assertDontSee(route('categories.edit', $category))->assertDontSee('modal-delete')->assertDontSee(route('categories.create'));
        $this->get('/categories/create')->assertForbidden();
        $this->delete("/categories/$category->id")->assertForbidden();
        $this->get('/user')->assertForbidden();
    }

    public function test_nobody_can_change_the_account_of_somebody_else()
    {
        $this->actingAs($this->visitor());
        $admin = $this->administrator();

        $this->put("/profile/update/profile/$admin->id", ['name' => 'Changed', 'email' => 'visitor2@example.com']);
        $this->put("/profile/update/password/$admin->id", ['password' => 'new-password', 'password_confirmation' => 'new-password']);

        $this->assertSame([$admin->name, $admin->email, $admin->password], array_values($admin->fresh()->only('name', 'email', 'password')));
    }

    public function test_opening_a_link_never_deletes_an_account_or_a_role()
    {
        $this->actingAs(User::where('email', 'dev@dev.com')->firstOrFail());
        $visitor = $this->visitor();
        $role = Role::create(['name' => 'Guests', 'label' => 'Guests']);

        $this->get("/user/destroy/$visitor->id")->assertStatus(405);
        $this->get("/role/destroy/$role->id")->assertStatus(405);
        $this->assertNotNull($visitor->fresh());
        $this->assertNotNull($role->fresh());

        $this->delete("/user/destroy/$visitor->id")->assertRedirect('/user');
        $this->delete("/role/destroy/$role->id")->assertRedirect('/role');
        $this->assertNull($visitor->fresh());
        $this->assertNull($role->fresh());
    }

    public function items()
    {
        return ['products' => ['products', Product::class], 'posts' => ['posts', Post::class]];
    }

    private function administrator()
    {
        return User::where('email', 'admin@admin.com')->firstOrFail();
    }

    /**
     * An account without any role.
     */
    private function visitor()
    {
        return User::create(['name' => 'Visitor', 'email' => 'visitor@example.com', 'password' => 'x', 'active' => true]);
    }

    private function category($title)
    {
        $category = new Category(['title' => $title, 'content' => 'Text']);
        $category->forceFill(['slug' => $title, 'status' => 'active', 'user_id' => $this->administrator()->id])->save();

        return $category;
    }

    private function fields(Category $category, $title)
    {
        return ['title' => $title, 'summary' => 'Short text', 'content' => 'Long text', 'category_id' => $category->id];
    }

    /**
     * A real picture of one pixel. A fake file still answers after it was moved, a real one does not.
     * صورة حقيقية من نقطة واحدة، لأن الملف الوهمي يخفي أخطاء النقل
     */
    private function picture()
    {
        $path = tempnam(sys_get_temp_dir(), 'cover');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

        return new UploadedFile($path, 'cover.png', 'image/png', null, true);
    }
}
