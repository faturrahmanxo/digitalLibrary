<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email')->withTrashed();
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->user?->profile_photo_path) {
            return asset('storage/' . $this->user->profile_photo_path);
        }
        return null;
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, min(2, strlen($this->name))));
    }

    public function isActive(): bool
    {
        return ! $this->trashed();
    }

    public function isInactive(): bool
    {
        return $this->trashed();
    }

    public function getStatusAttribute(): string
    {
        return $this->trashed() ? 'inactive' : 'active';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->trashed() ? 'Nonaktif' : 'Aktif';
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class)->where('status', Borrowing::STATUS_BORROWED);
    }
}
