<!DOCTYPE html>
<html>
<head>
    <style nonce="{{ $cspNonce }}">
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; border: 1px solid #eee; border-radius: 5px; max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #f8d7da; color: #721c24; padding: 15px; text-align: center; border-radius: 5px 5px 0 0; margin-bottom: 20px; }
        .footer { font-size: 12px; color: #777; margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <strong>INFORMATION VÉTÉRINAIRE IMPORTANTE</strong>
        </div>

        <div class="content">
            {!! $contenu !!}
        </div>

        <div class="footer">
            Cet e-mail concerne votre animal <strong>{{ $animal->nomanimal }}</strong>.<br>
            Envoyé par Hunimalis via votre professionnel de santé.
        </div>
    </div>
</body>
</html>