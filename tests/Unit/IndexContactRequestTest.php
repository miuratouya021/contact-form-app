<?php

namespace Tests\Unit;

use App\Http\Requests\IndexContactRequest;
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
    public function test_不正な性別だとエラーになる(): void
    {
        $request = new IndexContactRequest();

        $validator = Validator::make(
            ['gender' => 4],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));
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
            ],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
    }
}
