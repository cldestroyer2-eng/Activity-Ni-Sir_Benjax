<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debtor extends Model
{
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->lname.' '.$this->fname;
    }

    public function getFullAddressAttribute(): string
    {
        return $this->barangay.', '.$this->town.', '.$this->province.'';
    }
}
