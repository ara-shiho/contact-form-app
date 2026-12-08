<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_ユーザーはタグを作成できる(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.tag.store'), [
            'name' => 'テストタグ',
        ]);

        $response->assertRedirect(route('admin.contact.index'));
        $this->assertDatabaseHas('tags', [
            'name' => 'テストタグ',
        ]);
    }

    public function test_ユーザーはタグを更新できる(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create([
            'name' => '元のタグ名',
        ]);

        $response = $this->actingAs($user)->put(route('admin.tag.update', $tag), [
            'name' => '更新タグ',
        ]);

        $response->assertRedirect(route('admin.contact.index'));
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => '更新タグ',
        ]);
        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
            'name' => '元のタグ名',
        ]);
    }

    public function test_ユーザーはタグの編集画面表示ができる(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.tag.edit', $tag));
        $response->assertOk();
    }

    public function test_ユーザーはタグを削除できる(): void
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.tag.destroy', $tag));

        $response->assertRedirect(route('admin.contact.index'));
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }
}
