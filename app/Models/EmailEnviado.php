<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailEnviado extends Model
{
    protected $table = 'email_enviado';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['enviado_em' => 'datetime'];
    }

    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class);
    }
}
