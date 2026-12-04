<?php

namespace Tests\Unit;

use App\Http\Requests\UpdateTagRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Tag;

class UpdateTagRequestTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_自分自身のタグ名なら更新できる(): void
    {
        $tag = Tag::create(['name' => '質問']);

        $request = $this->partialMock(UpdateTagRequest::class);

        $request->shouldReceive('route')
            ->with('tag')
            ->andReturn($tag);

        $validator = Validator::make(
            [
                'name' => '質問',
            ],
            $request->rules()
        );

        $this->assertFalse($validator->fails());
        $this->assertFalse($validator->errors()->has('name'));
    }

    public function test_別のタグと名前が重複したらエラーになる(): void
    {
        $tag = Tag::create(['name' => '質問']);
        Tag::create(['name' => '要望']);

        $request = $this->partialMock(UpdateTagRequest::class);

        $request->shouldReceive('route')
            ->with('tag')
            ->andReturn($tag);

        $validator = Validator::make(
            [
                'name' => '要望',
            ],
            $request->rules()
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }
}
