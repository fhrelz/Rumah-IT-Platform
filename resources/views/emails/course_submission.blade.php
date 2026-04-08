<!DOCTYPE html>
<html>
<head>
    <title>Pengajuan Materi Baru</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #10B981;">Halo Developer,</h2>
        <p>Ada pengajuan materi pembelajaran baru dari Admin <strong>{{ $submission->user->name }}</strong>.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        <h3>Detail Pengajuan:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px; font-weight: bold; width: 150px;">Judul Materi:</td>
                <td style="padding: 8px;">{{ $submission->title }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Pilihan Karakter:</td>
                <td style="padding: 8px;">{{ $submission->character_choice }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Status File:</td>
                <td style="padding: 8px; color: #666;">*File materi sudah terpisah per level (Pemula/Menengah/Ahli)</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold; vertical-align: top;">Keterangan/Link:</td>
                <td style="padding: 8px; background-color: #f9f9f9; border-radius: 5px;">
                    {!! nl2br(e($submission->description)) !!}
                </td>
            </tr>
        </table>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <p style="font-size: 0.9rem; color: #666;">
            Mohon segera ditinjau. Update status pengajuan di database manual jika diperlukan.
        </p>
    </div>
</body>
</html>