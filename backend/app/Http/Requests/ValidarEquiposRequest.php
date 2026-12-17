<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ValidarEquiposRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['present', 'array', 'max:1000'],
            'codigos.*' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Trimmed, non-empty and de-duplicated codes, preserving the order sent.
     *
     * @return list<string>
     */
    public function codigosNormalizados(): array
    {
        return collect($this->validated('codigos'))
            ->map(fn (?string $codigo): string => trim((string) $codigo))
            ->filter(fn (string $codigo): bool => $codigo !== '')
            ->unique(fn (string $codigo): string => mb_strtoupper($codigo))
            ->values()
            ->all();
    }
}
