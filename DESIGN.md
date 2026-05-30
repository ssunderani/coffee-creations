---
name: Obsidian Reserve
colors:
  surface: '#131313'
  surface-dim: '#131313'
  surface-bright: '#393939'
  surface-container-lowest: '#0e0e0e'
  surface-container-low: '#1c1b1b'
  surface-container: '#201f1f'
  surface-container-high: '#2a2a2a'
  surface-container-highest: '#353534'
  on-surface: '#e5e2e1'
  on-surface-variant: '#d2c4b9'
  inverse-surface: '#e5e2e1'
  inverse-on-surface: '#313030'
  outline: '#9b8f84'
  outline-variant: '#4e453d'
  surface-tint: '#e3c19f'
  primary: '#e3c19f'
  on-primary: '#412c14'
  primary-container: '#c4a484'
  on-primary-container: '#503a21'
  inverse-primary: '#735a3e'
  secondary: '#e3bfb2'
  on-secondary: '#422b22'
  secondary-container: '#5d4339'
  on-secondary-container: '#d4b1a4'
  tertiary: '#b8c8de'
  on-tertiary: '#223243'
  tertiary-container: '#9babc0'
  on-tertiary-container: '#304051'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffddbb'
  primary-fixed-dim: '#e3c19f'
  on-primary-fixed: '#291803'
  on-primary-fixed-variant: '#5a4229'
  secondary-fixed: '#ffdbce'
  secondary-fixed-dim: '#e3bfb2'
  on-secondary-fixed: '#2a170f'
  on-secondary-fixed-variant: '#5a4137'
  tertiary-fixed: '#d4e4fa'
  tertiary-fixed-dim: '#b8c8de'
  on-tertiary-fixed: '#0c1d2d'
  on-tertiary-fixed-variant: '#39485a'
  background: '#131313'
  on-background: '#e5e2e1'
  surface-variant: '#353534'
  obsidian-black: '#0A0A0A'
  charcoal-deep: '#1A1A1A'
  warm-gray: '#3D3A38'
  copper-accent: '#B87333'
  paper-white: '#FAFAFA'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 64px
    fontWeight: '700'
    lineHeight: 72px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-md:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.1em
  button:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
---

## Brand & Style

The design system embodies the artisanal "Obsidian" aesthetic—a high-end, ritualistic experience centered on specialty coffee. The brand personality is luxurious, calm, and deeply sophisticated, targeting connoisseurs who value precision and the tactile nature of premium goods.

The design style is **Minimalist-Lux**: a fusion of deep, monochromatic layers and high-contrast typography. It utilizes heavy whitespace (or "dark space") to create breathing room, allowing the rich textures of the imagery and the precision of the typography to take center stage. The interface should feel like a quiet, upscale boutique at dusk—composed, intentional, and exclusive.

## Colors

The palette is anchored in **Obsidian Black** and **Charcoal**, creating a tiered dark mode that uses lightness to define hierarchy rather than color. 

- **Primary:** A muted gold/light oak (#C4A484) used for key call-to-actions, signaling premium quality.
- **Secondary:** A deep espresso brown (#2C1810) used for subtle background washes or secondary surfaces to maintain warmth.
- **Neutral:** Pure blacks and near-black grays provide the structural foundation.
- **Accents:** Copper is reserved for interactive states and delicate highlights (like icons or borders) to evoke the metallic finish of high-end brewing equipment.

## Typography

The typography strategy balances the traditional and the modern. **Playfair Display** provides a sophisticated, serif editorial feel for headlines, echoing the heritage of artisanal craft. **Inter** serves as the utilitarian workhorse for body text, ensuring maximum legibility on dark backgrounds.

Use `label-caps` for micro-copy and eyebrow headlines to add a structured, "catalog" feel to the interface. Maintain generous line-heights for body text to ensure a relaxed reading pace.

## Layout & Spacing

The design system employs a **Fixed Grid** philosophy for desktop to maintain a boutique, curated feel, centering content within a 1280px container. 

- **Grid:** 12-column layout on desktop; 4-column on mobile.
- **Rhythm:** An 8px linear scale drives all padding and margins. 
- **White Space:** Use exaggerated vertical spacing (64px+) between sections to emphasize the "Luxury" brand pillar. Avoid crowding elements; allow each product or piece of information to stand alone.

## Elevation & Depth

This design system eschews traditional shadows in favor of **Tonal Layers** and **Low-Contrast Outlines**.

- **Surface Levels:** The base layer is `obsidian-black`. Elevated containers (like cards or menus) use `charcoal-deep`.
- **Borders:** Use subtle 1px strokes in `warm-gray` or 10% opacity `paper-white` to define boundaries without adding visual weight.
- **Glassmorphism:** Use sparingly for navigation bars or overlays. A 12px background blur with a 5% white tint creates a sophisticated "frosted obsidian" effect that maintains depth without breaking the minimalist aesthetic.

## Shapes

The shape language is "Soft-Modern." UI elements use a base **8px (0.5rem)** corner radius. This maintains a clean, architectural structure while softening the "sharpness" of the dark theme. 

Larger components like hero sections or featured product cards may use `rounded-xl` (24px) for a more organic, inviting feel. Interactive elements like buttons should remain consistent at the base 8px or use full-pill shapes for secondary actions.

## Components

- **Buttons:** Primary buttons use a solid `primary_color_hex` with dark text. Secondary buttons use a ghost style with a 1px `warm-gray` border and copper hover states.
- **Cards:** Backgrounds should be `charcoal-deep` with a subtle 1px border. Product cards should feature high-contrast, desaturated photography.
- **Inputs:** Dark backgrounds (`obsidian-black`) with `warm-gray` bottom borders only, creating a sleek, minimal form appearance. Focus states should transition the border to `copper-accent`.
- **Chips/Tags:** Small, pill-shaped elements with `label-caps` typography, using 10% opacity copper backgrounds for subtle distinction.
- **Lists:** Use wide spacing between items with thin, 0.5px dividers to maintain an editorial layout.
- **Interactive States:** Use slow transitions (300ms) for hover effects to mimic the slow, deliberate nature of a coffee ritual.