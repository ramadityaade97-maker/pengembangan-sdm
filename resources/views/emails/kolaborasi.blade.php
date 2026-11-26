<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengajuan kolaborasi baru</title>
</head>
<body style="margin:0;background:#f1f5f9;font-family:Helvetica,Arial,sans-serif;color:#0f172a;line-height:1.6;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:12px;padding:24px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 4px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;">Denpasar Institute</p>

                            <h1 style="margin:0 0 16px;font-size:20px;">Pengajuan kolaborasi baru</h1>

                            <p style="margin:0 0 20px;color:#334155;">
                                Masuk lewat halaman <strong>/kolaborasi</strong> pada
                                {{ $pengajuan->created_at->format('d/m/Y H:i') }} UTC.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:15px;">
                                <tr>
                                    <th align="left" width="140" style="padding:8px 12px 8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;vertical-align:top;">Nama</th>
                                    <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;">{{ $pengajuan->name }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:8px 12px 8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;vertical-align:top;">Organisasi</th>
                                    <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;">{{ $pengajuan->organisation }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:8px 12px 8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;vertical-align:top;">Email</th>
                                    <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;">
                                        <a href="mailto:{{ $pengajuan->email }}" style="color:#1d4ed8;">{{ $pengajuan->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:8px 12px 8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;vertical-align:top;">Telepon</th>
                                    <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;">{{ $pengajuan->phone ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:8px 12px 8px 0;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;vertical-align:top;">Ringkasan kebutuhan</th>
                                    <td style="padding:8px 0;border-bottom:1px solid #e2e8f0;white-space:pre-wrap;">{{ $pengajuan->message }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:8px 12px 8px 0;color:#64748b;font-weight:600;vertical-align:top;">Alamat IP</th>
                                    <td style="padding:8px 0;color:#475569;">{{ $pengajuan->source_ip ?: '—' }}</td>
                                </tr>
                            </table>

                            <p style="margin:20px 0 0;font-size:14px;color:#475569;">
                                Pengajuan ini juga tersimpan di tabel <code>collaboration_requests</code>
                                (baris #{{ $pengajuan->id }}) dan tampil di
                                <a href="{{ url('/pengajuan') }}" style="color:#1d4ed8;">halaman inbox /pengajuan</a>.
                            </p>
                            <p style="margin:8px 0 0;font-size:14px;color:#475569;">
                                Balas email ini untuk membalas langsung ke {{ $pengajuan->email }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
