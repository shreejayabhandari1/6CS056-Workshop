<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    private function courseData(): array
    {
        return ['name' => 'Web development', 'description' => 'Laravel basics',
            'duration' => 4, 'fee' => 100, 'difficulty' => 'Easy', 'is_active' => true];
    }

    public function test_registration_hashes_password_and_ignores_role(): void
    {
        $this->post('/register', ['name' => 'Alice', 'email' => 'alice@example.com',
            'password' => 'LocalTest123!', 'password_confirmation' => 'LocalTest123!', 'role' => 'admin'])
            ->assertRedirect('/courses');
        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('LocalTest123!', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);
        $this->post('/register', ['name' => 'Alice', 'email' => 'existing@example.com',
            'password' => 'LocalTest123!', 'password_confirmation' => 'LocalTest123!'])
            ->assertSessionHasErrors('email');
        $this->post('/register', ['email' => 'not-an-email', 'password' => 'LocalTest123!',
            'password_confirmation' => 'different'])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => Hash::make('LocalTest123!')]);
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->getJson('/api/students')->assertUnauthorized();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'LocalTest123!'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
        $this->get('/courses')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_ownership_and_admin_access(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $this->actingAs($alice)->post('/courses', $this->courseData() + ['user_id' => $bob->id])
            ->assertRedirect('/courses');
        $course = Course::firstOrFail();
        $this->assertEquals($alice->id, $course->user_id);
        $this->get('/courses/'.$course->id)->assertOk();
        $this->actingAs($bob)->get('/courses')->assertDontSee('Web development');
        $this->get('/courses/'.$course->id)->assertForbidden();
        $this->get('/courses/'.$course->id.'/edit')->assertForbidden();
        $this->put('/courses/'.$course->id, $this->courseData())->assertForbidden();
        $this->delete('/courses/'.$course->id)->assertForbidden();
        $this->getJson('/api/courses/'.$course->id)->assertForbidden();
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->actingAs($admin)->get('/courses')->assertSee('Web development');
        $this->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->put('/courses/'.$course->id, $this->courseData())->assertRedirect('/courses');
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_students_are_shared_between_users(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $this->actingAs($alice)->post('/students', ['name' => 'Shared Student',
            'email' => 'shared@example.com', 'phone' => '9800000000',
            'address' => 'Kathmandu', 'date_of_birth' => '2003-01-15'])->assertRedirect('/students');
        $student = Student::firstOrFail();
        $this->actingAs($bob)->get('/students')->assertSee('Shared Student');
        $this->getJson('/api/students')->assertJsonPath('data.0.name', 'Shared Student');
        $this->get('/students/'.$student->id.'/edit')->assertOk();
        $this->delete('/students/'.$student->id)->assertRedirect('/students');
    }
}
