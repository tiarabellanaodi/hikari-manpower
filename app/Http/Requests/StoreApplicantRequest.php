<?php

namespace App\Http\Requests;

use App\Models\Batch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi formulir pendaftaran peserta (5 langkah).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $openBatchId = Batch::where('status', 'open')->latest('id')->value('id');
        $currentYear = (int) now()->format('Y');

        return [
            // Honeypot antispam: harus selalu kosong
            'website_url' => ['nullable', 'max:0'],

            // Langkah 1: Data Diri
            'full_name' => ['required', 'string', 'max:150'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('applicants', 'nik')->where('batch_id', $openBatchId),
            ],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'whatsapp_number' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'domicile' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:1000'],

            // Langkah 2: Pendidikan & Program
            'education_level' => ['required', Rule::in(['smp_below', 'sma', 'smk', 'paket_c', 'd3', 's1'])],
            'major' => ['nullable', 'string', 'max:100'],
            'school_name' => ['required', 'string', 'max:150'],
            'graduation_year' => ['nullable', 'integer', 'min:1990', 'max:' . $currentYear],
            'program_id' => [
                'required',
                Rule::exists('programs', 'id')
                    ->where('is_registrable', true)
                    ->where('is_active', true),
            ],

            // Langkah 3: Pernyataan Kesehatan Awal
            'has_incurable_infectious_disease' => ['required', 'boolean'],
            'has_severe_disease' => ['required', 'boolean'],
            'has_unhealed_fracture' => ['required', 'boolean'],
            'has_color_blindness' => ['required', 'boolean'],
            'health_notes' => ['nullable', 'string', 'max:1000'],

            // Langkah 4: Upload Berkas (PDF, JPG, PNG, maks 2 MB)
            'cv' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'ktp' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'kk' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'diploma' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'transcript' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],

            // Langkah 5: Persetujuan Data Pribadi
            'data_consent' => ['accepted'],
        ];
    }

    /**
     * Pesan error spesifik berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_url.max' => 'Permintaan tidak valid.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar pada angkatan yang sedang dibuka. Satu NIK hanya dapat mendaftar sekali per angkatan.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'birth_place.required' => 'Tempat lahir wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'whatsapp_number.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'whatsapp_number.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, + atau -.',
            'email.email' => 'Format alamat email tidak valid.',
            'domicile.required' => 'Domisili (kota/kabupaten) wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'education_level.required' => 'Pendidikan terakhir wajib dipilih.',
            'school_name.required' => 'Nama asal sekolah atau perguruan tinggi wajib diisi.',
            'graduation_year.integer' => 'Tahun lulus harus berupa angka tahun.',
            'program_id.required' => 'Program pelatihan wajib dipilih.',
            'program_id.exists' => 'Program yang dipilih tidak tersedia untuk pendaftaran daring.',
            'has_incurable_infectious_disease.required' => 'Pertanyaan pernyataan kesehatan wajib dijawab.',
            'has_severe_disease.required' => 'Pertanyaan pernyataan kesehatan wajib dijawab.',
            'has_unhealed_fracture.required' => 'Pertanyaan pernyataan kesehatan wajib dijawab.',
            'has_color_blindness.required' => 'Pertanyaan pernyataan kesehatan wajib dijawab.',
            'cv.required' => 'Berkas CV wajib diunggah.',
            'ktp.required' => 'Berkas KTP wajib diunggah.',
            'kk.required' => 'Berkas Kartu Keluarga (KK) wajib diunggah.',
            'diploma.required' => 'Berkas Ijazah terakhir wajib diunggah.',
            'transcript.required' => 'Berkas Transkrip Nilai wajib diunggah.',
            '*.mimes' => 'Format berkas harus berupa PDF, JPG, atau PNG.',
            '*.max' => 'Ukuran berkas maksimal 2 MB.',
            'data_consent.accepted' => 'Anda wajib menyetujui pernyataan persetujuan penggunaan data pribadi sebelum mengirim pendaftaran.',
        ];
    }
}
