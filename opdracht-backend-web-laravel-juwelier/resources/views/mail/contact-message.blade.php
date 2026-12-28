Nieuw contactbericht via de website

Van:       {{ $contactMessage->name }} <{{ $contactMessage->email }}>
Onderwerp: {{ $contactMessage->subject }}
Ontvangen: {{ $contactMessage->created_at?->format('d/m/Y H:i') }}

{{ $contactMessage->message }}

--
Antwoorden kan rechtstreeks op deze mail.
Bekijk alle berichten in het beheerpaneel: {{ route('admin.contact.index') }}
