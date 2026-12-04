<?php

namespace Tests\Unit;

use App\Http\Requests\StoreTagRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Tag;

class StoreTagRequestTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_タグ名が空だとエラーになる(): void
    {
        $request = new StoreTagRequest();

        $validator = Validator::make(
            ['name' => ''],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_タグ名が51文字だとエラーになる(): void
    {
        $request = new StoreTagRequest();

        $validator = Validator::make(
            ['name' => str_repeat('a', 51)],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_タグ名が50文字なら成功する(): void
    {
        $request = new StoreTagRequest();

        $validator = Validator::make(
            ['name' => str_repeat('a', 50)],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
        $this->assertFalse($validator->errors()->has('name'));
    }

    public function test_タグ名が重複するとエラーになる(): void
    {
        Tag::create(['name' => '質問']);
        $request = new StoreTagRequest();

        $validator = Validator::make(
            ['name' => '質問'],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }
}
