<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation de votre compte Hunimalis</title>
</head>
<body>
    <p>Bonjour {{ $professionnel->civilite }} {{ $professionnel->nompro }},</p>

    <p>
        Le service clientèle Hunimalis vous informe que votre demande de
        création de compte pour l’établissement
        <strong>{{ $professionnel->nometablissement }}</strong> a été
        <strong>validée</strong>.
    </p>

    <p>
        Vous pouvez désormais vous connecter à votre espace professionnel
        avec vos identifiants de connexion.
    </p>

    <p>Cordialement,<br>L’équipe Service Clientèle Hunimalis</p>
</body>
</html>
