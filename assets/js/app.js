// Texcer Hot JavaScript - Modern Interactive Features

class TexcerApp {
    constructor() {
        this.sidebar = document.querySelector('.sidebar');
        this.menuToggle = document.querySelector('.menu-toggle');
        this.modal = document.querySelector('.modal');
        this.productCards = document.querySelectorAll('.product-card');
        this.init();
    }

    // Lightweight stub helpers for pages that don't implement full routing
    static showStub(key) {
        // Simple toast using existing instance if available
        if (window.app && typeof window.app.showNotification === 'function') {
            const map = {
                voucher: 'Voucher Saya (demo UI)'
            };
            const msg = map[key] || 'Konten akan tersedia di milestone berikutnya.';
            window.app.showNotification(msg);
        }
    }


  init() {
    this.bindEvents();
}

    bindEvents() {
        // Sidebar toggle
        this.menuToggle.addEventListener('click', () => this.toggleSidebar());
        
        // Category tabs
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('category-tab')) {
                this.filterProducts(e.target.dataset.category);
            }
        });

        // Product click modal
        document.addEventListener('click', (e) => {
            if (e.target.closest('.product-card')) {
                this.showProductModal(e.target.closest('.product-card').dataset.productId);
            }
        });

        // Bottom nav
        document.addEventListener('click', (e) => {
            if (e.target.closest('.nav-item')) {
                this.handleNavClick(e.target.closest('.nav-item').dataset.page);
            }
        });

        // Close modal
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('close-modal') || e.target.classList.contains('modal')) {
                this.closeModal();
            }
        });

        // Search
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => this.searchProducts(e.target.value), 300));
        }
    }

    toggleSidebar() {
        this.sidebar.classList.toggle('active');
        document.body.style.overflow = this.sidebar.classList.contains('active') ? 'hidden' : '';
    }

    async loadCategories() {
        try {
            const res = await fetch('api/categories.php');
            const categories = await res.json();
            const tabsContainer = document.querySelector('.category-tabs');
            tabsContainer.innerHTML = categories.map(cat => `
                <div class="category-tab ${cat.id === 1 ? 'active' : ''}" data-category="${cat.id}">
                    ${cat.name}
                </div>
            `).join('');
        } catch (err) {
            console.error('Load categories failed:', err);
        }
    }

    async loadProducts(filter = '', category = '') {
        const grid = document.querySelector('.products-grid');
        if (!grid) return;

        try {
            const params = new URLSearchParams({ search: filter || '', category: category || '' });
            const res = await fetch(`api/products.php?${params}`);
            const products = await res.json();

            if (!products || products.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-bolt"></i></div>
                        <div style="font-weight:800;">Produk belum tersedia</div>
                        <div style="color: var(--text-light); font-size: 13px;">Coba kategori lain.</div>
                    </div>
                `;
                return;
            }

            grid.innerHTML = products.map(product => `
                <div class="product-card" data-product-id="${product.id}">
                    <div class="product-glow"></div>
                    <div class="product-media">
                        <img src="${product.image}" alt="${product.name}" class="product-img" />
                    </div>
                    <div class="product-info">
                        <div class="product-row">
                            <div>
                                <div class="product-name">${product.name}</div>
                            </div>
                            <div class="product-price">Rp ${parseInt(product.price).toLocaleString()}</div>
                        </div>

                        <div class="rating-row">
                            ${this.renderStars(product.rating_avg)}
                        </div>

                        <div class="product-actions">
                            <button type="button" class="btn-secondary" data-action="detail">Detail</button>
                            <button type="button" class="btn-primary" data-action="add" onclick="event.stopPropagation(); app.addToCart(${product.id})">+ Cart</button>
                        </div>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            grid.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-triangle-exclamation"></i></div>
                    <div style="font-weight:800;">Gagal memuat produk</div>
                    <div style="color: var(--text-light); font-size: 13px;">Silakan refresh halaman.</div>
                </div>
            `;
            console.error(err);
        }
    }

    filterProducts(categoryId) {
        document.querySelectorAll('.category-tab').forEach(tab => tab.classList.remove('active'));
        event.target.classList.add('active');
        this.loadProducts('', categoryId);
    }

    async searchProducts(query) {
        this.loadProducts(query);
    }

    async showProductModal(productId) {
        try {
            const res = await fetch(`api/product_detail.php?id=${productId}`);
            const payload = await res.json();
            if (!payload.success) throw new Error(payload.error || 'not_found');

            const product = payload.product;
            const reviews = payload.reviews || [];
            const ratingAvg = payload.rating_avg;
            const ratingCount = payload.rating_count;

            const levelOptions = product.level_options ? (() => { try { return JSON.parse(product.level_options); } catch(e) { return []; } })() : [];
            const toppingOptions = product.toppings ? (() => { try { return JSON.parse(product.toppings); } catch(e) { return []; } })() : [];

            this.modal.innerHTML = `
                <div class="modal-content product-modal">
                    <span class="close-modal">&times;</span>

                    <div class="product-modal-media">
                        <div class="img-zoom-wrap">
                            <img src="${product.image}" alt="${product.name}" class="product-modal-img" />
                        </div>
                    </div>

                    <div class="product-modal-body">
                        <div class="product-modal-title">${product.name}</div>
                        <div class="product-modal-price">Rp ${parseInt(product.price).toLocaleString()}</div>

                        <div class="rating-big">
                            ${this.renderStars(ratingAvg, false)}
                            <div class="rating-big-meta">${ratingAvg !== null ? `${Number(ratingAvg).toFixed(1)} · ` : ''}${ratingCount ? `${ratingCount} ulasan` : 'Belum ada ulasan'}</div>
                        </div>

                        <div class="product-modal-desc">${product.description || ''}</div>

                        <div class="meta-row">
                            <div class="meta-pill"><i class="fas fa-box"></i> Stok: <b>${product.stock ?? '-'}</b></div>
                        </div>

                        ${levelOptions.length ? `
                            <div class="form-group">
                                <label>Level Pedas</label>
                                <div class="chip-group" data-level-group>
                                    ${levelOptions.map(l => `<button type="button" class="chip" data-level="${l}">${l}</button>`).join('')}
                                </div>
                            </div>
                        ` : ''}

                        ${toppingOptions.length ? `
                            <div class="form-group">
                                <label>Topping</label>
                                <div class="checkbox-group">
                                    ${toppingOptions.map(t => `
                                        <label class="check-chip">
                                            <input type="checkbox" name="toppings" value="${t}" />
                                            <span>${t}</span>
                                        </label>
                                    `).join('')}
                                </div>
                            </div>
                        ` : ''}

                        <div class="form-group">
                            <button class="btn-primary" id="btnBuyNow">Beli Sekarang</button>
                            <button class="btn-secondary" id="btnAddCart">Tambah Cart</button>
                            <div id="modalMsg" style="margin-top:10px; color: var(--text-light); font-size: 13px;"></div>
                        </div>

                        <div class="review-section">
                            <div class="section-title">Ulasan Pembeli</div>
                            <div class="reviews-list">
                                ${reviews.length ? reviews.map(r => `
                                    <div class="review-item">
                                        <div class="review-head">
                                            <div class="review-user"><i class="fas fa-user"></i> ${r.name}</div>
                                            <div class="review-date">${new Date(r.created_at).toLocaleDateString('id-ID')}</div>
                                        </div>
                                        <div class="review-stars">${this.renderStars(r.rating, true)}</div>
                                        <div class="review-comment">${r.comment || ''}</div>
                                    </div>
                                `).join('') : `<div class="empty-small">Belum ada ulasan untuk produk ini.</div>`}
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // default level
            const firstChip = this.modal.querySelector('[data-level-group] .chip');
            if (firstChip) {
                firstChip.classList.add('active');
                firstChip.parentElement.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
                firstChip.classList.add('active');
            }

            this.modal.style.display = 'flex';

            // chip select
            this.modal.querySelectorAll('[data-level-group] .chip').forEach(chip => {
                chip.addEventListener('click', () => {
                    this.modal.querySelectorAll('[data-level-group] .chip').forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                });
            });

            const buyNowBtn = this.modal.querySelector('#btnBuyNow');
            const addCartBtn = this.modal.querySelector('#btnAddCart');
            const modalMsg = this.modal.querySelector('#modalMsg');

            const submitAdd = async (redirectCheckout) => {
                modalMsg.textContent = 'Memproses...';

                const levelActive = this.modal.querySelector('[data-level-group] .chip.active');
                const level = levelActive ? levelActive.dataset.level : '';
                const toppings = Array.from(this.modal.querySelectorAll('input[name="toppings"]:checked')).map(i => i.value);

                const fd = new FormData();
                fd.append('product_id', productId);
                fd.append('level', level);
                fd.append('toppings', JSON.stringify(toppings));

                const r2 = await fetch('api/cart.php', { method: 'POST', body: fd });
                const data2 = await r2.json();
                if (!data2.success) {
                    modalMsg.textContent = data2.error || 'Gagal menambah cart';
                    modalMsg.style.color = '#ff6b6b';
                    return;
                }

                modalMsg.textContent = 'Berhasil!';
                modalMsg.style.color = 'var(--accent-gold)';
                if (redirectCheckout) window.location.href = 'checkout.php';
            };

            if (buyNowBtn) buyNowBtn.addEventListener('click', () => submitAdd(true));
            if (addCartBtn) addCartBtn.addEventListener('click', () => submitAdd(false));
        } catch (err) {
            console.error('Product modal failed:', err);
        }
    }

    closeModal() {
        this.modal.style.display = 'none';
    }

    async addToCart(productId) {
        const formData = new FormData();
        formData.append('product_id', productId);

        try {
            const res = await fetch('api/cart.php', {
                method: 'POST',
                body: formData
            });
            const result = await res.json();
            if (result.success) {
                this.showNotification('Ditambahkan ke cart!');
            } else {
                this.showNotification(result.error || 'Gagal tambah cart');
            }
        } catch (err) {
            console.error('Add to cart failed:', err);
        }
    }

    handleNavClick(page) {
        document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
        event.target.closest('.nav-item').classList.add('active');
        
        switch(page) {
            case 'cart':
                window.location.href = 'cart.php';
                break;
            case 'orders':
                window.location.href = 'orders.php';
                break;
            case 'profile':
                window.location.href = 'profile.php';
                break;
        }
    }

    renderStars(value, compact = false) {
        const v = value === null || value === undefined ? 0 : Number(value);
        const full = Math.floor(v);
        const stars = Array.from({ length: 5 }).map((_, i) => {
            const filled = i < full;
            return `<i class="fas fa-star ${filled ? 'star-filled' : 'star-empty'}"></i>`;
        }).join('');
        return `<div class="stars ${compact ? 'stars-compact' : ''}">${stars}</div>`;
    }

    showNotification(message) {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position:fixed; top:100px; right:20px; background:var(--glass-bg); 
            color:var(--text-white); padding:18px 24px; border-radius:18px; 
            border:1px solid var(--glass-border); backdrop-filter:var(--blur-bg);
            z-index:4000; transform:translateX(420px); transition:all 0.3s ease;
            max-width: 90vw;
        `;
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => toast.style.transform = 'translateX(0)', 100);
        setTimeout(() => {
            toast.style.transform = 'translateX(420px)';
            setTimeout(() => toast.remove(), 300);
        }, 2600);
    }
}


// Utils
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Icon library (Font Awesome CDN in HTML)
const icons = {
    home: '🏠',
    cart: '🛒',
    orders: '📦',
    profile: '👤',
    search: '🔍',
    notify: '🔔'
};

// Init app
const app = new TexcerApp();

// Service worker for offline (future)
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js');
}