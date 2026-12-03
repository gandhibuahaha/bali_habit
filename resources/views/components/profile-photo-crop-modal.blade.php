<style>
  #profilePhotoCropModal[hidden] { display: none !important; }
  #profilePhotoCropFrame {
    position: absolute;
    width: 88%;
    aspect-ratio: 1 / 1;
    left: 6%;
    top: 6%;
    border: 2px solid rgba(255,255,255,.95);
    border-radius: 50%;
    box-shadow: 0 0 0 100vmax rgba(15,23,42,.58);
    pointer-events: none;
  }
  #profilePhotoCropCanvas { display:block; width:100%; height:100%; touch-action:none; }
</style>

<div id="profilePhotoCropModal" class="hidden fixed inset-0 z-[60] items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="profilePhotoCropTitle">
  <button id="profilePhotoCropBackdrop" type="button" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm cursor-default" aria-label="Tutup crop foto"></button>

  <section class="relative z-10 w-full max-w-md rounded-[2rem] bg-white p-5 sm:p-6 shadow-2xl">
    <div class="flex items-start justify-between gap-4 mb-5">
      <div>
        <h2 id="profilePhotoCropTitle" class="text-lg sm:text-xl font-extrabold text-[#1F2937]">Sesuaikan Foto Profil</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Geser foto dan atur ukurannya agar pas di dalam lingkaran.</p>
      </div>
      <button id="profilePhotoCropClose" type="button" class="w-9 h-9 flex-shrink-0 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 transition flex items-center justify-center" aria-label="Tutup">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>

    <div id="profilePhotoCropViewport" class="relative mx-auto w-full overflow-hidden rounded-2xl bg-slate-100 border border-slate-200" style="max-width:320px; aspect-ratio:1 / 1;">
      <canvas id="profilePhotoCropCanvas" aria-label="Geser foto untuk menyesuaikan crop"></canvas>
      <div id="profilePhotoCropFrame"></div>
    </div>

    <div class="mt-5">
      <div class="flex items-center justify-between mb-2">
        <label for="profilePhotoCropZoom" class="text-xs font-bold text-slate-600">Perbesar / Perkecil</label>
        <span class="text-[11px] text-slate-400">Geser foto untuk mengatur posisi</span>
      </div>
      <input id="profilePhotoCropZoom" type="range" min="1" max="3" step="0.01" value="1" class="w-full cursor-pointer" style="accent-color:#10B981">
    </div>

    <p id="profilePhotoCropError" class="hidden text-xs text-red-500 font-semibold mt-3" role="alert"></p>

    <div class="flex gap-3 mt-6">
      <button id="profilePhotoCropCancel" type="button" class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Batal</button>
      <button id="profilePhotoCropApply" type="button" class="flex-1 rounded-xl bg-[#10B981] px-4 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-[#059669] transition">Gunakan Foto</button>
    </div>
  </section>
</div>
