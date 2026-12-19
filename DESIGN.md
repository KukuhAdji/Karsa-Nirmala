# "Neon Neural Editorial"
description: "An obsidian-dark editorial design system pairing neon green and cyber cyan gradients with an animated neural network background and responsive, motion-rich cards."

---

# [Design.md](http://design.md/)

## Overview

This design system adapts the editorial, long-form narrative structure into a dark, cyber-editorial aesthetic. The entire page sits on a deep obsidian canvas (`{colors.background}`) infused with a subtle, continuous **animated neural network background**—interconnected glowing nodes and synaptic pulse lines drifting behind the content layer.

The monochrome starkness of the original system is replaced by a high-contrast dark palette anchored by **Neon Green** (`{colors.neon-green}` / `{colors.primary}`), harmonized with **Cyber Cyan** (`{colors.secondary}`) and **Electric Violet** (`{colors.tertiary}`). Key sections—including the hero band, feature highlights, and interactive card borders—use directional and radial gradients to create depth without sacrificing legibility.

Features are presented in **responsive, animated cards** (`{colors.surface-container}` with frosted glassmorphism and `{rounded.xl}` corners) that reflow fluidly from a two-column desktop grid to a single-column mobile stack, responding to hover and scroll with smooth elevation, border-glow gradients, and staggered entrance motion.

**Key Characteristics:**

- Deep obsidian canvas (`{colors.background}`) with an animated, low-opacity neural network node-and-synapse background
- Neon green (`{colors.neon-green}`) paired with cyber cyan (`{colors.secondary}`), electric violet (`{colors.tertiary}`), and deep emerald-slate surfaces
- Multi-stop gradients on the hero band, section transitions, active pills, and interactive card borders
- Responsive, animated glassmorphic cards with hover lift, luminous border glow, and staggered scroll reveals
- `Newsreader` serif at 600 with tight tracking for emotional headlines, paired with `Inter` (300–400) for crisp body copy and `DM Mono` for uppercase eyebrows
- Sticky frosted tab track and bottom-pinned download bar adapted to dark translucent surfaces

## Colors

The palette is built around **Neon Green** (`#39FF14`) on deep obsidian-emerald surfaces (`#09100E`), paired with **Cyber Cyan** (`#00E3FD`) and **Electric Violet** (`#AC8AFF`) for gradients and secondary accents. All foreground/background pairs meet WCAG AA (≥ 4.5:1) contrast.

### Brand, Accent & Gradients

- **Neon Green** (`{colors.neon-green}`): Pure `#39FF14` used for neural network nodes, gradient stops, glowing borders, and decorative accents.
- **Primary** (`{colors.primary}`): Contrast-tuned neon green (`#8CFC6F`) for active pills, primary buttons, and key interactive highlights, paired with `{colors.on-primary}` (`#0C5F00`).
- **Secondary — Cyber Cyan** (`{colors.secondary}`): `#00E3FD` for gradient pairings with neon green, secondary neural pathways, and active focus rings.
- **Tertiary — Electric Violet** (`{colors.tertiary}`): `#AC8AFF` for subtle ambient radial glows and tertiary data accents.
- **Gradients (Applied to Specific Sections)**:
    - **Hero Band Gradient**: `linear-gradient(135deg, #000000 0%, #09100E 55%, #053900 100%)` layered with a subtle radial glow (`radial-gradient(circle at 50% 20%, rgba(57, 255, 20, 0.14), rgba(0, 227, 253, 0.06) 45%, transparent 75%)`).
    - **Section Transition Gradient**: `linear-gradient(180deg, rgba(57, 255, 20, 0.07) 0%, rgba(0, 227, 253, 0.03) 50%, transparent 100%)` applied to the top edge of major feature and timeline sections.
    - **Neon Border Gradient**: `linear-gradient(135deg, rgba(57, 255, 20, 0.55), rgba(0, 227, 253, 0.35), rgba(172, 138, 255, 0.25))` used on hovered cards and featured containers.

### Surface & Text

- **Background / Surface** (`{colors.background}` / `{colors.surface}`): `#09100E` deep obsidian-emerald canvas behind the neural network layer.
- **Surface Container Tiers**: `#0D1513` (`surface-container-low`), `#131B19` (`surface-container`), `#18211F` (`surface-container-high`), and `#1E2825` (`surface-container-highest`) for cards, sticky tracks, and elevated panels.
- **On Surface** (`{colors.on-surface}`): `#EEF5F1` crisp off-white for headlines, question rows, and primary copy.
- **On Surface Variant** (`{colors.on-surface-variant}`): `#A5ADA9` muted sage-grey for feature copy, section intros, and timeline notes.
- **Outline & Hairlines**: `#6F7774` (`outline`) and `#424947` (`outline-variant`) for subtle card edges, question rules, and timeline rails.

```yaml
colors:
  neon-green: "#39FF14"
  cyber-cyan: "#00E3FD"
  electric-violet: "#AC8AFF"
  obsidian: "#09100E"
  dark:
    primary: "#8CFC6F"
    on-primary: "#0C5F00"
    primary-container: "#49B733"
    on-primary-container: "#032A00"
    secondary: "#00E3FD"
    on-secondary: "#004D57"
    secondary-container: "#006875"
    on-secondary-container: "#E8FBFF"
    tertiary: "#AC8AFF"
    on-tertiary: "#280067"
    tertiary-container: "#8F60FA"
    on-tertiary-container: "#000000"
    error: "#FF7351"
    on-error: "#450900"
    error-container: "#B92902"
    on-error-container: "#FFD2C8"
    background: "#09100E"
    on-background: "#EEF5F1"
    surface: "#09100E"
    surface-dim: "#09100E"
    surface-bright: "#232E2B"
    surface-container-lowest: "#000000"
    surface-container-low: "#0D1513"
    surface-container: "#131B19"
    surface-container-high: "#18211F"
    surface-container-highest: "#1E2825"
    on-surface: "#EEF5F1"
    surface-variant: "#1E2825"
    on-surface-variant: "#A5ADA9"
    outline: "#6F7774"
    outline-variant: "#424947"
    inverse-surface: "#F4FBF7"
    inverse-on-surface: "#4F5754"
    inverse-primary: "#106F00"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

### Font Family

**Newsreader** (600, tight tracking) sets all emotional headlines and display statements. **Inter** (300–400) carries all body copy, card descriptions, buttons, and tabs. **DM Mono** (400, uppercase with wide tracking) appears in platform eyebrows, neural telemetry labels, and metadata tags.

### Principles

Serif for feeling, grotesque for instruction, monospace for technical clarity. Tracking is tight at display scale and relaxes with each step down. Emphasis inside answers moves only from 350/300 to 500, or uses `{colors.primary}` for key inline highlights.

```yaml
typography:
  display-lg:
    fontFamily: "Newsreader"
    fontSize: 76px
    fontWeight: 600
    lineHeight: 86px
    letterSpacing: -3.5px
  display-lg-mobile:
    fontFamily: "Newsreader"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -1.2px
  headline-lg:
    fontFamily: "Newsreader"
    fontSize: 64px
    fontWeight: 600
    lineHeight: 72px
    letterSpacing: -2.8px
  headline-lg-mobile:
    fontFamily: "Newsreader"
    fontSize: 30px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -1px
  headline-md:
    fontFamily: "Newsreader"
    fontSize: 48px
    fontWeight: 600
    lineHeight: 55px
    letterSpacing: -1.9px
  headline-md-mobile:
    fontFamily: "Newsreader"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.8px
  headline-sm:
    fontFamily: "Newsreader"
    fontSize: 38px
    fontWeight: 400
    lineHeight: 48px
    letterSpacing: -1.1px
  headline-sm-mobile:
    fontFamily: "Newsreader"
    fontSize: 24px
    fontWeight: 400
    lineHeight: 31px
    letterSpacing: -0.5px
  title-lg:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 300
    lineHeight: 36px
    letterSpacing: -0.8px
  title-md:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: -0.4px
  body-lg:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 300
    lineHeight: 29px
    letterSpacing: -0.3px
  body-md:
    fontFamily: "Inter"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 25px
    letterSpacing: -0.2px
  label-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: -0.15px
  mono-sm:
    fontFamily: "DM Mono"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 1.8px
  key-xs:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: -0.2px
```

## Layout & Spacing

### Grid, Container & Neural Canvas

The page renders inside a **1069px** centered content column (within 185px margins at 1440px) floating above a full-viewport (`100vw × 100vh`, `position: fixed`, `z-index: 0`) **neural network canvas**. All content sections sit at `z-index: 1` or higher with generous breathing room so the animated neural connections remain visible between sections and behind translucent glass cards.

### Responsive Card Grid Strategy

Cards use a fluid CSS Grid (`grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr))`) with a `32px` to `72px` gap on desktop, collapsing cleanly to a single column (`16px`–`24px` gap) on tablet and mobile.

| Breakpoint | Width | Key Layout & Card Changes |
| --- | --- | --- |
| Desktop | ≥ 1100px | 2-column feature card grid (`498px` cells, `72px` gutter), `185px` side margins |
| Laptop | 1000–1099px | Fluid 2-column card grid, narrower side margins (`64px`) |
| Tablet | 800–999px | Scaled headings (`-mobile` tokens), timeline stacks above rail, 2-col compact cards |
| Mobile | 641–799px | Single-column responsive cards, media frame stacks above copy |
| Small | ≤ 640px | Full-width cards (`20px` padding), horizontal-scroll tab track, stacked bar actions |

```yaml
spacing:
  xxs: 4px
  xs: 8px
  sm: 16px
  md: 24px
  lg: 32px
  xl: 72px
  xxl: 100px
  section: 116px
  section-lg: 150px
```

## Elevation & Depth

Depth is achieved through **translucent obsidian glassmorphism**, **tonal container tiers**, and **neon-tinted ambient glows** rather than heavy drop shadows:

- **Level 0 (Neural Canvas)**: Fixed background layer (`#09100E`) with animated neural nodes (`#39FF14` at 25–45% opacity) and synaptic lines (`#00E3FD` / `#39FF14` at 10–20% opacity).
- **Level 1 (Rest Cards & Tracks)**: `rgba(19, 27, 25, 0.72)` with `backdrop-filter: blur(16px)` and a `1px` `rgba(140, 252, 111, 0.14)` hairline border.
- **Level 2 (Interactive Card Hover)**: Elevates with `0 12px 36px rgba(0, 0, 0, 0.45)` plus a neon outer glow (`0 0 24px rgba(57, 255, 20, 0.18)`) and a gradient border (`#39FF14` to `#00E3FD`).
- **Level 3 (Sticky Tab Track)**: `rgba(13, 21, 19, 0.82)` with `20px` backdrop blur and `0 8px 24px rgba(0, 0, 0, 0.5)`.
- **Level 4 (Download Bar)**: Pinned bottom bar with `rgba(9, 16, 14, 0.88)` backdrop blur, `1px` top border (`rgba(57, 255, 20, 0.2)`), and upward shadow `0 -8px 28px rgba(0, 0, 0, 0.5)`.

## Shapes

Rounded geometry softens the technical neon-and-obsidian palette. Cards use generous `{rounded.xl}` (`32px`) corners on desktop (scaling to `{rounded.lg}` `16px` on compact mobile viewports), while switches and tracks remain full pills.

```yaml
rounded:
  none: 0px
  xs: 5px
  sm: 8px
  md: 12px
  lg: 16px
  xl: 32px
  pill: 60px
  full: 9999px
```

## Motion & Micro-interaction

Motion balances calm editorial pacing with responsive, living feedback:

- **Neural Network Background (`neural-pulse`)**: Continuous, slow autonomous drift of nodes and synaptic pulse packets along connection lines (`transform` and `opacity` only, 60fps canvas or SVG/CSS composite). Opacity stays subtle (`0.12`–`0.40`) so text contrast is never compromised.
- **Responsive & Animated Cards (`card-hover`, `card-enter`)**:
    - **Entrance**: Cards fade and slide upward (`translateY(24px) -> 0`, `opacity: 0 -> 1`) with a `60ms` stagger per card as they enter the viewport.
    - **Hover / Focus**: Cards lift (`translateY(-6px)`), transition their border from subtle outline to a neon-green/cyan gradient glow, and gently scale their internal media frame (`scale(1.03)` inside `overflow: hidden`).
- **Restraint**: Honour `prefers-reduced-motion: reduce` by pausing neural network particle drift, disabling card hover translations, and rendering static gradient borders. Animate only GPU-composited properties (`transform`, `opacity`).

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  card-hover:
    duration: 280ms
    delay: 0ms
    timingFunction: cubic-bezier(0.16, 1, 0.3, 1)
  card-enter:
    duration: 500ms
    delay: 60ms
    timingFunction: cubic-bezier(0.16, 1, 0.3, 1)
  surface-enter:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
  neural-pulse:
    duration: 4000ms
    delay: 0ms
    timingFunction: ease-in-out
```

## Voice & Content Strategy

- **Tone of voice**: Thoughtful, transparent, and forward-looking—combining human editorial warmth with quiet technical confidence.
- **Capitalisation**: Sentence case for headings, buttons, and accordion questions; tracked uppercase (`DM Mono`) exclusively for short platform and telemetry eyebrows (`ON MACOS`, `NEURAL CORE`).
- **Action labels**: Verb-led, outcome-oriented labels ("Read announcement", "Download Dia", "Move your Arc setup to Dia") rather than generic "Submit" or "OK".
- **States**: Empty, loading, and error states pair clear status copy with a concrete next action and never rely on color alone.

## Component Specifications

### Interactive & Animated Cards

- **Feature Card (`feature-card`)**: Responsive glassmorphic container (`{colors.surface-container}` at 72% opacity, `backdrop-filter: blur(16px)`), `{rounded.xl}` corners, `24px`–`32px` internal padding. Contains an `overflow: hidden` `{rounded.lg}` media frame at top, `Newsreader` `{typography.headline-md}` title in `{colors.on-surface}`, and `Inter` `{typography.body-lg}` copy in `{colors.on-surface-variant}`. Animates with `card-enter` on scroll and `card-hover` lift + neon-green/cyan gradient border glow on pointer hover.

### Buttons & Switchers

- **Primary Neon Pill (`button-pill-neon`)**: Background `{colors.primary}` (`#8CFC6F`), text `{colors.on-primary}` (`#0C5F00`), `{typography.label-lg}`, `{rounded.pill}`, `height: 50px`, subtle neon box-shadow on hover.
- **Outlined Gradient Action (`button-outline-neon`)**: Background `{colors.surface-container-low}`, text `{colors.on-surface}`, `1px` `{colors.primary}` border (or neon-to-cyan gradient ring), `{typography.label-lg}`, `{rounded.md}`, `height: 60px`.
- **Ghost Action (`button-ghost`)**: Transparent background, text `{colors.on-surface-variant}`, `{typography.label-md}`, `{rounded.md}`, `height: 60px`.
- **Pill Track & Active Capsule**: Frosted `{colors.surface-container-high}` track (`{rounded.full}`, `4px` padding) with an active capsule in `{colors.primary}` and text in `{colors.on-primary}`.

### Signature Sections

- **Neural Hero Band (`hero-band`)**: `567px`+ opening band with the Hero Band Gradient (`#000000` -> `#09100E` -> `#053900`), ambient neon-green radial glow, and full-bleed animated neural network canvas behind the centered `Newsreader` display headline.
- **Question Accordion (`faq-row`)**: Full-width row on `{colors.outline-variant}` bottom hairline (`75px` height), expanding smoothly with `surface-enter` motion.
- **Sticky Tab Track & Download Bar**: Frosted dark glass bars with `backdrop-filter: blur(20px)` and subtle neon-green top/bottom hairlines.

## Do's and Don'ts

### Do

- Keep the animated neural network background subtle (`12%–40%` opacity) so all foreground text maintains ≥ 4.5:1 contrast.
- Pair Neon Green (`#39FF14` / `#8CFC6F`) with Cyber Cyan (`#00E3FD`) and deep obsidian surfaces (`#09100E`, `#131B19`) for gradients and glowing card borders.
- Use responsive grid rules and fluid padding on every card, with GPU-composited hover/entrance animations (`transform`, `opacity`).
- Honour `prefers-reduced-motion: reduce` for both the neural network background and card micro-interactions.
- Use `Newsreader` (600) for emotional headings, `Inter` (300–400) for body copy, and `DM Mono` for uppercase eyebrows.

### Don't

- Don't use pure `#39FF14` neon green as a background behind white text (always use `#8CFC6F` with `#0C5F00` text, or `#09100E` / `#131B19` surfaces with `#8CFC6F` / `#EEF5F1` text).
- Don't apply heavy, opaque gradients across the entire reading area—reserve gradients for the hero band, section transitions, active states, and card borders.
- Don't animate layout-triggering properties (`width`, `height`, `top`, `left`) on cards or neural nodes.
- Don't leave cards static or fixed-width on small viewports.