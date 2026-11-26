<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_required_pages_are_available(): void
    {
        $this->get('/')->assertOk()->assertSeeText("Today's tasks");
        $this->get('/tasks')->assertOk()->assertSee('All tasks');
        $this->get('/profile')->assertOk()->assertSee('Vincent Luke');
        $this->get('/about')->assertOk()->assertSee('Developer');
    }

    public function test_welcome_page_only_shows_tasks_for_today(): void
    {
        $this->get('/')
            ->assertSee('Finish the Laravel assessment')
            ->assertDontSee('Prepare the task database plan')
            ->assertDontSee('Write the project reflection');
    }

    public function test_seed_data_meets_the_assessment_requirements(): void
    {
        $this->assertDatabaseCount('tasks', 8);
        $this->assertDatabaseCount('users', 1);
    }
}
