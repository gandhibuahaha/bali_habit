{{--
  A badge's medal (D-94): the flat game-style medal from App\Support\BadgeIcons::medal().
  Usage: <x-badge-icon :icon="$badge->icon" :size="48" class="mb-3" />
         <x-badge-icon :icon="$badge->icon" :size="48" locked />   (not earned yet: grey + lock)
  - size: width in pixels (the medal works out its rings and icon from it).
  - class: extra classes for spacing or animations, e.g. "mb-3".
  No icon (or an unknown one) shows the star. Colours are inline styles because the CSS
  file is prebuilt; the shine and sparkle animations come from the small style below,
  added once per page, and stop for people who ask their device for less motion.
--}}
@props(['icon' => null, 'size' => 48, 'locked' => false, 'animated' => true])
@once
  <style>
    .bh-sweep { animation: bh-sweep 3.6s ease-in-out infinite; }
    .bh-sparkle { animation: bh-twinkle 1.8s ease-in-out infinite; }
    @keyframes bh-sweep { 0%, 55% { left: -70%; } 85%, 100% { left: 130%; } }
    @keyframes bh-twinkle { 0%, 100% { opacity: .35; transform: scale(.7) rotate(0deg); } 50% { opacity: 1; transform: scale(1) rotate(20deg); } }
    @media (prefers-reduced-motion: reduce) { .bh-sweep, .bh-sparkle { animation: none; } }
  </style>
@endonce
{!! \App\Support\BadgeIcons::medal($icon, (int) $size, (bool) $locked, (bool) $animated, (string) $attributes->get('class', '')) !!}
