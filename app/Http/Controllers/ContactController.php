<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * Traite l'enregistrement d'un message du formulaire de contact.
     */
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        $contact = new Contact;
        $contact->fullname = $validated['fullname'];
        $contact->email = $validated['email'];
        $contact->message = $validated['message'];
        $contact->save();

        return redirect()
            ->route('index')
            ->with('succes', 'Votre message a été envoyé!');
    }
}
