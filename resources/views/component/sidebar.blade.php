<nav id="sidebar">
    <div class="sidebar-header justify-content-center">
        <b>PSI</b>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="" class="nav-link"><i class="bi bi-house-door-fill"></i><span
                    class="link-text">Dashboard</span></a>
        </li>
        <li class="nav-item">
            <a href="{{ route('show_users_page') }}" class="nav-link"><i class="bi bi-people-fill"></i><span
                    class="link-text">Users</span></a>
        </li>
        <li class="nav-item">
            <a href="{{ route('show_inventory') }}" class="nav-link"><i class="bi bi-inboxes-fill"></i><span
                    class="link-text">Inventory</span></a>
        </li>

        <!-- <li class="nav-item">
            <a href="" class="nav-link"><i class="bi bi-tags-fill"></i><span
                    class="link-text">DList Uploader</span></a>
        </li> -->

        <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse"
                data-bs-target="#listGroup" aria-expanded="false" aria-controls="listGroup"
                onclick="event.stopPropagation();">
                <i class="bi bi-clipboard2-minus-fill"></i>
                <span class="link-text">List</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="listGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_dlist_uploader') }}" class="nav-link"><i
                                class="bi bi-tags-fill"></i><span class="link-text">Desired List</span></a>
                    </li>
                </ul>

                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_pricelist') }}" class="nav-link"><i
                                class="bi bi-currency-dollar"></i><span class="link-text">Price List</span></a>
                    </li>
                </ul>

                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_billptmp_page') }}" class="nav-link"><i
                                class="bi bi-camera-fill"></i><span class="link-text">Master List</span></a>
                    </li>
                </ul>

                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_po_page') }}" class="nav-link"><i
                                class="bi bi-cart-check-fill"></i><span class="link-text">Purchase Order</span></a>
                    </li>
                </ul>
            </div>
        </li>


        <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse"
                data-bs-target="#utilitiesGroup" aria-controls="utilitiesGroup">
                <i class="bi bi-building-fill"></i>
                <span class="link-text">Utilities</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="utilitiesGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_branches') }}" class="nav-link"><i class="bi bi-shop"></i><span
                                class="link-text">Branches</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link"><i class="bi bi-people-fill"></i><span
                                class="link-text">Customers</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link"><i class="bi bi-person-lines-fill"></i></i><span
                                class="link-text">Dealers</span></a>
                    </li>
                </ul>
            </div>
        </li>


        <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse" t
                data-bs-target="#psiGroup" aria-controls="psiGroup">
                <i class="bi bi-box-seam-fill"></i>
                <span class="link-text">PSI</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="psiGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_adjust_page') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">Adjusts</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_break_page') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">Breaks</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_arrival_page') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">Arrivals</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_tsform') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">Transfer Stocks</span></a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('dsccPage') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">DSCRR</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_adjust_monitoring') }}" class="nav-link"><i
                                class="bi bi-table"></i><span class="link-text">Adjust Monitoring</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_break_monitoring') }}" class="nav-link"><i
                                class="bi bi-table"></i><span class="link-text">Break Monitoring</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_ts_monitoring') }}" class="nav-link"><i
                                class="bi bi-table"></i><span class="link-text">TS
                                Monitoring</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dscrrMonitoringPage') }}" class="nav-link"><i
                                class="bi bi-table"></i><span class="link-text">DSCRR Monitoring</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('psi_report') }}" class="nav-link"><i class="bi bi-table"></i><span
                                class="link-text">PSI Report</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pob') }}" class="nav-link"><i class="bi bi-table"></i><span
                                class="link-text">POB Report</span></a>
                    </li>

                    <!-- <li class="nav-item">
                        <a href="#" class="nav-link"><i class="bi bi-people-fill"></i><span class="link-text">Customers</span></a>
                    </li> -->
                </ul>
            </div>
        </li>

        {{-- <li class="nav-item">
            <a href="{{ route('show_picker_form_page') }}" class="nav-link"><i
                    class="bi bi-hand-index-thumb-fill"></i><span class="link-text">Picker Form</span></a>
        </li>

        <li class="nav-item">
            <a href="{{ route('show_releasing_form_page') }}" class="nav-link"><i
                    class="bi bi-truck-front-fill"></i><span class="link-text">Releasing Form</span></a>
        </li> --}}

        {{-- remove temporarily --}}
        <li class="nav-item" hidden>
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse"
                data-bs-target="#profileGroup" aria-expanded="false" aria-controls="profileGroup"
                onclick="event.stopPropagation();">
                <i class="bi bi-file-text-fill"></i>
                <span class="link-text">Requisition Slip</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="profileGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_rssummary') }}" class="nav-link"><i class="bi bi-table"></i><span
                                class="link-text">RS Summary</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('show_rsform') }}" class="nav-link"><i
                                class="bi bi-file-earmark-text"></i><span class="link-text">RS Form</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link"><i class="bi bi-file-check"></i><span
                                class="link-text">RS
                                Monitoring</span></a>
                    </li>
                </ul>
            </div>
        </li>



        {{-- <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse"
                data-bs-target="#rsfortsGroup" aria-controls="rsfortsGroup">
                <i class="bi bi-file-text-fill"></i>
                <span class="link-text">RS FOR TS</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="rsfortsGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="{{ route('show_picker_form_page') }}" class="nav-link"><i
                                class="bi bi-hand-index-thumb-fill"></i><span class="link-text">Picker Form</span></a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('show_releasing_form_page') }}" class="nav-link"><i
                                class="bi bi-truck-front-fill"></i><span class="link-text">Releasing Form</span></a>
                    </li>
                </ul>
            </div>
        </li> --}}

        {{-- <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="collapse"
                data-bs-target="#rsforsiGroup" aria-controls="rsforsiGroup">
                <i class="bi bi-file-text-fill"></i>
                <span class="link-text">RS FOR SI</span>
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="rsforsiGroup">
                <ul class="nav flex-column ps-4">
                    <li class="nav-item">
                        <a href="" class="nav-link"><i class="bi bi-file-earmark-text"></i><span
                                class="link-text">Sales Invoice Form</span></a>
                        // TODO: 1. printing details in SI
                        // TODO: 2. then automatically input the details in dscrr
                    </li>


                </ul>
            </div>
        </li> --}}
    </ul>
</nav>
