<?php

namespace App\Http\Requests\Staff;

use App\Enums\TicketPriority;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket && ($this->user()?->can('update', $ticket) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul kendala wajib diisi.',
            'title.max' => 'Judul kendala maksimal 255 karakter.',
            'description.required' => 'Deskripsi kendala wajib diisi.',
            'description.max' => 'Deskripsi kendala maksimal 5000 karakter.',
            'priority.required' => 'Prioritas tiket wajib dipilih.',
            'priority.enum' => 'Prioritas yang dipilih tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul kendala',
            'description' => 'deskripsi kendala',
            'priority' => 'prioritas',
        ];
    }
}
