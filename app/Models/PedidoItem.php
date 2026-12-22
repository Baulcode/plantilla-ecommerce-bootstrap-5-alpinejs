<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    public $timestamps = false;

    protected $table = 'pedido_items';

    protected $guarded = [];
}
