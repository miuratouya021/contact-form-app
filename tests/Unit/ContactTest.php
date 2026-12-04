<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactTest extends TestCase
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

        $tag1 = Tag::create(['name' => '質問']);

        $tag2 = Tag::create(['name' => '要望']);

        $contact->tags()->sync([$tag1->id, $tag2->id]);

        $this->assertCount(2, $contact->tags);

    }
}
