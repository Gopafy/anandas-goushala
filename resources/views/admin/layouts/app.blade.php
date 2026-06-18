<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Anandas Goushala</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-expanded {
            width: 16rem !important; /* w-64 */
        }
        .sidebar-collapsed {
            width: 16rem !important;
        }
        @media (min-width: 1024px) {
            .sidebar-collapsed {
                width: 4rem !important; /* w-16 */
            }
        }
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-page-in {
            animation: pageFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-cream font-sans text-charcoal min-h-screen" x-data="{ sidebarOpen: window.innerWidth > 1024 }" x-init="window.addEventListener('resize', () => { if (window.innerWidth > 1024) sidebarOpen = true })">


    <!-- Mobile Sidebar Overlay/Backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/40 lg:hidden" x-transition style="display: none;"></div>

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 bg-charcoal text-cream flex flex-col transition-all duration-300 sidebar-expanded transform translate-x-0 lg:translate-x-0"
           :class="sidebarOpen ? 'sidebar-expanded translate-x-0' : 'sidebar-collapsed -translate-x-full lg:translate-x-0'">
        
        <!-- Brand -->
        <div class="flex items-center h-20 px-4 border-b border-white/10 shrink-0">
            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0 p-1">
                <img src="{{ asset('assets/images/logo.png') }}?v=2" alt="Logo" class="w-full h-full object-contain">
            </div>
            <span x-show="sidebarOpen" class="ml-3 font-heading font-bold text-white text-sm leading-tight">
                Anandas Goushala<br><span class="text-saffron text-xs font-normal">Admin Panel</span>
            </span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-6 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v0"/><rect x="3" y="3" width="7" height="7" rx="1"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Dashboard</span>
            </a>
            <a href="{{ route('admin.donations.index') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.donations.*') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Donations</span>
            </a>
            @if(session('admin_user.role') === 'super_admin')
            <a href="{{ route('admin.poojas.index') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ (request()->routeIs('admin.poojas.index') || request()->routeIs('admin.poojas.create') || request()->routeIs('admin.poojas.edit')) ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Poojas</span>
            </a>
            @endif
            <a href="{{ route('admin.poojas.registrations') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.poojas.registrations') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Pooja Bookings</span>
            </a>
            <a href="{{ route('admin.articles.index') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.articles.*') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Articles</span>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.gallery.*') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Gallery</span>
            </a>
            <a href="{{ route('admin.contact.index') }}" class="flex items-center px-4 py-3 rounded-lg mx-2 transition-colors {{ request()->routeIs('admin.contact.*') ? 'bg-saffron text-white' : 'hover:bg-white/10 text-cream/80' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Enquiries</span>
            </a>
        </nav>

        <!-- Footer -->
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('admin.logout') }}" method="POST" data-confirm="Are you sure you want to log out?">
                @csrf
                <button type="submit" class="flex items-center w-full px-2 py-2 rounded-lg hover:bg-white/10 text-cream/70 hover:text-red-400 transition-colors">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="lg:ml-64 ml-0 transition-all duration-300 min-h-screen flex flex-col" :class="sidebarOpen ? 'lg:ml-64 ml-0' : 'lg:ml-16 ml-0'">
        
        <!-- Topbar -->
        <header class="sticky top-0 z-40 bg-white border-b border-gray-100 shadow-sm">
            <div class="flex items-center justify-between h-16 px-6">
                <button @click="sidebarOpen = !sidebarOpen" class="text-charcoal/70 hover:text-saffron transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" target="_blank" class="text-sm text-charcoal/60 hover:text-saffron flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        View Site
                    </a>
                    <div class="w-8 h-8 bg-saffron/10 rounded-full flex items-center justify-center text-saffron font-bold text-sm">
                        {{ substr(session('admin_user.name', 'A'), 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6 min-h-screen relative opacity-0 animate-page-in">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <!-- Beautiful Custom Confirmation Modal -->
    <div id="custom-confirm-modal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-charcoal/60 backdrop-blur-sm transition-opacity duration-300 opacity-0 pointer-events-none" style="display: none;">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform scale-95 transition-transform duration-300 text-center">
            <!-- Alert Icon -->
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-saffron/10 text-saffron mb-4">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            <h3 class="text-lg font-heading font-bold text-charcoal mb-2" id="confirm-modal-title">Confirm Action</h3>
            <p class="text-sm text-charcoal/60 mb-6" id="confirm-modal-message">Are you sure you want to proceed?</p>
            
            <div class="flex gap-3 justify-center">
                <button type="button" id="confirm-modal-cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-charcoal/70 hover:bg-cream hover:text-charcoal text-sm font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="confirm-modal-submit" class="px-5 py-2.5 rounded-xl bg-saffron hover:bg-ochre text-white text-sm font-semibold transition-colors shadow-sm cursor-pointer">
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <!-- Loader Script -->
    <script>
        // Global AJAX Filtering Helper
        window.initializeAjaxFilter = function(config) {
            const form = document.querySelector(config.formSelector);
            const container = document.querySelector(config.containerSelector);
            if (!form || !container) return;

            let debounceTimer;
            
            function fetchResults(url) {
                form.querySelectorAll('input, select, button').forEach(el => el.disabled = true);
                
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContainer = doc.querySelector(config.containerSelector);
                    if (newContainer) {
                        container.innerHTML = newContainer.innerHTML;
                        if (window.Alpine) {
                            window.Alpine.initTree(container);
                        }
                    }
                    window.history.pushState({}, '', url);
                    bindPagination();
                    if (config.afterUpdate) {
                        config.afterUpdate();
                    }
                })
                .catch(err => console.error('Error filtering:', err))
                .finally(() => {
                    form.querySelectorAll('input, select, button').forEach(el => el.disabled = false);
                });
            }

            function triggerFilter() {
                const formData = new FormData(form);
                const params = new URLSearchParams();
                for (const [key, value] of formData.entries()) {
                    if (value !== '') {
                        params.append(key, value);
                    }
                }
                const baseUrl = form.getAttribute('action') || window.location.pathname;
                const url = baseUrl.split('?')[0] + '?' + params.toString();
                fetchResults(url);
            }

            function bindPagination() {
                container.querySelectorAll('a').forEach(link => {
                    if (link.href && (link.href.includes('page=') || link.href.includes('?'))) {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();
                            fetchResults(link.href);
                        });
                    }
                });
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                triggerFilter();
            });

            form.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', triggerFilter);
            });

            form.querySelectorAll('input[type="text"], input[type="search"]').forEach(input => {
                input.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(triggerFilter, 300);
                });
            });

            bindPagination();
        };

        // Global Button Click Interceptor (Loading State & Delay)
        document.addEventListener('click', function(e) {
            const button = e.target.closest('button');
            if (!button) return;

            // Target buttons only inside <main> element
            const main = document.querySelector('main');
            if (!main || !main.contains(button)) return;

            // Avoid intercepting close buttons (like 'x' icon buttons with short text content)
            const textContent = button.textContent.trim();
            const isSubmit = button.type === 'submit' || button.closest('form');
            if (!isSubmit && textContent.length < 3) return;

            if (e.isDelayedClick) return;

            if (button.getAttribute('data-loading') === 'true') {
                e.preventDefault();
                e.stopPropagation();
                return;
            }

            button.setAttribute('data-loading', 'true');
            button.classList.add('pointer-events-none', 'opacity-75');

            const originalHtml = button.innerHTML;
            button.setAttribute('data-original-html', originalHtml);

            // Prepend a nice spinning SVG loader
            const spinner = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-current inline-block align-middle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            `;
            button.innerHTML = spinner + originalHtml;

            const form = button.closest('form');
            if (form && button.type !== 'button') {
                // Submit Form after 1-second delay
                e.preventDefault();
                e.stopPropagation();
                setTimeout(() => {
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit(button);
                    } else {
                        const submitEvent = new Event('submit', { bubbles: true, cancelable: true });
                        if (form.dispatchEvent(submitEvent)) {
                            form.submit();
                        }
                    }
                }, 1000);
            } else {
                // Non-submit button (like modal triggers): delay the execution
                e.preventDefault();
                e.stopPropagation();
                setTimeout(() => {
                    button.removeAttribute('data-loading');
                    button.classList.remove('pointer-events-none', 'opacity-75');
                    button.innerHTML = originalHtml;

                    const clickEvent = new MouseEvent('click', {
                        bubbles: true,
                        cancelable: true,
                        view: window
                    });
                    clickEvent.isDelayedClick = true;
                    button.dispatchEvent(clickEvent);
                }, 1000);
            }
        }, true);

        // Reusable Custom Confirmation Modal Service
        (function() {
            const modal = document.getElementById('custom-confirm-modal');
            const titleEl = document.getElementById('confirm-modal-title');
            const messageEl = document.getElementById('confirm-modal-message');
            const cancelBtn = document.getElementById('confirm-modal-cancel');
            const submitBtn = document.getElementById('confirm-modal-submit');
            
            let currentConfig = null;

            window.showCustomConfirm = function(config) {
                currentConfig = config;
                
                titleEl.textContent = config.title || 'Confirm Action';
                messageEl.textContent = config.message || 'Are you sure you want to proceed?';
                submitBtn.textContent = config.confirmText || 'Confirm';
                cancelBtn.textContent = config.cancelText || 'Cancel';
                
                // Color overrides (e.g. red for delete actions)
                if (config.isDelete) {
                    submitBtn.className = "px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition-colors shadow-sm cursor-pointer";
                } else {
                    submitBtn.className = "px-5 py-2.5 rounded-xl bg-saffron hover:bg-ochre text-white text-sm font-semibold transition-colors shadow-sm cursor-pointer";
                }
                
                // Show modal with animation
                modal.style.display = 'flex';
                // Trigger reflow
                modal.offsetHeight;
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.classList.add('opacity-100');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            };

            function hideModal() {
                modal.classList.remove('opacity-100');
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('div').classList.remove('scale-100');
                modal.querySelector('div').classList.add('scale-95');
                
                setTimeout(() => {
                    modal.style.display = 'none';
                    currentConfig = null;
                }, 300);
            }

            cancelBtn.addEventListener('click', function() {
                if (currentConfig && typeof currentConfig.onCancel === 'function') {
                    currentConfig.onCancel();
                }
                hideModal();
            });

            submitBtn.addEventListener('click', function() {
                if (currentConfig && typeof currentConfig.onConfirm === 'function') {
                    currentConfig.onConfirm();
                }
                hideModal();
            });
            
            // Intercept form submissions containing `data-confirm` attribute
            document.addEventListener('submit', function(e) {
                const form = e.target;
                const submitter = e.submitter;
                const confirmMsg = (submitter && submitter.getAttribute('data-confirm')) || form.getAttribute('data-confirm');
                
                if (confirmMsg && form.getAttribute('data-confirmed') !== 'true') {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isDelete = confirmMsg.toLowerCase().includes('delete') || confirmMsg.toLowerCase().includes('remove');
                    
                    window.showCustomConfirm({
                        title: isDelete ? 'Confirm Deletion' : 'Confirm Action',
                        message: confirmMsg,
                        confirmText: isDelete ? 'Delete' : 'Confirm',
                        isDelete: isDelete,
                        onConfirm: () => {
                            form.setAttribute('data-confirmed', 'true');
                            if (submitter && typeof form.requestSubmit === 'function') {
                                form.requestSubmit(submitter);
                            } else {
                                const submitEvent = new Event('submit', { bubbles: true, cancelable: true });
                                if (form.dispatchEvent(submitEvent)) {
                                    form.submit();
                                }
                            }
                        }
                    });
                }
            });
        })();
        
        // Let's also close confirm modal when clicking background overlay
        document.getElementById('custom-confirm-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                const cancelBtn = document.getElementById('confirm-modal-cancel');
                cancelBtn.click();
            }
        });
        
    </script>
</body>
</html>
