# DESIGN.md: ASNet Management NOC UI System

## 1. Direction and Dials

**Modern Network Operations Center (NOC) and SaaS Billing Dashboard.** The product is an operator console where network health and money move on the same screen. Telemetry is dense, money is precise, and decoration is absent.

Design Read: infrastructure billing console for network operators, reading as a NOC command surface with fintech-grade data clarity, dial **ENERGY 5 / RHYTHM 3 / MOTION 2**.

Direction references are Ubiquiti UniFi Network for telemetry density, Linear for typographic restraint, and Stripe for billing clarity. They are references, not a layout to copy.

- **ENERGY: 5** One dark telemetry hero dominates the page. Asymmetric bento composition, sharp 1px edges, high contrast between the obsidian rail, the dark hero, and the light workspace.
- **RHYTHM: 3** Calm card padding (`p-5`/`p-6`), dense operational rows (`py-2.5 px-4`), clear separation between the hero cluster and the working tables.
- **MOTION: 2** Only 150ms ease-out transitions on hover, focus, drawer, and chart highlight. No loops, no parallax, no decorative animation.

## 2. Palette

| Token | Value | Use |
|---|---|---|
| Rail surface | `#090D16` (`bg-[#090D16]`) | Fixed command sidebar |
| Rail edge | `#1E293B` (`border-slate-800/80`) | Sidebar dividers |
| Rail text | `#CBD5E1` (`text-slate-300`) | Navigation labels |
| Active menu | `#38BDF8` (`sky-400`) | Active pill text and ring |
| Dark hero | `#0B1120` (`bg-[#0B1120]`) | Telemetry card surface |
| Command bar | `#FFFFFF` with `border-slate-200/90` | Sticky top bar |
| Workspace canvas | `#F8FAFC` (`slate-50`) | Page background |
| Card surface | `#FFFFFF` with `1px solid #E2E8F0` | Panels, tables, forms |
| Table header | `#F1F5F9` (`slate-100`) | Column headers |
| Primary ink | `#0F172A` (`slate-900`) | Headings and primary data |
| Secondary ink | `#475569` (`slate-600`) | Labels and support text |
| Muted ink | `#94A3B8` (`slate-400`) | Timestamps and placeholders |
| Brand primary | `#026FAF` | Buttons, links, focus accents |
| Brand hover | `#035C91` | Hover state |
| Active state | `#059669` (`emerald-600`) | Aktif, Lunas, Online |
| Isolated and overdue | `#DC2626` (`red-600`) | Terisolir, Jatuh Tempo |

Status colours are functional only. Text on dark surfaces uses `text-slate-300` and `text-white`, never low-contrast grey.

## 3. App Shell

### Command Sidebar
- Fixed rail, width `256px`, `w-[256px] bg-[#090D16] text-slate-300 border-r border-slate-800/80`.
- Brand lockup at the top, grouped navigation categories with `text-[11px] font-semibold uppercase tracking-wider text-slate-500`, identity and logout at the bottom.
- Active menu item uses the sharp pill: `bg-sky-500/15 text-sky-400 ring-1 ring-inset ring-sky-500/30`. Inactive items stay flat and only change on hover.
- Below `1024px` the rail becomes a slide-over drawer with an explicit hamburger label and a dark backdrop. Every interactive target is at least `44px x 44px`.

### Command Bar
- Sticky sub-header, `h-16 bg-white border-b border-slate-200/90`.
- Left side shows page context, right side holds primary actions, notification center, and profile access.
- Main content sits in `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6` on the `bg-slate-50` canvas.

## 4. Dashboard Bento Composition

The dashboard is an asymmetric 12-column grid, not a row of four identical cards. Below `1024px` every block collapses to a single column.

1. **Hero Dark Telemetry Card**, `lg:col-span-7`, `bg-[#0B1120] text-white rounded-2xl border border-slate-800`.
   - Total Pendapatan Bulan Ini in `text-3xl sm:text-4xl font-bold font-mono tabular-nums`.
   - Compact growth or cash status badge beside the label.
   - Monthly revenue trend drawn from the existing `$revenueByMonth` data using clean SVG or CSS bars. No chart library, no gradient fill, no fabricated series.
2. **Cluster Status Jaringan dan Billing**, `lg:col-span-5`, `bg-white border border-slate-200 rounded-2xl`.
   - Sharp stacked progress bar for Pelanggan Aktif versus Terisolir.
   - Three dense sub metrics: Aktif, Terisolir, Tagihan Belum Lunas.
   - Quick actions using real routes, each with a `44px` minimum touch target.
3. **Workspace Bawah**, `lg:col-span-8` and `lg:col-span-4`.
   - Left panel: Tagihan Jatuh Tempo and Pelanggan Prioritas. Initial avatar, name, package and IP address in one compact cell, status pill, right-aligned `Rp` amount, and a row detail action. Dense table wrapped in `overflow-x-auto`.
   - Right panel: Aktivitas Pembayaran Terbaru as a vertical timeline with `emerald-500` dots, customer name, payment method and time, and right-aligned green `+Rp` amount.

## 5. Typography and Data

- **UI font:** `Inter`, `Plus Jakarta Sans`, system-ui, sans-serif.
  - Page title `h1` is `text-xl font-semibold tracking-tight text-slate-900`.
  - Section heading `h2` is `text-sm font-semibold text-slate-900`.
  - Category and table header is `text-[11px] font-semibold uppercase tracking-wider text-slate-500`.
- **Data font:** `JetBrains Mono`, `Geist Mono`, ui-monospace, monospace with `tabular-nums`.
- **Mandatory rule:** every IP address, MAC address, invoice number, date, `Rp` amount, percentage, and metric number uses `font-mono tabular-nums`.
- All currency columns and financial amounts are right aligned with `text-right`.

## 6. Motion and States

- Transitions are `150ms ease-out` only on hover, focus, drawer, and chart highlight.
- Empty states name the cause and the next action. No skeleton that mimics real data.
- Focus indicator is `2px solid #026FAF` with `2px` offset.

## 7. Anti-Slop Guardrails

- No colourful circular icon badges inside KPI cards.
- No thick drop shadows (`shadow-lg`, `shadow-xl`) and no decorative gradients.
- No em dash character in any UI text. Use commas, periods, or parentheses.
- No horizontal overflow at `375px`. Wrap dense tables in `overflow-x-auto` and keep `whitespace-nowrap` only on critical columns.
- Preserve 100% of existing Blade variables, `@php` blocks, `route()` helpers, `@error`, `@method`, and `@csrf` tokens during rebuilds.
