<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Mostrar el formulario de contacto.
     */
    public function index()
    {
        return view('contacto'); // Asegúrate de tener una vista en resources/views/contacto.blade.php
    }

    /**
     * Manejar el envío del formulario de contacto.
     */
    public function send(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mensaje' => 'required|string',
        ]);

        // Enviar el correo
        Mail::send('emails.contacto', [
            'nombre' => $request->nombre,
            'email' => $request->email,
            'mensaje' => $request->mensaje,
        ], function ($mail) use ($request) {
            $mail->to('admin@example.com') // Cambia esto por el correo del administrador
                 ->subject('Nuevo mensaje de contacto');
        });

        return redirect()->route('contacto')->with('success', 'Mensaje enviado correctamente.');
    }
}
