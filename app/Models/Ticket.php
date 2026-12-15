<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'user_id',
        'product_id',
        'description',
        'type',
        'priority',
        'scheduled_at',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'company_id' => 'integer',
            'user_id' => 'integer',
            'product_id' => 'integer',
            'scheduled_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'Nieuw',
            'scheduled' => 'Ingepland',
            'completed' => 'Afgehandeld',
            default => (string) $this->status,
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'breakdown' => 'Storing',
            'periodic_maintenance' => 'Periodiek onderhoud',
            default => (string) $this->type,
        };
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'low' => 'Laag',
            'normal' => 'Normaal',
            'high' => 'Hoog',
            default => (string) $this->priority,
        };
    }

    /**
     * Name of the technician on the latest work order (null if none yet).
     */
    public function technicianName(): ?string
    {
        return $this->workOrders->sortByDesc('id')->first()?->user?->name;
    }
}
