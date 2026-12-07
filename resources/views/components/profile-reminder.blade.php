{{-- "Profil belum lengkap" box (D-105), on Profil and Beranda. It stays until the parent has
     chosen Ayah/Ibu, typed a phone number and has a password (User::missingProfileItems()). --}}
@php
  $missing = auth()->user()->missingProfileItems();
  $texts = [
      'gender' => 'Pilih Ayah atau Ibu.',
      'phone' => 'Isi nomor telepon.',
      'password' => 'Buat kata sandi. Akun ini dibuat lewat Google, jadi belum bisa masuk dengan email dan kata sandi.',
  ];
@endphp

@if ($missing)
  <div {{ $attributes->merge(['class' => 'bg-amber-50 border border-amber-100 rounded-2xl p-4']) }} role="status">
    <div class="flex items-start gap-3">
      <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-amber-600" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
      </div>

      <div class="min-w-0 flex-1">
        <p class="font-extrabold text-sm text-amber-800">Profil Anda belum lengkap</p>
        <ul class="flex flex-col gap-1 mt-1">
          @foreach ($missing as $item)
            <li class="text-xs text-amber-700 leading-relaxed">• {{ $texts[$item] }}</li>
          @endforeach
        </ul>

        <div class="flex flex-wrap gap-2 mt-3">
          @if (array_intersect($missing, ['gender', 'phone']))
            <a href="{{ url('/edit-profil') }}" class="bg-amber-500 text-white font-bold text-xs px-4 py-2 rounded-xl hover:opacity-90 transition cursor-pointer">Lengkapi Profil</a>
          @endif
          @if (in_array('password', $missing, true))
            {{-- Ubah Sandi tells a parent without a password to use "Lupa kata sandi saat ini?" --}}
            <a href="{{ url('/ubah-sandi') }}" class="bg-white border border-amber-100 text-amber-700 font-bold text-xs px-4 py-2 rounded-xl hover:opacity-90 transition cursor-pointer">Buat Kata Sandi</a>
          @endif
        </div>
      </div>
    </div>
  </div>
@endif
