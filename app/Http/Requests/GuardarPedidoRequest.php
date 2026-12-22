<?php

namespace App\Http\Requests;

use App\Models\Pedido;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'string', 'regex:/^[0-9+ ]{6,20}$/'],
            'direccion' => ['required', 'string', 'max:200'],
            'ciudad' => ['required', 'string', 'max:80'],
            'pago' => ['required', Rule::in(array_keys(Pedido::PAGOS))],
            'total' => ['required', 'numeric'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer'],
            'items.*.valor' => ['nullable', 'string', 'max:30'],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Completa este campo.',
            'max' => 'El texto es demasiado largo.',
            'email.email' => 'Ese correo no parece válido.',
            'telefono.regex' => 'Usa solo números, espacios y el signo +.',
            'pago.in' => 'Elige una forma de pago.',
            'items.required' => 'Tu carrito está vacío.',
            'items.*.cantidad.*' => 'Puedes pedir entre 1 y 20 unidades de cada producto.',
        ];
    }
}
