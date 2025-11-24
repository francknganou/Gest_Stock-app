@component('mail::message')
# Bonjour {{ $nom }},

Votre compte a été créé.

@component('mail::panel')
**Email :** {{ $email }}  
**Mot de passe :** {{ $passwordPlain }}
@endcomponent

Cliquez sur le bouton ci-dessous pour vous connecter :

@component('mail::button', ['url' => $loginUrl])
Se connecter
@endcomponent

> Pour des raisons de sécurité, pensez à **changer votre mot de passe** après la première connexion.

Merci,  
{{ config('app.name') }}
@endcomponent
