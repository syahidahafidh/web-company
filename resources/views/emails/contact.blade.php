<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
  <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <h2 style="color: #333; margin-top: 0;">Pesan Kontak Baru</h2>
  </div>

  <div style="background-color: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    <p><strong>Nama:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    
    <div style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-left: 4px solid #007bff; border-radius: 4px;">
      <p><strong>Pesan:</strong></p>
      <p style="white-space: pre-wrap;">{{ $message }}</p>
    </div>

    <p style="color: #666; font-size: 14px; margin-top: 20px;">
      Anda dapat membalas pesan ini langsung ke email pengirim: <a href="mailto:{{ $email }}">{{ $email }}</a>
    </p>
  </div>

  <div style="text-align: center; color: #999; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
    <p>Email ini dikirim dari formulir kontak website DeCodein</p>
  </div>
</div>
