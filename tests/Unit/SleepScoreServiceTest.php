<?php

namespace Tests\Unit;

use App\Models\SleepSession;
use App\Models\User;
use App\Services\SleepScoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SleepScoreServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_sleep_score_record(): void
    {
        $user = User::factory()->create([
            'daily_sleep_target_minutes' => 480,
        ]);

        $session = SleepSession::create([
            'user_id' => $user->id,
            'started_at' => now()->subHours(8),
            'ended_at' => now(),
            'duration_minutes' => 480,
            'target_minutes' => 480,
            'target_delta_minutes' => 0,
            'disturbance_count' => 0,
            'subjective_rating' => 9,
            'status' => 'completed',
        ]);

        $service = app(SleepScoreService::class);
        $score = $service->calculateAndPersist($session);

        $this->assertNotNull($score->id);
        $this->assertGreaterThanOrEqual(70, $score->score);
        $this->assertContains($score->category, ['Excellent', 'Good', 'Fair', 'Poor', 'Critical']);
    }
}
