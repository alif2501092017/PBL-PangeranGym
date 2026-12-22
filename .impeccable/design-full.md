---
name: Pangeran Gym
description: Fillmore-inspired modern fitness club and operational interface
colors:
  accent: "#e8452c"
  accent-hover: "#b93222"
  accent-light: "#f5d64c"
  background: "#f3ead8"
  background-deep: "#1b2a52"
  surface: "#fffaf0"
  surface-hover: "#ede4cc"
  border: "#d4c8a8"
  border-strong: "#1b2a52"
  muted: "#64645c"
  text: "#1b2a52"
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

**Creative North Star: "Fillmore Handbill"**

Pangeran Gym uses an unbleached paper ground, ink-blue structure, hot coral action, sunflower proof accents, and real gym photography. Public pages feel like a modern concert handbill: large compressed type, ruled bands, deliberate overlaps, and direct membership actions. Authenticated pages preserve the same print language in a compact, scan-first workspace.

Coral red is reserved for primary actions and urgency; yellow carries proof and active proof; ink blue carries structure and confidence. The screen should feel professional, immediate, and operational rather than athletic-mascot branding or a generic SaaS template.

**Key Characteristics:**

- Unbleached paper public and dashboard canvas with ink-blue text.
- Coral red for action and urgency; sunflower yellow for proof and active proof.
- Compact, uppercase Barlow Condensed headings with Barlow body copy.
- Square controls, thin structural borders, and flat tonal depth.
- Desktop information density that reflows cleanly to mobile.

## Colors

The palette is a printed-field system: unbleached paper, ink blue, hot coral, sunflower proof yellow, and a restrained muted secondary ink.

### Primary

- **Handbill Coral** (#e8452c): Primary public and role actions, urgency, and high-priority marks.
- **Pressed Coral** (#b93222): Hover and pressed treatment for coral controls.
- **Proof Yellow** (#f5d64c): Proof bands, active navigation, and small visual proof accents.

### Neutral

- **Unbleached Paper** (#f3ead8): Public and role canvas.
- **Ink Blue** (#1b2a52): Navigation, headings, structural rules, and deep blocks.
- **Proof Paper** (#fffaf0): Cards, forms, data surfaces, and elevated reading areas.
- **Surface Hover** (#ede4cc): Light hover and selected rows.
- **Structural Border** (#d4c8a8): Paper dividers and module boundaries.
- **Strong Border** (#1b2a52): Headings, proof rules, and structural accents.
- **Secondary Ink** (#64645c): Supporting copy and metadata.
- **Primary Text** (#1b2a52): Headings and standard copy.
- **Pure White** (#ffffff): Text inside deep ink and coral actions.

### Named Rules

**The Handbill Is a Signal Rule.** Coral and sunflower identify action and proof, never decorative surface fill. Paper and ink blue carry the hierarchy.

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

The system is predominantly flat, with tonal separation and ruled structural borders instead of broad elevation. Cards use ink borders, yellow proof offsets, or a contained ink header. Form focus uses a coral ring for clear keyboard visibility.

**Shadow Vocabulary:**

- `0 0 0 3px rgba(232,69,44,0.14)`: Visible coral form-control focus ring.
- `5px 5px 0 #f5d64c`: Print-offset proof mark for interactive cards.

**The Rule Is the Surface.** Separation comes from 1px borders and tonal contrast before shadows. Do not introduce floating-card depth or decorative elevation on dashboard surfaces.

## Shapes

The primary geometric language is square and structural: buttons, cards, alerts, badges, inputs, and interactive controls use 0px corner radius. Member logo treatment may use Bootstrap's small rounded utility, but core application components remain square. Borders are mostly 1px, with a 2px or 3px accent edge reserved for card headers and auth panels.

## Components

**Buttons:** Compact uppercase Barlow labels with 0.04–0.06em tracking and 2px square corners. Primary buttons use Handbill Coral and deepen on hover or active. Secondary buttons use Ink Blue or proof-paper borders and keep direct text contrast.

**Metrics:** Metrics are ruled work areas, not nested cards. They use Proof Paper, one ink-blue division per metric, large tabular Barlow Condensed numerals, and compact Barlow metadata. Priority metrics carry a coral bottom or top rule.

**Cards:** Cards use Proof Paper or ink-blue headers with 0–2px corners. Dashboard tables use Proof Paper, neutral uppercase column headers, ink-blue header borders, and 1px paper row borders.

**Inputs:** Text and select controls use Proof Paper, a 1px ink-blue or muted border, Ink Blue text, and 0–2px corners. Focus states use Handbill Coral and a 3px transparent coral ring.

**Navigation:** Sticky paper navigation uses Ink Blue text and ruled boundaries. Active links use sunflower yellow; public and role navigation share the same direct action grammar.

**Public Content Cards:** Public surfaces use full-bleed photography, ruled Ink Blue bands, square buttons, sunflower proof marks, coral actions, and light print offsets on hover.

## Do's and Don'ts

### Do:

- **Do** keep coral limited to actions, priorities, urgency, and proof.
- **Do** use Barlow Condensed for compact display numbers and headings; use Barlow for controls and body copy.
- **Do** preserve square corners across application controls and data regions.
- **Do** use black, white, graphite, and thin borders to establish hierarchy.
- **Do** keep tables, filters, and action links immediately understandable at desktop and mobile widths.

### Don't:

- **Don't** use orange or revive the previous orange-as-identity system on public or admin surfaces.
- **Don't** add rounded pill controls, decorative gradients, glow, or floating cards.
- **Don't** use broad coral or yellow backgrounds outside action, proof, or explicit priority states.
- **Don't** introduce another display font or a competing heading style.
- **Don't** increase component depth with drop shadows when borders and tonal contrast communicate structure.
