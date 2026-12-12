<?php

namespace App\Http\Requests;

use App\Models\Student;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize incoming scalar form values before running validation rules.
     */
    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        $admissionNumber = $this->input('admission_number');

        if (is_string($name)) {
            $trimmedName = Str::trim($name);
            $name = preg_replace('/\s+/u', ' ', $trimmedName) ?? $trimmedName;
        }

        if (is_string($admissionNumber)) {
            $admissionNumber = Str::upper(Str::trim($admissionNumber));
        }

        $this->merge([
            'name' => $name,
            'admission_number' => $admissionNumber,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'admission_number' => [
                'required',
                'string',
                'max:50',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || $value === '') {
                        return;
                    }

                    $exists = Student::query()
                        ->whereRaw('LOWER(admission_number) = ?', [mb_strtolower($value)])
                        ->exists();

                    if ($exists) {
                        $fail('This admission number already exists. Please use a different admission number.');
                    }
                },
            ],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
        ];
    }

    /**
     * Get custom validation messages for form fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => "Please enter the student's full name.",
            'name.string' => "Please enter the student's full name.",
            'name.max' => 'Student name may not exceed 255 characters.',
            'admission_number.required' => 'Please enter a unique admission number.',
            'admission_number.string' => 'Please enter a unique admission number.',
            'admission_number.max' => 'Admission number may not exceed 50 characters.',
            'school_class_id.required' => 'Please select a valid class for the student.',
            'school_class_id.integer' => 'Please select a valid class for the student.',
            'school_class_id.exists' => 'Please select a valid class for the student.',
        ];
    }
}
