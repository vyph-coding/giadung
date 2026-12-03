/**
 * Admin SPA Page Transition & Loading Engine for GiaDungPro
 * Cung cấp dải màu xanh (Progress Bar & Spinner) phong cách YouTube/GitHub
 * và chuyển trang mượt mà không chớp nháy màn hình.
 */
(() => {
    let progressBar = null;
    let spinner = null;
    let progressTimer = null;
    let isNavigating = false;
    let currentWidth = 0;

    // --- 1. Điều khiển Thanh Tiến Trình (Dải màu xanh & Spinner) ---
    const getElements = () => {
        if (!progressBar) progressBar = document.getElementById('adminTopProgressBar');
        if (!spinner) spinner = document.getElementById('adminTopSpinner');
        return { progressBar, spinner };
    };

    const startProgress = (initial = 30) => {
        getElements();
        if (!progressBar) return;

        clearInterval(progressTimer);
        currentWidth = initial;

        progressBar.style.transition = 'width 0.25s ease, opacity 0.15s ease';
        progressBar.style.opacity = '1';
        progressBar.style.width = `${currentWidth}%`;

        if (spinner) {
            spinner.style.opacity = '1';
        }

        // Tự động tăng dần tiến trình mô phỏng nạp mạng
        progressTimer = setInterval(() => {
            if (currentWidth < 90) {
                const step = (92 - currentWidth) * 0.18 + Math.random() * 4;
                currentWidth = Math.min(90, currentWidth + step);
                if (progressBar) progressBar.style.width = `${currentWidth}%`;
            }
        }, 100);
    };

    const finishProgress = (onComplete) => {
        getElements();
        if (!progressBar) {
            if (onComplete) onComplete();
            return;
        }

        clearInterval(progressTimer);
        currentWidth = 100;

        progressBar.style.transition = 'width 0.22s ease-out, opacity 0.25s ease';
        progressBar.style.width = '100%';

        setTimeout(() => {
            progressBar.style.opacity = '0';
            if (spinner) spinner.style.opacity = '0';

            setTimeout(() => {
                progressBar.style.width = '0%';
                currentWidth = 0;
                if (onComplete) onComplete();
            }, 250);
        }, 220);
    };

    // Phơi bày Global API để các script khác hoặc console có thể gọi
    window.AdminProgress = {
        start: startProgress,
        finish: finishProgress
    };

    // --- 2. Khởi tạo khi trang tải ---
    const initSpa = () => {
        getElements();
        const mainEl = document.getElementById('adminMainContent');
        const headerLeftEl = document.getElementById('adminHeaderLeftArea');

        // Hiệu ứng khởi chạy trang đầu tiên: dải xanh chạy từ 28% -> 100% rồi ẩn
        // Giúp người dùng thấy ngay dải màu xanh đang tải dữ liệu
        if (progressBar) {
            startProgress(28);
            setTimeout(() => {
                finishProgress();
            }, 320);
        }

        // Nếu rời trang hoặc submit form (Full page reload): hiện ngay dải màu xanh
        window.addEventListener('beforeunload', () => {
            startProgress(40);
        });

        // Bắt sự kiện submit form thông thường trong admin để hiện thanh tải
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form && !form.hasAttribute('data-no-progress')) {
                startProgress(35);
            }
        });

        // --- 3. Kiểm tra URL nội bộ Admin một cách linh hoạt ---
        // Hỗ trợ cả domain riêng (.test), port dev (localhost:8000), localhost, v.v.
        const isAdminUrl = (targetUrl) => {
            try {
                if (!targetUrl) return false;
                const urlObj = new URL(targetUrl, window.location.origin);
                
                // Cho phép cùng origin hoặc các local domain nội bộ
                const isLocalHost = (urlObj.origin === window.location.origin)
                    || urlObj.hostname === 'localhost'
                    || urlObj.hostname === '127.0.0.1'
                    || urlObj.hostname.endsWith('.test');

                if (!isLocalHost) return false;
                
                // Pathname có chứa /admin/ hoặc kết thúc bằng /admin
                return /(^|\/)admin(\/|$)/i.test(urlObj.pathname);
            } catch (e) {
                return false;
            }
        };

        // --- 3.1 Kiểm tra Link Download / Xuất Báo Cáo ---
        const isFileExportOrDownload = (link) => {
            if (!link) return false;
            if (link.target === '_blank' || link.hasAttribute('download') || link.dataset.noSpa !== undefined) {
                return true;
            }
            const href = link.getAttribute('href') || link.href || '';
            return /(^|\/)export(\/|$|\?)|(^|\/)download(\/|$|\?)|(\.(xls|xlsx|csv|pdf|zip|rar)($|\?))/i.test(href);
        };

        // --- 4. Cập nhật Sidebar Active State & Submenu ---
        const updateSidebarActiveState = (targetUrl, newDoc = null) => {
            try {
                // Nếu có newDoc nạp từ SPA, đồng bộ toàn bộ thanh Sidebar để giữ đúng trạng thái Blade render
                if (newDoc) {
                    const newNav = newDoc.querySelector('aside nav');
                    const currentNav = document.querySelector('aside nav');
                    if (currentNav && newNav) {
                        currentNav.innerHTML = newNav.innerHTML;
                        return;
                    }
                }

                const urlObj = new URL(targetUrl, window.location.origin);
                const targetPath = urlObj.pathname.replace(/\/$/, '').toLowerCase();

                document.querySelectorAll('.admin-nav-link').forEach(link => {
                    const linkHref = link.getAttribute('href');
                    if (!linkHref) return;

                    const linkPath = new URL(linkHref, window.location.origin).pathname.replace(/\/$/, '').toLowerCase();

                    let isMatch = false;
                    if (linkPath.endsWith('/admin') || linkPath.endsWith('/admin/dashboard')) {
                        isMatch = targetPath.endsWith('/admin') || targetPath.endsWith('/admin/dashboard');
                    } else {
                        isMatch = targetPath === linkPath || targetPath.startsWith(linkPath + '/');
                    }

                    if (isMatch) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            } catch (e) {
                console.error('Sidebar active update error:', e);
            }
        };

        // --- 5. Bộ điều hướng SPA Chuyển Trang Mượt ---
        const navigateTo = async (url, pushHistory = true) => {
            // Nếu link là xuất file hoặc download: Tuyệt đối không can thiệp SPA!
            if (/(^|\/)export(\/|$|\?)|(^|\/)download(\/|$|\?)|(\.(xls|xlsx|csv|pdf|zip|rar)($|\?))/i.test(url)) {
                window.location.href = url;
                return;
            }

            if (isNavigating) return;
            isNavigating = true;

            const startTime = Date.now();
            startProgress(35);

            // Mờ nhẹ nội dung cũ
            if (mainEl) {
                mainEl.style.transition = 'opacity 0.18s ease, transform 0.18s ease';
                mainEl.style.opacity = '0.4';
                mainEl.style.transform = 'translateY(4px)';
            }

            try {
                // Chuẩn hóa URL theo window.location.origin hiện tại của tab
                const targetUrlObj = new URL(url, window.location.origin);
                const fetchUrl = window.location.origin + targetUrlObj.pathname + targetUrlObj.search + targetUrlObj.hash;

                const response = await fetch(fetchUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html, application/xhtml+xml'
                    }
                });

                // Kiểm tra xem phản hồi có phải là file tải xuống
                const disposition = response.headers.get('content-disposition') || '';
                const contentType = response.headers.get('content-type') || '';
                if (disposition.includes('attachment') || (!contentType.includes('text/html') && !contentType.includes('application/xhtml+xml'))) {
                    if (mainEl) {
                        mainEl.style.opacity = '1';
                        mainEl.style.transform = 'translateY(0)';
                    }
                    finishProgress(() => {
                        isNavigating = false;
                    });
                    window.location.href = fetchUrl;
                    return;
                }

                // Nếu server chuyển hướng hoặc lỗi, fallback sang chuyển trang chuẩn
                if (!response.ok || response.redirected) {
                    if (mainEl) mainEl.style.opacity = '1';
                    isNavigating = false;
                    window.location.href = response.url || fetchUrl;
                    return;
                }

                const html = await response.text();
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                const newMain = newDoc.getElementById('adminMainContent') || newDoc.querySelector('main');
                if (!newMain || !mainEl) {
                    if (mainEl) mainEl.style.opacity = '1';
                    isNavigating = false;
                    window.location.href = fetchUrl;
                    return;
                }

                // Đảm bảo thời gian hiển thị dải xanh tối thiểu 260ms để mắt kịp nhìn thấy
                const elapsed = Date.now() - startTime;
                const minDuration = 260;
                if (elapsed < minDuration) {
                    await new Promise(resolve => setTimeout(resolve, minDuration - elapsed));
                }

                // Cập nhật tiêu đề trang
                document.title = newDoc.title;

                // Cập nhật Header trái (Breadcrumb & Tiêu đề)
                const newHeaderLeft = newDoc.getElementById('adminHeaderLeftArea');
                if (headerLeftEl && newHeaderLeft) {
                    headerLeftEl.innerHTML = newHeaderLeft.innerHTML;
                }

                // Cập nhật Badge số đơn hàng chờ duyệt nếu có
                const currentOrderBadge = document.querySelector('header a[href*="admin/orders"]');
                const newOrderBadge = newDoc.querySelector('header a[href*="admin/orders"]');
                if (currentOrderBadge && newOrderBadge) {
                    currentOrderBadge.innerHTML = newOrderBadge.innerHTML;
                    currentOrderBadge.setAttribute('title', newOrderBadge.getAttribute('title') || '');
                }

                // Cập nhật toàn bộ thanh Sidebar menu & submenu từ trang mới
                updateSidebarActiveState(fetchUrl, newDoc);

                // Cập nhật nội dung chính
                mainEl.innerHTML = newMain.innerHTML;
                mainEl.scrollTop = 0;

                // Cập nhật lịch sử duyệt web
                if (pushHistory) {
                    window.history.pushState({ path: fetchUrl }, '', fetchUrl);
                }

                // Thực thi lại các script có trong nội dung mới nạp
                const scriptsToRun = newDoc.querySelectorAll('main script, body script:not([src*="admin-spa"]):not([src*="chart.js"]):not([src*="app.js"])');
                scriptsToRun.forEach(oldScript => {
                    try {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        if (oldScript.src) {
                            newScript.src = oldScript.src;
                        } else {
                            newScript.textContent = oldScript.textContent;
                        }
                        document.body.appendChild(newScript);
                        setTimeout(() => newScript.remove(), 100);
                    } catch (e) {
                        console.error('Error running page script:', e);
                    }
                });

                // Bắn event để các thư viện giao diện nhận biết trang đã nạp xong
                document.dispatchEvent(new CustomEvent('admin:page-loaded', { detail: { url: fetchUrl } }));
                document.dispatchEvent(new Event('DOMContentLoaded'));

                // Hiện lại nội dung mới và kết thúc dải màu xanh
                setTimeout(() => {
                    if (mainEl) {
                        mainEl.style.opacity = '1';
                        mainEl.style.transform = 'translateY(0)';
                    }
                    finishProgress(() => {
                        isNavigating = false;
                    });
                }, 40);

            } catch (error) {
                console.error('SPA navigation error, falling back to full reload:', error);
                if (mainEl) mainEl.style.opacity = '1';
                finishProgress(() => {
                    isNavigating = false;
                    window.location.href = url;
                });
            }
        };

        // --- 6. Bắt sự kiện Click vào các Menu / Liên kết ---
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (!link) return;

            // Bỏ qua nếu bấm kèm phím Ctrl / Command / Shift / Alt (mở tab mới)
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

            // Bỏ qua link tải xuống, xuất file, hoặc có cờ không dùng SPA
            if (isFileExportOrDownload(link)) {
                return;
            }

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

            // Kiểm tra link nội bộ Admin
            if (isAdminUrl(href)) {
                try {
                    const urlObj = new URL(href, window.location.origin);

                    // Nếu cùng URL chỉ khác hash thì cho cuộn tự nhiên
                    if (urlObj.pathname === window.location.pathname && urlObj.search === window.location.search && urlObj.hash) {
                        return;
                    }

                    e.preventDefault();
                    navigateTo(urlObj.href, true);
                } catch (err) {
                    startProgress(35);
                }
            }
        });

        // --- 7. Bắt sự kiện Back / Forward của trình duyệt ---
        window.addEventListener('popstate', () => {
            if (isAdminUrl(window.location.href)) {
                navigateTo(window.location.href, false);
            }
        });
    };

    // Chạy khởi tạo ngay lập tức hoặc khi DOM sẵn sàng
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSpa);
    } else {
        initSpa();
    }
})();
