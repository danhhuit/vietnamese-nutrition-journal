<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\QueuedResetPassword;
use App\Notifications\QueuedVerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

final class ReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_emails_are_queued(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $user->sendEmailVerificationNotification();
        $user->sendPasswordResetNotification('example-token');

        Notification::assertSentTo($user, QueuedVerifyEmail::class);
        Notification::assertSentTo($user, QueuedResetPassword::class);
        self::assertInstanceOf(ShouldQueue::class, new QueuedVerifyEmail);
        self::assertInstanceOf(ShouldQueue::class, new QueuedResetPassword('example-token'));
    }

    public function test_pdf_rejects_ranges_over_ninety_days(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('reports.pdf', ['start' => '2026-01-01', 'end' => '2026-06-01']))
            ->assertSessionHasErrors('end');
    }
}
