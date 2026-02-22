# 🎨 DESIGN SYSTEM - SISTEM PEMINJAMAN BARANG

**Inspirasi:** Edtech Template (UX Pilot) dengan adaptasi untuk Inventory Management System

---

## 📐 COLOR PALETTE

### Primary Colors (Profesional untuk inventory)
```css
--color-primary: #0F766E       /* Teal - Primary brand color */
--color-primary-light: #14B8A6  /* Teal Light - Hover states */
--color-primary-dark: #0D5C52   /* Teal Dark - Active states */

--color-secondary: #06B6D4     /* Cyan - Accents */
--color-secondary-light: #22D3EE

--color-accent: #F59E0B        /* Amber - Alerts, warnings */
--color-accent-light: #FBBF24
```

### Status Colors
```css
--color-success: #10B981       /* Green - Approved, returned */
--color-warning: #F59E0B       /* Amber - Pending, caution */
--color-danger: #EF4444        /* Red - Rejected, errors */
--color-info: #3B82F6          /* Blue - Information */

--color-badge-pending: #FEF3C7  /* Light amber background */
--color-badge-approved: #DCFCE7 /* Light green background */
--color-badge-rejected: #FEE2E2 /* Light red background */
```

### Neutral Colors
```css
--color-light: #F8FAFC         /* Lightest gray - Backgrounds */
--color-lighter: #FFFFFF        /* Pure white */
--color-neutral: #64748B       /* Medium gray - Text secondary */
--color-dark: #1E293B          /* Dark gray - Text primary */
--color-darker: #0F172A        /* Very dark - Text headlines */

--color-border: #E2E8F0        /* Light border color */
--color-divider: #CBD5E1       /* Divider color */
```

---

## 🎯 TYPOGRAPHY

### Font Family
```css
body {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Poppins', 'Inter', sans-serif;
    font-weight: 600-700;
}
```

### Font Sizing Scale
```css
/* Headings */
h1 { font-size: 2.5rem; line-height: 1.2; font-weight: 700; }  /* 40px */
h2 { font-size: 2rem; line-height: 1.3; font-weight: 700; }    /* 32px */
h3 { font-size: 1.5rem; line-height: 1.4; font-weight: 600; }  /* 24px */
h4 { font-size: 1.25rem; line-height: 1.4; font-weight: 600; } /* 20px */
h5 { font-size: 1.125rem; line-height: 1.5; font-weight: 600; } /* 18px */
h6 { font-size: 1rem; line-height: 1.5; font-weight: 600; }    /* 16px */

/* Body Text */
p { font-size: 1rem; line-height: 1.6; }               /* 16px */
.text-base { font-size: 1rem; line-height: 1.5; }     /* 16px */
.text-sm { font-size: 0.875rem; line-height: 1.5; }   /* 14px */
.text-xs { font-size: 0.75rem; line-height: 1.5; }    /* 12px */

/* Display */
.text-lg { font-size: 1.125rem; line-height: 1.6; }   /* 18px */
.text-xl { font-size: 1.25rem; line-height: 1.6; }    /* 20px */
.text-2xl { font-size: 1.5rem; line-height: 1.6; }    /* 24px */
```

---

## 📏 SPACING SYSTEM

```css
/* Spacing Scale (8px base) */
--space-xs: 0.25rem;   /* 4px */
--space-sm: 0.5rem;    /* 8px */
--space-md: 1rem;      /* 16px */
--space-lg: 1.5rem;    /* 24px */
--space-xl: 2rem;      /* 32px */
--space-2xl: 3rem;     /* 48px */
--space-3xl: 4rem;     /* 64px */

/* Usage */
margin-bottom: var(--space-lg);
padding: var(--space-md) var(--space-lg);
gap: var(--space-md);
```

---

## 🎴 COMPONENTS DESIGN

### 1. CARDS
```
┌────────────────────────────────┐
│ Card                           │
├────────────────────────────────┤
│                                │
│  Content Area                  │
│  - Padding: 1.5rem (24px)     │
│  - Border-radius: 0.5rem      │
│  - Box-shadow: 0 1px 3px      │
│                                │
└────────────────────────────────┘

Variants:
- Elevated: shadow-md (hover effect)
- Flat: border only
- Outlined: border + subtle bg
```

### 2. BUTTONS
```
Primary Button:
- Background: --color-primary
- Text: White
- Padding: 12px 24px (0.75rem 1.5rem)
- Border-radius: 0.375rem (6px)
- Font-weight: 600
- Transition: 200ms ease

Secondary Button:
- Background: --color-light
- Border: 1px solid --color-border
- Text: --color-dark
- Same padding & radius

Danger Button:
- Background: --color-danger
- Text: White
- For delete/reject actions
```

### 3. BADGES
```
Badge Styles:
┌─────────────┐
│ Pending     │ ← bg: --color-badge-pending, text: --color-accent
└─────────────┘

┌─────────────┐
│ Approved    │ ← bg: --color-badge-approved, text: --color-success
└─────────────┘

┌─────────────┐
│ Rejected    │ ← bg: --color-badge-rejected, text: --color-danger
└─────────────┘

Sizing: 
- Small: 12px font, 6px 12px padding
- Medium: 14px font, 8px 16px padding (default)
- Large: 16px font, 10px 20px padding
```

### 4. FORMS
```
Input Field:
┌─────────────────────────────┐
│ Label                 *     │
├─────────────────────────────┤
│ [Input placeholder...]      │
├─────────────────────────────┤
│ Helper text or error        │
└─────────────────────────────┘

Properties:
- Height: 2.5rem (40px)
- Border: 1px solid --color-border
- Border-radius: 0.375rem
- Padding: 0.75rem 1rem
- Focus: border --color-primary, shadow-sm

Select/Dropdown:
- Same styling as input
- Icon: chevron-down on right side
- Hover: bg --color-light
```

### 5. NAVIGATION

#### Sidebar Navigation
```
┌─────────────────┐
│ Logo/Branding   │
├─────────────────┤
│ 🏠 Dashboard    │
│ 📦 Barang       │
│ 📋 Peminjaman   │
│ ⚙️  Settings    │
├─────────────────┤
│ 👤 Profile      │
│ 🚪 Logout       │
└─────────────────┘

Active state: bg --color-primary-light, color white
Hover state: bg --color-light

Width: 280px (collapsed: 80px)
Transition: 300ms ease
```

#### Topbar Navigation
```
┌──────────────────────────────────────────────────┐
│ Logo | Search | Notifications | User Dropdown   │
└──────────────────────────────────────────────────┘

Height: 65px
Background: White
Border-bottom: 1px solid --color-border
Sticky: position fixed
Z-index: 1000
```

---

## 🎯 LAYOUT GRID

```
Container: max-width 1200px
Gutter: 24px (1.5rem)
Columns: 12-column grid

Breakpoints:
- Mobile: < 640px     → 1 column
- Tablet: 640-1024px  → 2 columns
- Desktop: > 1024px   → 4-12 columns
```

---

## 📊 SHADOW & DEPTH

```css
--shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
--shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
--shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
--shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);

Usage:
- Cards: --shadow-md
- Hover effects: --shadow-lg
- Dropdowns: --shadow-lg
- Featured sections: --shadow-xl
```

---

## 🎬 ANIMATIONS & TRANSITIONS

```css
/* Transitions */
--transition-fast: 150ms ease-in-out;
--transition-base: 200ms ease-in-out;
--transition-slow: 300ms ease-in-out;

/* Standard transitions */
button: transition all var(--transition-base);
card:hover: transition transform var(--transition-fast), 
           shadow var(--transition-fast);
           
/* Micro-interactions */
- Button press: scale(0.98)
- Card hover: translateY(-2px) shadow-lg
- Input focus: shadow-sm border-primary
```

---

## 📱 RESPONSIVE DESIGN

### Mobile-First Approach
```
Base: Mobile (360px - 640px)
├─ Single column layout
├─ Stack all components vertically
├─ Full-width buttons
├─ Simplified navigation (hamburger menu)

Tablet (640px - 1024px)
├─ 2-column grid
├─ Sidebar collapse option
├─ Cards in rows of 2

Desktop (1024px+)
├─ Full multi-column layout
├─ 3-4 card columns
├─ Full sidebar navigation
├─ Optimize for 1200px width
```

---

## 🌈 CSS VARIABLES (untuk implementasi)

```css
:root {
  /* Colors */
  --primary: #0F766E;
  --primary-light: #14B8A6;
  --primary-dark: #0D5C52;
  --secondary: #06B6D4;
  --accent: #F59E0B;
  --success: #10B981;
  --warning: #F59E0B;
  --danger: #EF4444;
  --info: #3B82F6;
  
  --bg-light: #F8FAFC;
  --bg-lighter: #FFFFFF;
  --text-dark: #1E293B;
  --text-muted: #64748B;
  --border: #E2E8F0;
  
  /* Typography */
  --font-sans: 'Inter', sans-serif;
  --font-display: 'Poppins', sans-serif;
  
  /* Spacing */
  --space-xs: 0.25rem;
  --space-sm: 0.5rem;
  --space-md: 1rem;
  --space-lg: 1.5rem;
  --space-xl: 2rem;
  --space-2xl: 3rem;
  
  /* Shadows */
  --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  
  /* Transitions */
  --transition-fast: 150ms ease-in-out;
  --transition-base: 200ms ease-in-out;
}
```

---

## 🎨 EXAMPLE: COLOR COMBINATIONS

### For Different Sections:

**Dashboard Stats:**
- Primary: Teal (#0F766E)
- Stats: Mix of all colors (success, warning, danger, info)

**Barang Catalog:**
- Primary: Teal
- Categories: Use secondary/accent colors

**Approval Section (Staff):**
- Primary: Teal
- Pending: Amber
- Approved: Green
- Rejected: Red

**User Profile:**
- Primary: Teal
- Highlights: Cyan

---

## 📋 DESIGN TOKENS SUMMARY

Gunakan CSS variables untuk consistency:

```html
<!-- Button Example -->
<button class="btn btn-primary">
  Ajukan Peminjaman
</button>

<button class="btn btn-secondary">
  Batal
</button>

<!-- Card Example -->
<div class="card">
  <div class="card-header">
    <h3>Peminjaman Saya</h3>
  </div>
  <div class="card-body">
    Content here
  </div>
</div>

<!-- Badge Example -->
<span class="badge badge-pending">Menunggu</span>
<span class="badge badge-approved">Disetujui</span>
```

---

## 🔧 NEXT: Lihat file-file HTML template di folder berikutnya

Template siap pakai dengan design system ini akan dibuat dalam format Blade templates.

---

**Color Palette:**
- Teal (#0F766E) - Professional & trustworthy untuk system
- Cyan (#06B6D4) - Modern accents
- Amber (#F59E0B) - Pending/warning status
- Green (#10B981) - Success/approved status
- Red (#EF4444) - Danger/rejected status
- Neutral grays - Text & backgrounds
