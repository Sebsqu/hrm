@php($resetUrl = route('forget.password', $token))
<!DOCTYPE html>
<html lang="pl" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Resetowanie hasła</title>
</head>
<body style="margin:0; padding:0; background-color:#F7F5F2; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">
    {{-- Tekst podglądu widoczny w skrzynce odbiorczej obok tematu --}}
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#F7F5F2; opacity:0;">
        Link do ustawienia nowego hasła jest ważny przez 2 godziny.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7F5F2;">
        <tr>
            <td align="center" style="padding:48px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:520px; font-family:'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

                    {{-- Nagłówek z logo --}}
                    <tr>
                        <td align="center" style="padding-bottom:28px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="40" height="40" align="center" valign="middle" bgcolor="#0F5C63" style="width:40px; height:40px; background-color:#0F5C63; border-radius:10px; color:#FFFFFF; font-size:14px; font-weight:700; letter-spacing:0.5px;">
                                        HR
                                    </td>
                                    <td style="padding-left:12px; font-size:17px; font-weight:600; color:#1E2A32; letter-spacing:-0.2px;">
                                        Human Resource Management
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Karta --}}
                    <tr>
                        <td style="background-color:#FFFFFF; border:1px solid #DDE3E8; border-radius:16px; padding:40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding-bottom:12px; font-size:24px; line-height:32px; font-weight:600; color:#1E2A32; letter-spacing:-0.3px;">
                                        Ustaw nowe hasło
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom:28px; font-size:15px; line-height:24px; color:#5F6E7A;">
                                        Otrzymaliśmy prośbę o zresetowanie hasła do Twojego konta w systemie HRM. Kliknij przycisk poniżej, aby ustawić nowe hasło.
                                    </td>
                                </tr>

                                {{-- Informacja o ważności linku --}}
                                <tr>
                                    <td style="padding-bottom:28px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="background-color:#FDEDE6; border-radius:8px; padding:12px 16px; font-size:14px; line-height:21px; color:#1E2A32;">
                                                    Link jest ważny przez <strong>2 godziny</strong>. Po tym czasie trzeba będzie poprosić o nowy.
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Przycisk --}}
                                <tr>
                                    <td align="center" style="padding-bottom:28px;">
                                        <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;">
                                            <tr>
                                                <td align="center" bgcolor="#0F5C63" style="background-color:#0F5C63; border-radius:8px;">
                                                    <a href="{{ $resetUrl }}" target="_blank" style="display:inline-block; padding:13px 28px; font-size:15px; font-weight:600; color:#FFFFFF; text-decoration:none; border-radius:8px;">
                                                        Ustaw nowe hasło
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Link zapasowy --}}
                                <tr>
                                    <td style="border-top:1px solid #DDE3E8; padding-top:24px; font-size:13px; line-height:20px; color:#5F6E7A;">
                                        Jeśli przycisk nie działa, skopiuj i wklej ten adres do przeglądarki:
                                        <br>
                                        <a href="{{ $resetUrl }}" target="_blank" style="color:#0F5C63; word-break:break-all; text-decoration:underline;">{{ $resetUrl }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:16px; font-size:13px; line-height:20px; color:#5F6E7A;">
                                        Jeśli ta prośba nie pochodzi od Ciebie, zignoruj tę wiadomość. Twoje hasło pozostanie bez zmian.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Stopka --}}
                    <tr>
                        <td align="center" style="padding:28px 24px 0; font-size:12px; line-height:18px; color:#5F6E7A;">
                            Wiadomość wysłana automatycznie, prosimy na nią nie odpowiadać.
                            <br>
                            &copy; {{ date('Y') }} Human Resource Management
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
