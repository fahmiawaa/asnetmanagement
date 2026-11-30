# DESIGN.md — ASNet Management UI System

## 1. Visual Direction & Dials
- **Aesthetic:** Modern Infrastructure & SaaS Billing Dashboard (Vercel, Linear, Cloudflare aesthetic). Clean, sharp, high-contrast, utilitarian, and scannable.
- **Dials:**
  - `ENERGY: 4` (Distinct visual hierarchy, Bento grids, crisp borders, active pill indicators, bold tabular KPI metrics)
  - `RHYTHM: 3` (Balanced breathing room on containers `p-5`/`p-6`, high data density inside operational tables `py-2.5 px-4`)
  - `MOTION: 2` (Snappy `150ms` ease-out transitions on hover, sidebar drawers, and focus states; no decorative animations)

## 2. Color Palette & Tokens (WCAG AA Compliant)
- **Canvas & Surfaces:**
  - App Background (Canvas): `#F8FAFC` (`slate-50`)
  - Card / Panel Surface: `#FFFFFF` (`white`)
  - Subtle Table Header / Muted Surface: `#F1F5F9` (`slate-100`)
  - Borders & Dividers: `1px solid #E2E8F0` (`slate-200`) — *Use crisp 1px borders instead of heavy drop shadows.*
- **Typography Colors:**
  - Primary Ink (Headings, Primary Data): `#0F172A` (`slate-900`)
  - Secondary Ink (Labels, Subtitles): `#475569` (`slate-600`)
  - Muted Ink (Placeholders, Timestamps): `#94A3B8` (`slate-400`)
- **Brand & Operational Status Accents:**
  - Primary Brand (`--blue`): `#026FAF` (Hover: `#035C91`, Soft Tint: `#E0F2FE`) — *Passes WCAG AA (5.39:1 white-on-blue, 4.70:1 blue-on-soft).*
  - Active / Lunas / Online: `#059669` (`emerald-600`, Soft Bg: `#ECFDF5`, Border: `#A7F3D0`)
  - Warning / Jatuh Tempo / Pending: `#D97706` (`amber-600`, Soft Bg: `#FFFBEB`, Border: `#FDE68A`)
  - Danger / Terisolir / Offline: `#DC2626` (`red-600`, Soft Bg: `#FEF2F2`, Border: `#FECACA`)
  - Network Topology ONT Accent: `#0369A1` (`sky-700`)

## 3. Typography & Data Formatting
- **UI Font:** `Inter`, `Plus Jakarta Sans`, system-ui, sans-serif.
  - Page Titles (`h1`): `text-xl font-semibold tracking-tight text-slate-900`
  - Section Headings (`h2`): `text-sm font-semibold text-slate-900`
  - Category / Table Headers: `text-[11px] font-semibold uppercase tracking-wider text-slate-500`
- **Monospace & Telemetry Data:** `JetBrains Mono`, `Geist Mono`, ui-monospace, monospace with `tabular-nums`.
  - **Mandatory Rule:** Apply `font-mono tabular-nums` to ALL currency values (`Rp`), IP addresses, MAC addresses, bandwidth speeds, customer counts, and invoice dates/IDs.
  - Right-align (`text-right`) all currency columns in tables.

## 4. Layout & Component Architecture
- **App Shell (`layouts/app.blade.php`):**
  - Fixed left sidebar (`w-60` / `240px`) on desktop with `border-r border-slate-200 bg-white`, grouped navigation categories, active pill states (`bg-sky-50 text-[#026FAF] font-medium`), and user profile/role footer.
  - Sticky top header (`h-16 bg-white/80 backdrop-blur border-b border-slate-200`) displaying page context and primary action buttons.
  - Mobile (`<768px`): Collapsible slide-over sidebar drawer with `44px` minimum touch targets.
- **Anti-Slop Guardrails:**
  - **NO** generic colorful circular icon badges inside KPI cards.
  - **NO** thick drop shadows (`shadow-lg`/`shadow-xl`) or decorative gradients.
  - **NO** horizontal overflow on mobile viewports (`375px`); wrap dense tables in `overflow-x-auto`.
  - Preserve 100% of existing Blade variables, `@php` blocks, `route()` helpers, and `@csrf` tokens.