---
version: alpha
name: Robin Sharma
description: A minimalist, high-contrast personal brand system with cinematic hero imagery and aspirational editorial typography.
colors:
  primary: "#ff7d1f"
  secondary: "#404040"
  tertiary: "#a7a7a7"
  neutral: "#e0e0e0"
  surface: "#ffffff"
  on-surface: "#333333"
  background: "#ffffff"
  error: "#040404"
typography:
  headline-display:
    fontFamily: Stolzl
    fontSize: 72px
    fontWeight: 400
    lineHeight: 1.05
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Stolzl
    fontSize: 56px
    fontWeight: 400
    lineHeight: 1.08
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Stolzl
    fontSize: 28px
    fontWeight: 400
    lineHeight: 34px
    letterSpacing: 5.5px
  headline-sm:
    fontFamily: Stolzl
    fontSize: 22px
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: 0.08em
  body-lg:
    fontFamily: Stolzl
    fontSize: 18px
    fontWeight: 300
    lineHeight: 27px
    letterSpacing: 0px
  body-md:
    fontFamily: Stolzl
    fontSize: 16px
    fontWeight: 300
    lineHeight: 1.6
    letterSpacing: 0px
  body-sm:
    fontFamily: Stolzl
    fontSize: 14px
    fontWeight: 300
    lineHeight: 1.6
    letterSpacing: 0px
  label-lg:
    fontFamily: Stolzl
    fontSize: 18px
    fontWeight: 400
    lineHeight: 27px
    letterSpacing: 0px
  label-md:
    fontFamily: Stolzl
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: 0.08em
  label-sm:
    fontFamily: Stolzl
    fontSize: 12px
    fontWeight: 400
    lineHeight: 1.3
    letterSpacing: 0.1em
rounded:
  none: 0px
  sm: 2px
  md: 4px
  lg: 8px
  xl: 12px
  full: 9999px
spacing:
  xs: 10px
  sm: 18px
  md: 50px
  lg: 150px
  xl: 176px
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: 12px 22px
  button-primary-hover:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.surface}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: 12px 22px
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: 12px 22px
  button-link:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.label-md}"
    rounded: "{rounded.none}"
    padding: 0px
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    rounded: "{rounded.md}"
    padding: 24px
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.body-md}"
    rounded: "{rounded.md}"
    padding: 14px 16px
---
# Robin Sharma

## Overview
Robin Sharma’s visual language feels aspirational, polished, and deliberately restrained. It combines a luxury-editorial header treatment with cinematic, high-emotion hero imagery to speak to ambitious professionals, founders, and self-improvement readers. The experience is spacious rather than dense, with a calm white navigation shell framing dramatic content below.

## Colors
- **Primary (#ff7d1f):** A vivid orange accent used sparingly for calls to action and moments that need energy, optimism, or momentum.
- **Secondary (#404040):** A strong charcoal used for secondary text, structure, and darker supporting UI elements when pure black would feel too severe.
- **Tertiary (#a7a7a7):** A soft mid-gray for subdued hierarchy, divider-adjacent content, and less prominent supporting text.
- **Neutral (#e0e0e0):** A light silver used for borders, faint rules, and quiet separation between header regions.
- **Surface (#ffffff):** Clean white used for the page shell, navigation, and any card-like surfaces.
- **On-surface (#333333):** The primary reading color for body text and UI labels on white backgrounds.
- **Error (#040404):** Near-black taken from the logo/ink family; use for the deepest contrast moments and the darkest brand expression, not as a literal error red.

## Typography
The system is built around Stolzl, a geometric sans-serif with a modern, premium feel. Headlines are clean and confident, with a large hero style that favors reduced weight and strong presence over decorative treatment. The observed section heading style uses wide tracking and an all-caps feel, which should be preserved for navigation and labels to keep the brand crisp and composed.

Body copy uses the same family but in lighter weights, creating an elegant contrast with the bold hero messaging. Labels and nav items should stay compact, uppercase, and slightly letter-spaced for a refined editorial cadence. Avoid mixing in overly expressive fonts; consistency and restraint are essential to the brand voice.

## Layout & Spacing
The layout is centered and horizontally balanced, with a wide full-bleed hero image beneath a clean top navigation bar. Content containers feel broadly centered rather than tightly grid-constrained, and the navigation is arranged in a single row with generous separation between items. Spacing follows a spacious rhythm: small gaps for nav dividers and text relationships, then much larger section-level breathing room for the hero and main content.

Use the spacing scale as a clear progression from compact UI spacing to major page-scale separation. The overall page should feel open, with strong vertical clearance and minimal clutter. Section padding should err on the generous side so the imagery and typography can carry the experience.

## Elevation & Depth
The interface is intentionally flat at the UI layer, relying on contrast and spacing instead of shadows. The main depth comes from the hero photography/video treatment, which creates atmosphere, scale, and emotional weight. Thin rules, subtle separators, and tonal contrast are used to define structure without introducing heavy layering.

Because the brand is minimal, avoid pronounced elevation systems, raised cards, or glossy effects. If a component needs emphasis, prefer stronger contrast, cleaner alignment, or a bordered surface over shadow.

## Shapes
The shape language is disciplined and architectural. Corners are mostly square to softly rounded, with only modest rounding on inputs or cards and a fully rounded treatment reserved for pill buttons. This creates a premium, contemporary feel without drifting into playful softness.

Use `rounded.none` for structural elements, `rounded.md` for contained surfaces, and `rounded.full` for call-to-action pills. Overall, shapes should feel precise and restrained.

## Components
Buttons should feel elegant and minimal. Primary buttons use `button-primary` with the orange `colors.primary` fill, white text, pill rounding, and compact horizontal padding; hover states can shift to a darker neutral like `button-primary-hover`. Secondary buttons should remain light and understated using `button-secondary`, with white backgrounds and dark text. Link-style actions should use `button-link` and avoid visible chrome unless needed for accessibility.

Navigation items are uppercase-feeling labels with generous letter spacing, matching `label-md` or `label-sm`. Divider lines in the header should be thin and light, using the neutral palette rather than strong borders. Keep nav interactions subtle and avoid oversized touch targets that would disrupt the refined header rhythm.

Cards should be white, lightly rounded, and minimally decorated, using `card` with generous internal padding and no heavy shadow. Inputs should use `input` with a white surface, soft rounding, and comfortable padding for text entry. If chips, tags, or pills are used, they should mirror the button language: simple outlines or solid pills, restrained color use, and compact spacing.

## Do's and Don'ts
- Do keep the interface spacious, centered, and editorial.
- Do use the orange accent sparingly to highlight primary actions and key moments.
- Do preserve the geometric sans-serif feel with light body weights and letter-spaced labels.
- Do prefer flat surfaces, fine rules, and contrast over shadow-heavy depth.
- Don't introduce busy gradients, loud gradients, or decorative textures into the UI chrome.
- Don't over-round structural elements; reserve full pills for action buttons.
- Don't use multiple competing accent colors when one orange primary already defines the brand.
- Don't make the page feel dense or boxed-in; the brand depends on openness and visual calm.