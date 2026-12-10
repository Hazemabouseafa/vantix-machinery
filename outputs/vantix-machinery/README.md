# VANTIX Machinery — WordPress theme

A custom, responsive one-page theme for VANTIX Machinery. It uses the company profile for its positioning and service descriptions, and the supplied brand reference for the navy/orange palette. The theme uses the supplied contact email and WhatsApp number, and leaves the unverified street address out.

## Install

1. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
2. Upload `vantix-machinery.zip` and activate the theme.
3. Open the site homepage. The theme's `front-page.php` supplies the landing page automatically.
4. Optionally assign a menu under **Appearance → Menus → Manage Locations**. Without a custom menu, the default section links appear.

## Motion

The theme self-hosts the Manrope variable font and loads GSAP, ScrollTrigger and Lenis from their public CDNs. GSAP stages the hero headline by line, reveals selected headings word by word on scroll, advances the process timeline and gradually emphasizes selected copy. Lenis synchronizes with GSAP and smooths anchor and wheel navigation. Reduced-motion settings disable motion. All content remains visible if JavaScript or a CDN is unavailable.

## Customize

Update section copy and category descriptions in `front-page.php`; adjust the system in `style.css`. The hero's inline technical schematic is in `front-page.php`, with its scroll draw behavior in `assets/js/motion.js`. The contact email is `sales@vantixmachinery.com`; the WhatsApp button links to `+201001234567`.

The company profile describes VANTIX's mission, vision, values, offering, target industries and approach. All performance or service-level numbers are intentionally omitted because none were supplied.
