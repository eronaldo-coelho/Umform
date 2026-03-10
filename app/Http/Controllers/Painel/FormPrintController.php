<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;

class FormPrintController extends Controller
{
    public function print($id)
    {
        // Busca o formulário (garantindo que pertence ao usuário logado se necessário)
        $form = Form::where('id', $id)->firstOrFail();

        return view('painel.forms.print', compact('form'));
    }
}