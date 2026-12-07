<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebijakan Privasi - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800">

@include('user.partials.info_nav')

  <!-- ================= KONTEN UTAMA ================= -->
  {{-- Kebijakan Privasi (D-99, formal text D-100): matches what the app really stores.
       Values come from config/legal.php; one still in [brackets] shows in yellow. --}}
  @php
    $legal = fn (string $key) => str_starts_with((string) config("legal.$key"), '[')
        ? new \Illuminate\Support\HtmlString('<span class="legal-blank">'.e(config("legal.$key")).'</span>')
        : config("legal.$key");
  @endphp
  @include('user.partials.legal_styles')
  <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-12" style="min-height:50vh">
    <div class="text-center mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900">Kebijakan Privasi</h1>
      <p class="legal-meta">Berlaku sejak {{ $legal('effective_date') }}</p>
    </div>
    <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 p-6 sm:p-10 legal">

      <p>Kebijakan Privasi ini menjelaskan bagaimana {{ $legal('operator') }} sebagai pengelola BaliHabit mengumpulkan, menggunakan, menyimpan, mengungkapkan, dan melindungi Data Pribadi Pengguna. Kebijakan ini disusun dengan mengacu pada Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi ("UU PDP") dan Peraturan Pemerintah Nomor 17 Tahun 2025 tentang Tata Kelola Penyelenggaraan Sistem Elektronik dalam Pelindungan Anak.</p>
      <p>Mohon membaca Kebijakan Privasi ini dengan saksama sebelum menggunakan Layanan.</p>

      <nav class="legal-toc" aria-label="Daftar isi">
        <strong class="text-slate-700">Daftar Isi</strong>
        <ol>
          <li><a href="#definisi">Definisi</a></li>
          <li><a href="#persetujuan">Ruang Lingkup dan Persetujuan</a></li>
          <li><a href="#data">Data Pribadi yang Dikumpulkan</a></li>
          <li><a href="#anak">Pemrosesan Data Pribadi Anak</a></li>
          <li><a href="#tujuan">Tujuan Pemrosesan</a></li>
          <li><a href="#pengungkapan">Pengungkapan Data Pribadi</a></li>
          <li><a href="#google">Masuk dengan Akun Google</a></li>
          <li><a href="#cookie">Cookie</a></li>
          <li><a href="#keamanan">Keamanan Data Pribadi</a></li>
          <li><a href="#penyimpanan">Penyimpanan dan Penghapusan</a></li>
          <li><a href="#hak">Hak Subjek Data Pribadi</a></li>
          <li><a href="#perubahan">Perubahan Kebijakan Privasi</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ol>
      </nav>

      <h2 id="definisi">1. Definisi</h2>
      <p>Dalam Kebijakan Privasi ini, istilah berikut memiliki arti sebagai berikut:</p>
      <dl>
        <dt>Pengelola atau Kami</dt>
        <dd>{{ $legal('operator') }}, selaku pihak yang menyelenggarakan BaliHabit dan bertindak sebagai pengendali Data Pribadi.</dd>
        <dt>Layanan</dt>
        <dd>Situs web BaliHabit beserta seluruh fitur di dalamnya, yaitu platform pembelajaran cerita rakyat Bali bagi Anak yang digunakan bersama Orang Tua.</dd>
        <dt>Orang Tua atau Anda</dt>
        <dd>Orang tua atau wali sah Anak yang telah berusia paling rendah 18 (delapan belas) tahun dan memiliki Akun.</dd>
        <dt>Anak</dt>
        <dd>Seseorang yang belum berusia 18 (delapan belas) tahun yang profilnya ditambahkan oleh Orang Tua ke dalam Akun.</dd>
        <dt>Akun</dt>
        <dd>Akun yang didaftarkan oleh Orang Tua untuk menggunakan Layanan.</dd>
        <dt>Pengguna</dt>
        <dd>Setiap orang yang mengakses Layanan, termasuk Orang Tua.</dd>
        <dt>Data Pribadi</dt>
        <dd>Setiap data tentang orang perseorangan yang teridentifikasi atau dapat diidentifikasi, sebagaimana dimaksud dalam UU PDP.</dd>
      </dl>

      <h2 id="persetujuan">2. Ruang Lingkup dan Persetujuan</h2>
      <p class="clause"><span class="no">2.1</span><span>Kebijakan Privasi ini berlaku atas seluruh pemrosesan Data Pribadi yang dilakukan melalui Layanan.</span></p>
      <p class="clause"><span class="no">2.2</span><span>Dengan mendaftarkan Akun, Orang Tua menyatakan telah membaca, memahami, dan menyetujui Kebijakan Privasi ini, baik untuk dirinya sendiri maupun atas nama Anak yang berada di bawah pengasuhannya.</span></p>
      <p class="clause"><span class="no">2.3</span><span>Orang Tua dapat menarik kembali persetujuan tersebut sewaktu-waktu sebagaimana diatur dalam Bagian 11.</span></p>

      <h2 id="data">3. Data Pribadi yang Dikumpulkan</h2>
      <p>Kami mengumpulkan Data Pribadi berikut:</p>
      <div class="clause"><span class="no">3.1</span><div><p><strong>Data Akun Orang Tua</strong>, yang meliputi:</p>
        <ol class="alpha">
          <li>nama lengkap dan alamat email;</li>
          <li>keterangan peran sebagai ayah atau ibu;</li>
          <li>nomor WhatsApp, apabila diisi oleh Orang Tua;</li>
          <li>foto profil, apabila diunggah oleh Orang Tua; dan</li>
          <li>kata sandi, yang disimpan dalam bentuk terenkripsi satu arah sehingga tidak dapat dibaca oleh siapa pun, termasuk oleh Kami.</li>
        </ol></div></div>
      <div class="clause"><span class="no">3.2</span><div><p><strong>Data Profil Anak</strong>, yang diisi oleh Orang Tua, meliputi nama, tanggal lahir, jenis kelamin, dan foto apabila diunggah.</p></div></div>
      <div class="clause"><span class="no">3.3</span><div><p><strong>Data Aktivitas Belajar Anak</strong>, yang meliputi cerita yang dibaca beserta jumlah dan waktunya, jawaban pertanyaan refleksi, catatan penyelesaian misi, serta bintang dan lencana yang diperoleh.</p></div></div>
      <div class="clause"><span class="no">3.4</span><div><p><strong>Data Pesan Bantuan</strong>, yang meliputi nama, alamat email, kategori, dan isi pesan yang dikirim melalui halaman Bantuan.</p></div></div>
      <div class="clause"><span class="no">3.5</span><div><p><strong>Data Teknis</strong>, yang meliputi alamat IP, jenis peramban, waktu aktivitas terakhir, dan catatan kesalahan sistem.</p></div></div>
      <p>Kami tidak mengumpulkan data lokasi, data kontak pada perangkat, maupun data keuangan Pengguna.</p>

      <h2 id="anak">4. Pemrosesan Data Pribadi Anak</h2>
      <p class="clause"><span class="no">4.1</span><span>Anak tidak dapat mendaftarkan Akun dan tidak dapat masuk ke Layanan secara mandiri. Profil Anak hanya dapat ditambahkan, diubah, dan dihapus oleh Orang Tua melalui Akunnya.</span></p>
      <p class="clause"><span class="no">4.2</span><span>Sesuai Pasal 25 UU PDP, pemrosesan Data Pribadi Anak dilakukan berdasarkan persetujuan Orang Tua. Dengan menambahkan profil Anak, Orang Tua menyatakan bahwa dirinya adalah orang tua atau wali sah Anak tersebut dan memberikan persetujuan atas pemrosesan Data Pribadi Anak sesuai Kebijakan Privasi ini.</span></p>
      <p class="clause"><span class="no">4.3</span><span>Layanan tidak menyediakan fitur pesan, komentar, atau obrolan antarpengguna, sehingga Anak tidak dapat dihubungi oleh pengguna lain melalui Layanan.</span></p>
      <p class="clause"><span class="no">4.4</span><span>Data Pribadi Anak hanya dapat diakses oleh Orang Tua yang bersangkutan dan administrator Layanan, serta tidak ditampilkan kepada pengguna lain maupun publik.</span></p>
      <p class="clause"><span class="no">4.5</span><span>Kami tidak menggunakan Data Pribadi Anak untuk kepentingan iklan, pemasaran, atau pembuatan profil komersial.</span></p>
      <p class="clause"><span class="no">4.6</span><span>Guru atau tenaga pendidik yang menggunakan Layanan untuk kegiatan pembelajaran di kelas dan menambahkan profil peserta didik ke dalam Akunnya wajib terlebih dahulu memperoleh persetujuan orang tua atau wali peserta didik tersebut, sesuai Ketentuan Layanan.</span></p>

      <h2 id="tujuan">5. Tujuan Pemrosesan</h2>
      <p>Data Pribadi diproses hanya untuk tujuan berikut:</p>
      <ol class="alpha">
        <li>membuat, mengelola, dan mengamankan Akun, termasuk proses masuk melalui email atau akun Google;</li>
        <li>menyediakan cerita, pertanyaan refleksi, dan misi bagi Anak;</li>
        <li>menghitung bintang, memberikan lencana, dan menyajikan laporan perkembangan Anak kepada Orang Tua;</li>
        <li>mengirimkan kode verifikasi (OTP) ke alamat email Orang Tua untuk pemulihan kata sandi, yang berlaku selama 10 (sepuluh) menit;</li>
        <li>mengirimkan pemberitahuan ke alamat email Orang Tua setiap kali Anak memperoleh lencana baru, yang memuat nama Anak dan nama lencana;</li>
        <li>menanggapi pesan bantuan;</li>
        <li>menjaga keamanan Layanan, termasuk membatasi percobaan masuk yang mencurigakan; dan</li>
        <li>memelihara dan mengembangkan Layanan dengan menggunakan data agregat yang tidak mengidentifikasi Orang Tua maupun Anak.</li>
      </ol>

      <h2 id="pengungkapan">6. Pengungkapan Data Pribadi</h2>
      <p class="clause"><span class="no">6.1</span><span>Kami tidak menjual, menyewakan, atau memperdagangkan Data Pribadi kepada pihak mana pun.</span></p>
      <div class="clause"><span class="no">6.2</span><div><p>Data Pribadi hanya dapat diakses atau diungkapkan kepada:</p>
        <ol class="alpha">
          <li>administrator Layanan yang ditunjuk oleh Pengelola, untuk keperluan pengelolaan Akun dan bantuan kepada Pengguna;</li>
          <li>{{ $legal('hosting') }}, selaku penyedia layanan hosting yang menyimpan situs dan basis data Layanan;</li>
          <li>Google LLC, sebatas untuk fitur Masuk dengan Google, pengiriman email kode verifikasi dan pemberitahuan lencana, dan penyajian jenis huruf (Google Fonts) yang menerima alamat IP peramban saat halaman dibuka; dan</li>
          <li>instansi yang berwenang, apabila diwajibkan oleh peraturan perundang-undangan.</li>
        </ol></div></div>
      <p class="clause"><span class="no">6.3</span><span>Pihak sebagaimana dimaksud pada butir 6.2 huruf b dan c hanya memproses Data Pribadi sebatas yang diperlukan untuk menyediakan layanannya kepada Kami.</span></p>
      <p class="clause"><span class="no">6.4</span><span>Pihak sebagaimana dimaksud pada butir 6.2 huruf b dan c dapat memproses Data Pribadi di luar wilayah Republik Indonesia. Dalam hal demikian, Kami memastikan bahwa pemindahan Data Pribadi tersebut dilakukan sesuai Pasal 56 UU PDP, yaitu kepada pihak yang menerapkan tingkat pelindungan Data Pribadi yang setara atau lebih tinggi, atau dengan pengamanan yang memadai. Dengan menyetujui Kebijakan Privasi ini, Orang Tua juga menyetujui pemindahan tersebut.</span></p>

      <h2 id="google">7. Masuk dengan Akun Google</h2>
      <p class="clause"><span class="no">7.1</span><span>Apabila Orang Tua memilih masuk dengan akun Google, Kami hanya menerima nama dan alamat email dari akun Google tersebut. Data ini digunakan semata-mata untuk membuat Akun atau masuk ke Akun dengan alamat email yang sama.</span></p>
      <p class="clause"><span class="no">7.2</span><span>Kami tidak mengakses Gmail, kontak, Google Drive, maupun data Google lainnya.</span></p>
      <p class="clause"><span class="no">7.3</span><span>Penggunaan informasi yang diterima dari Google tunduk pada <a href="https://developers.google.com/terms/api-services-user-data-policy" target="_blank" rel="noopener">Kebijakan Data Pengguna Layanan API Google</a>, termasuk persyaratan Penggunaan Terbatas (<em>Limited Use</em>).</span></p>

      <h2 id="cookie">8. Cookie</h2>
      <p class="clause"><span class="no">8.1</span><span>Layanan hanya menggunakan cookie yang diperlukan agar Layanan dapat berfungsi, yaitu cookie sesi untuk mempertahankan status masuk, cookie keamanan untuk mencegah pemalsuan formulir, dan cookie "Ingat saya" yang hanya digunakan apabila Orang Tua memilih opsi tersebut saat masuk.</span></p>
      <p class="clause"><span class="no">8.2</span><span>Layanan tidak menggunakan cookie iklan maupun cookie pelacak dari pihak ketiga.</span></p>

      <h2 id="keamanan">9. Keamanan Data Pribadi</h2>
      <p class="clause"><span class="no">9.1</span><span>Kami menerapkan langkah pengamanan yang wajar, antara lain enkripsi kata sandi, koneksi terenkripsi (HTTPS), pembatasan akses halaman administrator, serta pembatasan jumlah percobaan masuk dan permintaan kode verifikasi.</span></p>
      <p class="clause"><span class="no">9.2</span><span>Apabila terjadi kegagalan pelindungan Data Pribadi, Kami akan menyampaikan pemberitahuan tertulis kepada Pengguna yang terdampak dan kepada lembaga yang berwenang paling lambat 3 x 24 (tiga kali dua puluh empat) jam, sesuai Pasal 46 UU PDP.</span></p>

      <h2 id="penyimpanan">10. Penyimpanan dan Penghapusan</h2>
      <p class="clause"><span class="no">10.1</span><span>Data Akun, Data Profil Anak, dan Data Aktivitas Belajar Anak disimpan selama Akun masih terdaftar.</span></p>
      <p class="clause"><span class="no">10.2</span><span>Penghapusan profil Anak oleh Orang Tua melalui halaman Edit Anak bersifat penonaktifan. Profil tersebut tidak lagi ditampilkan pada Akun, namun Data Profil Anak dan Data Aktivitas Belajar Anak tetap tersimpan sehingga dapat diaktifkan kembali oleh administrator atas permintaan Orang Tua.</span></p>
      <p class="clause"><span class="no">10.3</span><span>Orang Tua dapat mengajukan permintaan penghapusan Akun beserta seluruh profil Anak secara permanen melalui kontak pada Bagian 13. Permintaan tersebut akan diproses paling lambat 7 (tujuh) hari sejak permintaan diterima.</span></p>
      <p class="clause"><span class="no">10.4</span><span>Data Pesan Bantuan disimpan sampai dihapus oleh administrator.</span></p>

      <h2 id="hak">11. Hak Subjek Data Pribadi</h2>
      <p>Sesuai UU PDP, Orang Tua, untuk dirinya sendiri maupun selaku orang tua atau wali Anak, berhak untuk:</p>
      <ol class="alpha">
        <li>memperoleh informasi mengenai Data Pribadi yang diproses dan tujuan pemrosesannya;</li>
        <li>mengakses dan memperbaiki Data Pribadi, sebagian besar secara langsung melalui halaman Edit Profil dan Edit Anak;</li>
        <li>memperoleh salinan Data Pribadi;</li>
        <li>meminta penghapusan Data Pribadi;</li>
        <li>menarik kembali persetujuan pemrosesan Data Pribadi, dengan akibat Akun atau profil Anak yang bersangkutan tidak dapat digunakan lagi; dan</li>
        <li>mengajukan keberatan atas pemrosesan Data Pribadi.</li>
      </ol>
      <p>Permintaan pelaksanaan hak tersebut dapat diajukan melalui kontak pada Bagian 13. Kami dapat meminta verifikasi identitas sebelum memproses permintaan.</p>

      <h2 id="perubahan">12. Perubahan Kebijakan Privasi</h2>
      <p>Kami dapat mengubah Kebijakan Privasi ini dari waktu ke waktu. Setiap perubahan akan dimuat pada halaman ini dengan tanggal berlaku yang baru. Untuk perubahan yang bersifat material, Kami akan menyampaikan pemberitahuan melalui email atau Layanan sebelum perubahan berlaku.</p>

      <h2 id="kontak">13. Kontak</h2>
      <p>Pertanyaan, permintaan, atau keluhan terkait Kebijakan Privasi ini dapat disampaikan kepada:</p>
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