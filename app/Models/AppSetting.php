<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = [
        'nama_pt',
        'singkatan_pt',
        'nama_yayasan',
        'alamat',
        'telepon',
        'email',
        'website',
        'kota',
        'logo_path',
    ];

    protected $appends = [
        'logo_url',
    ];

    /**
     * Get accessible URL for the uploaded logo.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (! empty($this->logo_path)) {
            // If already a full URL
            if (str_starts_with($this->logo_path, 'http://') || str_starts_with($this->logo_path, 'https://')) {
                return $this->logo_path;
            }

            return asset($this->logo_path);
        }

        return null;
    }

    /**
     * Get or initialize the active global setting instance.
     */
    public static function current(): self
    {
        $setting = self::first();

        if (! $setting) {
            $setting = self::create([
                'nama_pt' => 'POLITEKNIK KRAKATAU',
                'singkatan_pt' => 'POLKA',
                'nama_yayasan' => 'YAYASAN KRAKATAU KITA MANDIRI',
                'alamat' => 'Jl. KH. Yasin Beji No. 7 Kebondalem, Kec. Purwakarta, Kota Cilegon, Banten 42431',
                'telepon' => '(0254) 378888',
                'email' => 'info@politeknikkrakatau.ac.id',
                'website' => 'https://politeknikkrakatau.ac.id',
                'kota' => 'Cilegon',
                'logo_path' => null,
            ]);
        }

        return $setting;
    }
}
