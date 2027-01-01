---
name: Pangeran Gym
description: Fillmore-inspired modern fitness club and operational interface
colors:
  accent: "#b8f34a"
  accent-hover: "#8fcf2c"
  accent-text: "#c7ff72"
  danger: "#d91f26"
  background: "#101010"
  background-deep: "#090909"
  surface: "#171717"
  surface-hover: "#242424"
  border: "#383838"
  border-strong: "#777777"
  muted: "#b0b0b0"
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
    backgroundColor: "{colors.white}"
    textColor: "#111111"
    rounded: "{rounded.square}"
    padding: "9px 16px"
  button-primary-hover:
    backgroundColor: "#dedede"
    textColor: "#111111"
    rounded: "{rounded.square}"
    padding: "8px 24px"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.white}"
    rounded: "{rounded.square}"
    padding: "8px 24px"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.white}"
    rounded: "{rounded.square}"
    padding: "24px"
  input:
    backgroundColor: "#111111"
    textColor: "{colors.text}"
    rounded: "{rounded.square}"
    padding: "8px 12px"
---

# Design System: Pangeran Gym

<!-- impeccable:design-map -->
Name: Pangeran Gym
Colors: primary: accent #b8f34a; surface: surface #171717; neutral: background #101010; primary-hover: accent-hover #8fcf2c; neutral-deep: background-deep #090909; border: border #383838 (+4 more in the sidecar)
Fonts: Barlow Condensed (display, headline, title); Barlow (body, label)
Type sizes: display 4.4rem, headline 2.25rem, title 1.15rem, body 1rem, label 0.95rem
Spacing: xs 8px, sm 16px, md 24px, lg 30px, xl 45px, section 90px
Radius: square 0
North Star: "Fillmore Handbill"
Rules:
- Lime Is the Training Signal Rule. Black, graphite, and white establish hierarchy; lime marks activity and progress, while red is reserved for danger.
Don't:
- Don't use orange or revive the previous orange-as-identity system on public or admin surfaces.
- Don't add rounded pill controls, decorative gradients, glow, or floating cards.
- Don't use danger red for routine actions, navigation, or decorative accents.
- Don't introduce another display font or a competing heading style.
- Don't increase component depth with drop shadows when borders and tonal contrast communicate structure.
Do:
- Do use lime for active states and progress; reserve red for danger, destructive actions, and errors.
- Do use Barlow Condensed for compact display numbers and headings; use Barlow for controls and body copy.
- Do preserve square corners across application controls and data regions.
- Do use black, white, graphite, and thin borders to establish hierarchy.
- Do keep tables, filters, and action links immediately understandable at desktop and mobile widths.
Components (7): Primary Button, Outline Button, Card, Form Input, Navigation, Alert, Table
Full: .impeccable/design-full.md (read a section when you need its detail)
