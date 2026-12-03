<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Reset Kata Sandi</title>
</head>
<body style="margin:0;padding:24px;background-color:#FAF6EE;font-family:Arial,Helvetica,sans-serif;color:#332922;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:540px;margin:0 auto;background:#FFFFFF;border:1px solid #E7D8BE;border-radius:16px;overflow:hidden;">
        <tr>
            <td style="background:#F3EBD9;padding:24px;text-align:center;border-bottom:1px solid #E7D8BE;">
                <h1 style="margin:0;font-size:20px;color:#332922;">{{ $storeName }}</h1>
                <p style="margin:6px 0 0;font-size:12px;color:#7A6C60;">Verifikasi Reset Kata Sandi Akun</p>
            </td>
        </tr>
        <tr>
            <td style="padding:28px 26px;">
                <p style="margin:0 0 12px;font-size:14px;">Halo <strong>{{ $userName }}</strong>,</p>
                <p style="margin:0 0 18px;font-size:13px;line-height:1.6;color:#5C452E;">
                    Kami menerima permintaan pengaturan ulang kata sandi untuk akun yang terdaftar dengan email <strong>{{ $email }}</strong>.
                    Masukkan kode verifikasi 6 digit berikut pada halaman reset kata sandi:
                </p>

                <div style="background:#FAF6EE;border:1px dashed #B89668;border-radius:12px;padding:18px;text-align:center;margin:20px 0;">
                    <span style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:2px;color:#7A6C60;margin-bottom:6px;">Kode Verifikasi Email</span>
                    <span style="font-size:32px;font-weight:bold;letter-spacing:8px;color:#332922;">{{ $otpCode }}</span>
                </div>

                <p style="margin:0 0 18px;font-size:13px;line-height:1.6;color:#5C452E;text-align:center;">
                    Atau klik tombol di bawah ini untuk langsung membuka halaman atur ulang kata sandi:
                </p>

                <div style="text-align:center;margin:20px 0;">
                    <a href="{{ $resetUrl }}" style="display:inline-block;background:#9B784D;color:#FFFFFF;text-decoration:none;font-size:13px;font-weight:bold;padding:12px 28px;border-radius:999px;">
                        Atur Ulang Kata Sandi
                    </a>
                </div>

                <p style="margin:20px 0 0;font-size:11px;color:#7A6C60;line-height:1.5;">
                    Kode ini berlaku selama <strong>15 menit</strong>. Jika Anda tidak merasa meminta reset kata sandi, abaikan email ini — akun Anda tetap aman.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background:#FDFBF7;padding:14px 24px;text-align:center;font-size:11px;color:#7A6C60;border-top:1px solid #F3EBD9;">
                &copy; {{ date('Y') }} {{ $storeName }}
            </td>
        </tr>
    </table>
</body>
</html>
