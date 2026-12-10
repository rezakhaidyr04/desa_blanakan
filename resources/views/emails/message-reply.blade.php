<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Balasan Pesan - Pemerintah Desa Blanakan</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
        <div style="background: #0f766e; color: #ffffff; padding: 20px 24px;">
            <h1 style="margin: 0; font-size: 18px;">Pemerintah Desa Blanakan</h1>
            <p style="margin: 4px 0 0; font-size: 13px; color: #ccfbf1;">Kecamatan Blanakan, Kabupaten Subang</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0;">Halo <strong>{{ $contactMessage->name }}</strong>,</p>
            <p>Terima kasih telah menghubungi Pemerintah Desa Blanakan. Berikut balasan atas pesan Anda mengenai <strong>{{ $contactMessage->subject }}</strong>:</p>

            <div style="background: #f0fdfa; border-left: 4px solid #0f766e; padding: 14px 16px; border-radius: 6px; margin: 16px 0;">
                {!! nl2br(e($contactMessage->reply)) !!}
            </div>

            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

            <p style="font-size: 12px; color: #64748b; margin-bottom: 6px;"><strong>Pesan Anda sebelumnya:</strong></p>
            <div style="font-size: 13px; color: #475569; background: #f8fafc; padding: 12px; border-radius: 6px;">
                {!! nl2br(e($contactMessage->message)) !!}
            </div>
        </div>

        <div style="background: #f1f5f9; padding: 14px 24px; font-size: 12px; color: #64748b; text-align: center;">
            &copy; {{ date('Y') }} Pemerintah Desa Blanakan. Email ini dikirim otomatis dari sistem pelayanan desa.
        </div>
    </div>
</body>
</html>
