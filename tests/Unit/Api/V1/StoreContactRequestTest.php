<?php

namespace Tests\Unit\Api\V1;

use App\Http\Requests\Api\V1\StoreContactRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Category;
use App\Models\Tag;

class StoreContactRequestTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_不正な性別だとエラーになる(): void
    {
        $request = new StoreContactRequest();

        $validator = Validator::make(
            ['gender' => 4],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));
    }

    public function test_正しいお問い合わせ情報なら成功する(): void
    {
        $category = Category::create(['content' => '商品について']);
        $tag = Tag::create(['name' => '質問']);

        $request = new StoreContactRequest();

        $validator = Validator::make(
            [
                'first_name' => '田中',
                'last_name' => '太郎',
                'gender' => 1,
                'email' => 'test@example.com',
                'address' => '東京都',
                'tel' => '09012345678',
                'category_id' => $category->id,
                'detail' => '商品について質問があります',
                'tag_ids' => [$tag->id],
            ],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_不正な電話番号だとエラーになる(): void
    {
        $category = Category::create(['content' => '商品について']);
        $tag = Tag::create(['name' => '質問']);

        $request = new StoreContactRequest();

        $validator = Validator::make(
            [
                'first_name' => '田中',
                'last_name' => '太郎',
                'gender' => 1,
                'email' => 'test@example.com',
                'address' => '東京都',
                'tel' => '090123456',
                'category_id' => $category->id,
                'detail' => '商品について質問があります',
                'tag_ids' => [$tag->id],
            ],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tel'));
    }
}
