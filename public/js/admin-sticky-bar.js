/**
 * Admin Sticky Bar & Pinned Table Header Engine for GiaDungPro
 * Tự động gắn kết liền mạch (seamlessly merged) tiêu đề bảng quản lý (thead)
 * vào đáy thanh tìm kiếm & lọc (admin-sticky-bar) khi cuộn chuột xuống,
 * tạo thành một khối điều khiển thống nhất 100% khớp viền, mượt mà và chuẩn xác.
 */
(function () {
    let scrollContainer = null;
    let pinnedHeaderEl = null;
    let activeRealTable = null;
    let tableObserver = null;
    let boundRealWrapper = null;
    let horizontalScrollHandler = null;

    function cleanupPinnedHeader() {
        if (pinnedHeaderEl) {
            pinnedHeaderEl.remove();
            pinnedHeaderEl = null;
        }
        if (boundRealWrapper && horizontalScrollHandler) {
            boundRealWrapper.removeEventListener('scroll', horizontalScrollHandler);
            boundRealWrapper = null;
            horizontalScrollHandler = null;
        }
        activeRealTable = null;
    }

    function createOrUpdatePinnedHeader(realTable, stickyBar) {
        const thead = realTable.querySelector('thead');
        if (!thead) return null;

        const realThs = Array.from(thead.querySelectorAll('th'));
        if (realThs.length === 0) return null;

        // Nếu bảng thay đổi (do SPA hoặc Live Search cập nhật DOM), dựng lại
        if (activeRealTable !== realTable || !pinnedHeaderEl || !stickyBar.contains(pinnedHeaderEl)) {
            cleanupPinnedHeader();
            activeRealTable = realTable;

            pinnedHeaderEl = document.createElement('div');
            pinnedHeaderEl.id = 'admin-pinned-table-header';
            pinnedHeaderEl.className = 'pinned-hidden';

            // Khung lót padding đồng bộ với admin-sticky-bar
            const innerWrapper = document.createElement('div');
            innerWrapper.id = 'admin-pinned-inner-wrapper';
            innerWrapper.className = 'px-6 pb-2.5 pt-0.5';

            // Container bọc bảng có viền và nền tiệp với phong cách form lọc
            const tableBox = document.createElement('div');
            tableBox.id = 'admin-pinned-table-box';
            tableBox.className = 'overflow-x-hidden rounded-xl border border-slate-200/80 bg-slate-50/95 shadow-2xs';

            const tableClone = document.createElement('table');
            tableClone.className = realTable.className;
            tableClone.style.margin = '0';
            tableClone.style.borderCollapse = 'collapse';

            const theadClone = document.createElement('thead');
            theadClone.className = thead.className;

            const trClone = document.createElement('tr');
            const realTr = thead.querySelector('tr');
            if (realTr) trClone.className = realTr.className;

            realThs.forEach((th) => {
                const thClone = document.createElement('th');
                thClone.className = th.className;
                thClone.innerHTML = th.innerHTML;
                trClone.appendChild(thClone);
            });

            theadClone.appendChild(trClone);
            tableClone.appendChild(theadClone);
            tableBox.appendChild(tableClone);
            innerWrapper.appendChild(tableBox);
            pinnedHeaderEl.appendChild(innerWrapper);

            // Gắn trực tiếp vào làm con của stickyBar để di chuyển theo GPU cực mượt, không lệch tọa độ
            stickyBar.appendChild(pinnedHeaderEl);

            // Đồng bộ cuộn ngang với wrapper của bảng gốc
            boundRealWrapper = realTable.closest('.overflow-x-auto') || realTable.parentElement;
            if (boundRealWrapper) {
                horizontalScrollHandler = () => {
                    if (tableBox) tableBox.scrollLeft = boundRealWrapper.scrollLeft;
                };
                boundRealWrapper.addEventListener('scroll', horizontalScrollHandler, { passive: true });
            }
        }

        // Cập nhật padding & kích thước từng cột chuẩn xác
        const realWrapper = realTable.closest('.overflow-x-auto') || realTable.parentElement;
        const realWrapperRect = realWrapper.getBoundingClientRect();
        const stickyBarRect = stickyBar.getBoundingClientRect();

        const innerWrapper = pinnedHeaderEl.querySelector('#admin-pinned-inner-wrapper');
        if (innerWrapper) {
            const padLeft = Math.max(0, Math.round(realWrapperRect.left - stickyBarRect.left));
            const padRight = Math.max(0, Math.round(stickyBarRect.right - realWrapperRect.right));
            innerWrapper.style.paddingLeft = `${padLeft}px`;
            innerWrapper.style.paddingRight = `${padRight}px`;
        }

        const tableBox = pinnedHeaderEl.querySelector('#admin-pinned-table-box');
        const clonedTable = tableBox ? tableBox.querySelector('table') : null;
        if (clonedTable && realTable) {
            clonedTable.style.width = `${realTable.offsetWidth}px`;
        }

        const clonedThs = pinnedHeaderEl.querySelectorAll('thead th');
        realThs.forEach((realTh, idx) => {
            if (clonedThs[idx]) {
                const w = realTh.getBoundingClientRect().width;
                clonedThs[idx].style.width = `${w}px`;
                clonedThs[idx].style.minWidth = `${w}px`;
                clonedThs[idx].style.maxWidth = `${w}px`;
                clonedThs[idx].style.boxSizing = 'border-box';
            }
        });

        if (boundRealWrapper && tableBox) {
            tableBox.scrollLeft = boundRealWrapper.scrollLeft;
        }

        return pinnedHeaderEl;
    }

    function handleAdminStickyBar() {
        const stickyBar = document.getElementById('admin-sticky-bar');
        const wrapper = document.getElementById('admin-panel-wrapper');
        if (!stickyBar || !wrapper) {
            if (pinnedHeaderEl) {
                pinnedHeaderEl.classList.add('pinned-hidden');
                pinnedHeaderEl.classList.remove('pinned-visible');
            }
            return;
        }

        const containerTop = scrollContainer ? scrollContainer.getBoundingClientRect().top : 64;
        const rect = wrapper.getBoundingClientRect();
        const isSticking = rect.top <= (containerTop + 2) && rect.bottom > 180;

        const scrollToTopBtn = document.getElementById('sticky-scroll-top-btn');

        // Tìm bảng dữ liệu chính trong panel
        const realTable = document.querySelector('#adminTableContainer table') || wrapper.querySelector('table');
        const realThead = realTable ? realTable.querySelector('thead') : null;
        const realTbody = realTable ? realTable.querySelector('tbody') : null;

        let isTheadSticking = false;
        if (realTable && realThead && realThead.children.length > 0 && isSticking) {
            const stickyBarRect = stickyBar.getBoundingClientRect();
            const theadRect = realThead.getBoundingClientRect();
            const tbodyRect = realTbody ? realTbody.getBoundingClientRect() : realTable.getBoundingClientRect();

            // Tiêu đề bảng gắn vào khi mép dưới thead gốc đã bị cuộn khuất sau thanh tìm kiếm/lọc
            // và tự ẩn khi đã cuộn qua hết các hàng dữ liệu của bảng
            isTheadSticking = theadRect.bottom <= (stickyBarRect.bottom + 4) && tbodyRect.bottom > (stickyBarRect.bottom + 50);

            if (isTheadSticking) {
                const header = createOrUpdatePinnedHeader(realTable, stickyBar);
                if (header) {
                    header.classList.remove('pinned-hidden');
                    header.classList.add('pinned-visible');
                }
            } else if (pinnedHeaderEl) {
                pinnedHeaderEl.classList.add('pinned-hidden');
                pinnedHeaderEl.classList.remove('pinned-visible');
            }
        } else if (pinnedHeaderEl) {
            pinnedHeaderEl.classList.add('pinned-hidden');
            pinnedHeaderEl.classList.remove('pinned-visible');
        }

        // Tạo hiệu ứng kết nối liền mạch giữa thanh tìm kiếm/lọc và tiêu đề bảng
        if (isSticking) {
            if (isTheadSticking) {
                // Khi cả tiêu đề bảng cũng dính: làm phẳng đáy thanh tìm kiếm/lọc và bỏ viền đáy để nối liền thành 1 khối
                stickyBar.classList.add(
                    'bg-white/95',
                    'backdrop-blur-md',
                    'rounded-t-none',
                    'rounded-b-none',
                    'border-b-0'
                );
                stickyBar.classList.remove('shadow-lg', 'rounded-b-2xl', 'border-b-2', 'border-[#8BBCD2]', 'rounded-t-3xl');
            } else {
                // Chỉ thanh tìm kiếm/lọc dính
                stickyBar.classList.add(
                    'shadow-lg',
                    'rounded-b-2xl',
                    'border-b-2',
                    'border-[#8BBCD2]',
                    'bg-white/95',
                    'backdrop-blur-md',
                    'rounded-t-none'
                );
                stickyBar.classList.remove('rounded-t-3xl', 'rounded-b-none', 'border-b-0');
            }
            if (scrollToTopBtn) {
                scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none', 'scale-90');
                scrollToTopBtn.classList.add('opacity-100', 'pointer-events-auto', 'scale-100');
            }
        } else {
            stickyBar.classList.remove(
                'shadow-lg',
                'rounded-b-2xl',
                'rounded-b-none',
                'border-b-0',
                'border-b-2',
                'border-[#8BBCD2]',
                'bg-white/95',
                'backdrop-blur-md',
                'rounded-t-none'
            );
            stickyBar.classList.add('rounded-t-3xl');
            if (scrollToTopBtn) {
                scrollToTopBtn.classList.remove('opacity-100', 'pointer-events-auto', 'scale-100');
                scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none', 'scale-90');
            }
        }
    }

    function initListeners() {
        cleanupPinnedHeader();
        scrollContainer = document.getElementById('adminMainContent');

        if (scrollContainer) {
            scrollContainer.removeEventListener('scroll', handleAdminStickyBar);
            scrollContainer.addEventListener('scroll', handleAdminStickyBar, { passive: true });
        }
        window.removeEventListener('scroll', handleAdminStickyBar);
        window.addEventListener('scroll', handleAdminStickyBar, { passive: true });
        window.removeEventListener('resize', handleAdminStickyBar);
        window.addEventListener('resize', handleAdminStickyBar, { passive: true });

        // Gắn nút cuộn lên đầu trang nếu có
        const scrollToTopBtn = document.getElementById('sticky-scroll-top-btn');
        if (scrollToTopBtn && !scrollToTopBtn.dataset.bound) {
            scrollToTopBtn.dataset.bound = 'true';
            scrollToTopBtn.onclick = () => {
                if (scrollContainer) {
                    scrollContainer.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };
        }

        // Lắng nghe thay đổi nội dung bảng (khi Live Filter / AJAX pagination cập nhật)
        if (tableObserver) {
            tableObserver.disconnect();
            tableObserver = null;
        }
        const tableContainer = document.getElementById('adminTableContainer') || (document.getElementById('admin-panel-wrapper')?.querySelector('.overflow-x-auto')?.parentElement);
        if (tableContainer) {
            tableObserver = new MutationObserver(() => {
                cleanupPinnedHeader();
                handleAdminStickyBar();
            });
            tableObserver.observe(tableContainer, { childList: true, subtree: true });
        }

        // Chạy kiểm tra vị trí ban đầu
        handleAdminStickyBar();
    }

    // Khởi tạo ban đầu
    document.addEventListener('DOMContentLoaded', initListeners);

    // Tương thích Admin SPA & Live Search khi chuyển trang / cập nhật
    document.addEventListener('admin:page-loaded', () => {
        setTimeout(initListeners, 60);
    });
    document.addEventListener('admin:table-updated', () => {
        cleanupPinnedHeader();
        handleAdminStickyBar();
    });
})();
