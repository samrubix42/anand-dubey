---
version: alpha
name: Warikoo Clean Editorial
description: A bright, content-first personal brand system with generous whitespace, restrained neutrals, and a single energetic accent.
colors:
  primary: "#FFCB00"
  secondary: "#666666"
  tertiary: "#1564C4"
  neutral: "#E5E7EB"
  surface: "#FFFFFF"
  on-surface: "#1F1F1F"
  background: "#FFFFFF"
  text: "#666666"
  error: "#D64545"
typography:
  headline-display:
    fontFamily: DM Sans
    fontSize: 110px
    fontWeight: 400
    lineHeight: 110px
    letterSpacing: "-3px"
  headline-lg:
    fontFamily: Poppins
    fontSize: 56px
    fontWeight: 400
    lineHeight: 56px
    letterSpacing: "0px"
  headline-md:
    fontFamily: Poppins
    fontSize: 22px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: "0px"
  headline-sm:
    fontFamily: Poppins
    fontSize: 18px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: "0px"
  body-lg:
    fontFamily: Poppins
    fontSize: 18px
    fontWeight: 300
    lineHeight: 30px
    letterSpacing: "0px"
  body-md:
    fontFamily: Poppins
    fontSize: 16px
    fontWeight: 300
    lineHeight: 27.2px
    letterSpacing: "0px"
  body-sm:
    fontFamily: Poppins
    fontSize: 14px
    fontWeight: 300
    lineHeight: 22px
    letterSpacing: "0px"
  label-lg:
    fontFamily: Poppins
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: "0px"
  label-md:
    fontFamily: Poppins
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: "0px"
  label-sm:
    fontFamily: Poppins
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: "0px"
  overline:
    fontFamily: Poppins
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: "0.12em"
  nav-link:
    fontFamily: Poppins
    fontSize: 15px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: "0px"
  quote:
    fontFamily: Montserrat
    fontSize: 20px
    fontWeight: 300
    lineHeight: 32px
    letterSpacing: "0px"
  caption:
    fontFamily: Roboto
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: "0px"
rounded:
  none: 0px
  sm: 4px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
spacing:
  xs: 6px
  sm: 14px
  md: 26px
  lg: 40px
  xl: 60px
components:
  button-primary:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.surface}"
    typography: "{typography.label-md}"
    rounded: "{rounded.sm}"
    padding: 8px 16px
    height: 40px
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.secondary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.sm}"
    padding: 8px 16px
    height: 40px
  button-link:
    backgroundColor: "transparent"
    textColor: "{colors.tertiary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.none}"
    padding: 0px
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text}"
    rounded: "{rounded.md}"
    padding: 16px
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    rounded: "{rounded.sm}"
    padding: 8px 12px
    height: 40px
  chip:
    backgroundColor: "{colors.neutral}"
    textColor: "{colors.secondary}"
    rounded: "{rounded.full}"
    padding: 4px 10px
  nav-item:
    backgroundColor: "transparent"
    textColor: "{colors.surface}"
    typography: "{typography.nav-link}"
    padding: 8px 12px
  section-label:
    backgroundColor: "transparent"
    textColor: "{colors.secondary}"
    typography: "{typography.overline}"
---
# Warikoo Clean Editorial

## Overview
This is a clean, personal-brand editorial system that feels approachable, confident, and information-rich without becoming cluttered. The tone is professional but human: large typography, lots of whitespace, and a single bright accent create a polished creator-led presence. It suits an audience looking for trust, clarity, and thought leadership.

## Colors
- **Primary (#FFCB00):** A vivid golden yellow used as the brand accent for highlights, emphasis, and small moments of energy. It should appear sparingly so it retains its signal value.
- **Secondary (#666666):** A grounded medium gray used for most body copy, controls, and neutral UI elements. It keeps the interface soft and readable rather than stark.
- **Tertiary (#1564C4):** A link blue reserved for clickable text and secondary actions. It introduces a subtle digital contrast against the otherwise neutral palette.
- **Surface (#FFFFFF):** Pure white is the main page and card surface, reinforcing the light, editorial feel.
- **Background (#FFFFFF):** The overall canvas remains white, with sections relying on spacing and content blocks instead of heavy color banding.
- **Neutral (#E5E7EB):** A pale border/fill tone for separators, logos, chips, and subtle container contrast.
- **On-surface (#1F1F1F):** Near-black text for standout headings and high-contrast hero moments.
- **Error (#D64545):** A muted red for validation, destructive actions, or alerts; it should stay uncommon to preserve the calm tone.

## Typography
The site uses DM Sans for the largest display headline, giving the hero a modern, slightly editorial personality with tight tracking and a very large scale. Poppins carries the rest of the system, including headings, navigation, and body text, which keeps the brand friendly, geometric, and highly legible. Body text is lightweight at 300 weight, so spacing and line-height must remain generous to avoid a fragile reading experience.

Headlines are bold in presence but not in weight: h1 is oversized and airy, while h2-h4 stay regular-weight and clean. Labels and navigation are straightforward and minimal, with no uppercase body convention, but the overline treatment uses increased letter-spacing for section metadata. Supporting copy can use a slightly different voice via Montserrat or Roboto if needed, but Poppins should remain the default for consistency.

## Layout
The layout is spacious and centered, with strong section breaks rather than a dense grid system. Hero content sits over imagery, then content blocks move into wide, breathing sections with large vertical spacing. Use the spacing rhythm defined by xs 6px, sm 14px, md 26px, lg 40px, and xl 60px to keep hierarchy clear and calm.

Containers should feel broad and editorial rather than boxed-in; max-widths can be generous, especially for hero and logo-strip areas. Cards and modules should use internal padding around 16px to 24px, while section padding should lean toward lg and xl values. Avoid tight multi-column compression unless the content is inherently compact.

## Elevation & Depth
The visual system is mostly flat. Hierarchy comes from contrast, scale, imagery, and whitespace instead of strong shadows or layered surfaces. Subtle borders, especially the neutral border tone, are preferred over dramatic elevation.

Where depth is needed, use restrained shadowing or tonal separation only for interactive or floating elements. Keep the background consistent and let the typography do most of the work. The result should feel crisp, modern, and low-friction.

## Shapes
The shape language is softly rectilinear. Corners are modestly rounded at 4px to 8px on buttons, cards, and inputs, which keeps the interface tidy and understated. Full-pill shapes are acceptable for chips and tags when the UI needs a lighter, more conversational tone.

Avoid exaggerated rounding or playful blobs; the brand reads better with disciplined geometry. The overall feeling should be architectural, not whimsical.

## Components
Buttons should be simple and highly legible. Use `button-primary` for the main CTA with a solid secondary-gray fill and white text, and `button-secondary` for outlined or quieter actions. `button-link` is the preferred tertiary action: transparent, no border, blue text, and minimal padding. Button sizing should remain around 40px tall with 8px 16px padding so interactions feel compact but not cramped.

Cards use the `card` treatment: white background, 1px neutral border, 8px rounding, and 16px padding. Keep card shadows absent unless there is a very specific need to separate floating panels. Card content should remain text-forward and avoid decorative framing.

Inputs should be understated, with white fill, subtle borders, and 40px height. Use 4px to 8px rounding and enough internal padding for comfortable typing. Focus states should be visible but not noisy, ideally using the primary or tertiary color as an outline cue.

Navigation items (`nav-item`) should be transparent and visually lightweight, with white text over dark hero/header backgrounds. The navigation is compact, horizontal, and functional, so hover states should rely on color shift or slight opacity changes rather than heavy background fills. Section labels (`section-label`) should use the overline style, with increased letter-spacing and muted gray text.

Chips and small badges can use the neutral fill with gray text and full rounding. They should read as metadata, not calls to action. Keep icons and separators minimal so the content remains the focus.

## Do's and Don'ts
- Do keep most surfaces white and let spacing create hierarchy.
- Do use the large display headline style for hero moments only.
- Do reserve the yellow accent for emphasis, not as a dominant background color.
- Do keep body copy light and airy with generous line-height.
- Don't overuse shadows or glossy effects; the system is intentionally flat.
- Don't introduce heavy corner radii or playful component shapes.
- Don't make buttons overly large or visually loud.
- Don't mix too many type families unless there is a strong editorial reason.