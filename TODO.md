# TODO: Update admin profile link in layout.app

**Status: [ ] Not started | [ ] In progress | [x] Completed**

## Steps:

1. [x] Create TODO.md with plan steps ✅
2. [x] Edit resources/views/layouts/app.blade.php to add Profile nav item to sidebar:
    - Added to $links array: route('admin.profile.edit'), icon 'fa-user', label 'Profile', active 'admin.profile\*'
    - Positioned after Tasks ✅
3. [x] Test navigation: Verified Profile link appears in sidebar (added to $links after Tasks) and uses route('admin.profile.edit') ✅
4. [x] Clear view cache: `php artisan view:clear` executed ✅
5. [x] Task completed: Updated admin profile link in layouts/app.blade.php ✅

---

name: "PSALM Ministry Monitoring Design System"
description: "A clean, trustworthy, green-anchored design system for the PSALM Siquijor District Ministry Monitoring System."

---

## Overview

The PSALM Ministry Monitoring System serves ministry leaders, campus missionaries, and CCL leaders across Siquijor District with clarity, warmth, and operational precision. The visual language balances **Corporate / Modern** data clarity with a welcoming, campus-focused **Minimalism** — generous breathing room, crisp tabular metrics, and an unmistakable forest-and-emerald green identity rooted in growth and transformation (_Reach the Campus, Transform the World_).

## Colors

The palette is anchored on PSALM's four green identity colors — **Primary Green** (`#15803D`), **Secondary Green** (`#16A34A`), **Accent Green** (`#10B981`), and **Light Green** (`#DCFCE7`) — paired with clean, neutral-tinted off-white surfaces for effortless scanning across data-dense dashboards, tables, and monitoring reports.

- **Primary Green (`#15803D`):** Drives primary actions, active navigation states, and key ministry indicators.
- **Secondary Green (`#16A34A`):** Supports secondary actions, chart series, and active progress fills.
- **Accent Green (`#10B981`):** Highlights positive trends, milestone completions, and live status accents.
- **Light Green (`#DCFCE7`):** Provides soft container backgrounds for active nav items, metric icon badges, and positive status pills.

```yaml
colors:
    primary-green: "#15803D"
    secondary-green: "#16A34A"
    accent-green: "#10B981"
    light-green: "#DCFCE7"
    primary: "#15803D"
    on-primary: "#FFFFFF"
    primary-container: "#DCFCE7"
    on-primary-container: "#003916"
    secondary: "#16A34A"
    on-secondary: "#272727"
    secondary-container: "#C5FFC8"
    on-secondary-container: "#003914"
    tertiary: "#006C49"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#BEFFDB"
    on-tertiary-container: "#002113"
    surface: "#F9FEF4"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F6FFF2"
    surface-container: "#EDF2E9"
    surface-container-high: "#E8F4E5"
    surface-container-highest: "#DFE4DB"
    on-surface: "#181D17"
    on-surface-variant: "#434842"
    outline: "#737971"
    outline-variant: "#C3C8BF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#410002"
    warning: "#B45309"
    on-warning: "#FFFFFF"
    warning-container: "#FEF3C7"
    on-warning-container: "#451A03"
```

## Typography

A three-role typographic hierarchy pairs **Archivo** for crisp, structured headings with **PT Sans** for warm, highly legible body and table copy, and **Source Code Pro** for tabular numeric figures, percentages, and reporting codes.

```yaml
typography:
    display-lg:
        fontFamily: "Archivo"
        fontSize: 36px
        fontWeight: 700
        lineHeight: 44px
        letterSpacing: -0.5px
    display-lg-mobile:
        fontFamily: "Archivo"
        fontSize: 28px
        fontWeight: 700
        lineHeight: 34px
        letterSpacing: -0.25px
    headline-lg:
        fontFamily: "Archivo"
        fontSize: 28px
        fontWeight: 700
        lineHeight: 34px
        letterSpacing: -0.25px
    headline-lg-mobile:
        fontFamily: "Archivo"
        fontSize: 22px
        fontWeight: 700
        lineHeight: 28px
        letterSpacing: -0.15px
    headline-md:
        fontFamily: "Archivo"
        fontSize: 22px
        fontWeight: 600
        lineHeight: 28px
        letterSpacing: -0.15px
    headline-sm:
        fontFamily: "Archivo"
        fontSize: 18px
        fontWeight: 600
        lineHeight: 24px
        letterSpacing: 0px
    title-lg:
        fontFamily: "PT Sans"
        fontSize: 18px
        fontWeight: 700
        lineHeight: 24px
        letterSpacing: 0px
    title-md:
        fontFamily: "PT Sans"
        fontSize: 16px
        fontWeight: 700
        lineHeight: 22px
        letterSpacing: 0px
    title-sm:
        fontFamily: "PT Sans"
        fontSize: 14px
        fontWeight: 700
        lineHeight: 20px
        letterSpacing: 0px
    body-lg:
        fontFamily: "PT Sans"
        fontSize: 16px
        fontWeight: 400
        lineHeight: 24px
        letterSpacing: 0px
    body-md:
        fontFamily: "PT Sans"
        fontSize: 14px
        fontWeight: 400
        lineHeight: 20px
        letterSpacing: 0px
    body-sm:
        fontFamily: "PT Sans"
        fontSize: 12px
        fontWeight: 400
        lineHeight: 16px
        letterSpacing: 0.1px
    label-lg:
        fontFamily: "PT Sans"
        fontSize: 14px
        fontWeight: 700
        lineHeight: 20px
        letterSpacing: 0.1px
    label-md:
        fontFamily: "PT Sans"
        fontSize: 12px
        fontWeight: 700
        lineHeight: 16px
        letterSpacing: 0.2px
    label-sm:
        fontFamily: "PT Sans"
        fontSize: 11px
        fontWeight: 700
        lineHeight: 14px
        letterSpacing: 0.3px
    mono-md:
        fontFamily: "Source Code Pro"
        fontSize: 14px
        fontWeight: 600
        lineHeight: 20px
        letterSpacing: 0px
    mono-sm:
        fontFamily: "Source Code Pro"
        fontSize: 12px
        fontWeight: 500
        lineHeight: 16px
        letterSpacing: 0px
```

## Layout & Spacing

The application uses a **Fixed Sidebar + Fluid Main Content** shell on desktop (`1280px+`), with an independently scrollable `260px` left sidebar and an independently scrollable main workspace. On tablet and mobile, the sidebar collapses into a slide-over drawer triggered from the top bar. Content inside the main area uses a 12-column responsive CSS Grid on an `8px` spacing scale (`4px` half-step for compact controls).

```yaml
spacing:
    gutter-xs: 4px
    gutter-sm: 8px
    gutter-md: 16px
    gutter-lg: 24px
    gutter-xl: 32px
    section: 32px
    page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **Tonal Layers** and **Low-contrast Outlines** (`outline-variant` `#C3C8BF` at 1px) rather than heavy drop shadows. The page canvas sits on `surface` (`#F9FEF4`), while cards and data panels sit on `surface-container-lowest` (`#FFFFFF`) with crisp 1px borders. Interactive dropdowns and modals use a subtle ambient shadow tinted with deep forest neutral.

## Shapes

Friendly, approachable geometry with medium rounded corners (`12px`) on cards and panels, `8px` on buttons, inputs, and sidebar nav items, and full pill radii (`9999px`) on status badges and progress bars.

```yaml
rounded:
    sm: 4px
    DEFAULT: 8px
    md: 12px
    lg: 16px
    xl: 24px
    full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, purposeful, and understated. Interactive hover and active states resolve in `120ms`, while drawers and modals decelerate smoothly over `220ms`. Respect `prefers-reduced-motion` and animate only `transform`, `opacity`, and `color`.

```yaml
motion:
    state-change:
        duration: 120ms
        delay: 0ms
        timingFunction: ease-out
    surface-enter:
        duration: 220ms
        delay: 0ms
        timingFunction: cubic-bezier(0.2, 0, 0, 1)
    surface-exit:
        duration: 150ms
        delay: 0ms
        timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Clear, encouraging, and grounded. Write like a trusted ministry coordinator—direct and factual without cold corporate jargon.
- **Capitalisation:** Title Case for page titles, navigation items, and card headers; Sentence case for descriptions, table cells, and helper text.
- **Terminology:** Use official PSALM terms consistently: _Evangelistic Contacts_, _Spiritual Interest_, _Decisions for Christ_, _Disciples_, _CCL Leaders_, _CCL Sessions_, _Caring Circle Lessons (CCL)_, _Follow-up_, _District_, _Campus_.
- **Button and action labels:** Action-oriented verb phrases (`Record Contact`, `Export Report`, `Reset Filters`).
- **Numbers and dates:** Use `tabular-nums` for all metrics, percentages, and counts. Format dates as `MMM D, YYYY` (e.g., `Dec 1, 2026`) in `Asia/Manila` timezone.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Select** → `@components/select.html` — `select-native`, `select-custom`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
