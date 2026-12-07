<?php

namespace Tests\Feature;

use App\Models\DirectMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DirectChatTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $name, string $role = 'staff'): User
    {
        return User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '_', $name)) . '_' . uniqid() . '@example.com',
            'phone' => '98' . random_int(10000000, 99999999),
            'password' => Hash::make('secret123'),
            'role' => $role,
            'provider' => 'local',
        ]);
    }

    public function test_guest_is_redirected_from_messages_page()
    {
        $this->get('/messages')->assertRedirect('/login');
    }

    public function test_one_to_one_messaging_delivery_and_read_receipts()
    {
        $alice = $this->makeUser('Alice Store', 'admin');
        $bob = $this->makeUser('Bob Delivery', 'delivery');

        $this->actingAs($alice)
            ->get('/messages')
            ->assertStatus(200)
            ->assertSee('1-to-1 WhatsApp Chat')
            ->assertSee('Bob Delivery');

        // Alice sends a message while Bob has not polled yet -> status "sent"
        $sendRes = $this->actingAs($alice)
            ->postJson("/messages/send/{$bob->id}", [
                'body' => 'Hello Bob, please deliver order #102.',
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message.status', 'sent');

        $messageId = $sendRes->json('message.id');

        // Bob polls contacts -> delivered_at is updated and unread_count = 1
        $contactsRes = $this->actingAs($bob)
            ->getJson('/messages/contacts')
            ->assertStatus(200)
            ->assertJsonPath('total_unread', 1);

        $aliceEntry = collect($contactsRes->json('contacts'))->firstWhere('id', $alice->id);
        $this->assertNotNull($aliceEntry);
        $this->assertEquals(1, $aliceEntry['unread_count']);

        // Alice checks thread before Bob opens it -> status "delivered"
        $this->actingAs($alice)
            ->getJson("/messages/thread/{$bob->id}")
            ->assertStatus(200)
            ->assertJsonPath('messages.0.status', 'delivered');

        // Bob opens thread -> read_at is set
        $this->actingAs($bob)
            ->getJson("/messages/thread/{$alice->id}")
            ->assertStatus(200)
            ->assertJsonPath('messages.0.body', 'Hello Bob, please deliver order #102.');

        // Alice now sees "read" (blue ticks)
        $this->actingAs($alice)
            ->getJson("/messages/thread/{$bob->id}")
            ->assertStatus(200)
            ->assertJsonPath('messages.0.status', 'read');

        // Bob sends a quoted reply
        $this->actingAs($bob)
            ->postJson("/messages/send/{$alice->id}", [
                'body' => 'On my way!',
                'reply_to_id' => $messageId,
            ])
            ->assertStatus(200)
            ->assertJsonPath('message.reply_to.id', $messageId);
    }

    public function test_typing_indicator_and_delete_and_clear_flows()
    {
        $alice = $this->makeUser('Alice Owner', 'admin');
        $bob = $this->makeUser('Bob Staff', 'staff');

        // Alice starts typing to Bob
        $this->actingAs($alice)
            ->postJson("/messages/typing/{$bob->id}", ['is_typing' => true])
            ->assertStatus(200);

        $this->actingAs($bob)
            ->getJson("/messages/thread/{$alice->id}")
            ->assertStatus(200)
            ->assertJsonPath('peer.is_typing', true);

        // Alice sends a message then deletes for everyone
        $res = $this->actingAs($alice)
            ->postJson("/messages/send/{$bob->id}", ['body' => 'Wrong message'])
            ->assertStatus(200);

        $msgId = $res->json('message.id');

        // Bob cannot delete Alice's message for everyone
        $this->actingAs($bob)
            ->deleteJson("/messages/item/{$msgId}", ['mode' => 'everyone'])
            ->assertStatus(403);

        // Alice deletes for everyone
        $this->actingAs($alice)
            ->deleteJson("/messages/item/{$msgId}", ['mode' => 'everyone'])
            ->assertStatus(200);

        $this->actingAs($bob)
            ->getJson("/messages/thread/{$alice->id}")
            ->assertStatus(200)
            ->assertJsonPath('messages.0.deleted_for_everyone', true);

        // Send another message and clear for Alice only
        $this->actingAs($alice)
            ->postJson("/messages/send/{$bob->id}", ['body' => 'Keep for Bob'])
            ->assertStatus(200);

        $this->actingAs($alice)
            ->postJson("/messages/clear/{$bob->id}")
            ->assertStatus(200);

        $this->actingAs($alice)
            ->getJson("/messages/thread/{$bob->id}")
            ->assertStatus(200)
            ->assertJsonCount(0, 'messages');

        $this->actingAs($bob)
            ->getJson("/messages/thread/{$alice->id}")
            ->assertStatus(200)
            ->assertJsonCount(2, 'messages');
    }

    public function test_attachment_upload_and_access_control()
    {
        Storage::fake('local');

        $alice = $this->makeUser('Alice Sender', 'admin');
        $bob = $this->makeUser('Bob Receiver', 'staff');
        $charlie = $this->makeUser('Charlie Outsider', 'staff');

        $file = UploadedFile::fake()->create('bill.txt', 10, 'text/plain');

        $res = $this->actingAs($alice)
            ->post("/messages/send/{$bob->id}", [
                'body' => 'Check bill',
                'attachment' => $file,
            ], ['Accept' => 'application/json'])
            ->assertStatus(200);

        $msgId = $res->json('message.id');
        $dm = DirectMessage::findOrFail($msgId);
        $this->assertNotNull($dm->attachment_path);
        Storage::disk('local')->assertExists($dm->attachment_path);

        // Receiver can download
        $this->actingAs($bob)
            ->get("/messages/attachment/{$msgId}")
            ->assertStatus(200);

        // Outsider cannot access
        $this->actingAs($charlie)
            ->get("/messages/attachment/{$msgId}")
            ->assertStatus(404);
    }

    public function test_create_chat_user_endpoint()
    {
        $admin = $this->makeUser('Admin Main', 'admin');
        $email = 'newchat_' . uniqid() . '@example.com';

        $this->actingAs($admin)
            ->postJson('/messages/create-user', [
                'name' => 'Raju Helper',
                'email' => $email,
                'phone' => '9876501234',
                'role' => 'delivery',
                'password' => 'pass1234',
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('user.name', 'Raju Helper');

        $this->assertDatabaseHas('users', ['email' => $email]);
    }
}
