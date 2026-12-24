<p>Bonjour {{ $employeeName }},</p>

<p>{{ $organizationName }} vous invite à accéder aux interventions de maintenance.</p>

<p>Votre nom d'utilisateur : <strong>{{ $username }}</strong></p>

<p><a href="{{ $acceptanceUrl }}">Activer votre compte</a></p>

<p>Ce lien expirera le {{ $expiresAt }}. Si vous n'attendiez pas cette invitation, ignorez ce message.</p>
