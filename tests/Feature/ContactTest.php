<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function お問い合わせ画面を表示できる(): void
    {
        // Act
        $response = $this->get('/');

        // Assert
        $response->assertStatus(200);
    }

    /** @test */
    public function 確認画面を表示できる(): void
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
            'building' => '',
            'category_id' => $category->id,
            'detail' => 'テスト用のお問い合わせです',
        ];

        // Act
        $response = $this->post('/contacts/confirm', $data);

        // Assert
        $response->assertStatus(200);
    }

    /** @test */
    public function お問い合わせを登録できる(): void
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
            'building' => '',
            'category_id' => $category->id,
            'detail' => 'テスト用のお問い合わせです',
        ];

        // Act
        $response = $this->post('/contacts', $data);

        // Assert
        $response->assertRedirect('/thanks');
        $this->assertDatabaseHas('contacts', [
            'email' => 'test@example.com',
        ]);
    }

    /** @test */
    public function 必須項目が空だとエラーになる(): void
    {
        // Act
        $response = $this->post('/contacts/confirm', []);

        // Assert
        $response->assertSessionHasErrors('first_name');
    }

    /** @test */
    public function ログイン済みユーザーはCSVをダウンロードできる(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)->get(route('contacts.export'));

        // Assert
        $response->assertDownload('contacts.csv');
    }

    /** @test */
    public function 未ログイン時にCSVをダウンロードできない(): void
    {
        // Act
        $response = $this->get(route('contacts.export'));

        // Assert
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function CSVにお問い合わせ情報が含まれる(): void
    {
        // Arrange
        $user = User::factory()->create();
        $category = Category::create([
            'content' => 'テスト用カテゴリー',
        ]);
        $contact = Contact::factory()->create([
            'category_id' => $category->id,
        ]);

        // Act
        $response = $this->actingAs($user)->get(route('contacts.export'));

        // Assert
        $response->assertDownload('contacts.csv');
        $content = $response->streamedContent();
        $this->assertStringContainsString($contact->email, $content);
    }

    /** @test */
    public function 性別で絞り込んだCSVを出力できる(): void
    {
        // Arrange
        $user = User::factory()->create();
        $category = Category::create([
            'content' => 'テスト用カテゴリー',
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
        $response = $this->actingAs($user)->get('/contacts/export?gender=1');

        // Assert
        $response->assertDownload('contacts.csv');
        $content = $response->streamedContent();
        $this->assertStringContainsString($contact1->email, $content);
        $this->assertStringNotContainsString($contact2->email, $content);
    }
}
