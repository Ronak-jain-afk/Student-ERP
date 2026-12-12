<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_directory_loads_students_without_n_plus_one_queries(): void
    {
        $this->seed(DatabaseSeeder::class);

        DB::enableQueryLog();
        $response = $this->get(route('students.index'));
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertOk();
        $this->assertLessThanOrEqual(4, count($queries));

        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();
        for ($i = 9; $i <= 18; $i++) {
            Student::query()->create([
                'name' => sprintf('Extra Student %02d', $i),
                'admission_number' => sprintf('ADM-2026-%03d', $i),
                'school_class_id' => $grade6->id,
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('students.index'))->assertOk();
        $moreQueries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertSame(count($queries), count($moreQueries));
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

    public function test_directory_escapes_like_wildcards_in_search_terms(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();

        Student::query()->create([
            'name' => 'Test_Student 100%',
            'admission_number' => 'ADM_2026%99',
            'school_class_id' => $grade6->id,
        ]);

        $percentResponse = $this->get(route('students.index', ['search' => '%']));
        $percentResponse->assertOk()
            ->assertSee('Test_Student 100%')
            ->assertDontSee('Aarav Mehta')
            ->assertSee('Showing 1 of 9 students');

        $underscoreResponse = $this->get(route('students.index', ['search' => '_']));
        $underscoreResponse->assertOk()
            ->assertSee('Test_Student 100%')
            ->assertDontSee('Aarav Mehta')
            ->assertSee('Showing 1 of 9 students');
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

    public function test_directory_handles_malformed_and_unknown_query_parameters_gracefully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $arraySearchResponse = $this->get('/?search[]=foo');
        $arraySearchResponse->assertOk()
            ->assertSee('Aarav Mehta')
            ->assertSee('Showing 8 of 8 students');

        $arrayPageResponse = $this->get('/?page[]=1');
        $arrayPageResponse->assertOk()
            ->assertSee('Aarav Mehta')
            ->assertSee('Showing 8 of 8 students');

        $unknownClassResponse = $this->get(route('students.index', ['class_id' => 999999]));
        $unknownClassResponse->assertOk()
            ->assertSee('No matching students found')
            ->assertSee('Unknown class (#999999)')
            ->assertSee('The selected class filter (#999999) does not match any existing class.')
            ->assertDontSee('No student records are currently available.');

        $zeroClassResponse = $this->get(route('students.index', ['class_id' => 0]));
        $zeroClassResponse->assertOk()
            ->assertSee('No matching students found')
            ->assertSee('Unknown class (#0)');

        $nonNumericClassResponse = $this->get(route('students.index', ['class_id' => 'abc']));
        $nonNumericClassResponse->assertOk()
            ->assertSee('Showing 8 of 8 students');
    }

    public function test_directory_paginates_large_student_sets(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();

        for ($i = 9; $i <= 34; $i++) {
            Student::query()->create([
                'name' => sprintf('Student %02d', $i),
                'admission_number' => sprintf('ADM-2026-%03d', $i),
                'school_class_id' => $grade6->id,
            ]);
        }

        $page1 = $this->get(route('students.index', ['search' => 'Student']));
        $page1->assertOk()
            ->assertSee('Student 34')
            ->assertDontSee('Student 09')
            ->assertSee('Showing 1–25 of 26 matching (34 total)')
            ->assertSee('search=Student&amp;page=2', false);

        $page2 = $this->get(route('students.index', ['search' => 'Student', 'page' => 2]));
        $page2->assertOk()
            ->assertSee('Student 09')
            ->assertSee('Showing 26–26 of 26 matching (34 total)');

        $outOfRangeResponse = $this->get(route('students.index', [
            'search' => 'Student',
            'class_id' => $grade6->id,
            'page' => 999,
        ]));
        $outOfRangeResponse->assertRedirect(route('students.index', [
            'search' => 'Student',
            'class_id' => $grade6->id,
            'page' => 2,
        ]));
    }

    public function test_out_of_range_page_redirects_cleanly_to_last_available_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('students.index', ['page' => 2]));

        $response->assertRedirect(route('students.index', ['page' => 1]));
    }

    public function test_add_student_validates_required_fields_and_renders_inline_errors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from(route('students.index'))
            ->followingRedirects()
            ->post(route('students.store'), [
                'name' => " \u{00A0}\u{3000} ",
                'admission_number' => '',
                'school_class_id' => '',
            ]);

        $response->assertOk()
            ->assertSee('Please enter the student&#039;s full name.', false)
            ->assertSee('Please enter a unique admission number.')
            ->assertSee('Please select a valid class for the student.')
            ->assertSee('aria-invalid="true"', false);

        $this->assertDatabaseCount('students', 8);
    }

    public function test_add_student_retains_old_input_and_handles_array_payloads_safely(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade7 = SchoolClass::query()->where('name', 'Grade 7 - B')->firstOrFail();

        $partialErrorResponse = $this->from(route('students.index'))
            ->followingRedirects()
            ->post(route('students.store'), [
                'name' => 'Priya Nair',
                'admission_number' => 'ADM-2026-001',
                'school_class_id' => $grade7->id,
            ]);

        $partialErrorResponse->assertOk()
            ->assertSee('value="Priya Nair"', false)
            ->assertSee('value="ADM-2026-001"', false)
            ->assertSee('This admission number already exists. Please use a different admission number.');

        $this->assertMatchesRegularExpression(
            '/<option\s+value="'.$grade7->id.'"\s+selected\s*>/s',
            $partialErrorResponse->getContent(),
        );

        $arrayPayloadResponse = $this->from(route('students.index'))
            ->followingRedirects()
            ->post(route('students.store'), [
                'name' => ['Invalid'],
                'admission_number' => ['ADM-ARR'],
                'school_class_id' => [$grade7->id],
            ]);

        $arrayPayloadResponse->assertOk()
            ->assertSee('Please enter the student&#039;s full name.', false)
            ->assertSee('Please enter a unique admission number.')
            ->assertSee('Please select a valid class for the student.');
    }

    public function test_add_student_enforces_field_max_lengths(): void
    {
        $this->seed(DatabaseSeeder::class);
        $grade6 = SchoolClass::query()->where('name', 'Grade 6 - A')->firstOrFail();

        $response = $this->from(route('students.index'))
            ->post(route('students.store'), [
                'name' => str_repeat('A', 256),
                'admission_number' => str_repeat('1', 51),
                'school_class_id' => $grade6->id,
            ]);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHasErrors([
                'name' => 'Student name may not exceed 255 characters.',
                'admission_number' => 'Admission number may not exceed 50 characters.',
            ]);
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
