<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Traite l'enregistrement d'un message du formulaire de contact.
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            'fullname' => ['required'],
            'email' => ['required'],
            'message' => ['required'],
        ], [
            'fullname.required' => 'Le nom complet est requis',
            'email.required' => 'Le courriel est requis',
            'message.required' => 'Le message est requis',
        ]);

        $contact = new Contact();

        $contact->fullname = $validated_data['fullname'];
        $contact->email = $validated_data['email'];
        $contact->message = $validated_data['message'];

        $contact->save();

        return redirect()
            ->route('index')
            ->with('success', 'Votre message a été envoyé!');
    }
}
