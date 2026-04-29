# Quick Reference: Responsive Design Classes & Snippets

## 🚀 Quick Start

### 1. Use Responsive Grid System

```html
<!-- Desktop: 3 columns, Tablet: 2 columns, Mobile: 1 column -->
<div class="row">
    <div class="col-4">Card 1</div>
    <div class="col-4">Card 2</div>
    <div class="col-4">Card 3</div>
</div>

<!-- Responsive: 4 columns → 2 columns → 1 column -->
<div class="row">
    <div class="col-3">Card 1</div>
    <div class="col-3">Card 2</div>
    <div class="col-3">Card 3</div>
    <div class="col-3">Card 4</div>
</div>

<!-- Responsive: 2 columns → 1 column -->
<div class="row">
    <div class="col-6">Card 1</div>
    <div class="col-6">Card 2</div>
</div>

<!-- Full width (always 1 column) -->
<div class="row">
    <div class="col-12">Full Width Card</div>
</div>
```

### 2. Responsive Font Sizes

```css
/* Page title - scales on mobile */
h1 {
    font-size: 32px;  /* Desktop */
}

@media (max-width: 1024px) {
    h1 { font-size: 24px; }  /* Tablet */
}

@media (max-width: 768px) {
    h1 { font-size: 20px; }  /* Mobile */
}

@media (max-width: 480px) {
    h1 { font-size: 16px; }  /* Small Mobile */
}
```

### 3. Responsive Stats Cards

```html
<div class="stats-grid">
    <div class="stat-card">
        <div class="info">
            <h4>مجموع العملاء</h4>
            <h2>45</h2>
        </div>
        <div class="icon">
            <svg>...</svg>
        </div>
    </div>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);  /* Desktop: 4 columns */
        gap: 20px;
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);  /* Tablet: 2 columns */
            gap: 15px;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;  /* Mobile: 1 column */
            gap: 12px;
        }
    }
</style>
```

### 4. Responsive Tables

```html
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>البريد</th>
                <th>الهاتف</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>محمد علي</td>
                <td>example@email.com</td>
                <td>0501234567</td>
                <td>...</td>
            </tr>
        </tbody>
    </table>
</div>

<style>
    .table-wrapper {
        overflow-x: auto;  /* Enable horizontal scroll on mobile */
        -webkit-overflow-scrolling: touch;  /* Smooth scrolling on iOS */
    }

    table {
        width: 100%;
        font-size: 13px;  /* Desktop */
    }

    @media (max-width: 768px) {
        table {
            font-size: 12px;  /* Mobile */
        }
        table th { padding: 8px; }
        table td { padding: 6px; }
    }

    @media (max-width: 480px) {
        table {
            font-size: 10px;  /* Small Mobile */
        }
        table th { padding: 6px; }
        table td { padding: 4px; }
    }
</style>
```

### 5. Responsive Forms

```html
<div class="form-group">
    <label>اسم العميل</label>
    <input type="text" placeholder="أدخل الاسم" class="form-input">
</div>

<style>
    .form-group {
        margin-bottom: 16px;  /* Desktop */
    }

    .form-input {
        width: 100%;
        padding: 12px 15px;  /* Desktop */
        font-size: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .form-group {
            margin-bottom: 12px;  /* Mobile */
        }

        .form-input {
            padding: 10px 12px;  /* Mobile */
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .form-group {
            margin-bottom: 10px;  /* Small Mobile */
        }

        .form-input {
            padding: 8px 10px;  /* Small Mobile */
            font-size: 11px;
        }
    }
</style>
```

### 6. Responsive Buttons

```html
<button class="btn-primary">حفظ</button>

<style>
    .btn-primary {
        padding: 10px 20px;  /* Desktop */
        font-size: 13px;
        min-height: 44px;  /* Touch-friendly */
    }

    @media (max-width: 768px) {
        .btn-primary {
            padding: 8px 15px;  /* Mobile */
            font-size: 12px;
            width: 100%;  /* Full width on mobile */
        }
    }

    @media (max-width: 480px) {
        .btn-primary {
            padding: 6px 10px;  /* Small Mobile */
            font-size: 11px;
        }
    }
</style>
```

### 7. Responsive Spacing

```html
<div class="mt-4 mb-3 gap-2">
    <!-- Content -->
</div>

<!-- Available Utilities -->
<!-- Margin Top: .mt-1, .mt-2, .mt-3, .mt-4 (4px, 8px, 12px, 16px) -->
<!-- Margin Bottom: .mb-1, .mb-2, .mb-3, .mb-4 -->
<!-- Gap: .gap-1, .gap-2, .gap-3, .gap-4 -->
<!-- Text Align: .text-center, .text-right, .text-left -->
```

### 8. Hide/Show Elements

```html
<!-- Visible on desktop, hidden on mobile -->
<div class="hidden-mobile">Desktop Content</div>

<!-- Hidden on desktop, visible on mobile -->
<div class="hidden-desktop">Mobile Content</div>

<style>
    .hidden-mobile { display: block; }
    .hidden-desktop { display: none; }

    @media (max-width: 768px) {
        .hidden-mobile { display: none; }
        .hidden-desktop { display: block; }
    }
</style>
```

### 9. Responsive Flexbox Layout

```html
<div class="flex-row">
    <div class="flex-item">Item 1</div>
    <div class="flex-item">Item 2</div>
</div>

<style>
    .flex-row {
        display: flex;
        gap: 20px;  /* Desktop */
        flex-wrap: wrap;
    }

    .flex-item {
        flex: 1;
        min-width: 250px;  /* Minimum width */
    }

    @media (max-width: 768px) {
        .flex-row {
            gap: 12px;  /* Mobile */
        }

        .flex-item {
            min-width: 100%;  /* Full width */
            flex: 1 1 100%;
        }
    }
</style>
```

### 10. Responsive Modal

```html
<div class="custom-modal-overlay" id="myModal">
    <div class="custom-modal-box">
        <div class="modal-header">
            <h2>العنوان</h2>
            <button onclick="closeModal()">×</button>
        </div>
        <div class="modal-body">
            <!-- Content -->
        </div>
    </div>
</div>

<style>
    .custom-modal-box {
        max-width: 1200px;  /* Desktop */
        max-height: 90vh;
        width: 90%;
    }

    @media (max-width: 1024px) {
        .custom-modal-box {
            max-width: 85vw;  /* Tablet */
        }
    }

    @media (max-width: 768px) {
        .custom-modal-box {
            max-width: 95vw;  /* Mobile */
        }
    }

    @media (max-width: 480px) {
        .custom-modal-box {
            max-width: 98vw;  /* Small Mobile */
        }
    }
</style>
```

---

## 📐 Breakpoint Quick Reference

```css
/* Breakpoint Variables */
--desktop: ≥ 1024px  /* Default */
--tablet: 768px - 1024px  /* Landscape tablet */
--mobile: 480px - 768px  /* Portrait phone */
--small-mobile: < 480px  /* Small phone */
```

### Media Query Snippets

```css
/* Tablet and below */
@media (max-width: 1024px) { }

/* Mobile and below */
@media (max-width: 768px) { }

/* Small mobile and below */
@media (max-width: 480px) { }
```

---

## 🎨 Common Responsive Patterns

### Pattern 1: Card Grid
```css
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .card-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }
}
```

### Pattern 2: Two Column Layout
```css
.two-column {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .two-column {
        grid-template-columns: 1fr;
        gap: 16px;
    }
}
```

### Pattern 3: Navbar Responsive
```css
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        gap: 12px;
    }
}
```

### Pattern 4: Image Responsive
```css
img {
    max-width: 100%;
    height: auto;
    display: block;
}

@media (max-width: 768px) {
    img {
        max-width: 90%;
        margin: 0 auto;
    }
}
```

---

## 🔧 Helper Classes Template

Add these to your stylesheet for quick responsive setup:

```css
/* Responsive Text */
.text-responsive-lg { font-size: 28px; }
.text-responsive-md { font-size: 20px; }
.text-responsive-sm { font-size: 16px; }

@media (max-width: 768px) {
    .text-responsive-lg { font-size: 20px; }
    .text-responsive-md { font-size: 16px; }
    .text-responsive-sm { font-size: 13px; }
}

/* Responsive Padding */
.pad-responsive { padding: 24px; }
@media (max-width: 768px) { .pad-responsive { padding: 12px; } }

/* Responsive Margin */
.mar-responsive { margin: 20px; }
@media (max-width: 768px) { .mar-responsive { margin: 10px; } }

/* Touch-Friendly Size */
.touch-target {
    min-width: 44px;
    min-height: 44px;
    padding: 10px;
}
```

---

## 📱 Device Viewport Sizes

```
iPhone SE:       375 × 667px
iPhone 12:       390 × 844px
iPhone 12 Max:   428 × 926px
Samsung Galaxy:  360 × 800px
iPad:            768 × 1024px
iPad Pro:        1024 × 1366px
Desktop:         1366 × 768px+
```

---

## ✅ Testing Checklist for New Pages

When adding responsive styles to a new page:

- [ ] Define base styles (desktop-first)
- [ ] Add tablet breakpoint (@media max-width: 1024px)
- [ ] Add mobile breakpoint (@media max-width: 768px)
- [ ] Add small mobile breakpoint (@media max-width: 480px)
- [ ] Test sidebar on mobile
- [ ] Test buttons are 44x44px minimum
- [ ] Test forms are readable
- [ ] Test tables have scroll
- [ ] Test modals fit viewport
- [ ] Test all text is readable
- [ ] Test touch targets are tappable
- [ ] Verify no horizontal overflow

---

## 🚀 Implementation Steps for New Features

1. **Write HTML** with semantic structure
2. **Add desktop CSS** (default styles)
3. **Add tablet CSS** in `@media (max-width: 1024px)`
4. **Add mobile CSS** in `@media (max-width: 768px)`
5. **Add small mobile** in `@media (max-width: 480px)`
6. **Test** on DevTools and real devices
7. **Optimize** media queries if needed

---

## 💡 Pro Tips

1. **Mobile First**: Start with mobile styles, enhance for desktop
2. **Consistent Gaps**: Use standard gaps (12px, 16px, 20px)
3. **Touch First**: Ensure buttons are >= 44px
4. **Readable Text**: Don't go below 12px font
5. **Flexible Layouts**: Use flexbox and grid
6. **Progressive Enhancement**: Assume basic HTML works
7. **Test Early**: Check responsive at each stage

---

**Last Updated**: 2025
**Version**: 1.0
**Reference**: Use these snippets for new responsive pages

