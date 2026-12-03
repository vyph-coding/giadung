<!-- BACKGROUND COMPARE HANDLER (NO INTRUSIVE FLOATING BAR) -->
<script>
(function() {
    function getStoredCompare() {
        try {
            return JSON.parse(localStorage.getItem('giadung_compare_items') || '[]');
        } catch (e) {
            return [];
        }
    }

    function saveStoredCompare(items) {
        localStorage.setItem('giadung_compare_items', JSON.stringify(items));
        window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items } }));
    }

    function getStoredCategory() {
        try {
            return JSON.parse(localStorage.getItem('giadung_compare_category') || 'null');
        } catch (e) {
            return null;
        }
    }

    function saveStoredCategory(cat) {
        if (cat) {
            localStorage.setItem('giadung_compare_category', JSON.stringify(cat));
        } else {
            localStorage.removeItem('giadung_compare_category');
        }
    }

    // Global toggle function
    window.toggleProductCompare = function(productId, categoryId, categoryName, event) {
        // Handle argument polymorphism (if 2nd arg is event)
        if (categoryId && typeof categoryId === 'object' && categoryId.preventDefault) {
            event = categoryId;
            categoryId = null;
            categoryName = null;
        }

        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        // Try getting category attributes from event currentTarget if missing
        if (!categoryId && event && event.currentTarget) {
            const btn = event.currentTarget.closest('[data-compare-category-id]');
            if (btn) {
                categoryId = btn.getAttribute('data-compare-category-id');
                categoryName = btn.getAttribute('data-compare-category-name');
            }
        }

        productId = parseInt(productId);
        let items = getStoredCompare();
        let storedCat = getStoredCategory();

        if (items.includes(productId)) {
            items = items.filter(id => id !== productId);
            if (items.length === 0) {
                saveStoredCategory(null);
            }
            if (typeof showClientToast === 'function') {
                showClientToast('Đã xóa sản phẩm khỏi danh sách so sánh', 'success');
            }
        } else {
            // Enforce same-category locking
            if (items.length > 0 && storedCat && categoryId) {
                if (String(storedCat.id) !== String(categoryId)) {
                    const warnMsg = `🔒 Chỉ có thể so sánh các sản phẩm cùng loại (${storedCat.name})! Vui lòng chọn sản phẩm cùng loại hoặc xóa so sánh cũ để chọn danh mục khác.`;
                    if (typeof showClientToast === 'function') {
                        showClientToast(warnMsg, 'warning');
                    } else {
                        alert(warnMsg);
                    }
                    return false;
                }
            }

            // If empty list, record this category as locked comparison category
            if (items.length === 0 && categoryId) {
                saveStoredCategory({
                    id: categoryId,
                    name: categoryName || 'Gia dụng'
                });
                storedCat = { id: categoryId, name: categoryName || 'Gia dụng' };
            }

            if (items.length >= 4) {
                items.shift(); // keep max 4 items
            }
            items.push(productId);

            const catLabel = storedCat ? storedCat.name : categoryName;
            const msg = catLabel 
                ? `Đã thêm vào so sánh cùng loại (${catLabel})! Bạn có thể xem tại mục Tài khoản > So sánh sản phẩm`
                : 'Đã thêm vào so sánh! Bạn có thể xem tại mục Tài khoản > So sánh sản phẩm';

            if (typeof showClientToast === 'function') {
                showClientToast(msg, 'success');
            }
        }

        saveStoredCompare(items);
        updateUserMenuCompareBadge();
        updateCompareButtonsState();
        return true;
    };

    // Remove single
    window.removeProductFromCompare = function(productId, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        productId = parseInt(productId);
        let items = getStoredCompare().filter(id => id !== productId);
        if (items.length === 0) {
            saveStoredCategory(null);
        }
        saveStoredCompare(items);
        updateUserMenuCompareBadge();
        updateCompareButtonsState();
    };

    // Clear all
    window.clearProductCompare = function() {
        saveStoredCompare([]);
        saveStoredCategory(null);
        updateUserMenuCompareBadge();
        updateCompareButtonsState();
        if (typeof showClientToast === 'function') {
            showClientToast('Đã xóa toàn bộ danh sách so sánh. Bạn có thể bắt đầu so sánh loại sản phẩm mới!', 'success');
        }
    };

    // Update state of buttons across page (cards, detail page)
    function updateCompareButtonsState() {
        const items = getStoredCompare();
        document.querySelectorAll('[data-compare-product-id]').forEach(btn => {
            const pid = parseInt(btn.getAttribute('data-compare-product-id'));
            const isAdded = items.includes(pid);
            if (isAdded) {
                btn.classList.add('is-compared', 'bg-orange-500', 'text-white', 'border-orange-500');
                btn.classList.remove('bg-white/90', 'dark:bg-slate-800/90', 'text-slate-600', 'dark:text-slate-300');
                const label = btn.querySelector('.compare-btn-label');
                if (label) label.innerText = 'Đã chọn';
            } else {
                btn.classList.remove('is-compared', 'bg-orange-500', 'text-white', 'border-orange-500');
                btn.classList.add('bg-white/90', 'dark:bg-slate-800/90', 'text-slate-600', 'dark:text-slate-300');
                const label = btn.querySelector('.compare-btn-label');
                if (label) label.innerText = 'So sánh';
            }
        });
    }

    // Update counter badge in User Account dropdown
    function updateUserMenuCompareBadge() {
        const items = getStoredCompare();
        const badge = document.getElementById('user-menu-compare-badge');
        if (badge) {
            if (items.length > 0) {
                badge.innerText = items.length;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
        const profileBadge = document.getElementById('profile-compare-count-badge');
        if (profileBadge) {
            profileBadge.innerText = items.length;
        }
    }

    // Listen to events
    window.addEventListener('giadung:compare-updated', () => {
        updateUserMenuCompareBadge();
        updateCompareButtonsState();
    });

    document.addEventListener('DOMContentLoaded', () => {
        updateUserMenuCompareBadge();
        updateCompareButtonsState();
    });
})();
</script>
