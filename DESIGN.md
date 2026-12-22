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

<!-- impeccable:design-map -->
Name: Pangeran Gym
Colors: primary: accent #e8452c; surface: surface #fffaf0; neutral: background #f3ead8; primary-hover: accent-hover #b93222; neutral-deep: background-deep #1b2a52; border: border #d4c8a8 (+3 more in the sidecar)
Fonts: Barlow Condensed (display, headline, title); Barlow (body, label)
Type sizes: display 4.4rem, headline 2.25rem, title 1.15rem, body 1rem, label 0.95rem
Spacing: xs 8px, sm 16px, md 24px, lg 30px, xl 45px, section 90px
Radius: square 0
North Star: "Fillmore Handbill"
Rules:
- The Handbill Is a Signal Rule. Coral and sunflower identify action and proof, never decorative surface fill.
Don't:
- Don't use orange or revive the previous orange-as-identity system on public or admin surfaces.
- Don't add rounded pill controls, decorative gradients, glow, or floating cards.
- Don't use broad coral or yellow backgrounds outside action, proof, or explicit priority states.
- Don't introduce another display font or a competing heading style.
- Don't increase component depth with drop shadows when borders and tonal contrast communicate structure.
Do:
- Do keep coral limited to actions, priorities, urgency, and proof.
- Do use Barlow Condensed for compact display numbers and headings; use Barlow for controls and body copy.
- Do preserve square corners across application controls and data regions.
- Do use black, white, graphite, and thin borders to establish hierarchy.
- Do keep tables, filters, and action links immediately understandable at desktop and mobile widths.
Components (7): Primary Button, Outline Button, Card, Form Input, Navigation, Alert, Table
Full: .impeccable/design-full.md (read a section when you need its detail)
