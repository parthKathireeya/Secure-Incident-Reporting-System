<?php

namespace App\Http\Requests\Incident;

use App\Enums\IncidentCategory;
use App\Enums\IncidentPriority;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === UserRole::User;
    }

    public function rules(): array
    {
        return [
            'title'         => ['required', 'string', 'min:5', 'max:255'],
            'description'   => ['required', 'string', 'min:20'],
            'category'      => ['required', Rule::in(array_column(IncidentCategory::cases(), 'value'))],
            'priority'      => ['required', Rule::in(array_column(IncidentPriority::cases(), 'value'))],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'evidence'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'          => 'Title must be at least 5 characters.',
            'description.min'    => 'Description must be at least 20 characters.',
            'category.in'        => 'Please select a valid category.',
            'evidence.mimes'     => 'Evidence must be a JPG, PNG, or PDF file.',
            'evidence.max'       => 'Evidence file size must not exceed 5MB.',
        ];
    }
}
