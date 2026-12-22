<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images\psi_icon.ico') }}">
    <title>Online PSI</title>
    <div hidden>credit: Ronie Cardoza | Frian Aragon | Alijah Mazo</div>
    <style>
        :root {
            --sidebar-width: 220px;
            --sidebar-collapsed: 64px;
        }

        /* Keep SweetAlert2 dialogs consistent across every page. */
        .swal2-popup:not(.swal2-toast) {
            width: min(32rem, calc(100vw - 2rem)) !important;
            padding: 1.5rem !important;
            border-radius: 1rem !important;
            font-family: inherit !important;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18) !important;
        }

        .swal2-popup:not(.swal2-toast) .swal2-title {
            padding: 0.25rem 0 0 !important;
            color: #1f2937 !important;
            font-size: 1.25rem !important;
            font-weight: 700 !important;
        }

        .swal2-popup:not(.swal2-toast) .swal2-html-container {
            margin: 0.75rem 0 0 !important;
            color: #4b5563 !important;
            font-size: 0.95rem !important;
            line-height: 1.5 !important;
        }

        .swal2-popup:not(.swal2-toast) .swal2-actions {
            gap: 0.5rem !important;
            margin: 1.25rem 0 0 !important;
        }

        .swal2-popup:not(.swal2-toast) .swal2-styled {
            min-height: 2.5rem !important;
            margin: 0 !important;
            padding: 0.6rem 1rem !important;
            border-radius: 0.5rem !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }

        body {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Lato', sans-serif !important;
            font-size: 0.875rem;
        }

        #sidebar {
            font-size: 0.85rem !important;
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: #ffffff;
            color: #212529;
            border-right: 1px solid #dee2e6;
            transition: width 0.25s ease, min-width 0.25s ease;
            overflow: hidden;
        }

        #sidebar.collapsed {
            width: var(--sidebar-collapsed);
            min-width: var(--sidebar-collapsed);
        }

        #sidebar .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-right: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
            white-space: nowrap;
        }

        #sidebar .sidebar-header .brand-text {
            font-weight: 600;
            transition: opacity 0.15s ease;
        }

        #sidebar.collapsed .link-text {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }

        #sidebar #toggle-btn {
            background: transparent;
            border: none;
            color: #212529;
            font-size: 1.25rem;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            color: #495057;
            padding: 0.65rem 1rem;
            white-space: nowrap;
        }

        #sidebar .nav-link:hover {
            color: #000;
            background: #f1f3f5;
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            width: 32px;
            flex-shrink: 0;
            text-align: center;
        }

        #sidebar .link-text {
            margin-left: 0.5rem;
            transition: opacity 0.15s ease;
        }

        #page {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        #topbar {
            height: 53px;
            min-height: 53px;
        }

        #main {
            flex: 1;
            min-width: 0;
        }

        #content {
            padding: 2rem;
        }

        /* Responsive: mobile behavior */
        @media (max-width: 767.98px) {
            #sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1030;
                width: var(--sidebar-width);
                /* full width when open, not icon-only */
                min-width: var(--sidebar-width);
                transform: translateX(-100%);
                /* fully off-screen by default */
                transition: transform 0.25s ease;
                box-shadow: 1px 0 4px rgba(0, 0, 0, 0.06);
            }

            #sidebar.mobile-open {
                transform: translateX(0);
                /* slide into view */
            }

            /* on mobile we don't need the icon-only collapsed state anymore */
            #sidebar.collapsed {
                width: var(--sidebar-width);
                min-width: var(--sidebar-width);
            }

            #sidebar.collapsed .brand-text,
            #sidebar.collapsed .link-text {
                opacity: 1;
                width: auto;
                pointer-events: auto;
            }

            #page {
                margin-left: 0;
                /* content no longer shifts on mobile */
            }

            #overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.3);
                z-index: 1020;
            }

            #overlay.show {
                display: block;
            }

            /* Base Badge */


        }

        .custom-badge {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;

            width: fit-content !important;
            padding: 2px 8px !important;
            border-radius: 10px !important;

            font-size: 11px !important;
            line-height: 15px !important;
            font-weight: 700 !important;

            white-space: nowrap !important;
            text-transform: capitalize !important;
        }

        /* Primary */
        .badge-primary {
            background-color: rgba(13, 110, 253, 0.10) !important;
            color: #0d6efd !important;
            border: 1px solid rgba(13, 110, 253, 0.20) !important;
        }

        /* Secondary */
        .badge-secondary {
            background-color: rgba(108, 117, 125, 0.10) !important;
            color: #6c757d !important;
            border: 1px solid rgba(108, 117, 125, 0.20) !important;
        }

        /* Success */
        .badge-success {
            background-color: rgba(25, 135, 84, 0.10) !important;
            color: #198754 !important;
            border: 1px solid rgba(25, 135, 84, 0.20) !important;
        }

        /* Danger */
        .badge-danger {
            background-color: rgba(220, 53, 69, 0.10) !important;
            color: #ec3d46 !important;
            border: 1px solid rgba(255, 0, 30, 0.2) !important;
        }

        /* Warning */
        .badge-warning {
            background-color: rgba(255, 193, 7, 0.15) !important;
            color: #997404 !important;
            border: 1px solid rgba(255, 193, 7, 0.25) !important;
        }

        /* Info */
        .badge-info {
            background-color: rgba(13, 202, 240, 0.12) !important;
            color: #087990 !important;
            border: 1px solid rgba(13, 202, 240, 0.20) !important;
        }

        /* Dark */
        .badge-dark {
            background-color: rgba(33, 37, 41, 0.10) !important;
            color: #212529 !important;
            border: 1px solid rgba(33, 37, 41, 0.20) !important;
        }

        /* Light */
        .badge-light {
            background-color: #f8f9fa !important;
            color: #495057 !important;
            border: 1px solid #dee2e6 !important;
        }

        .container,
        .container-fluid,
        .container-sm,
        .container-md,
        .container-lg,
        .container-xl,
        .container-xxl {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            width: 100%;
            padding-right: 0;
            padding-left: 0;
            margin-right: auto;
            margin-left: auto;
        }

        .pagination .page-link.active,
        .pagination .active>.page-link {
            z-index: 3;
            color: #fff;
            background-color: #000;
            border-color: #000;
        }

        .select-checkbox:checked {
            background-color: #000;
            border-color: #000;
        }

        .page-link {
            color: #000 !important;
        }

        .page-item.active .page-link {
            color: #fff !important;
        }

        .page-item:last-child .page-link {
            border-top-right-radius: var(--bs-pagination-border-radius);
            border-bottom-right-radius: var(--bs-pagination-border-radius);
        }

        .page-item:not(:first-child) .page-link {
            margin-left: calc(var(--bs-border-width) * -1);
        }

        @media (min-width: 992px) {
            .px-6 {
                padding-left: 7rem !important;
                padding-right: 7rem !important;
            }
        }

        table {
            font-size: 0.85rem;
        }

        table th {
            background: #f8f9fa;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            font-weight: 100;
            vertical-align: middle;
        }

        table td {
            vertical-align: middle;
        }

        .form-label {
            font-size: 0.875rem;
            /* 14px */
        }
    </style>
    @yield('styles')
</head>

<body>

    <!-- <nav id="sidebar">
      <div class="sidebar-header">
        <span class="brand-text">PSI</span>
        <button id="toggle-btn" title="Toggle sidebar">
          <i class="bi bi-list"></i>
        </button>
      </div>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="bi bi-house-door"></i><span class="link-text">Home</span></a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="bi bi-speedometer2"></i><span class="link-text">Dashboard</span></a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="bi bi-person"></i><span class="link-text">Profile</span></a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="bi bi-gear"></i><span class="link-text">Settings</span></a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="bi bi-box-arrow-right"></i><span class="link-text">Logout</span></a>
        </li>
      </ul>
    </nav> -->

    @include('component.sidebar')
    <div id="overlay"></div>

    <div id="page">
        <!-- <nav id="topbar" class="navbar navbar-expand-md navbar-light bg-white border-bottom">
        <div class="ms-auto">
          <a href="#" class="text-secondary" title="Profile">
            <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
          </a>
        </div>
      </nav> -->
        @include('component.navbar')
        <div id="main" style="margin-top: -30px">
            <div id="content" class="px-6">
                @yield('content')
            </div>
        </div>
    </div>

    @include('component.mcode_picker')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Route browser and jQuery alert() calls through the app's shared SweetAlert2 styling.
        window.alert = function(message) {
            return Swal.fire({
                icon: 'info',
                text: String(message ?? ''),
                confirmButtonText: 'OK'
            });
        };
    </script>


    @yield('scripts')

    <script>
        (function() {
            if (!window.jQuery) return;

            let activeMcodeSelect = null;
            let mcodeSearchTimer = null;
            let mcodeSearchRequest = null;
            const picker = document.getElementById('shared_mcode_picker');
            const pickerModal = bootstrap.Modal.getOrCreateInstance(picker);

            function loadMcodePicker(term) {
                if (mcodeSearchRequest) mcodeSearchRequest.abort();
                $('#shared_mcode_status').text('Loading items...');
                mcodeSearchRequest = $.getJSON("{{ route('search_mcode_products') }}", { q: term })
                    .done(function(response) {
                        const $head = $('#shared_mcode_table thead tr').empty();
                        const $body = $('#shared_mcode_table tbody').empty();
                        const rowsFragment = document.createDocumentFragment();
                        (response.columns || []).forEach(column => $('<th class="text-nowrap">').text(column.label).appendTo($head));
                        (response.data || []).forEach(product => {
                            const $row = $('<tr class="shared-mcode-option" role="button" tabindex="0" title="Click to select this item">').data('product', product);
                            (response.columns || []).forEach(column => $('<td class="text-nowrap">').text(product[column.field] ?? '').appendTo($row));
                            rowsFragment.appendChild($row[0]);
                        });
                        $body[0].appendChild(rowsFragment);
                        $('#shared_mcode_status').text(response.data?.length
                            ? response.data.length + ' item(s) shown. Refine the search to find a specific item.'
                            : 'No items found.');
                    })
                    .fail(function(xhr, status) {
                        if (status !== 'abort') $('#shared_mcode_status').text(xhr.responseJSON?.message || 'Could not load items.');
                    });
            }

            $(document).on('select2:opening', '.mcode_select', function(event) {
                event.preventDefault();
                activeMcodeSelect = $(this);
                $('#shared_mcode_search').val('');
                pickerModal.show();
            });

            $('#shared_mcode_picker').on('shown.bs.modal', function() {
                $('#shared_mcode_search').trigger('focus');
                loadMcodePicker($('#shared_mcode_search').val().trim());
            });

            $('#shared_mcode_search').on('input', function() {
                clearTimeout(mcodeSearchTimer);
                const term = this.value.trim();
                mcodeSearchTimer = setTimeout(() => loadMcodePicker(term), 250);
            });

            $('#shared_mcode_table').on('click keydown', '.shared-mcode-option', function(event) {
                if (event.type === 'keydown' && event.key !== 'Enter' && event.key !== ' ') return;
                if (event.type === 'keydown') event.preventDefault();
                if (activeMcodeSelect) {
                    const product = $(this).data('product');
                    const code = product.prod_c;
                    product.id = code;
                    product.text = code;
                    product.model_name = product.prod_n;
                    product.free_guide = product.free;
                    product.srp = product.pc_pa;
                    product.lc = product.pc_lc;
                    product.wa = product.pc_wa;
                    product.ap = product.pc_pd;
                    activeMcodeSelect.append(new Option(code, code, true, true)).trigger('change');
                    activeMcodeSelect.trigger({ type: 'select2:select', params: { data: product } });
                }
                pickerModal.hide();
            });
        })();
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const toggleBtn = document.getElementById('toggle-btn');

            const profileGroup = document.getElementById('profileGroup');
            const utilitiesGroup = document.getElementById('utilitiesGroup');
            const psiGroup = document.getElementById('psiGroup');
            const listGroup = document.getElementById('listGroup');

            function isMobile() {
                return window.innerWidth < 768;
            }

            function updateOverlay() {
                if (isMobile() && sidebar.classList.contains('mobile-open')) {
                    overlay.classList.add('show');
                } else {
                    overlay.classList.remove('show');
                }
            }

            function closeSubmenus() {
                [profileGroup, utilitiesGroup, psiGroup, listGroup].forEach(function(group) {
                    if (group && group.classList.contains('show')) {
                        const instance = bootstrap.Collapse.getInstance(group) ||
                            new bootstrap.Collapse(group, {
                                toggle: false
                            });
                        instance.hide();
                    }
                });
            }

            function expandSidebar() {
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    updateOverlay();
                }
            }

            // start collapsed by default on mobile
            if (isMobile()) {
                sidebar.classList.add('collapsed');
            }

            // Main toggle button
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (isMobile()) {
                    sidebar.classList.toggle('mobile-open');
                    updateOverlay();
                } else {
                    sidebar.classList.toggle('collapsed');
                }
                closeSubmenus();
            });

            // Clicking the overlay (mobile backdrop) closes the sidebar
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                sidebar.classList.add('collapsed');
                updateOverlay();
            });

            // Clicking outside the sidebar collapses it
            document.addEventListener('click', function(e) {
                if (!sidebar.contains(e.target) && !sidebar.classList.contains('collapsed')) {
                    sidebar.classList.add('collapsed');
                    sidebar.classList.remove('mobile-open');
                    updateOverlay();
                    closeSubmenus();
                }
            });

            // Any click inside either group (header OR sub-items) expands the sidebar
            [profileGroup, utilitiesGroup, psiGroup, listGroup].forEach(function(group) {
                if (!group) return;

                // the toggle header link that opens/closes this group
                const header = document.querySelector('[data-bs-target="#' + group.id + '"]');

                if (header) {
                    header.addEventListener('click', function(e) {
                        e.stopPropagation();
                        expandSidebar();
                    });
                }

                // the sub-item links inside the collapsed panel
                group.addEventListener('click', function(e) {
                    e.stopPropagation();
                    expandSidebar();
                });
            });

            window.addEventListener('resize', function() {
                if (!isMobile()) {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('show');
                }
            });


            document.getElementById('sidebar').addEventListener('click', function(e) {
                // don't toggle if they clicked an actual link/menu item
                if (e.target.closest('a')) return;

                this.classList.toggle('collapsed');
            });
        });
    </script>

</body>

</html>
