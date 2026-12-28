<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyNoveltyEvidence extends Model
{
    use SoftDeletes;

    protected $table = 'property_novelty_evidences';

    protected $fillable = [
        'novelty_id',
        'evidence_type',
        'title',
        'original_name',
        'file_path',
        'mime_type',
        'extension',
        'file_size',
        'notes',
        'uploaded_by',
    ];

    public function novelty()
    {
        return $this->belongsTo(PropertyNovelty::class, 'novelty_id', 'id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id')->withTrashed();
    }

    public function isImage(): bool
    {
        $ext = strtolower((string) $this->extension);
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'avif'], true)
            || str_starts_with((string) $this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return strtolower((string) $this->extension) === 'pdf'
            || stripos((string) $this->mime_type, 'pdf') !== false;
    }

    public function publicUrl(): string
    {
        return asset(ltrim((string) $this->file_path, '/'));
    }

    public function formattedSize(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1, ',', '.') . ' KB';
        }
        return $bytes . ' B';
    }
}
