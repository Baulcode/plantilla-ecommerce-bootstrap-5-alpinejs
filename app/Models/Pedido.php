<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasUuids;

    public const PAGOS = [
        'transferencia' => 'Transferencia bancaria',
        'contraentrega' => 'Pago contra entrega',
    ];

    protected $table = 'pedidos';

    protected $guarded = [];

    public function uniqueIds(): array
    {
        return ['codigo'];
    }

    public function getRouteKeyName(): string
    {
        return 'codigo';
    }

    public function items(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }
}
