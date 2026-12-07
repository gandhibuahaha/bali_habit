Halo {{ $name }},

Kabar gembira! Ada lencana baru yang baru saja diraih:
@foreach ($children as $child)

{{ $child['name'] }}:
@foreach ($child['badges'] as $badge)
- {{ $badge['name'] }}{{ filled($badge['description']) ? ': '.$badge['description'] : '' }}
@endforeach
@endforeach

Lihat Progress Anak: {{ $progressUrl }}

Email ini dikirim otomatis setiap kali anak Anda mendapat lencana baru di BaliHabit.

BaliHabit
