<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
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
        'quantity',
        'bean_product_id',
        'maintenance_contract',
        'maintenance_visits_per_year',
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
            'bean_product_id' => 'integer',
            'maintenance_contract' => 'boolean',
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

    public function beanProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'bean_product_id');
    }

    public function statusLabel(): string
    {
        return ['draft' => 'Wacht op goedkeuring', 'approved' => 'Goedgekeurd', 'rejected' => 'Afgewezen'][$this->status] ?? $this->status;
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}
