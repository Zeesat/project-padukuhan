<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Login - {{ config('app.name') }}</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f4f6f8; font-family: Arial, Helvetica, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
        <tr>
            <td style="background-color: #1e3a5f; padding: 24px 28px; color: #ffffff;">
                <p style="margin: 0 0 6px 0; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: #cbd5e1;">
                    Keamanan Akun
                </p>
                <h1 style="margin: 0; font-size: 20px; font-weight: 700;">
                    {{ config('app.name') }}
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #0f172a;">
                    Halo {{ $user->name }},
                </h2>
                <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
                    Anda baru saja login di <strong>{{ config('app.name') }}</strong>. Pemberitahuan ini dikirim secara otomatis untuk membantu Anda memantau keamanan aktivitas akun.
                </p>

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin: 20px 0; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                    <tr>
                        <td style="padding: 16px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="font-size: 14px; color: #334155;">
                                <tr>
                                    <td style="width: 140px; font-weight: 700; color: #475569;">Email Akun</td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 700; color: #475569;">Hak Akses</td>
                                    <td>{{ $user->level === 'admin' ? 'Administrator' : 'Warga / Pengguna' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 700; color: #475569;">Waktu Masuk</td>
                                    <td>{{ $loginTime }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 700; color: #475569;">Alamat IP</td>
                                    <td>{{ $ipAddress }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 700; color: #475569; vertical-align: top;">Perangkat</td>
                                    <td style="word-break: break-word;">{{ $userAgent }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <p style="margin: 0 0 12px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                    Jika aktivitas masuk ini memang dilakukan oleh Anda, tidak ada tindakan tambahan yang diperlukan. Apabila Anda tidak mengenali sesi login ini, segera perbarui kata sandi atau hubungi pengurus Padukuhan.
                </p>

                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 24px 0 16px 0;">

                <p style="margin: 0; font-size: 13px; color: #64748b;">
                    Salam,<br>
                    <strong>Tim {{ config('app.name') }}</strong>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
