<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    /**
     * Only technicians and admins may change ticket status.
     */
    public function authorize(): bool
    {
        return $this->user()?->isTechnician() || $this->user()?->isAdmin() || false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'new_status' => [
                'required',
                Rule::in([TicketStatus::InProgress->value, TicketStatus::Resolved->value]),
            ],
            'version' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:1000'],
            'technician_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Teknisi->value),
            ],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $assigningToTechnician = $this->user()?->isAdmin()
                    && $this->input('new_status') === TicketStatus::InProgress->value;

                if ($assigningToTechnician && ! $this->filled('technician_id')) {
                    $validator->errors()->add(
                        'technician_id',
                        'Admin wajib memilih teknisi saat menugaskan tiket.'
                    );
                }
            },
        ];
    }
}
