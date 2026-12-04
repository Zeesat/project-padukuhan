<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('padukuhan.name'))</title>
</head>
<body style="margin: 0; padding: 24px 12px; background-color: #F4F4F9; font-family: Arial, Helvetica, sans-serif; color: #1E293B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3px solid #D4A017; border-radius: 8px; overflow: hidden;">
        <tr>
            <td style="background-color: #1E3A5F; padding: 22px 28px; color: #FFFFFF;">
                <p style="margin: 0 0 4px 0; font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; color: #CBD5E1;">
                    @yield('eyebrow', 'Pemberitahuan Resmi')
                </p>
                <h1 style="margin: 0; font-size: 19px; font-weight: 700; color: #FFFFFF;">
                    {{ config('padukuhan.name', config('app.name')) }}
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                @yield('content')

                <hr style="border: 0; border-top: 1px solid #E2E8F0; margin: 24px 0 16px 0;">

                <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #64748B;">
                    Email ini dikirim secara otomatis oleh sistem {{ config('padukuhan.name', config('app.name')) }}.
                    Seluruh waktu ditampilkan dalam Waktu Indonesia Barat (WIB).
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
