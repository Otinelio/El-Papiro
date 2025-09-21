@php($appName = config('app.name', 'El Papiro'))
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Code de réinitialisation</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f7f7f9; padding:20px;">
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
          <tr>
            <td style="background:#C70039; color:#fff; padding:18px 24px;">
              <h2 style="margin:0; font-size:20px;">{{ $appName }}</h2>
            </td>
          </tr>
          <tr>
            <td style="padding:24px; color:#212529;">
              <h3 style="margin-top:0;">Code de réinitialisation</h3>
              <p>Voici votre code pour réinitialiser votre mot de passe&nbsp;:</p>
              <p style="font-size:28px; letter-spacing:6px; font-weight:bold; margin:16px 0;">{{ $code }}</p>
              <p>Ce code expirera dans <strong>{{ $ttlMinutes }} minutes</strong>. Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email.</p>
              <p style="margin-top:28px; color:#6c757d; font-size:12px;">Ne partagez jamais ce code avec qui que ce soit.</p>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 24px; color:#6c757d; font-size:12px; border-top:1px solid #f0f0f0;">
              <p style="margin:0;">&copy; {{ date('Y') }} {{ $appName }}. Tous droits réservés.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
