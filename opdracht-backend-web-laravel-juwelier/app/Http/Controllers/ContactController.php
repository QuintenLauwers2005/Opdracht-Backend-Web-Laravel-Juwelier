<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        // Honeypot: dit veld is onzichtbaar voor bezoekers. Wordt het toch
        // ingevuld, dan is het vrijwel zeker een spambot. We doen alsof het
        // gelukt is, maar slaan niets op.
        if ($request->filled('website')) {
            return redirect()->route('contact.create')
                ->with('success', 'Uw bericht is verzonden! We nemen zo snel mogelijk contact met u op.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.required' => 'Naam is verplicht',
            'email.required' => 'E-mail is verplicht',
            'email.email' => 'Vul een geldig e-mailadres in',
            'subject.required' => 'Onderwerp is verplicht',
            'message.required' => 'Bericht is verplicht',
            'message.min' => 'Bericht moet minimaal 10 karakters bevatten',
            'message.max' => 'Bericht mag maximaal 5000 karakters bevatten',
        ]);

        // Eerst opslaan: zo gaat er nooit een bericht verloren, ook niet als de mail faalt
        ContactMessage::create($validated);

        try {
            Mail::raw(
                "Nieuw contactbericht van {$validated['name']} ({$validated['email']})\n\nOnderwerp: {$validated['subject']}\n\nBericht:\n{$validated['message']}",
                function ($message) use ($validated) {
                    $message->to(config('shop.contact_email'))
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('Nieuw contactbericht: ' . $validated['subject']);
                }
            );
        } catch (Throwable $e) {
            // Bezoeker hoeft dit niet te merken: het bericht staat in het beheerpaneel
            Log::error('Contactmail kon niet verstuurd worden', ['error' => $e->getMessage()]);
        }

        return redirect()->route('contact.create')
            ->with('success', 'Uw bericht is verzonden! We nemen zo snel mogelijk contact met u op.');
    }
}
