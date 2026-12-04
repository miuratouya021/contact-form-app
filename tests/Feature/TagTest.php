<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    /** @test */
    public function ログイン済みユーザーはタグを追加できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $data = [
            'name' => 'テスト用タグ',
        ];

        // Act
        $response = $this->actingAs($user)->post('/admin/tags', $data);

        // Assert
        $response->assertRedirect(route('admin'));
        $this->assertDatabaseHas('tags', [
            'name' => 'テスト用タグ',
        ]);
    }

    /** @test */
    public function ログイン済みユーザーはタグを更新できる(): void
    {
        // Arrange
        $user = User::factory()->create();
        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);
        $data = [
            'name' => '更新後のタグ',
        ];

        // Act
        $response = $this->actingAs($user)
            ->put("/admin/tags/{$tag->id}", $data);

        // Assert
        $response->assertRedirect(route('admin'));
        $this->assertDatabaseHas('tags', [
            'name' => '更新後のタグ',
        ]);
    }

    /** @test */
    public function ログイン済みユーザーはタグを削除できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);

        // Act
        $response = $this->actingAs($user)->delete("/admin/tags/{$tag->id}");

        // Assert
        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
        ]);
        $response->assertRedirect(route('admin'));
    }

    /** @test */
    public function タグ名が空だとエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $data = [
            'name' => '',
        ];

        // Act
        $response = $this->actingAs($user)->post('/admin/tags', $data);

        // Assert
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function タグ名が重複するとエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        Tag::create([
            'name' => 'テスト用タグ',
        ]);

        $data = [
            'name' => 'テスト用タグ',
        ];

        // Act
        $response = $this->actingAs($user)->post('/admin/tags', $data);

        // Assert
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function タグ名が51文字だとエラーになる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $data = [
            'name' => '123456789012345678901234567890123456789012345678901',
        ];

        // Act
        $response = $this->actingAs($user)->post('/admin/tags', $data);

        // Assert
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function ログイン済みユーザーはタグの編集画面を表示できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);

        // Act
        $response = $this->actingAs($user)->get("/admin/tags/{$tag->id}/edit");

        // Assert
        $response->assertStatus(200);
    }

    /** @test */
    public function タグ名が50文字でも登録できる(): void
    {
        // Arrange
        $user = User::factory()->create();

        $data = [
            'name' => str_repeat('あ', 50),
        ];

        // Act
        $response = $this->actingAs($user)->post('/admin/tags', $data);

        // Assert
        $response->assertRedirect(route('admin'));
        $this->assertDatabaseHas('tags', [
            'name' => $data['name'],
        ]);
    }

    /** @test */
    public function 未ログイン時はタグを追加できない(): void
    {
        // Arrange
        $data = [
            'name' => 'テスト用タグ',
        ];

        // Act
        $response = $this->post('/admin/tags', $data);

        // Assert
        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('tags', [
            'name' => $data['name'],
        ]);
    }

    /** @test */
    public function 未ログイン時はタグを更新できない(): void
    {
        // Arrange
        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);
        $data = [
            'name' => '更新後のタグ',
        ];

        // Act
        $response = $this->put("/admin/tags/{$tag->id}", $data);

        // Assert
        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('tags', [
            'name' => 'テスト用タグ',
        ]);
    }

    /** @test */
    public function 未ログイン時はタグを削除できない(): void
    {
        // Arrange
        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);

        // Act
        $response = $this->delete("/admin/tags/{$tag->id}");

        // Assert
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
        ]);
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 未ログイン時はタグの編集画面を表示できない(): void
    {
        // Arrange
        $tag = Tag::create([
            'name' => 'テスト用タグ',
        ]);

        // Act
        $response = $this->get("/admin/tags/{$tag->id}/edit");

        // Assert
        $response->assertRedirect(route('login'));
    }
}
