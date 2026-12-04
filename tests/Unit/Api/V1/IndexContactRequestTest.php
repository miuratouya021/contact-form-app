<?php

namespace Tests\Unit\Api\V1;

use App\Http\Requests\Api\V1\IndexContactRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Category;

class IndexContactRequestTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_性別が0だとエラーになる(): void
    {
        $category = Category::create(['content' => '商品について']);

        $request = new IndexContactRequest();

        $validator = Validator::make(
            [
                'keyword' => '田中',
                'gender' => 0,
                'date' => '2026-12-3',
                'category_id' => $category->id,
            ],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));
    }

    public function test_表示件数が101件だとエラーになる(): void
    {
        $request = new IndexContactRequest();

        $validator = Validator::make(
            [
                'per_page' => 101
            ],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('per_page'));
    }

    public function test_正しい検索条件なら成功する(): void
    {
        $category = Category::create(['content' => '商品について']);

        $request = new IndexContactRequest();

        $validator = Validator::make(
            [
                'keyword' => '田中',
                'gender' => 1,
                'date' => '2026-12-3',
                'category_id' => $category->id,
                'per_page' => 100,
            ],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
    }

    public function test_ページ番号が0だとエラーになる(): void
    {
        $category = Category::create(['content' => '商品について']);

        $request = new IndexContactRequest();

        $validator = Validator::make(
            [
                'keyword' => '田中',
                'gender' => 1,
                'date' => '2026-12-3',
                'category_id' => $category->id,
                'per_page' => 100,
                'page' => 0,
            ],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('page'));
    }
}
