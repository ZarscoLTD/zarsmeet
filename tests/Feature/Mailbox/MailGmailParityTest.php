<?php

namespace Tests\Feature\Mailbox;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Authentication\Models\User;
use Modules\Mailbox\Models\MailAccount;
use Modules\Mailbox\Models\MailFilter;
use Modules\Mailbox\Models\MailMessage;
use Modules\Mailbox\Models\MailSetting;
use Modules\Mailbox\Services\Mailbox;
use Tests\TestCase;

/** Owner 2026-11-21: Meet Mail like Gmail - import mail, blocked senders, Spam / Trash deleted after 30 days, display density. */
class MailGmailParityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mailbox.domain' => 'mail.zarsx.in', 'mailbox.free_quota_mb' => 30, 'mail.default' => 'array']);
        Storage::fake('local');
    }

    private function setup1(): array
    {
        $u = User::factory()->create(['full_name' => 'Asha', 'status' => 'active', 'email_verified_at' => now()]);
        $acc = MailAccount::create(['user_id' => $u->id, 'kind' => 'local', 'email' => 'asha@mail.zarsx.in', 'is_default' => true]);

        return [$u, $acc];
    }

    public function test_import_block_clean_and_density(): void
    {
        [$u, $acc] = $this->setup1();
        $mbox = "From a@x.test Mon Jan  1 10:00:00 2024\nMessage-ID: <one@x.test>\nFrom: Bina <b@x.test>\nSubject: Old one\nDate: Mon, 1 Jan 2024 10:00:00 +0530\n\nHello.\n>From the past.\n\n"
            . "From c@x.test Tue Jan  2 11:00:00 2024\nMessage-ID: <two@x.test>\nFrom: Chirag <c@x.test>\nSubject: Old two\nDate: Tue, 2 Jan 2024 11:00:00 +0530\n\nTwo.\n";
        $this->actingAs($u)->post(route('mail.settings.import'), ['file' => UploadedFile::fake()->createWithContent('All mail.mbox', $mbox), 'folder' => 'archive', 'account' => $acc->id])
            ->assertRedirect()->assertSessionHas('status');
        $this->assertSame(['Old one', 'Old two'], MailMessage::where('account_id', $acc->id)->orderBy('sent_at')->pluck('subject')->all());
        $this->assertStringContainsString("\nFrom the past.", MailMessage::where('subject', 'Old one')->value('body_text'));
        $this->actingAs($u)->post(route('mail.settings.import'), ['file' => UploadedFile::fake()->createWithContent('x.pdf', '%PDF'), 'folder' => 'inbox'])->assertSessionHasErrors('file');

        // block: filter + existing mail to Spam; the settings page lists it
        $this->actingAs($u)->post(route('mail.settings.block'), ['email' => 'B@X.test'])->assertSessionHas('status');
        $this->assertSame('spam', MailMessage::where('subject', 'Old one')->value('folder'));
        $this->assertTrue(MailFilter::where('user_id', $u->id)->where('contains', 'b@x.test')->where('value', 'spam')->exists());
        $this->actingAs($u)->get(route('mail.settings'))->assertOk()->assertSee('Blocked senders')->assertSee('b@x.test')->assertSee('Import mail');

        // Spam / Trash clean-up: 30 days by default, 0 = never
        MailMessage::where('subject', 'Old one')->update(['updated_at' => now()->subDays(31)]);
        $trash = MailMessage::where('subject', 'Old two')->first();
        $trash->forceFill(['folder' => 'trash'])->save();
        MailMessage::where('id', $trash->id)->update(['updated_at' => now()->subDays(45)]);
        $this->actingAs($u)->post(route('mail.settings.save'), ['trash_days' => 0, 'spam_days' => 30, 'density' => 'compact', 'undo_seconds' => 0])->assertSessionHas('status');
        $this->assertSame(1, Mailbox::clean());
        $this->assertFalse(MailMessage::where('subject', 'Old one')->exists());
        $this->assertTrue(MailMessage::where('id', $trash->id)->exists());
        $this->assertSame('compact', MailSetting::for($u->id)->density);
        $this->actingAs($u)->get(route('mail.index', ['folder' => 'trash']))->assertOk()->assertSee('py-1.5', false);
    }
}
