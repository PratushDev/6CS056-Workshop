<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_is_isolated_for_regular_users(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $owner->courses()->create($this->courseAttributes('Laravel Basics'));
        $other->courses()->create($this->courseAttributes('Laravel Advanced'));

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);
    }

    public function test_admin_course_search_returns_every_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $owner->courses()->create($this->courseAttributes('Searchable Admin Course'));

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Searchable']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Searchable Admin Course']);
    }

    public function test_student_index_does_not_load_rows_and_data_endpoint_paginates_and_searches(): void
    {
        $user = User::factory()->create();

        for ($number = 1; $number <= 12; $number++) {
            Student::create([
                'name' => $number === 1 ? 'John Example' : 'Student ' . $number,
                'email' => 'student' . $number . '@example.com',
                'phone' => '100' . $number,
            ]);
        }

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body')
            ->assertDontSee('John Example');

        $this->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['search' => 'John']))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Example']);

        $this->getJson(route('students.data', ['search' => 'missing-person']))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    /**
     * @return array<string, mixed>
     */
    private function courseAttributes(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 12,
            'fee' => 100,
            'difficulty' => 'Easy',
        ];
    }
}
