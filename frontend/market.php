<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBridge - Market</title>
    <meta name="description" content="EduBridge Market - school requirements and items with prices.">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <style>
        :root {
            --mk-ink: #0f172a;
            --mk-muted: #475569;
            --mk-border: rgba(15, 23, 42, 0.12);
            --mk-glass: rgba(255, 255, 255, 0.78);
            --mk-glass-2: rgba(255, 255, 255, 0.62);
            --mk-shadow: 0 16px 40px rgba(2, 6, 23, 0.10);
            --mk-shadow-sm: 0 8px 24px rgba(2, 6, 23, 0.08);
            --mk-focus: 0 0 0 4px rgba(59, 130, 246, 0.18);
        }

        body {
            background:
                radial-gradient(1200px 600px at 10% -10%, rgba(59, 130, 246, 0.12) 0%, rgba(59, 130, 246, 0) 55%),
                radial-gradient(900px 500px at 90% 0%, rgba(245, 158, 11, 0.12) 0%, rgba(245, 158, 11, 0) 55%),
                linear-gradient(180deg, #f8fafc 0%, #f8fafc 50%, #ffffff 100%);
        }

        .market-filters {
            margin-top: 18px;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 12px;
            align-items: center;
        }
        .market-filters input, .market-filters select {
            width: 100%;
            padding: 12px 12px;
            border: 1px solid var(--mk-border);
            border-radius: 12px;
            background: #fff;
            outline: none;
            color: var(--mk-ink);
            transition: box-shadow 180ms ease, border-color 180ms ease, transform 180ms ease;
        }
        .market-filters input:focus, .market-filters select:focus {
            border-color: rgba(59, 130, 246, 0.45);
            box-shadow: var(--mk-focus);
        }

        .market-sticky {
            position: sticky;
            top: 86px;
            z-index: 10;
            padding-top: 10px;
        }
        .market-panel {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(15, 23, 42, 0.10);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 10px 22px rgba(2, 6, 23, 0.08);
        }
        .market-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(900px 220px at 10% 0%, rgba(59, 130, 246, 0.10) 0%, rgba(59, 130, 246, 0) 60%),
                radial-gradient(900px 220px at 90% 0%, rgba(245, 158, 11, 0.12) 0%, rgba(245, 158, 11, 0) 60%),
                repeating-linear-gradient(135deg, rgba(13, 59, 102, 0.045) 0 10px, rgba(243, 156, 18, 0.045) 10px 20px);
            opacity: 0.55;
            pointer-events: none;
        }
        .market-panel::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #0d3b66, #3b82f6, #f39c12);
            opacity: 0.95;
            pointer-events: none;
        }
        .market-panel > * {
            position: relative;
        }
        .market-panel.scrolled {
            box-shadow: 0 16px 34px rgba(2, 6, 23, 0.14);
            border-color: rgba(15, 23, 42, 0.14);
        }
        .market-toolbar {
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
        }
        .market-toolbar-left {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .market-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: rgba(255,255,255,0.88);
            color: var(--mk-ink);
            font-weight: 800;
            font-size: 0.92rem;
            cursor: pointer;
            transition: transform 140ms ease, box-shadow 140ms ease, border-color 140ms ease;
        }
        .market-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(2, 6, 23, 0.10);
            border-color: rgba(59, 130, 246, 0.32);
        }
        .market-sort {
            min-width: 210px;
        }

        .market-meta {
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            color: var(--text-light);
            font-size: 0.92rem;
        }
        .market-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(243, 156, 18, 0.12);
            border: 1px solid rgba(243, 156, 18, 0.25);
            color: #0d3b66;
            font-weight: 700;
        }
        .market-chips {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .market-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.10);
            background: rgba(255,255,255,0.88);
            color: var(--mk-ink);
            font-weight: 800;
            font-size: 0.88rem;
        }
        .market-chip button {
            border: 0;
            background: transparent;
            color: var(--mk-muted);
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
        .market-chip button:hover { color: #ef4444; }

        .market-desc {
            padding: 0 2rem 0.5rem 2rem;
            color: var(--text-light);
            font-size: 0.92rem;
            line-height: 1.45;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
        .market-badges {
            padding: 0 2rem 1rem 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .market-badge {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.2px;
            text-transform: uppercase;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(15,23,42,0.12);
            background: rgba(255,255,255,0.7);
        }
        .market-badge.price { border-color: rgba(16,185,129,0.35); background: rgba(16,185,129,0.10); color: #065f46; }
        .market-badge.status { border-color: rgba(59,130,246,0.35); background: rgba(59,130,246,0.10); color: #1e40af; }
        .market-badge.stock { border-color: rgba(245,158,11,0.45); background: rgba(245,158,11,0.12); color: #92400e; }

        .mk-skeleton {
            border-radius: 12px;
            background: linear-gradient(90deg, rgba(148,163,184,0.18), rgba(148,163,184,0.08), rgba(148,163,184,0.18));
            background-size: 180% 100%;
            animation: mkShimmer 1.2s ease-in-out infinite;
        }
        @keyframes mkShimmer {
            0% { background-position: 0% 0; }
            100% { background-position: 180% 0; }
        }

        .mk-modal {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.58);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 10000;
        }
        .mk-modal.show { display: flex; }
        .mk-modal-card {
            width: min(980px, 100%);
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 20px;
            box-shadow: var(--mk-shadow);
            overflow: hidden;
            backdrop-filter: blur(10px);
            transform: translateY(8px);
            opacity: 0;
            transition: transform 160ms ease, opacity 160ms ease;
        }
        .mk-modal.show .mk-modal-card { transform: translateY(0); opacity: 1; }
        .mk-modal-head {
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(15,23,42,0.10);
        }
        .mk-modal-head strong { color: var(--mk-ink); font-size: 1rem; }
        .mk-modal-close {
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255,255,255,0.75);
            border-radius: 12px;
            padding: 8px 10px;
            cursor: pointer;
            color: var(--mk-ink);
        }
        .mk-modal-body {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 0;
        }
        .mk-modal-media {
            background: linear-gradient(135deg, rgba(59,130,246,0.16), rgba(245,158,11,0.14));
            min-height: 360px;
        }
        .mk-modal-media img {
            width: 100%;
            height: 100%;
            min-height: 360px;
            object-fit: cover;
            display: block;
        }
        .mk-modal-info {
            padding: 16px;
        }
        .mk-modal-title {
            font-size: 1.25rem;
            font-weight: 900;
            color: var(--mk-ink);
            margin: 6px 0 10px 0;
        }
        .mk-kv {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 8px 12px;
            margin-top: 10px;
            color: var(--mk-ink);
            font-size: 0.95rem;
        }
        .mk-kv div:nth-child(odd) { color: var(--mk-muted); font-weight: 800; }
        .mk-modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }
        .mk-primary {
            border: 0;
            background: linear-gradient(135deg, #0d3b66, #1a5a8f);
            color: #fff;
            border-radius: 14px;
            padding: 12px 14px;
            font-weight: 900;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .mk-secondary {
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255,255,255,0.75);
            color: var(--mk-ink);
            border-radius: 14px;
            padding: 12px 14px;
            font-weight: 900;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .mk-toast {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 10001;
            background: rgba(15, 23, 42, 0.92);
            color: #fff;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 16px 40px rgba(2, 6, 23, 0.30);
            display: none;
            max-width: 420px;
        }
        .mk-toast.show { display: block; }

        @media (max-width: 992px) {
            .market-filters { grid-template-columns: 1fr 1fr; }
            .market-sticky { top: 76px; }
            .mk-modal-body { grid-template-columns: 1fr; }
            .mk-modal-media img { min-height: 260px; }
        }
        @media (max-width: 520px) {
            .market-filters { grid-template-columns: 1fr; }
            .market-sort { min-width: 100%; }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>

<!-- Hero / top image -->
<section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.75) 0%, rgba(243, 156, 18, 0.30) 100%), url('gallery/market image.png') center/cover no-repeat;">
    <div class="hero-container">
        <div class="hero-content">
            <h1>Market</h1>
            <p class="hero-description">
                Browse school requirements and items with prices. Filter by category and availability.
            </p>
            <div class="hero-buttons">
                <a href="#market" class="btn btn-primary">View Products <i class="fas fa-arrow-right"></i></a>
                <a href="contact.php" class="btn btn-outline-light">Need Help? <i class="fas fa-phone"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- header -->
<div class="header-flags">
    <div class="uganda-strip">
        <span class="strip-black"></span><span class="strip-yellow"></span><span class="strip-red"></span>
    </div>
    <h1><i class="fas fa-bridge"></i> Uganda Education Bridge <i class="fas fa-hands"></i></h1>
</div>

<!-- Market (events-jobs style, top-image cards) -->
<section class="events-jobs" id="market">
    <div class="section-header">
        <h2><span>School Requirements</span></h2>
        <p>Organized items from the EduBridge market</p>

        <div class="market-sticky">
            <div class="market-panel">
                <div class="market-filters" aria-label="Market filters">
                    <input id="marketSearch" type="search" placeholder="Search product">
                    <select id="marketCategory">
                        <option value="">All Categories</option>
                    </select>
                    <select id="marketStatus">
                        <option value="">Any Status</option>
                        <option value="available">available</option>
                        <option value="out_of_stock">out_of_stock</option>
                        <option value="hidden">hidden</option>
                    </select>
                </div>

                <div class="market-toolbar">
                    <div class="market-toolbar-left">
                        <button class="market-btn" id="marketClear" type="button"><i class="fas fa-eraser"></i> Clear</button>
                        <div class="market-chips" id="marketChips" aria-label="Active filters"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="market-meta">
            <div class="market-pill"><i class="fas fa-store"></i> <span id="marketCount">0</span> items</div>
            <div id="marketHint">Loading products...</div>
        </div>
    </div>

    <div class="jobs-grid" id="marketGrid" data-aos="fade-up"></div>
    <p id="marketEmpty" class="text-center" style="margin-top: 16px;">Loading products...</p>
</section>

<!-- Quick view modal -->
<div class="mk-modal" id="mkModal" aria-hidden="true">
    <div class="mk-modal-card" role="dialog" aria-modal="true" aria-label="Product details">
        <div class="mk-modal-head">
            <strong><i class="fas fa-store"></i> Product Details</strong>
            <button class="mk-modal-close" id="mkModalClose" type="button" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>
        <div class="mk-modal-body">
            <div class="mk-modal-media"><img id="mkModalImg" alt="Product image"></div>
            <div class="mk-modal-info">
                <div class="mk-modal-title" id="mkModalTitle"></div>
                <div class="market-badges" id="mkModalBadges"></div>
                <div class="mk-kv" id="mkModalKv"></div>
                <div style="margin-top: 12px; color: var(--mk-muted); font-weight: 800;">Description</div>
                <div id="mkModalDesc" style="margin-top: 6px; color: var(--mk-ink); line-height: 1.5;"></div>
                <div class="mk-modal-actions">
                    <a class="mk-primary" id="mkOrderLink" href="contact.php"><i class="fas fa-bag-shopping"></i> Order Now</a>
                    <button class="mk-secondary" id="mkCopyLink" type="button"><i class="fas fa-link"></i> Copy Link</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mk-toast" id="mkToast" role="status" aria-live="polite"></div>

<!-- Back to top -->
<button id="backToTop" class="back-to-top" type="button" aria-label="Back to top">
    <i class="fas fa-arrow-up" aria-hidden="true"></i>
</button>

<!-- Footer (matched to other pages, full width) -->
<?php include __DIR__ . '/partials/footer.php'; ?>
<?php if (false) { ?>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (!nav) return;
        nav.style.background = window.scrollY > 100 ? 'rgba(10, 44, 78, 0.98)' : 'rgba(10, 44, 78, 0.95)';
    }, { passive: true });

    // Sticky market panel shadow boost after scroll
    (function () {
        const panel = document.querySelector('.market-panel');
        if (!panel) return;
        const onScroll = () => {
            panel.classList.toggle('scrolled', window.scrollY > 140);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    })();

    // Back to Top
    (function () {
        const backToTop = document.getElementById('backToTop');
        if (!backToTop) return;

        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('show', window.scrollY > 300);
        }, { passive: true });

        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    })();

    // Market loader
    (function () {
        const grid = document.getElementById('marketGrid');
        const empty = document.getElementById('marketEmpty');
        const count = document.getElementById('marketCount');
        const hint = document.getElementById('marketHint');
        const search = document.getElementById('marketSearch');
        const categorySel = document.getElementById('marketCategory');
        const statusSel = document.getElementById('marketStatus');
        const sortSel = document.getElementById('marketSort');
        const clearBtn = document.getElementById('marketClear');
        const chipsWrap = document.getElementById('marketChips');

        const modal = document.getElementById('mkModal');
        const modalClose = document.getElementById('mkModalClose');
        const modalImg = document.getElementById('mkModalImg');
        const modalTitle = document.getElementById('mkModalTitle');
        const modalBadges = document.getElementById('mkModalBadges');
        const modalKv = document.getElementById('mkModalKv');
        const modalDesc = document.getElementById('mkModalDesc');
        const orderLink = document.getElementById('mkOrderLink');
        const copyLinkBtn = document.getElementById('mkCopyLink');
        const toast = document.getElementById('mkToast');

        if (!grid) return;

        const state = {
            items: [],
        };

        function showToast(msg) {
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('show');
            window.clearTimeout(showToast._t);
            showToast._t = window.setTimeout(() => toast.classList.remove('show'), 2000);
        }

        function safeText(v) { return String(v ?? '').trim(); }
        function money(currency, value) {
            const cur = safeText(currency) || 'UGX';
            const n = Number(value || 0);
            return `${cur} ${Number.isFinite(n) ? n.toLocaleString() : value}`;
        }
        function toNumber(v) {
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        }
        function resolveImage(src) {
            const s = safeText(src);
            if (!s) return 'gallery/student1.jpg';
            if (/^https?:\/\//i.test(s)) return s;
            return s;
        }
        function normalizeStatus(s) { return safeText(s).toLowerCase(); }

        function setOptions(select, values, placeholder) {
            if (!select) return;
            const current = select.value || '';
            select.innerHTML = '';
            const ph = document.createElement('option');
            ph.value = '';
            ph.textContent = placeholder;
            select.appendChild(ph);
            values.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v;
                opt.textContent = v;
                select.appendChild(opt);
            });
            select.value = current;
        }

        function openQuickView(item) {
            if (!modal) return;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');

            if (modalImg) modalImg.src = resolveImage(item.product_image);
            if (modalImg) modalImg.alt = safeText(item.product_name) || 'Product image';
            if (modalTitle) modalTitle.textContent = safeText(item.product_name) || 'Product';
            if (modalDesc) modalDesc.textContent = safeText(item.product_description) || 'No description provided.';

            const rows = [
                ['Category', item.category || 'N/A'],
                ['Price', money(item.currency, item.price)],
                ['Stock', (item.stock_qty === '' || item.stock_qty === null || item.stock_qty === undefined) ? 'N/A' : item.stock_qty],
                ['Status', normalizeStatus(item.status) || 'available'],
                ['Item ID', String(item.id || '')],
            ];

            if (modalKv) {
                modalKv.innerHTML = '';
                rows.forEach(([k, v]) => {
                    const kEl = document.createElement('div');
                    kEl.textContent = k;
                    const vEl = document.createElement('div');
                    vEl.textContent = String(v);
                    modalKv.appendChild(kEl);
                    modalKv.appendChild(vEl);
                });
            }

            if (modalBadges) {
                modalBadges.innerHTML = '';
                const b1 = document.createElement('span');
                b1.className = 'market-badge price';
                b1.textContent = money(item.currency, item.price);
                modalBadges.appendChild(b1);
                const b2 = document.createElement('span');
                b2.className = 'market-badge status';
                b2.textContent = normalizeStatus(item.status) || 'available';
                modalBadges.appendChild(b2);
                if (item.stock_qty !== '' && item.stock_qty !== null && item.stock_qty !== undefined) {
                    const b3 = document.createElement('span');
                    b3.className = 'market-badge stock';
                    b3.textContent = `Stock: ${item.stock_qty}`;
                    modalBadges.appendChild(b3);
                }
            }

            const url = new URL(window.location.href);
            url.searchParams.set('item', String(item.id || ''));
            window.history.replaceState({}, '', url.toString());

            if (orderLink) {
                orderLink.href = `contact.php?market_item=${encodeURIComponent(String(item.id))}`;
            }
        }

        function closeQuickView() {
            if (!modal) return;
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            const url = new URL(window.location.href);
            url.searchParams.delete('item');
            window.history.replaceState({}, '', url.toString());
        }

        function render(items) {
            grid.innerHTML = '';

            if (count) count.textContent = String(items.length);
            if (items.length === 0) {
                if (empty) empty.style.display = 'block';
                if (empty) empty.textContent = 'No products found.';
                if (hint) hint.textContent = 'Try changing filters.';
                return;
            }

            if (empty) empty.style.display = 'none';
            if (hint) hint.textContent = 'Tip: use the search box to find items faster.';

            const frag = document.createDocumentFragment();
            items.forEach(item => {
                const card = document.createElement('div');
                card.className = 'job-card';
                card.tabIndex = 0;
                card.setAttribute('role', 'button');
                card.setAttribute('aria-label', `View ${safeText(item.product_name) || 'product'}`);

                const imgWrap = document.createElement('div');
                imgWrap.className = 'job-image';
                const img = document.createElement('img');
                img.src = resolveImage(item.product_image);
                img.alt = safeText(item.product_name) || 'Product';
                imgWrap.appendChild(img);

                const title = document.createElement('h3');
                title.className = 'job-title';
                title.textContent = safeText(item.product_name) || 'Item';

                const company = document.createElement('p');
                company.className = 'job-company';
                const label = item.category ? `Category: ${item.category}` : 'School Requirement';
                company.innerHTML = '<i class="fas fa-tag"></i> ';
                company.appendChild(document.createTextNode(label));

                const badges = document.createElement('div');
                badges.className = 'market-badges';
                const bPrice = document.createElement('span');
                bPrice.className = 'market-badge price';
                bPrice.textContent = money(item.currency, item.price);
                badges.appendChild(bPrice);

                const st = normalizeStatus(item.status) || 'available';
                const bStatus = document.createElement('span');
                bStatus.className = 'market-badge status';
                bStatus.textContent = st;
                badges.appendChild(bStatus);

                if (item.stock_qty !== '' && item.stock_qty !== null && item.stock_qty !== undefined) {
                    const bStock = document.createElement('span');
                    bStock.className = 'market-badge stock';
                    bStock.textContent = `Stock: ${item.stock_qty}`;
                    badges.appendChild(bStock);
                }

                const details = document.createElement('div');
                details.className = 'job-details';

                const placeParts = [];
                if (item.category) placeParts.push(`Category: ${item.category}`);
                if (placeParts.length) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-tags"></i> ';
                    p.appendChild(document.createTextNode(placeParts.join(' | ')));
                    details.appendChild(p);
                }

                const desc = safeText(item.product_description);
                const descEl = document.createElement('div');
                descEl.className = 'market-desc';
                descEl.textContent = desc || 'No description provided.';

                const link = document.createElement('a');
                link.className = 'job-link';
                link.href = `contact.php?market_item=${encodeURIComponent(String(item.id))}`;
                link.innerHTML = 'Order Now <i class="fas fa-arrow-right"></i>';

                // Interactivity: click anywhere opens quick view; link still works.
                card.addEventListener('click', (e) => {
                    const target = e.target;
                    if (target && target.closest && target.closest('a')) return;
                    openQuickView(item);
                });
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openQuickView(item);
                    }
                });

                card.appendChild(imgWrap);
                card.appendChild(title);
                card.appendChild(company);
                card.appendChild(badges);
                card.appendChild(details);
                card.appendChild(descEl);
                card.appendChild(link);
                frag.appendChild(card);
            });

            grid.appendChild(frag);
        }

        function debounce(fn, ms) {
            let t;
            return function (...args) {
                window.clearTimeout(t);
                t = window.setTimeout(() => fn.apply(this, args), ms);
            };
        }

        function setChip(key, label, value) {
            if (!chipsWrap) return;
            const id = `chip_${key}`;
            const existing = document.getElementById(id);
            if (!value) {
                if (existing) existing.remove();
                return;
            }
            const chip = existing || document.createElement('span');
            chip.className = 'market-chip';
            chip.id = id;
            chip.innerHTML = '';
            const text = document.createElement('span');
            text.textContent = `${label}: ${value}`;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '<i class="fas fa-times"></i>';
            btn.addEventListener('click', () => {
                if (key === 'q' && search) search.value = '';
                if (key === 'category' && categorySel) categorySel.value = '';
                if (key === 'status' && statusSel) statusSel.value = '';
                applyFilters();
            });
            chip.appendChild(text);
            chip.appendChild(btn);
            if (!existing) chipsWrap.appendChild(chip);
        }

        function applyFilters() {
            const q = safeText(search?.value).toLowerCase();
            const category = safeText(categorySel?.value).toLowerCase();
            const status = safeText(statusSel?.value).toLowerCase();
            const sort = safeText(sortSel?.value) || 'newest';

            let items = state.items.slice();
            if (q) {
                items = items.filter(it => {
                    const hay = `${it.product_name} ${it.product_description} ${it.category}`.toLowerCase();
                    return hay.includes(q);
                });
            }
            if (category) items = items.filter(it => safeText(it.category).toLowerCase() === category);
            if (status) items = items.filter(it => normalizeStatus(it.status) === status);

            // sort
            if (sort === 'price_asc') items.sort((a, b) => toNumber(a.price) - toNumber(b.price));
            else if (sort === 'price_desc') items.sort((a, b) => toNumber(b.price) - toNumber(a.price));
            else if (sort === 'name_asc') items.sort((a, b) => safeText(a.product_name).localeCompare(safeText(b.product_name), undefined, { sensitivity: 'base' }));
            else items.sort((a, b) => toNumber(b.id) - toNumber(a.id)); // newest

            // chips
            setChip('q', 'Search', q ? safeText(search?.value) : '');
            setChip('category', 'Category', category ? safeText(categorySel?.value) : '');
            setChip('status', 'Status', status ? safeText(statusSel?.value) : '');

            render(items);
        }

        async function load() {
            try {
                if (empty) { empty.style.display = 'block'; empty.textContent = 'Loading products...'; }
                if (hint) hint.textContent = 'Loading products...';

                // skeletons
                grid.innerHTML = '';
                for (let i = 0; i < 6; i++) {
                    const sk = document.createElement('div');
                    sk.className = 'job-card';
                    sk.innerHTML = `
                        <div class="job-image mk-skeleton" style="height:180px;"></div>
                        <div style="padding: 16px 2rem 0 2rem;">
                            <div class="mk-skeleton" style="height: 16px; width: 82%; border-radius: 10px;"></div>
                            <div class="mk-skeleton" style="height: 12px; width: 62%; border-radius: 10px; margin-top: 10px;"></div>
                        </div>
                        <div style="padding: 16px 2rem 12px 2rem;">
                            <div class="mk-skeleton" style="height: 12px; width: 92%; border-radius: 10px;"></div>
                            <div class="mk-skeleton" style="height: 12px; width: 78%; border-radius: 10px; margin-top: 10px;"></div>
                            <div class="mk-skeleton" style="height: 12px; width: 84%; border-radius: 10px; margin-top: 10px;"></div>
                        </div>
                        <div style="padding: 0 2rem 2rem 2rem;">
                            <div class="mk-skeleton" style="height: 14px; width: 38%; border-radius: 10px;"></div>
                        </div>
                    `;
                    grid.appendChild(sk);
                }

                const marketRes = await fetch('connect.php?type=market', { cache: 'no-store' });
                const marketJson = await marketRes.json();

                const items = Array.isArray(marketJson?.market) ? marketJson.market : [];

                state.items = items.map(r => ({
                    id: Number(r.item_id || r.id || 0) || 0,
                    product_name: safeText(r.product_name),
                    product_description: safeText(r.product_description),
                    category: safeText(r.category),
                    price: r.price ?? 0,
                    currency: safeText(r.currency) || 'UGX',
                    stock_qty: r.stock_qty === null || r.stock_qty === undefined ? '' : String(r.stock_qty),
                    product_image: safeText(r.product_image),
                    status: safeText(r.status) || 'available'
                }));

                // filters options
                const categories = Array.from(new Set(state.items.map(i => i.category).filter(Boolean)))
                    .sort((a, b) => a.localeCompare(b, undefined, { sensitivity: 'base' }));
                setOptions(categorySel, categories, 'All Categories');

                // restore deep-link quick view
                const url = new URL(window.location.href);
                const itemId = url.searchParams.get('item');
                if (itemId) {
                    const match = state.items.find(i => String(i.id) === String(itemId));
                    if (match) openQuickView(match);
                }

                // default render
                applyFilters();
            } catch (e) {
                console.error('Failed to load market', e);
                if (empty) { empty.style.display = 'block'; empty.textContent = 'Failed to load products.'; }
                if (hint) hint.textContent = 'Check database connection.';
            }
        }

        const applyDebounced = debounce(applyFilters, 120);

        if (search) search.addEventListener('input', applyDebounced);
        [categorySel, statusSel, sortSel].forEach(el => {
            if (!el) return;
            el.addEventListener('change', applyFilters);
        });
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (search) search.value = '';
                if (categorySel) categorySel.value = '';
                if (statusSel) statusSel.value = '';
                if (sortSel) sortSel.value = 'newest';
                applyFilters();
            });
        }

        if (modalClose) modalClose.addEventListener('click', closeQuickView);
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeQuickView();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && modal.classList.contains('show')) closeQuickView();
        });
        if (copyLinkBtn) {
            copyLinkBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    showToast('Link copied.');
                } catch {
                    showToast('Copy failed.');
                }
            });
        }

        load();
    })();
</script>
</body>
</html>
