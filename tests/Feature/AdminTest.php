<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    /** @test */
    public function 管理画面にアクセスするとログインページにリダイレクトされる(): void
    {
        // Act
        $response = $this->get(route('admin'));
        // Assert
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 問い合わせ詳細画面にアクセスするとログインページにリダイレクトされる(): void
    {
        // Act
        $response = $this->get('/admin/contacts/1');

        // Assert
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 問い合わせを削除しようとするとログインページにリダイレクトされる(): void
    {
        // Act
        $response = $this->delete('/admin/contacts/1');

        // Assert
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function ログイン済みユーザーは管理画面を表示できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)->get(route('admin'));

        // Assert
        $response->assertStatus(200);
    }

    /** @test */
    public function ログイン済みユーザーは問い合わせ詳細画面を表示できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create();

        // Act
        $response = $this->actingAs($user)->get("/admin/contacts/{$contact->id}");

        // Assert
        $response->assertStatus(200);
    }

    /** @test */
    public function ログイン済みユーザーは問い合わせを削除できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create();

        // Act
        $response = $this->actingAs($user)->delete("/admin/contacts/{$contact->id}");

        // Assert
        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
        $response->assertRedirect(route('admin'));
    }

    /** @test */
    public function 不正な性別で検索するとバリデーションエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)->get('/admin?gender=9');

        // Assert
        $response->assertSessionHasErrors('gender');
    }

    /** @test */
    public function 存在しないカテゴリーで検索するとバリデーションエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)->get('/admin?category_id=99999');

        // Assert
        $response->assertSessionHasErrors('category_id');
    }

    /** @test */
    public function 不正な日付で検索するとバリデーションエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)->get('/admin?date=abc');

        // Assert
        $response->assertSessionHasErrors('date');
    }

    /** @test */
    public function キーワードでお問い合わせを検索できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $category = Category::create([
            'content' => '商品について',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '山田',
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category->id,
            'last_name' => '佐藤',
        ]);
        // Act
        $response = $this->actingAs($user)->get('/admin?keyword=山田');
        // Assert
        $response->assertStatus(200);

        $response->assertSee($contact1->email);

        $response->assertDontSee($contact2->email);
    }

    /** @test */
    public function 性別でお問い合わせを検索できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $category = Category::create([
            'content' => '商品について',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category->id,
            'gender' => 1,
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category->id,
            'gender' => 2,
        ]);
        // Act
        $response = $this->actingAs($user)->get('/admin?gender=1');
        // Assert
        $response->assertStatus(200);

        $response->assertSee($contact1->email);

        $response->assertDontSee($contact2->email);
    }

    /** @test */
    public function カテゴリーでお問い合わせを検索できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $category1 = Category::create([
            'content' => '商品について',
        ]);

        $category2 = Category::create([
            'content' => 'その他',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category1->id,
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category2->id,
        ]);
        // Act
        $response = $this->actingAs($user)->get("/admin?category_id={$category1->id}");
        // Assert
        $response->assertStatus(200);

        $response->assertSee($contact1->email);

        $response->assertDontSee($contact2->email);
    }

    /** @test */
    public function 日付でお問い合わせを検索できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $category = Category::create([
            'content' => '商品について',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category->id,
            'created_at' => '2026-12-01 10:00:00'
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category->id,
            'created_at' => '2026-12-02 10:00:00'
        ]);
        // Act
        $response = $this->actingAs($user)->get('/admin?date=2026-12-01');
        // Assert
        $response->assertStatus(200);

        $response->assertSee($contact1->email);

        $response->assertDontSee($contact2->email);
    }
}
