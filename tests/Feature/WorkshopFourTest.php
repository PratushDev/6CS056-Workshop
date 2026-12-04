<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WorkshopFourTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_hashes_password_and_does_not_accept_an_admin_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Staff',
            'email' => 'staff@example.com',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $user = User::where('email', 'staff@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('A-strong-password-123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_uses_a_generic_error_and_does_not_authenticate(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_course_creation_uses_the_authenticated_user_as_owner(): void
    {
        $owner = User::factory()->create();
        $untrustedUser = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('courses.store'), $this->courseAttributes('Created course') + [
                'user_id' => $untrustedUser->id,
            ])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Created course',
            'user_id' => $owner->id,
        ]);
    }

    public function test_regular_users_only_see_and_manage_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownCourse = $owner->courses()->create($this->courseAttributes('Owner course'));
        $otherCourse = $otherUser->courses()->create($this->courseAttributes('Private course'));

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner course')
            ->assertDontSee('Private course');

        $this->get(route('courses.show', $otherCourse))->assertForbidden();
        $this->get(route('courses.edit', $otherCourse))->assertForbidden();
        $this->put(route('courses.update', $otherCourse), $this->courseAttributes('Changed course'))->assertForbidden();
        $this->delete(route('courses.destroy', $otherCourse))->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $ownCourse->id, 'user_id' => $owner->id]);
        $this->assertDatabaseHas('courses', ['id' => $otherCourse->id, 'name' => 'Private course']);
    }

    public function test_admin_can_manage_another_users_course(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseAttributes('Managed course'));

        $this->actingAs($admin)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Managed course');

        $this->put(route('courses.update', $course), $this->courseAttributes('Updated course'))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Updated course']);
    }

    public function test_students_are_shared_and_protected_by_authentication(): void
    {
        $student = Student::create([
            'name' => 'Shared student',
            'email' => 'student@example.com',
            'phone' => '123456789',
        ]);

        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Shared student');

        $this->get(route('students.data'))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Shared student']);
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));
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
