---
version: alpha
name: WebVeda
description: A light, editorial membership brand with bold display type, clean white surfaces, and a vivid blue accent.
colors:
  primary: "#4353cf"
  secondary: "#070815"
  tertiary: "#e2e5f5"
  neutral: "#ffffff"
  surface: "#ffffff"
  on-surface: "#070815"
  text: "#000000"
  error: "#d64545"
  border: "#e2e5f5"
  overlay: "#0000002e"
typography:
  headline-display:
    fontFamily: "Radio Canada Big"
    fontSize: 76px
    fontWeight: 600
    lineHeight: 91px
    letterSpacing: 0px
  headline-xl:
    fontFamily: "Radio Canada Big"
    fontSize: 56px
    fontWeight: 600
    lineHeight: 56px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 43.2px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Radio Canada Big"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Radio Canada Big"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  label-md:
    fontFamily: "Radio Canada Big"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0px
  nav-link:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  caption:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
rounded:
  none: 0px
  sm: 4px
  md: 8px
  lg: 16px
  xl: 28px
  full: 9999px
spacing:
  xs: 6px
  sm: 14px
  md: 24px
  lg: 40px
  xl: 100px
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.neutral}"
    typography: "{typography.label-sm}"
    rounded: "{rounded.full}"
    padding: 8px 16px
    height: 51px
  button-primary-hover:
    backgroundColor: "#3b49b4"
    textColor: "{colors.neutral}"
    rounded: "{rounded.full}"
  button-secondary:
    backgroundColor: "{colors.neutral}"
    textColor: "{colors.secondary}"
    typography: "{typography.label-sm}"
    rounded: "{rounded.full}"
    padding: 8px 16px
    height: 51px
  button-secondary-hover:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.secondary}"
    rounded: "{rounded.full}"
  button-link:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    typography: "{typography.body-md}"
    rounded: "{rounded.none}"
    padding: 0px
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.secondary}"
    rounded: "{rounded.xl}"
    padding: 30px 32px
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.secondary}"
    rounded: "{rounded.full}"
    padding: 12px 16px
  chip:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.secondary}"
    typography: "{typography.label-sm}"
    rounded: "{rounded.full}"
    padding: 6px 12px
---

# WebVeda

## Overview
WebVeda feels confident, modern, and membership-driven, with a strong editorial voice rather than a playful consumer tone. The page uses a clean white shell and a dramatic, cinematic hero image to create a premium but approachable first impression. The composition is spacious and uncluttered, aimed at creators, professionals, and learners who want clarity and aspiration in equal measure.

## Colors
- **Primary (#4353cf):** A vibrant indigo-blue used for the brand mark, the main CTA, and the strongest interactive emphasis. It gives the system its most recognizable signal and should stay reserved for action and identity.
- **Secondary (#070815):** A near-black ink used for navigation text and darker UI text when high contrast is needed. It feels crisp and editorial without becoming harsh.
- **Tertiary (#e2e5f5):** A soft pale blue-gray that works well for borders, subtle separators, and quiet surfaces. It supports the layout without competing with the hero or primary accent.
- **Neutral (#ffffff):** Pure white used for the main page background, cards, and button fills in the secondary style. It keeps the system light and airy.
- **Surface (#ffffff):** The default container surface, matching the page’s clean, high-key aesthetic. Use it for cards and panels that should sit calmly against imagery or white space.
- **On-surface (#070815):** The default text color for content sitting on white surfaces. It preserves the brand’s high-contrast, readable feel.
- **Text (#000000):** True black is used sparingly for the most direct text treatment and for maximum legibility in simple contexts. Keep it limited so the system does not lose its softer editorial character.
- **Error (#d64545):** A restrained red reserved for validation, destructive states, and alerts. It should remain functional rather than decorative.
- **Border (#e2e5f5):** The delicate stroke color for cards, inputs, and faint dividers. It helps define structure in a mostly flat interface.
- **Overlay (#0000002e):** A translucent dark overlay useful for soft separation over images and layered media. It supports contrast without creating heavy masks.

## Typography
The system pairs **Radio Canada Big** for headings with **Inter** for body copy, creating a distinctive but highly readable contrast. Headline styles are bold and compact, with large sizes and tight line-heights that make the hero statement feel assertive and confident. Body text stays neutral and clean at 16px/24px, while labels and navigation use semi-bold weights to maintain clarity in compact UI areas.

The typographic hierarchy is intentionally simple: display and section headings should feel expressive, body text should disappear into usability, and labels should carry navigation and CTA hierarchy. There is no visible uppercase or tracking-heavy treatment; the tone is direct and contemporary rather than condensed or shouty. Keep letter spacing at 0px unless a very small utility label requires tighter control.

## Layout
The layout uses a wide, fluid desktop canvas with a centered navigation bar and a full-bleed hero section below it. Content is aligned to a left-side text column in the hero, while imagery occupies the right side with strong visual weight. Spacing is generous, with the system leaning on large gaps and clear vertical rhythm rather than dense grouping.

Use the spacing scale consistently: `xs` for fine internal separation, `sm` for compact inline spacing, `md` for standard section rhythm, `lg` for major content separation, and `xl` for large page transitions or hero-to-next-section breathing room. Buttons and inline chips should feel compact, but page sections should remain open and airy. Cards and panels should use substantial internal padding so content feels premium rather than cramped.

## Elevation & Depth
The interface is mostly flat, relying on contrast, whitespace, and image layering more than dramatic shadow stacks. Where depth appears, it is subtle and clean: soft shadows for cards, faint borders for structure, and translucent overlays for legibility against photography. The hero image itself provides the strongest depth cue, so UI chrome should stay restrained.

Avoid heavy neumorphism or glossy treatments. If a component needs separation, prefer a light border plus a modest shadow over strong blur or multiple layered glows. Depth should support the editorial feeling, not overpower it.

## Shapes
The shape language is soft and friendly, with a strong preference for pills and rounded rectangles. Interactive controls such as the main buttons use `rounded.full`, giving the brand a polished, modern feel. Cards use a larger `rounded.xl` radius, which keeps containers approachable while still feeling premium.

Avoid sharp corners except where functional clarity is needed. The overall impression should be smooth, approachable, and slightly luxurious rather than angular or rigid.

## Components
**Buttons:** Primary buttons should use `button-primary` with a filled `colors.primary` background, white text, pill rounding, and compact vertical padding. This style is the dominant CTA treatment and should remain visually strongest. Secondary buttons use `button-secondary`, which inverts the treatment with a white background, subtle border, and dark text for lower-priority actions like login. Link-style buttons should stay text-only and understated, used for tertiary navigation or inline actions.

For button sizing, keep the height around 51px and the horizontal padding tight enough to feel efficient, not bulky. Hover states should slightly deepen the accent or subtly shift the surface so interaction feels responsive without becoming flashy. Disabled states should reduce contrast and remove shadow rather than introducing new colors.

**Cards:** Cards use the `card` token: white background, soft border, `rounded.xl`, and generous padding. They should feel airy and content-forward, with shadows used sparingly to separate them from the background. Card content should align cleanly and avoid overly dense stacking.

**Inputs:** Inputs should follow the same pill-shaped logic as buttons, with subtle borders and white surfaces. Keep them visually light and consistent with the system’s calm, high-clarity tone. Focus states should use the primary accent or a clear border emphasis rather than heavy glow effects.

**Chips and badges:** Use small rounded capsules with restrained padding and mostly neutral styling. They should support categorization or metadata, not compete with primary CTAs. Keep them typographically aligned with compact label styles.

**Navigation:** Top navigation is minimalist, text-led, and balanced by generous horizontal spacing. Active or important items should use the same dark ink as primary text, while the brand mark remains the strongest color anchor.

**Media and hero treatments:** The hero area should remain immersive and cinematic, with text sitting over darkened imagery for contrast. Overlays should be subtle and warm rather than opaque, preserving the photographic atmosphere.

## Do's and Don'ts
- Do keep the interface spacious and editorial, with clear hierarchy and generous breathing room.
- Do use `colors.primary` only for the most important brand moments and actions.
- Do keep typography bold and confident for headings, but neutral and readable for body copy.
- Do use pill-shaped controls and soft rounded cards to maintain the brand’s friendly premium feel.
- Don't introduce heavy gradients, neon colors, or decorative effects that fight the cinematic photography.
- Don't make buttons square or overly tall; preserve the compact pill proportions.
- Don't crowd content into dense grids or tightly packed clusters.
- Don't overuse shadows; rely on contrast, borders, and whitespace first.