@component('mail::message')
# Bonjour {{ $user->name }},

Votre compte **{{ strtoupper($user->role) }}** a été créé sur **ROBSPORT Stocks**.

**Identifiant :** {{ $user->email }}  
**Mot de passe temporaire :** `{{ $plainPassword }}`  
**Expire :** {{ $expiresAt ?? 'dans 10 minutes' }}

@component('mail::button', ['url' => $loginUrl])
Se connecter
@endcomponent

> À la première connexion, vous devrez **obligatoirement changer votre mot de passe**.

Si vous n’êtes pas à l’origine de cette demande, contactez immédiatement votre administrateur.

Merci,<br>
L’équipe ROBSPORT
@endcomponent
