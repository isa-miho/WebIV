<?php

namespace App\Http\Controllers;

use App\Models\EmailEnviado;

class EmailEnviadoController extends Controller
{
    function listar() {
        $emails = EmailEnviado::with('venda')->orderBy('enviado_em', 'desc')->orderBy('id', 'desc')->paginate(10);
        $modo = config('mail.default');   // "log" = só grava no log; "smtp" = envia de verdade
        return view('listagem_email', compact('emails', 'modo'));
    }

    function ver($id) {
        $email = EmailEnviado::with('venda')->find($id);
        return view('ver_email', compact('email'));
    }
}
