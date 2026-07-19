<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = ['name', 'slug', 'sample_url', 'import_notes', 'preview_images', 'is_system'];

    protected $casts = ['preview_images' => 'array'];

    public function previewImages(): array
    {
        return is_array($this->preview_images) ? $this->preview_images : [];
    }

    public function previewDir(): string
    {
        return 'assets/images/themes/' . $this->slug;
    }

    public function previewUrl(string $filename): string
    {
        return asset($this->previewDir() . '/' . $filename);
    }
}
