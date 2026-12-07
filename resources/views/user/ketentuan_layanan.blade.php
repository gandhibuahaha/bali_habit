<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ketentuan Layanan - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800">

@include('user.partials.info_nav')

  <!-- ================= KONTEN UTAMA ================= -->
  {{-- Ketentuan Layanan (D-99, formal text D-100): matches how the app really works.
       Values come from config/legal.php; one still in [brackets] shows in yellow. --}}
  @php
    $legal = fn (string $key) => str_starts_with((string) config("legal.$key"), '[')
        ? new \Illuminate\Support\HtmlString('<span class="legal-blank">'.e(config("legal.$key")).'</span>')
        : config("legal.$key");
  @endphp
  @include('user.partials.legal_styles')
  <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-12" style="min-height:50vh">
    <div class="text-center mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900">Ketentuan Layanan</h1>
      <p class="legal-meta">Berlaku sejak {{ $legal('effective_date') }}</p>
    </div>
    <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 p-6 sm:p-10 legal">

      <p>Ketentuan Layanan ini merupakan perjanjian yang sah antara {{ $legal('operator') }} selaku pengelola BaliHabit dan setiap Orang Tua yang menggunakan Layanan. Mohon membaca Ketentuan Layanan ini dengan saksama sebelum mendaftarkan Akun atau menggunakan Layanan.</p>

      <nav class="legal-toc" aria-label="Daftar isi">
        <strong class="text-slate-700">Daftar Isi</strong>
        <ol>
          <li><a href="#definisi">Definisi</a></li>
          <li><a href="#persetujuan">Persetujuan atas Ketentuan</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#akun">Akun</a></li>
          <li><a href="#anak">Penggunaan Layanan oleh Anak</a></li>
          <li><a href="#bintang">Bintang dan Lencana</a></li>
          <li><a href="#hki">Hak Kekayaan Intelektual</a></li>
          <li><a href="#konten-pengguna">Konten Pengguna</a></li>
          <li><a href="#larangan">Larangan</a></li>
          <li><a href="#ketersediaan">Ketersediaan dan Perubahan Layanan</a></li>
          <li><a href="#tanggung-jawab">Batasan Tanggung Jawab</a></li>
          <li><a href="#pengakhiran">Penangguhan dan Pengakhiran</a></li>
          <li><a href="#hukum">Hukum yang Berlaku dan Penyelesaian Sengketa</a></li>
          <li><a href="#perubahan">Perubahan Ketentuan Layanan</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ol>
      </nav>

      <h2 id="definisi">1. Definisi</h2>
      <p>Istilah yang digunakan dalam Ketentuan Layanan ini memiliki arti yang sama dengan istilah dalam <a href="{{ route('privacy') }}">Kebijakan Privasi</a>, yaitu Pengelola atau Kami, Layanan, Orang Tua atau Anda, Anak, Akun, Pengguna, dan Data Pribadi. Selain itu:</p>
      <dl>
        <dt>Konten</dt>
        <dd>Seluruh cerita, terjemahan, ilustrasi, rekaman audio, pertanyaan refleksi, misi, lencana, desain, logo, dan materi lain yang tersedia dalam Layanan.</dd>
        <dt>Konten Pengguna</dt>
        <dd>Foto, jawaban refleksi, catatan misi, pesan bantuan, dan data lain yang diunggah atau dimasukkan oleh Orang Tua ke dalam Layanan.</dd>
        <dt>Pendidik</dt>
        <dd>Guru atau tenaga pendidik yang menggunakan Layanan untuk kegiatan pembelajaran sebagaimana dimaksud pada butir 7.4. Ketentuan bagi Orang Tua dalam Ketentuan Layanan ini berlaku pula bagi Pendidik yang memiliki Akun.</dd>
      </dl>

      <h2 id="persetujuan">2. Persetujuan atas Ketentuan</h2>
      <p class="clause"><span class="no">2.1</span><span>Dengan mendaftarkan Akun, masuk ke Layanan, atau menggunakan Layanan, Orang Tua menyatakan telah membaca, memahami, dan menyetujui Ketentuan Layanan ini serta <a href="{{ route('privacy') }}">Kebijakan Privasi</a>.</span></p>
      <p class="clause"><span class="no">2.2</span><span>Apabila Orang Tua tidak menyetujui sebagian atau seluruh Ketentuan Layanan ini, Orang Tua wajib menghentikan penggunaan Layanan.</span></p>

      <h2 id="layanan">3. Layanan</h2>
      <div class="clause"><span class="no">3.1</span><div><p>Layanan merupakan platform pembelajaran yang bertujuan mengenalkan nilai kebaikan dan budaya Bali kepada Anak, yang meliputi:</p>
        <ol class="alpha">
          <li>cerita rakyat Bali dalam Bahasa Bali, Bahasa Indonesia, dan Bahasa Inggris, disertai ilustrasi dan audio;</li>
          <li>pertanyaan refleksi atas cerita yang telah dibaca;</li>
          <li>misi kebiasaan baik yang dilaksanakan Anak dalam kehidupan sehari-hari dan dicatat oleh Orang Tua; dan</li>
          <li>bintang, lencana, serta laporan perkembangan Anak bagi Orang Tua.</li>
        </ol></div></div>
      <p class="clause"><span class="no">3.2</span><span>Layanan disediakan {{ $legal('pricing') }}. Apabila di kemudian hari tersedia fitur berbayar, Kami akan menyampaikan harga dan ketentuannya terlebih dahulu, dan Orang Tua berhak untuk tidak menggunakan fitur tersebut.</span></p>

      <h2 id="akun">4. Akun</h2>
      <p class="clause"><span class="no">4.1</span><span>Akun hanya dapat didaftarkan oleh orang tua atau wali sah Anak, atau oleh Pendidik, yang telah berusia paling rendah 18 (delapan belas) tahun.</span></p>
      <p class="clause"><span class="no">4.2</span><span>Orang Tua wajib memberikan data yang benar dan terkini serta memperbaruinya melalui halaman Edit Profil apabila terdapat perubahan.</span></p>
      <p class="clause"><span class="no">4.3</span><span>Orang Tua bertanggung jawab menjaga kerahasiaan kata sandi Akun, serta keamanan akun Google apabila menggunakan fitur Masuk dengan Google. Seluruh aktivitas yang dilakukan melalui Akun menjadi tanggung jawab Orang Tua.</span></p>
      <p class="clause"><span class="no">4.4</span><span>Orang Tua wajib segera memberitahukan Kami apabila mengetahui atau menduga adanya penggunaan Akun tanpa izin.</span></p>

      <h2 id="anak">5. Penggunaan Layanan oleh Anak</h2>
      <p class="clause"><span class="no">5.1</span><span>Anak tidak dapat mendaftarkan Akun. Anak hanya dapat menggunakan Layanan melalui Akun Orang Tua dan dengan pendampingan Orang Tua.</span></p>
      <p class="clause"><span class="no">5.2</span><span>Orang Tua hanya dapat menambahkan profil Anak yang berada di bawah pengasuhannya sebagai orang tua atau wali sah, dan bertanggung jawab penuh atas penggunaan Layanan oleh Anak.</span></p>
      <p class="clause"><span class="no">5.3</span><span>Layanan dirancang untuk Anak berusia sekitar 2 (dua) sampai dengan 9 (sembilan) tahun. Orang Tua disarankan mengatur waktu penggunaan layar sesuai dengan usia Anak.</span></p>
      <p class="clause"><span class="no">5.4</span><span>Misi merupakan kegiatan di luar Layanan. Orang Tua wajib memastikan bahwa Anak melaksanakan misi secara aman dan di bawah pengawasan Orang Tua.</span></p>

      <h2 id="bintang">6. Bintang dan Lencana</h2>
      <p class="clause"><span class="no">6.1</span><span>Bintang diberikan atas misi yang dicatat telah dilaksanakan, dan lencana diberikan apabila jumlah bintang Anak mencapai batas yang ditentukan.</span></p>
      <p class="clause"><span class="no">6.2</span><span>Bintang dan lencana merupakan bentuk apresiasi dalam proses belajar, <strong>tidak memiliki nilai uang</strong>, dan tidak dapat ditukarkan, diperjualbelikan, atau dialihkan kepada Anak lain.</span></p>
      <p class="clause"><span class="no">6.3</span><span>Kami berhak mengubah ketentuan pemberian bintang dan lencana. Perubahan tersebut dapat mengakibatkan lencana yang telah diperoleh ditarik kembali apabila syaratnya tidak lagi terpenuhi.</span></p>
      <p class="clause"><span class="no">6.4</span><span>Orang Tua wajib mencatat pelaksanaan misi secara jujur agar laporan perkembangan Anak mencerminkan keadaan yang sebenarnya.</span></p>

      <h2 id="hki">7. Hak Kekayaan Intelektual</h2>
      <p class="clause"><span class="no">7.1</span><span>Cerita rakyat Bali merupakan warisan budaya bersama. Namun, naskah, terjemahan, ilustrasi, rekaman audio, desain, logo, dan Konten lain dalam Layanan merupakan milik Pengelola dan dilindungi oleh peraturan perundang-undangan di bidang hak cipta.</span></p>
      <p class="clause"><span class="no">7.2</span><span>Kami memberikan kepada Orang Tua hak terbatas, tidak eksklusif, dan tidak dapat dialihkan untuk menggunakan Konten di dalam Layanan bagi keperluan pribadi dan nonkomersial bersama Anak.</span></p>
      <p class="clause"><span class="no">7.3</span><span>Kecuali sebagaimana diatur pada butir 7.4, Orang Tua dilarang menyalin, mengunduh secara massal, mengubah, mendistribusikan, mempertunjukkan kepada publik, atau memperjualbelikan Konten tanpa persetujuan tertulis dari Pengelola.</span></p>
      <div class="clause"><span class="no">7.4</span><div><p>Pendidik diperkenankan menampilkan dan membacakan Konten kepada peserta didik di dalam kelas atau kegiatan pembelajaran lain pada satuan pendidikan, tanpa memerlukan persetujuan tertulis dari Pengelola, dengan ketentuan:</p>
        <ol class="alpha">
          <li>penggunaan bersifat nonkomersial dan tidak dipungut biaya dari peserta didik;</li>
          <li>Konten ditampilkan langsung melalui Layanan, tidak disalin, diunduh, atau diubah;</li>
          <li>BaliHabit disebutkan sebagai sumber Konten;</li>
          <li>Konten tidak disebarluaskan di luar kegiatan pembelajaran tersebut, termasuk melalui media sosial; dan</li>
          <li>Pendidik tidak menambahkan profil peserta didik ke dalam Akun tanpa persetujuan orang tua atau wali peserta didik yang bersangkutan.</li>
        </ol></div></div>

      <h2 id="konten-pengguna">8. Konten Pengguna</h2>
      <p class="clause"><span class="no">8.1</span><span>Konten Pengguna tetap menjadi milik Orang Tua. Orang Tua memberikan izin kepada Kami untuk menyimpan dan memproses Konten Pengguna semata-mata untuk menyelenggarakan Layanan sesuai <a href="{{ route('privacy') }}">Kebijakan Privasi</a>.</span></p>
      <p class="clause"><span class="no">8.2</span><span>Orang Tua hanya dapat mengunggah foto dirinya sendiri atau Anak yang berada di bawah pengasuhannya. Foto yang diunggah tidak boleh memuat unsur yang tidak pantas, melanggar hak pihak lain, atau menampilkan informasi pribadi lain seperti alamat rumah atau identitas sekolah Anak.</span></p>

      <h2 id="larangan">9. Larangan</h2>
      <p>Dalam menggunakan Layanan, Orang Tua dilarang:</p>
      <ol class="alpha">
        <li>menggunakan Akun milik orang lain atau mengaku sebagai orang lain;</li>
        <li>mengakses, atau mencoba mengakses, halaman administrator maupun bagian Layanan lain yang tidak diperuntukkan baginya;</li>
        <li>mengganggu, merusak, atau membebani sistem Layanan dengan cara apa pun;</li>
        <li>menggunakan program otomatis untuk mengambil data atau Konten dari Layanan;</li>
        <li>mengirimkan pesan yang memuat ancaman, ujaran kebencian, atau konten yang tidak pantas; dan</li>
        <li>menggunakan Layanan untuk tujuan yang bertentangan dengan peraturan perundang-undangan Republik Indonesia.</li>
      </ol>

      <h2 id="ketersediaan">10. Ketersediaan dan Perubahan Layanan</h2>
      <p class="clause"><span class="no">10.1</span><span>Kami berupaya agar Layanan dapat diakses setiap saat, namun Layanan dapat terhenti sementara karena pemeliharaan, gangguan teknis, atau keadaan di luar kendali Kami.</span></p>
      <p class="clause"><span class="no">10.2</span><span>Kami berhak menambah, mengubah, atau menghentikan Konten maupun fitur Layanan sewaktu-waktu.</span></p>
      <p class="clause"><span class="no">10.3</span><span>Apabila Layanan akan dihentikan secara keseluruhan, Kami akan menyampaikan pemberitahuan kepada Orang Tua terlebih dahulu dan memberikan kesempatan untuk meminta salinan Data Pribadi.</span></p>

      <h2 id="tanggung-jawab">11. Batasan Tanggung Jawab</h2>
      <p class="clause"><span class="no">11.1</span><span>Layanan merupakan sarana pendukung pembelajaran dan bukan pengganti pendidikan formal, konsultasi tumbuh kembang anak, maupun nasihat profesional.</span></p>
      <p class="clause"><span class="no">11.2</span><span>Sepanjang diizinkan oleh peraturan perundang-undangan, Kami tidak bertanggung jawab atas kerugian tidak langsung yang timbul dari penggunaan Layanan, termasuk akibat terhentinya Layanan atau kelalaian Orang Tua dalam menjaga kerahasiaan kata sandi.</span></p>
      <p class="clause"><span class="no">11.3</span><span>Ketentuan pada Bagian ini tidak mengurangi hak Orang Tua sebagai konsumen menurut peraturan perundang-undangan yang berlaku.</span></p>

      <h2 id="pengakhiran">12. Penangguhan dan Pengakhiran</h2>
      <p class="clause"><span class="no">12.1</span><span>Orang Tua dapat berhenti menggunakan Layanan sewaktu-waktu dan mengajukan permintaan penghapusan Akun melalui kontak pada Bagian 15. Permintaan tersebut akan diproses paling lambat 7 (tujuh) hari sejak diterima, sebagaimana diatur dalam Kebijakan Privasi.</span></p>
      <p class="clause"><span class="no">12.2</span><span>Kami berhak menangguhkan atau menutup Akun yang melanggar Ketentuan Layanan ini, khususnya pelanggaran yang membahayakan Anak atau keamanan Layanan. Sepanjang memungkinkan, Kami akan memberitahukan alasan penangguhan atau penutupan tersebut terlebih dahulu.</span></p>

      <h2 id="hukum">13. Hukum yang Berlaku dan Penyelesaian Sengketa</h2>
      <p class="clause"><span class="no">13.1</span><span>Ketentuan Layanan ini tunduk pada dan ditafsirkan berdasarkan hukum Republik Indonesia.</span></p>
      <p class="clause"><span class="no">13.2</span><span>Setiap perselisihan yang timbul sehubungan dengan Layanan akan diselesaikan terlebih dahulu secara musyawarah untuk mufakat. Apabila dalam waktu 30 (tiga puluh) hari musyawarah tidak mencapai kesepakatan, perselisihan akan diselesaikan melalui {{ $legal('court') }}.</span></p>

      <h2 id="perubahan">14. Perubahan Ketentuan Layanan</h2>
      <p>Kami dapat mengubah Ketentuan Layanan ini dari waktu ke waktu. Setiap perubahan akan dimuat pada halaman ini dengan tanggal berlaku yang baru. Untuk perubahan yang bersifat material, Kami akan menyampaikan pemberitahuan melalui email atau Layanan sebelum perubahan berlaku. Penggunaan Layanan setelah tanggal berlaku perubahan merupakan bentuk persetujuan Orang Tua atas Ketentuan Layanan yang telah diubah.</p>

      <h2 id="kontak">15. Kontak</h2>
      <p>Pertanyaan terkait Ketentuan Layanan ini dapat disampaikan kepada:</p>
      <p><strong>{{ $legal('operator') }}</strong><br>Email: <strong>{{ $legal('contact_email') }}</strong><br>atau melalui halaman <a href="{{ url('/halaman-bantuan') }}">Bantuan Ayah &amp; Bunda</a>.</p>
    </div>
  </main>

<!-- ================= FOOTER UTAMA ================= -->
  <footer class="bg-slate-50 pt-10 pb-16 mt-auto border-t border-gray-100">
    <div class="max-w-md mx-auto px-4 text-center flex flex-col items-center gap-3">

      <p class="text-[#1F2937] font-bold text-sm tracking-tight">
        BaliHabit <span class="text-slate-300 font-normal mx-1.5">•</span> <span class="font-semibold text-slate-500">© 2026</span>
      </p>

      <div class="flex flex-wrap justify-center items-center gap-2 text-xs font-bold text-[#10B981]">
        <a href="{{ route('privacy') }}" class="hover:underline transition">Kebijakan Privasi</a>
        <span class="text-slate-300">•</span>
        <a href="{{ route('terms') }}" class="hover:underline transition">Ketentuan Layanan</a>
      </div>

      <div class="flex flex-wrap justify-center items-center gap-2 text-xs font-bold text-[#10B981]">
        <a href="{{ url('/halaman-bantuan') }}" class="hover:underline transition">Bantuan Ayah & Bunda</a>
        @guest
        <span class="text-slate-300">•</span>
        <a href="{{ url('/admin/login') }}" class="hover:underline transition">Masuk sebagai Admin</a>
        @endguest
      </div>

    </div>
  </footer>

  @include('user.partials.info_menus')

  <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>