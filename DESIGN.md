---
name: VAGO 2026
colors:
  primary: "#2957D5"
  secondary: "#101660"
  accent: "#9EC9F2"
  purple: "#50279F"
  navy: "#150832"
  blueDeep: "#161E91"
  page: "#ffffff"
  neutral: "#f4f6fb"
  border: "#d5dceb"
  body: "#1c2434"
  heading: "#101660"
  muted: "#5c6578"
typography:
  fontFamily: "Space Grotesk"
  fontFamilyFallback: "ui-sans-serif, system-ui, sans-serif"
  baseSize: "16px"
  scale: "1.25"
rounded:
  sm: "0.25rem"
  md: "0.5rem"
  lg: "0.75rem"
spacing:
  section: "5rem"
  sectionMobile: "3rem"
  container: "1.5rem"
components:
  button:
    radius: "md"
    paddingX: "1.25rem"
    paddingY: "0.75rem"
  card:
    radius: "lg"
    border: "border"
---

# VAGO 2026 Design System

Medical-tech conference brand for the Vietnam Gynaecology and Obstetrics Association (VAGO) 2026, aligned to the approved Key Visual: deep navy–blue gradient, cyan accents, and restrained purple highlights.

## Overview

- **Primary** (`#2957D5`): CTAs, links, focus rings on light surfaces.
- **Secondary** (`#101660`): Headings, sticky nav text, footer background.
- **Accent** (`#9EC9F2`): Cyan highlights, hero CTA fill, glow lines.
- **Purple** (`#50279F`) / **Navy** (`#150832`) / **Blue deep** (`#161E91`): Hero gradient and decorative mesh only.
- **Page** (`#ffffff`) / **Neutral** (`#f4f6fb`): Main and alternating section backgrounds.
- **Border** (`#d5dceb`): Form and table borders.
- **Body** (`#1c2434`): Body copy.

## Typography

Use **Space Grotesk** for UI and content (Google Fonts, weights 300–700). Hero titles are uppercase with light tracking. Body stays sentence case and highly readable.

## Layout

- Container: max-width ~80rem with horizontal padding `1.5rem`.
- Section vertical spacing ~80px desktop / 48px mobile.
- Sticky header with light blur over white/neutral page backgrounds.
- Hero is a full-bleed dark gradient composition (never flat clinical teal/white).
- Navy footer with light text; primary CTAs on light pages use primary blue.

## Components

- Primary buttons (light pages): solid primary blue, white label, medium radius.
- Hero primary CTA: cyan accent fill with navy label (glass-friendly).
- Hero secondary CTA: transparent with cyan/lavender border and white label.
- Form fields: white fill, border token, primary focus ring.
- Prefer flat section layouts over card grids on marketing pages.
- Admin (Filament) may use a separate orange primary (`#ed680e`); public tokens stay navy/cyan.

## Motion

Use GSAP + Lenis intentionally (hero entrance, reveal sections, header state, subtle hero visual). Respect `prefers-reduced-motion`.

## Usage rules

1. Edit tokens only in this file, then run `npm run design:lint` and `npm run design:export`.
2. Do not hardcode hex values in Blade or new CSS — use theme tokens (`primary`, `accent`, `navy`, …).
3. Keep contrast high for CTA on white and footer/hero text on dark navy.
4. Do not drift into generic teal medical or purple-on-white AI defaults outside the KV palette.
