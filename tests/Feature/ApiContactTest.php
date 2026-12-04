<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Contact;

class ApiContactTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    /** @test */
    public function お問い合わせ一覧をJSON形式で取得できる(): void
    {
        // Arrange
        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->count(3)->create();

        // Act
        $response = $this->getJson('/api/v1/contacts');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonCount(3, 'data');
    }

    /** @test */
    public function お問い合わせ一覧のJSONレスポンス構造が正しい(): void
    {
        // Arrange
        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create();

        // Act
        $response = $this->getJson('/api/v1/contacts');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonCount(1, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'first_name',
                    'last_name',
                    'gender',
                    'email',
                    'tel',
                    'address',
                    'building',
                    'category_id',
                    'detail',
                    'category',
                    'tags',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    /** @test */
    public function お問い合わせが0件の場合は空の配列を返す(): void
    {
        // Act
        $response = $this->getJson('/api/v1/contacts');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonCount(0, 'data');
    }

    /** @test */
    public function キーワードでお問い合わせを検索できる(): void
    {
        // Arrange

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
        $response = $this->getJson('/api/v1/contacts?keyword=山田');
        // Assert
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'email' => $contact1->email
        ]);

        $response->assertJsonMissing([
            'email' => $contact2->email
        ]);
    }

    /** @test */
    public function 性別でお問い合わせを検索できる(): void
    {
        // Arrange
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
        $response = $this->getJson('/api/v1/contacts?gender=1');
        // Assert
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'email' => $contact1->email
        ]);

        $response->assertJsonMissing([
            'email' => $contact2->email
        ]);
    }

    /** @test */
    public function カテゴリーでお問い合わせを検索できる(): void
    {
        // Arrange
        $category1 = Category::create([
            'content' => '商品について',
        ]);

        $category2 = Category::create([
            'content' => 'サービスについて',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category1->id,
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category2->id,
        ]);
        // Act
        $response = $this->getJson('/api/v1/contacts?category_id=' . $category1->id);
        // Assert
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'email' => $contact1->email
        ]);

        $response->assertJsonMissing([
            'email' => $contact2->email
        ]);
    }

    /** @test */
    public function 日付でお問い合わせを検索できる(): void
    {
        // Arrange
        $category = Category::create([
            'content' => '商品について',
        ]);
        $contact1 = Contact::factory()->create([
            'category_id' => $category->id,
            'created_at' => '2026-11-01 10:00:00',
        ]);
        $contact2 = Contact::factory()->create([
            'category_id' => $category->id,
            'created_at' => '2026-11-02 10:00:00',
        ]);
        // Act
        $response = $this->getJson('/api/v1/contacts?date=2026-11-01');
        // Assert
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'email' => $contact1->email
        ]);

        $response->assertJsonMissing([
            'email' => $contact2->email
        ]);
    }

    /** @test */
    public function 指定した件数でお問い合わせ一覧を取得できる(): void
    {
        // Arrange
        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->count(20)->create();

        // Act
        $response = $this->getJson('/api/v1/contacts?per_page=5');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonCount(5, 'data');
    }

    /** @test */
    public function お問い合わせ詳細をJSON形式で取得できる(): void
    {
        // Arrange
        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create();

        // Act
        $response = $this->getJson('/api/v1/contacts/' . $contact->id);

        // Assert
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'email' => $contact->email,
            'id' => $contact->id
        ]);
    }

    /** @test */
    public function 存在しないお問い合わせを取得すると404になる(): void
    {
        // Act
        $response = $this->getJson('/api/v1/contacts/99999');

        // Assert
        $response->assertStatus(404);
    }

    /** @test */
    public function 正常にお問い合わせを登録できる(): void
    {
        // Arrange
        $category = Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'building' => 'テストマンション',
            'category_id' => $category->id,
            'detail' => 'テストのお問い合わせです',
        ];

        // Act
        $response = $this->postJson('/api/v1/contacts', $data);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('contacts', [
            'email' => 'test@example.com',
        ]);
    }

    /** @test */
    public function 正常にお問い合わせを更新できる(): void
    {
        // Arrange
        $category = Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create([
            'category_id' => $category->id,
        ]);

        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'update@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'building' => 'テストマンション',
            'category_id' => $category->id,
            'detail' => 'テストのお問い合わせです',
        ];

        // Act
        $response = $this->putJson('/api/v1/contacts/' . $contact->id, $data);

        // Assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('contacts', [
            'email' => 'update@example.com',
            'id' => $contact->id,
        ]);
    }

    /** @test */
    public function 正常にお問い合わせを削除できる(): void
    {
        // Arrange
        Category::create([
            'content' => 'テスト用カテゴリー',
        ]);

        $contact = Contact::factory()->create();

        // Act
        $response = $this->deleteJson('/api/v1/contacts/' . $contact->id);

        // Assert
        $response->assertStatus(204);
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    /** @test */
    public function 必須項目が空の場合はバリデーションエラーになる(): void
    {
        // Act
        $response = $this->postJson('/api/v1/contacts', []);

        // Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'first_name',
            'last_name',
            'gender',
            'email',
            'address',
            'tel',
            'category_id',
            'detail',
        ]);
    }
}