<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_displays_seeded_classes_and_students(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('students.index'));

        $response->assertOk()
            ->assertSee('School ERP — Student Directory')
            ->assertSee('Grade 6 - A')
            ->assertSee('Grade 7 - B')
            ->assertSee('Aarav Mehta')
            ->assertSee('ADM-2026-001')
            ->assertSee('Chloe Mensah')
            ->assertSee('ADM-2026-008')
            ->assertSee('Showing 8 of 8 students');
    }

    public function test_directory_filters_students_by_partial_name_case_insensitively(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('students.index', ['search' => 'mehta']));

        $response->assertOk()
            ->assertSee('Aarav Mehta')
            ->assertSee('ADM-2026-001')
            ->assertDontSee('Sofia Alvarez')
            ->assertDontSee('Noah Takahashi')
            ->assertSee('Showing 1 of 8 students');
    }

    public function test_directory_filters_students_by_admission_number(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('students.index', ['search' => 'ADM-2026-006']));

        $response->assertOk()
            ->assertSee('Maya Patel')
            ->assertSee('ADM-2026-006')
            ->assertDontSee('Aarav Mehta')
            ->assertSee('Showing 1 of 8 students');
    }

    public function test_directory_filters_students_by_class(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade7 = SchoolClass::query()->where('name', 'Grade 7 - B')->firstOrFail();

        $response = $this->get(route('students.index', ['class_id' => $grade7->id]));

        $response->assertOk()
            ->assertSee('Noah Takahashi')
            ->assertSee('Maya Patel')
            ->assertSee('Ethan Brooks')
            ->assertSee('Chloe Mensah')
            ->assertDontSee('Aarav Mehta')
            ->assertDontSee('Sofia Alvarez')
            ->assertSee('Showing 4 of 8 students');
    }

    public function test_combined_search_and_class_filter_intersect_and_show_empty_state_when_unmatched(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();
        $grade7 = SchoolClass::query()->where('name', 'Grade 7 - B')->firstOrFail();

        $matchingResponse = $this->get(route('students.index', [
            'search' => 'Sofia',
            'class_id' => $grade6->id,
        ]));

        $matchingResponse->assertOk()
            ->assertSee('Sofia Alvarez')
            ->assertDontSee('Aarav Mehta')
            ->assertSee('Showing 1 of 8 students');

        $emptyResponse = $this->get(route('students.index', [
            'search' => 'Sofia',
            'class_id' => $grade7->id,
        ]));

        $emptyResponse->assertOk()
            ->assertSee('No matching students found')
            ->assertSee('Clear search &amp; filters', false)
            ->assertSee('Showing 0 of 8 students');
    }

    public function test_add_student_validates_required_fields_and_renders_inline_errors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from(route('students.index'))
            ->followingRedirects()
            ->post(route('students.store'), [
                'name' => '   ',
                'admission_number' => '',
                'school_class_id' => '',
            ]);

        $response->assertOk()
            ->assertSee("Please enter the student&#039;s full name.", false)
            ->assertSee('Please enter a unique admission number.')
            ->assertSee('Please select a valid class for the student.')
            ->assertSee('aria-invalid="true"', false);

        $this->assertDatabaseCount('students', 8);
    }

    public function test_add_student_rejects_duplicate_admission_number_even_with_whitespace_or_different_case(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();

        $response = $this->from(route('students.index'))
            ->post(route('students.store'), [
                'name' => 'Duplicate Student',
                'admission_number' => ' adm-2026-001 ',
                'school_class_id' => $grade6->id,
            ]);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHasErrors([
                'admission_number' => 'This admission number already exists. Please use a different admission number.',
            ]);

        $this->assertDatabaseCount('students', 8);
    }

    public function test_add_student_rejects_nonexistent_class(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from(route('students.index'))
            ->post(route('students.store'), [
                'name' => 'Priya Nair',
                'admission_number' => 'ADM-2026-099',
                'school_class_id' => 99999,
            ]);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHasErrors(['school_class_id']);

        $this->assertDatabaseMissing('students', [
            'admission_number' => 'ADM-2026-099',
        ]);
    }

    public function test_add_student_persists_new_record_and_shows_it_after_reload(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade7 = SchoolClass::query()->where('name', 'Grade 7 - B')->firstOrFail();

        $response = $this->post(route('students.store'), [
            'name' => '  Priya   Nair  ',
            'admission_number' => '  ADM-2026-009  ',
            'school_class_id' => $grade7->id,
        ]);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('status', 'Student Priya Nair (ADM-2026-009) was added to Grade 7 - B.');

        $this->assertDatabaseHas('students', [
            'name' => 'Priya Nair',
            'admission_number' => 'ADM-2026-009',
            'school_class_id' => $grade7->id,
        ]);

        $reloadResponse = $this->get(route('students.index'));

        $reloadResponse->assertOk()
            ->assertSee('Priya Nair')
            ->assertSee('ADM-2026-009')
            ->assertSee('Showing 9 of 9 students');

        $this->assertSame(9, Student::query()->count());
    }
}
