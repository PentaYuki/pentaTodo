<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'key', 'value', 'context_type'])]
class AiMemory extends Model
{
    use HasFactory;

    protected $table = 'ai_memories';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
