# VANTIX MACHINERY Design System (`DESIGN.md`)

## Brand Tokens
- **Primary Navy**: `#0B2545` (`--vx-navy`)
- **Deep Navy**: `#071A33` (`--vx-navy-dark`)
- **Industrial Orange**: `#EC6E1D` (`--vx-orange`) / Hover `#D45D11` (`--vx-orange-hover`)
- **Clinical Surface**: `#F4F7FA` (`--vx-surface`)
- **Border Slate**: `#DCE4EE` (`--vx-border`)
- **Primary Ink**: `#132238` (`--vx-ink`)
- **Muted Slate**: `#47586E` (`--vx-muted`)

## Typography
- **English Display**: `Barlow` (500, 600, 700, 800, self-hosted `.woff2`)
- **English Body**: `Lato` (400, 700, self-hosted `.woff2`)
- **Arabic Display & Body**: `Cairo` (400, 600, 700, 800, self-hosted `.woff2`)
- **Tabular Numerals**: `font-variant-numeric: tabular-nums` on `.vx-num` (phone numbers, spec tables)

## Geometric Motif & Layout
- Signature diagonal wing and orange/navy ribbons (`clip-path: polygon(...)`) on the Home Hero, Subpage Banners, Vision Section, and Customized Solution CTA — mirrored cleanly for `[dir="rtl"]` Arabic pages.
- Single consistent 1.75px stroke technical SVG icon kit (`inc/icons.php`).
- GSAP 3.13 + ScrollTrigger + SplitText motion guarded by `gsap.matchMedia()` `(prefers-reduced-motion: no-preference)` with visible-by-default DOM contract.
