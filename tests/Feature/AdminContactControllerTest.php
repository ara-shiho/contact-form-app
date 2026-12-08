<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_ユーザーはお問い合わせ一覧を取得できる(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.contact.index'));

        $response->assertOk();
    }

    public function test_ユーザーはお問い合わせ詳細を取得できる(): void
    {
        $user = User::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.contact.show', $contact));

        $response->assertOk();
    }

    public function test_ユーザーはお問い合わせを削除できる(): void
    {
        $user = User::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.contact.destroy', $contact));

        $response->assertRedirect(route('admin.contact.index'));
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_管理者以外がアクセスするとloginにリダイレクトする(): void
    {
        $user = User::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.contact.show', $contact));

        $response->assertRedirect(route('login'));
    }

    public function test_カテゴリに紐づくお問い合わせが取得できる(): void
    {
        $category = Category::factory()->create();
        $otherCategory = Category::factory()->create();

        $expectedContacts = Contact::factory()->count(3)->create([
            'category_id' => $category->id,
        ]);

        Contact::factory()->count(2)->create([
            'category_id' => $otherCategory->id,
        ]);

        $retrievedContacts = $category->contacts;

        $this->assertCount(3, $retrievedContacts);

        $this->assertTrue(
            $retrievedContacts->every(fn (Contact $contact) => $contact->category_id === $category->id)
        );

        $this->assertEqualsCanonicalizing(
            $expectedContacts->pluck('id')->all(),
            $retrievedContacts->pluck('id')->all()
        );
    }

    public function test_7ページごとにページネーションされる(): void
    {
        $user = User::factory()->create();
        $contact = Contact::factory(15)->create();

        $responsePage1 = $this->actingAs($user)->get(route('admin.contact.index'));
        $responsePage1->assertOk();

        $responsePage2 = $this->actingAs($user)->get(route('admin.contact.index', ['page' => 2]));
        $responsePage2->assertOk();
    }
}
