<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lencana Baru BaliHabit</title>
</head>
{{-- "Lencana baru" email (D-107). Email apps ignore our CSS file, so the styles are inline. --}}
<body style="margin:0; padding:24px; background:#F8F7F4; font-family:Arial, Helvetica, sans-serif; color:#1F2937;">
  <div style="max-width:480px; margin:0 auto; background:#FFFFFF; border:1px solid #E5E7EB; border-radius:16px; padding:32px;">
    <p style="margin:0 0 20px; font-size:20px; font-weight:bold;">Bali<span style="color:#10B981;">Habit</span></p>
    <p style="margin:0 0 12px; font-size:15px;">Halo {{ $name }},</p>
    <p style="margin:0 0 20px; font-size:15px; line-height:1.5;">Kabar gembira! Ada lencana baru yang baru saja diraih:</p>

    @foreach ($children as $child)
      <div style="margin:0 0 16px; padding:16px; background:#FFFBEB; border:1px solid #FEF3C7; border-radius:12px;">
        <p style="margin:0 0 8px; font-size:15px; font-weight:bold;">{{ $child['name'] }}</p>
        @foreach ($child['badges'] as $badge)
          <p style="margin:0 0 6px; font-size:14px; line-height:1.5;">
            <span style="color:#B45309; font-weight:bold;">&#9733; {{ $badge['name'] }}</span>
            @if (filled($badge['description']))
              <br><span style="color:#64748B;">{{ $badge['description'] }}</span>
            @endif
          </p>
        @endforeach
      </div>
    @endforeach

    <p style="margin:24px 0; text-align:center;">
      <a href="{{ $progressUrl }}" style="display:inline-block; background:#10B981; color:#FFFFFF; text-decoration:none; font-size:14px; font-weight:bold; padding:12px 24px; border-radius:12px;">Lihat Progress Anak</a>
    </p>
    <p style="margin:0; font-size:13px; line-height:1.5; color:#64748B;">Terus dampingi si kecil membaca dan menjalankan misi bersama. Email ini dikirim otomatis setiap kali anak Anda mendapat lencana baru di BaliHabit.</p>
  </div>
</body>
</html>
