<?php

namespace Tests\Feature;

use App\Models\Gift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GiftSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $id): User
    {
        return User::create(['twitterId' => $id, 'nickName' => 'test', 'name' => 'test', 'avatar' => 'test']);
    }

    public function test_only_the_owner_can_edit_or_delete(): void
    {
        $owner = $this->member('42');
        $other = $this->member('43');
        $data = ['url' => 'https://shop.booth.pm/items/123', 'priority' => 0];
        $this->get('/gift/create')->assertRedirect('/login');
        $this->actingAs($owner)->get('/gift/create')->assertOk();
        $this->post('/gift/store', $data + ['userId' => $other->id, 'completed' => 1])->assertRedirect('/home');
        $gift = Gift::sole();
        $this->assertEquals($owner->id, $gift->userId);
        $this->assertEquals(0, $gift->completed);
        $edit = route('gift.edit', $gift);
        $update = route('gift.update', $gift);
        $delete = route('gift.destroy', $gift);
        $this->actingAs($other)->get($edit)->assertForbidden();
        $this->post($update, $data)->assertForbidden();
        $this->delete($delete)->assertForbidden();
        $this->actingAs($owner)->get($edit)->assertOk()->assertSee('name="_token"', false)->assertSee('DELETE');
        $this->get($delete)->assertStatus(405);
        $this->post($update, $data + ['memo' => 'ok'])->assertRedirect('/home');
        $this->assertSame('ok', $gift->fresh()->memo);
        $this->delete($delete)->assertRedirect('/home');
        $this->assertSoftDeleted($gift);
    }

    public function test_missing_oauth_credentials_do_not_create_a_session(): void
    {
        config(['services.twitter.client_id' => 'test', 'services.twitter.client_secret' => 'test',
            'services.twitter.redirect' => 'http://localhost/login/twitter/callback']);
        $this->get('/login/twitter/callback')->assertRedirect('/login')->assertSessionHasErrors('twitter');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_rejects_invalid_fields(): void
    {
        $this->actingAs($this->member('42'));
        $this->postJson('/gift/store', [
            'url' => 'https://booth.pm.example.org/items/123',
            'priority' => 100,
            'memo' => ['invalid'],
        ])->assertUnprocessable()->assertJsonValidationErrors(['url', 'priority', 'memo']);
        $this->assertDatabaseCount('gifts', 0);
    }

    public function test_failed_item_lookup_is_not_repeated_on_every_page_view(): void
    {
        Http::fake(['*' => Http::response('', 503)]);
        $owner = $this->member('42');
        Gift::create(['userId' => $owner->id, 'url' => 'https://booth.pm/items/123', 'priority' => 1]);

        $this->actingAs($owner)->get('/home')->assertOk()->assertDontSee('adventar.org');
        $this->get('/home')->assertOk();
        Http::assertSentCount(1);
        $this->travel(61)->seconds();
        $this->get('/home')->assertOk();
        Http::assertSentCount(2);
    }

    public function test_public_page_uses_fixed_api_host_and_escapes_memo(): void
    {
        Http::preventStrayRequests();
        Http::fake(['https://booth.pm/ja/items/123.json' => Http::response([
            'category' => ['id' => 4, 'name' => 'Example', 'url' => 'https://booth.pm/'],
            'name' => 'Item',
            'images' => [['original' => 'https://booth.pm/image.png']],
            'variations' => [['price' => 0]],
        ])]);
        Gift::create(['userId' => $this->member('42')->id, 'url' => 'https://booth.pm/ja/items/123',
            'priority' => 1, 'memo' => '<b>memo</b>']);
        $this->get('/home?id=42')->assertOk()->assertSee('&lt;b&gt;memo&lt;/b&gt;', false);
        Gift::sole()->giftCache()->update(['boothUrl' => 'https://example.org/legacy']);
        $this->get('/home?id=42')->assertOk()
            ->assertSee('https://booth.pm/ja/items/123')
            ->assertDontSee('https://example.org/legacy');
        Http::assertSentCount(1);
        $this->get('/home?id=999')->assertNotFound();
    }
}
