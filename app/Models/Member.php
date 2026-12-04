<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'member_code',
    'first_name',
    'last_name',
    'email',
    'phone',
    'join_date',
])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    protected $table = 'members';

    protected $primaryKey = 'member_id';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'join_date' => 'date',
        ];
    }

    /**
     * Get the member's full name.
     */
    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn (): string => trim("{$this->first_name} {$this->last_name}")
        );
    }

    /**
     * Get the formatted member code, falling back to MEM-XXXX.
     */
    protected function displayCode(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->member_code ?: sprintf('MEM-%04d', $this->member_id)
        );
    }

    /**
     * Get all borrowings for this member.
     *
     * @return HasMany<Borrowing, $this>
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }
}
