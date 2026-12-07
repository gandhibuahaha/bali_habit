{{-- Text styles for Kebijakan Privasi and Ketentuan Layanan (D-99). Written as plain CSS
     because output.css is prebuilt and has no "prose" styles. `.legal-blank` marks a value
     from config/legal.php that the team hasn't filled in yet. --}}
<style>
  .legal { color: #334155; font-size: 15px; line-height: 1.75; }
  .legal h2 { color: #1F2937; font-size: 19px; font-weight: 800; margin: 2.25rem 0 .75rem; scroll-margin-top: 6rem; letter-spacing: -0.01em; }
  .legal h2:first-of-type { margin-top: 0; }
  .legal h3 { color: #1F2937; font-size: 15px; font-weight: 800; margin: 1.25rem 0 .4rem; }
  .legal p { margin: 0 0 .9rem; }
  .legal ul, .legal ol { margin: 0 0 1rem; padding-left: 1.3rem; }
  .legal ul { list-style: disc; }
  .legal ol { list-style: decimal; }
  .legal li { margin: .3rem 0; }
  .legal li::marker { color: #10B981; }
  .legal strong { color: #1F2937; }
  .legal a { color: #10B981; font-weight: 700; }
  .legal a:hover { text-decoration: underline; }
  .legal-toc { background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 1.25rem; padding: 1rem 1.25rem; margin-bottom: 2rem; font-size: 14px; }
  .legal-toc ol { margin: .4rem 0 0; columns: 2; column-gap: 1.5rem; }
  .legal-toc a { font-weight: 600; color: #475569; }
  @media (max-width: 640px) { .legal-toc ol { columns: 1; } }
  .legal .clause { display: flex; gap: .75rem; margin: 0 0 .7rem; }
  .legal .clause > .no { flex: none; min-width: 2.2rem; font-weight: 700; color: #1F2937; }
  .legal .clause > div > p:last-child, .legal .clause > div > ol:last-child { margin-bottom: 0; }
  .legal ol.alpha { list-style: lower-alpha; margin-top: .4rem; }
  .legal dl { margin: 0 0 1rem; }
  .legal dt { font-weight: 800; color: #1F2937; }
  .legal dd { margin: 0 0 .6rem; }
  .legal-meta { text-align: center; font-size: 13px; color: #64748B; margin-top: .5rem; }
  .legal-blank { background: #FEF08A; color: #713F12; border-radius: .35rem; padding: 0 .3rem; font-weight: 700; }
</style>
