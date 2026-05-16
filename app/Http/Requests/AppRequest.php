<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppRequest extends FormRequest
{
    // Ngizinin siapa aja buat pakai request ini
    public function authorize()
    {
        return true; 
    }

    // Aturan validasinya kita taruh sini
    public function rules()
    {
        return [
            'title'   => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'status' => 'required|string',
        ];
    }

    // Bikin pesan error kustom biar lebih ramah
    public function messages()
    {
        return [
            'title.required'   => 'Judul tugasnya diisi dulu ya, biar nggak lupa!',
            'title.max'        => 'Judulnya kepanjangan, maksimal 100 karakter aja ya.',
            'status.required' => 'Status tugas wajib diisi nih.',
        ];
    }
}
