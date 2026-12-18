---
name: Pangeran Gym
description: Monochrome gym operations dashboard with restrained red signals
colors:
  accent: "#d91f26"
  accent-hover: "#b7181e"
  accent-light: "#ef4a50"
  background: "#101010"
  background-deep: "#090909"
  surface: "#151515"
  surface-hover: "#1d1d1d"
  border: "#383838"
  border-strong: "#454545"
  muted: "#a0a0a0"
  text: "#f5f5f5"
  white: "#ffffff"
typography:
  display:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "4.4rem"
    fontWeight: 500
    lineHeight: 1.1
    letterSpacing: "0.02em"
  headline:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "0.02em"
  title:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "1.15rem"
    fontWeight: 500
    lineHeight: 1.25
    letterSpacing: "0.02em"
  body:
    fontFamily: "Barlow, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "Barlow, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"
    fontSize: "0.95rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "0.08em"
rounded:
  square: "0"
spacing:
  xs: "8px"
  sm: "16px"
  md: "24px"
  lg: "30px"
  xl: "45px"
  section: "90px"
components:
  button-primary:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.white}"
    rounded: "{rounded.square}"
    padding: "9px 16px"
  button-primary-hover:
    backgroundColor: "{colors.accent-hover}"
    textColor: "{colors.white}"
    rounded: "{rounded.square}"
    padding: "8px 24px"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.accent}"
    rounded: "{rounded.square}"
    padding: "8px 24px"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text}"
    rounded: "{rounded.square}"
    padding: "24px"
  input:
    backgroundColor: "#262626"
    textColor: "{colors.white}"
    rounded: "{rounded.square}"
    padding: "8px 12px"
---

# Design System: Pangeran Gym

## Overview

**Creative North Star: "Monochrome Operations Desk"**

Pangeran Gym uses a restrained black, white, graphite, and red operating surface. Public pages retain full-bleed photography, while the admin experience is an information-dense work area: thin rules, direct controls, tabular numerals, and strong hierarchy replace decorative cards and colored surfaces.

Red is reserved for primary actions and priority or risk states. The screen should feel professional, immediate, and operational rather than athletic-mascot branding or a generic SaaS template.

**Key Characteristics:**

- Near-black shell with white and graphite content surfaces.
- Red used only for action and urgency.
- Compact, uppercase Barlow Condensed headings with Barlow body copy.
- Square controls, thin structural borders, and flat tonal depth.
- Desktop information density that reflows cleanly to mobile.

## Colors

The palette is deliberately simple: dark neutral foundations, a vivid red signal, and neutral text tones.

### Primary

- **Pangeran Red** (#d91f26): Primary admin action, priority state, and active-risk emphasis.
- **Pangeran Red Deep** (#b7181e): Hover and pressed treatment for primary actions.
- **Pangeran Red Light** (#ef4a50): Focus treatment and high-priority metric emphasis.

### Neutral

- **Shell Black** (#101010): Main application background.
- **Deep Black** (#090909): Navigation and footer.
- **Graphite Surface** (#151515): Metrics and data regions.
- **Surface Hover** (#1d1d1d): Interactive row and metric hover.
- **Structural Border** (#383838): Dividers and panel boundaries.
- **Strong Border** (#454545): Table and header structure.
- **Secondary Text** (#a0a0a0): Eyebrows and supporting metadata.
- **Primary Text** (#f5f5f5): Headings and standard copy.
- **Pure White** (#ffffff): High-emphasis text and inverse controls.

### Named Rules

**The Red Is a Signal Rule.** Red identifies action or urgency, never decorative surface fill. Neutral black and white carry the hierarchy.

## Typography

**Display / Headline / Title Fonts:** Barlow Condensed, with Arial Narrow and sans-serif fallbacks, for athletic headings and compact numerical hierarchy. **Body / Label Fonts:** Barlow, with system and Bootstrap fallbacks, for readable interface copy and controls.

### Hierarchy

- **Display** (500, 4.4rem, 1.1 line-height, 0.02em tracking): Hero headlines only.
- **Headline** (500, 2.25rem, 1.2 line-height, 0.02em tracking): Section titles and major page headings.
- **Title** (500, 1.15rem, 1.25 line-height, 0.02em tracking): Card titles and compact module headings.
- **Body** (400, 1rem, 1.5 line-height): Standard copy and form labels.
- **Label** (500, 0.95rem, 1.2 line-height, 0.08em tracking): Navigation, buttons, kicker text, and metadata.

## Layout

The admin layout uses a 1280px work container, 42px desktop top padding, and 34px separation before the primary transaction region. The dashboard header is split horizontally, metrics use four columns with structural dividers, and the transaction table owns the remaining work area. At 991.98px metrics move to two columns; at 767.98px actions stack to a two-column grid and the header becomes vertical; at 575.98px metrics remain two columns on 390px viewports and may move to one column only at widths that become too narrow to preserve label readability.

## Elevation & Depth

The system is predominantly flat, with tonal separation instead of broad elevation. Navigation uses the existing Bootstrap structural shadow and cards rely on borders or section contrast. Form focus uses a red ring for clear keyboard visibility.

**Shadow Vocabulary:**

- `0 0 0 0.2rem rgba(239, 74, 80, 0.28)`: Visible red form-control focus ring.
- Bootstrap `shadow-sm`: Existing sticky role navigation only.

**The Rule Is the Surface.** Separation comes from 1px borders and tonal contrast before shadows. Do not introduce floating-card depth or decorative elevation on dashboard surfaces.

## Shapes

The primary geometric language is square and structural: buttons, cards, alerts, badges, inputs, and interactive controls use 0px corner radius. Member logo treatment may use Bootstrap's small rounded utility, but core application components remain square. Borders are mostly 1px, with a 2px or 3px accent edge reserved for card headers and auth panels.

## Components

**Buttons:** Compact uppercase Barlow labels with 0.04em tracking and square corners. Primary buttons use Pangeran Red and deepen on hover or active. Secondary buttons use a white-gray structural border and reverse to white with black text on hover.

**Metrics:** Metrics are linked work areas, not nested cards. They use Graphite Surface, one structural border per division, large tabular Barlow Condensed numerals, and compact Barlow metadata. Priority metrics carry a 3px red top rule.

**Cards:** Cards remain structural and square. Headers use Deep Black and a thin bottom divider. Dashboard tables use Graphite Surface, neutral uppercase column headers, and 1px row borders.

**Inputs:** Text and select controls use a dark graphite fill, a 1px gray border, white text, and square corners. Focus states use Pangeran Red Light and a 2px visible ring.

**Navigation:** Sticky Deep Black navigation uses thin Structural Borders. Active and hover links use white text with a 2px red bottom rule; there is no underline animation or side accent bar.

**Public Content Cards:** Public surfaces use full-bleed photography, square cards and buttons, red action moments, charcoal tonal layering, and thin structural borders.

## Do's and Don'ts

### Do:

- **Do** keep red limited to actions, priorities, urgency, and focus.
- **Do** use Barlow Condensed for compact display numbers and headings; use Barlow for controls and body copy.
- **Do** preserve square corners across application controls and data regions.
- **Do** use black, white, graphite, and thin borders to establish hierarchy.
- **Do** keep tables, filters, and action links immediately understandable at desktop and mobile widths.

### Don't:

- **Don't** use orange or revive the previous orange-as-identity system on public or admin surfaces.
- **Don't** add rounded pill controls, decorative gradients, glow, or floating cards.
- **Don't** use red for broad backgrounds or non-urgent decoration.
- **Don't** introduce another display font or a competing heading style.
- **Don't** increase component depth with drop shadows when borders and tonal contrast communicate structure.
