<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TagTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_Categoryのリレーションテスト(): void
    {
        $category = Category::create(['content' => '商品について']);

        $contact = Contact::factory()->create(['category_id' => $category->id]);

        $this->assertEquals($category->id, $contact->category->id);

    }

    public function test_お問い合わせとタグのリレーションテスト(): void
    {
        $category = Category::create(['content' => '商品について']);

        $contact = Contact::factory()->create(['category_id' => $category->id]);

        $tag = Tag::create(['name' => '質問']);

        $contact->tags()->sync([$tag->id]);

        $this->assertCount(1, $tag->contacts);
    }
}
