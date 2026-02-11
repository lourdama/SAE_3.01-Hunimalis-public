<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Refus de votre demande de compte Hunimalis</title>
</head>
<body>
    <p>Bonjour {{ $professionnel->civilite }} {{ $professionnel->nompro }},</p>

    <p>
        Après étude de votre demande de création de compte pour l’établissement
        <strong>{{ $professionnel->nometablissement }}</strong>, le service
        clientèle Hunimalis vous informe que celle-ci a été
        <strong>refusée</strong>.
    </p>

    <p>
        Pour toute précision complémentaire, vous pouvez contacter notre
        service clientèle par les moyens habituels.
    </p>

    <p>Cordialement,<br>L’équipe Service Clientèle Hunimalis</p>
</body>
</html>
