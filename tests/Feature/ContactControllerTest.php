<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_お問い合わせ作成画面を表示できる(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertOk();
    }

    public function test_確認画面を表示できる(): void
    {
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->post(route('contact.confirm'), [
            'first_name' => 'テスト姓',
            'last_name' => 'テスト名',
            'gender' => '2',
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '福岡県',
            'building' => 'テスト',
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
            'detail' => 'こんにちは',
        ]);

        $response->assertOk();
        $response->assertViewHas('validated');
    }

    public function test_お問い合わせ内容を作成できる(): void
    {
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->post(route('contact.store'), [
            'first_name' => 'テスト姓',
            'last_name' => 'テスト名',
            'gender' => '2',
            'email' => 'test@example.com',
            'tel' => '08012345678',
            'address' => '福岡県',
            'building' => 'テスト',
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
            'detail' => 'こんにちは',
        ]);

        $response->assertRedirect(route('contact.thanks'));
    }

    public function test_thanks画面を表示できる(): void
    {
        $response = $this->get(route('contact.thanks'));

        $response->assertOk();
    }

    public function test_無効な電話番号だとバリデーションエラーになる(): void
    {
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->post(route('contact.confirm'), [
            'first_name' => 'テスト姓',
            'last_name' => 'テスト名',
            'gender' => '2',
            'email' => 'test@example.com',
            'tel' => '0900-1234-56708',
            'address' => '福岡県',
            'building' => 'テスト',
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
            'detail' => 'こんにちは',
        ]);

        $response->assertSessionHasErrors('tel');
    }

    protected function setUp(): void
    {
        parent::setUp();

        // APIルートに認証（Sanctum / authミドルウェア）が付いている場合に対応
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->actingAs($user);
    }

    public function test_per_page未指定時は既定で20件取得される(): void
    {
        $category = Category::factory()->create();
        Contact::factory()->count(25)->create([
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/contacts');

        $response->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('meta.per_page', 20)
            ->assertJsonPath('meta.total', 25);
    }

    public function test_per_pageを指定した場合はその件数取得される(): void
    {
        $category = Category::factory()->create();
        Contact::factory()->count(25)->create([
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/contacts?per_page=5');

        $response->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonPath('meta.total', 25);
    }

    public function test_per_pageに101を指定した場合はバリデーションエラー422になる(): void
    {
        $response = $this->getJson('/api/contacts?per_page=101');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['per_page']);
    }
}
