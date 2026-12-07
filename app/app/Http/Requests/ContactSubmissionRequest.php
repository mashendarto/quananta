<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'message' => 'required|string|min:10|max:5000',
            'website' => 'nullable|string|max:255',
        ];
    }

    /**
     * Strip markup from free-text lead fields (defense in depth; output is
     * already escaped by Blade). Contact details never legitimately need tags.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->only(['name', 'phone', 'company', 'message']))
            ->map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value)
            ->all());
    }

    public function messages(): array
    {
        return [
            'name.required' => __('site.contact.validation.name_required'),
            'email.required' => __('site.contact.validation.email_required'),
            'email.email' => __('site.contact.validation.email_invalid'),
            'message.required' => __('site.contact.validation.message_required'),
            'message.min' => __('site.contact.validation.message_min'),
        ];
    }
}
