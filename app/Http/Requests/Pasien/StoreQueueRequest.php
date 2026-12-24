<?php

namespace App\Http\Requests\Pasien;

use Illuminate\Foundation\Http\FormRequest;

class StoreQueueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPasien() ?? false;
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'main_complaint' => ['required', 'string', 'min:5', 'max:2000'],
            'duration' => ['required', 'string', 'max:30'],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => ['string', 'max:100'],
            'severity' => ['required', 'integer', 'between:1,10'],
            'history' => ['nullable', 'string', 'max:1000'],
            'allergies' => ['nullable', 'string', 'max:1000'],
            'medications' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'schedule_id.required' => 'Pilih jadwal dokter terlebih dahulu.',
            'schedule_id.exists' => 'Jadwal dokter tidak ditemukan.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'main_complaint.required' => 'Keluhan utama wajib diisi.',
            'duration.required' => 'Lama keluhan wajib diisi.',
            'severity.between' => 'Skala keparahan harus antara 1 sampai 10.',
            'consent.accepted' => 'Anda harus menyetujui pernyataan persetujuan pasien.',
        ];
    }
}
