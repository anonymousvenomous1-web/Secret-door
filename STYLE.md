Act as a Principal UI/UX Designer and Senior Frontend Engineer. Build a high-impact, interactive website interface inspired by the **Grand Theft Auto VI (Vice City / Leonida)** aesthetic.

### 1. Visual Identity & Color System

Translate the humid, sun-drenched, neon-noir atmosphere of modern Vice City into a dark-mode-first UI with striking pink and magenta dominance:

- **Canvas Background:** Deep midnight violet (`#0D0714`) and asphalt dark (`#120B1C`) with a subtle, fixed CSS radial-gradient sunset glow at the horizon (`#2B0F3A` bleeding into `#0D0714`).
- **Primary Brand Accent (Vice Pink):** Electric Flamingo (`#FF2A85`) and Hot Magenta (`#FF006E`) for active states, primary CTAs, progress bars, and focus rings.
- **Secondary Sunset Accents:** Warm Tangerine (`#FF7B00`) and Sunset Coral (`#FF5400`) used strictly inside linear gradients (`linear-gradient(135deg, #FF2A85 0%, #FF7B00 100%)`) for hero typography, badges, and active borders.
- **Atmospheric Counter-Accent:** Electric Cyan (`#00F5D4`) used sparingly (5% rule) for system status indicators, telemetry data, and secondary hover states to create chromatic vibration against the pink.
- **Surface Elevation (Tinted Glassmorphism):** Semi-transparent dark plum cards (`rgba(26, 14, 42, 0.72)`) with `backdrop-filter: blur(16px)` and a 1px gradient border (`rgba(255, 42, 133, 0.35)`).

### 2. Typography & Hierarchy

- **Display & Headings:** Bold, condensed, high-impact sans-serif (`Anton`, `Oswald`, or `Bebas Neue`), uppercase, tight tracking (`-0.02em`), featuring subtle vertical sunset gradients or hard offset drop shadows (`4px 4px 0px #FF006E`) reminiscent of classic Rockstar cover art.
- **UI Controls & Navigation:** Wide, geometric, authoritative sans-serif (`Space Grotesk` or `Syne`), uppercase, `font-weight: 700`, letter-spacing `0.12em`.
- **Body & Telemetry Data:** Clean humanist sans-serif (`Plus Jakarta Sans`) paired with `JetBrains Mono` for coordinates, timestamps, prices, and social-feed metrics.

### 3. Signature UI Components & Elements

- **Navigation Bar (HUD Style):** Minimalist top bar resembling an in-game pause menu. Left-aligned stylized monogram logo; center-aligned pill-shaped navigation tabs where the active tab illuminates in `#FF2A85` with a soft neon outer glow (`box-shadow: 0 0 20px rgba(255, 42, 133, 0.5)`); right-aligned live Leonida clock/weather ticker (e.g., `VICE BEACH • 84°F • 11:42 PM`).
- **Hero Section (Postcard & Polaroid Framing):** Asymmetric split layout. Left side features massive stacked display typography with a palm-tree silhouette mask or subtle halftone grain texture overlay (`opacity: 0.04`). Right side features tilted, overlapping media cards with crisp 2px white or hot-pink borders, mimicking Vice City souvenir postcards and leaked social media clips.
- **Buttons & Interactive Controls:**
    - _Primary CTA:_ Sharp, slightly skewed (`transform: skewX(-6deg)`) or hard-edged rectangular button in `#FF2A85` with un-skewed bold white text. On hover, shifts to a pink-to-orange gradient with an immediate `2px` upward translation and hard cyan/pink chromatic shadow.
    - _Secondary CTA:_ Transparent fill, `1.5px solid #FF2A85` border, fills with `rgba(255, 42, 133, 0.15)` on hover.
- **Cards & Containers (Social/Media Feed Style):** Incorporate subtle vertical `9:16` and `16:9` media containers inspired by the GTA VI trailer's "Only in Leonida" social feed—complete with live viewer count badges (`LIVE • 14.2K` in pulsing `#FF006E`), location pins, and interactive reaction tickers.
- **Form Inputs & Sliders:** Dark recessed fields (`#09040E`), bottom-only or crisp 1px borders that ignite into `#FF2A85` on focus, custom pink range sliders with glowing circular thumbs, and retro-modern toggle switches.

### 4. Iconography & Micro-Graphics

- **Icon Style:** Crisp `2px` stroke duotone icons (Lucide or Phosphor style) customized with white primary strokes and `#FF2A85` or `#00F5D4` accent fills.
- **Custom Visual Motifs:**
    - Minimalist geometric vector silhouettes of royal palm fronds, Art Deco Miami Beach hotel rooflines, and radar/minimap crosshairs used as subtle section dividers and corner brackets (`┌ ┐ └ ┘`) around featured media.
    - Subtle SVG film-grain noise overlay across the viewport (`pointer-events: none`) to prevent flat digital gradients and give a humid, cinematic 35mm feel.

### 5. Motion & UX Choreography

- **Transitions:** Snappy, heavy-hitting Rockstar pause-menu physics (`cubic-bezier(0.16, 1, 0.3, 1)`), fast `180ms` hover responses, and staggered card entrances on scroll.
- **Micro-interactions:** Subtle chromatic aberration (1px cyan/magenta text-shadow split) on major heading hovers, and smooth horizontal drag-scrolling for media galleries.

### Technical Execution Requirements

- Build using semantic HTML5, modern CSS (or Tailwind CSS with custom utility classes for neon glows, glassmorphism, and grain overlays), and clean, responsive layout grids.
- Ensure high contrast ratios (WCAG AA compliant body text `#F8F0FC` on dark plum surfaces) so the striking pink aesthetic never sacrifices readability.
- Output the complete, runnable code with placeholder Vice City / Leonida content (e.g., an interactive city guide, nightlife showcase, or media hub).
