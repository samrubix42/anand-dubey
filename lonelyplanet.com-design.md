---
version: alpha
name: Lonely Planet Modern
description: A bold editorial travel system with a vivid blue accent, strong contrast, and print-inspired typography.
colors:
  primary: "#0046BA"
  secondary: "#1F2528"
  tertiary: "#FFFFFF"
  neutral: "#F2F2F2"
  surface: "#FFFFFF"
  on-surface: "#1F2528"
  error: "#D92D20"
  border: "#E5E7EB"
  muted: "#DCDBD8"
  primary-contrast: "#FFFFFF"
typography:
  headline-display:
    fontFamily: "American Grotesk Compressed"
    fontSize: "88px"
    fontWeight: 900
    lineHeight: 1
    letterSpacing: "0px"
  headline-xl:
    fontFamily: "American Grotesk Compressed"
    fontSize: "72px"
    fontWeight: 900
    lineHeight: 1
    letterSpacing: "0px"
  headline-lg:
    fontFamily: "ABC Arizona Flare"
    fontSize: "61px"
    fontWeight: 400
    lineHeight: 1.2
    letterSpacing: "0px"
  headline-md:
    fontFamily: "American Grotesk"
    fontSize: "42px"
    fontWeight: 400
    lineHeight: 1.31
    letterSpacing: "0px"
  headline-sm:
    fontFamily: "ABC Monument Grotesk"
    fontSize: "29px"
    fontWeight: 400
    lineHeight: 1.21
    letterSpacing: "0px"
  body-lg:
    fontFamily: "ABC Monument Grotesk"
    fontSize: "20px"
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: "0px"
  body-md:
    fontFamily: "ABC Monument Grotesk"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0px"
  body-sm:
    fontFamily: "ABC Monument Grotesk"
    fontSize: "14px"
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: "0px"
  label-lg:
    fontFamily: "ABC Monument Grotesk"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.25
    letterSpacing: "0px"
  label-md:
    fontFamily: "ABC Monument Grotesk Mono"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.25
    letterSpacing: "0.02em"
  label-sm:
    fontFamily: "ABC Monument Grotesk Mono"
    fontSize: "12px"
    fontWeight: 400
    lineHeight: 1.2
    letterSpacing: "0.08em"
rounded:
  none: 0px
  sm: 4px
  md: 8px
  lg: 16px
  xl: 24px
  full: 9999px
spacing:
  xs: 8px
  sm: 16px
  md: 24px
  lg: 36px
  xl: 66px
components:
  button-primary:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.tertiary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: "12px 20px"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.tertiary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: "12px 20px"
    height: "48px"
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.tertiary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.full}"
    padding: "12px 20px"
    height: "48px"
  button-link:
    backgroundColor: "transparent"
    textColor: "{colors.on-surface}"
    typography: "{typography.label-lg}"
    rounded: "{rounded.none}"
    padding: "0px"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.body-md}"
    rounded: "{rounded.md}"
    padding: "16px"
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.body-md}"
    rounded: "{rounded.md}"
    padding: "12px 16px"
  chip:
    backgroundColor: "{colors.neutral}"
    textColor: "{colors.on-surface}"
    typography: "{typography.label-sm}"
    rounded: "{rounded.full}"
    padding: "8px 12px"
---

# Lonely Planet Modern

## Overview
Lonely Planet feels editorial, confident, and globally minded, with a strong travel-magazine personality rather than a generic ecommerce tone. The visual language mixes bold commercial promotion with a refined, print-like typographic system, creating a brand that feels adventurous but still trustworthy. The interface is spacious and image-led, with large hero moments and restrained chrome that keeps attention on destinations and offers.

## Colors
- **Primary (#0046BA):** A vivid travel blue used as the signature brand accent. It powers immersive hero backgrounds and gives the system its energetic, destination-forward feel.
- **Secondary (#1F2528):** A deep charcoal used for primary buttons, body text, and navigation. It anchors the UI with a serious, readable contrast against light and vivid backgrounds.
- **Tertiary (#FFFFFF):** Pure white used for text on dark surfaces, cards, and generous negative space. It preserves clarity in hero promotions and utility areas.
- **Neutral (#F2F2F2):** A soft light gray used for page background and quiet surfaces. It supports the editorial feel without competing with photography.
- **Surface (#FFFFFF):** Clean white for cards, callouts, and elevated content blocks. It keeps promotional content crisp and readable.
- **On-surface (#1F2528):** The default readable text color for light surfaces. It delivers the core typographic contrast seen across the site.
- **Border (#E5E7EB):** A subtle cool gray for containers and separators. It helps structure UI without introducing heavy visual weight.
- **Muted (#DCDBD8):** A softer border/outline tone used for secondary control states and subtle dividers. It matches the understated utility styling in the header and cookie area.
- **Primary-contrast (#FFFFFF):** The accessible foreground color paired with the brand blue when the accent is used as a background.

## Typography
The system uses a distinctive multi-font stack that blends display serif, compressed headline grotesk, and neutral interface sans. `American Grotesk Compressed` drives the largest promotional headlines with extreme weight and tight vertical rhythm, while `ABC Arizona Flare` adds a more editorial, literary tone for marquee section headings. `American Grotesk` supports medium display moments, and `ABC Monument Grotesk` handles body copy, labels, and navigation for a calm, highly legible interface.

Headlines are intentionally bold and high-impact, especially the hero treatment that appears uppercase, condensed, and tightly stacked. Body text is comfortable and readable at 20px/28px or 16px/24px scales, with little to no letter spacing. Labels and utility text can shift to `ABC Monument Grotesk Mono` for a more machine-readable, ticket-like quality in buttons and small UI text.

## Layout
The layout is wide, fluid, and media-first, with a large hero area that spans the viewport and allows imagery and typography to overlap. Navigation is fixed in a horizontal top bar with evenly distributed sections, while promotional content sits in oversized callout panels layered over the hero. Spacing follows a generous rhythm based on 8px increments, with larger jumps at 24px, 36px, and 66px for major section separation.

Containers favor broad horizontal breathing room rather than dense grids. Cards and callouts use generous internal padding, and section composition relies on clear left alignment and large negative space to let photography and headlines breathe.

## Elevation & Depth
Depth is created more through layering, contrast, and overlap than through heavy shadow systems. The page uses a largely flat aesthetic, with strong color blocking and stacked content planes to imply hierarchy. The most visible depth cue is the white promotional card floating over the blue hero, supported by subtle separators and tonal background shifts rather than dramatic shadows.

Where depth is needed, keep it restrained and practical. Borders are light, shadows are minimal or absent, and contrast between dark blue, white, and charcoal does the work of defining hierarchy.

## Shapes
The shape language is clean and controlled, with only modest radii on standard UI containers and fully rounded pills for actions. Cards use the `md` radius for a soft, modern edge, while buttons lean on `full` pill shapes to feel friendly and scannable. Overall the system feels architectural rather than playful, with geometry kept simple so typography and imagery can dominate.

## Components
Buttons are the most defined component family in the system. Primary actions use `button-primary`: a dark charcoal pill with white text, 48px height, and 12px/20px padding. Secondary buttons use `button-secondary`, which preserves the pill shape but switches to transparent fill and white text for use on dark hero areas. Link-style actions use `button-link` with no background and no radius, keeping them visually quiet for navigation or inline utility.

Button states should stay minimal and high-contrast. Hover states may shift from charcoal to the primary blue using `button-primary-hover`, but avoid decorative gradients or complex shadows. Keep button text compact, uppercase-leaning in feel, and evenly spaced, especially for mono-styled labels.

Cards use the `card` treatment: white or neutral surface, subtle border, `md` radius, and 16px padding. They should remain clean and content-forward, with little chromatic treatment beyond borders and text. Inputs should follow the same visual logic as cards, with white surfaces, soft borders, and `md` corners so forms feel like part of the same system.

Chips are small, rounded status or filter elements. Use `chip` for compact tags with modest padding and mono or small-label typography. They should read as lightweight utilities, not as prominent buttons. Navigation and cookie controls should remain understated, with thin borders and clear text rather than heavy fills.

## Do's and Don'ts
- Do use the primary blue sparingly for high-impact brand moments and accent surfaces.
- Do keep headlines large, condensed, and editorial, especially in promotional hero areas.
- Do preserve generous whitespace and layered composition so travel photography stays central.
- Do use charcoal and white for core action contrast, especially on buttons and navigation.
- Don't introduce soft pastel palettes or trendy gradients that weaken the bold brand character.
- Don't overuse shadows; rely on flat layering, borders, and contrast instead.
- Don't round every element heavily; reserve pill shapes for actions and keep cards modestly rounded.
- Don't make body copy too small or tightly tracked; readability should stay calm and efficient.