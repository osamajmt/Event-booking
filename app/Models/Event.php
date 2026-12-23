<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public const DRAFT = 'draft';
    public const PUBLISHED = 'published';
    public const CANCELLED = 'cancelled';

    protected $fillable = ['created_by', 'title', 'description', 'location', 'starts_at', 'ends_at', 'price', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'price' => 'decimal:2'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function seats() { return $this->hasMany(Seat::class); }

    public function isBookable(): bool
    {
        return $this->status === self::PUBLISHED && $this->starts_at->isFuture();
    }
}
