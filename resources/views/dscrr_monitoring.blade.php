@extends('layout.app')
@section('title', 'DSCRR Monitoring')

@section('styles')
    {{-- <style>
                /* Compact-but-bigger, Excel-like styling for the monitoring table */
                #monitoringTable {
                    font-family: 'Arial Narrow', Arial, sans-serif;
                    font-size: 15px;
                    line-height: 1.4;
                }

                #monitoringTable th,
                #monitoringTable td {
                    border: 1px solid #dee2e6;
                    padding: 8px 14px;
                    white-space: nowrap;
                    text-align: center;
                    vertical-align: middle;
                }

                #monitoringTable thead th {
                    background-color: #f1f1f1;
                    font-weight: 700;
                    font-size: 16px;
                    position: sticky;
                    top: 0;
                    z-index: 1;
                }

                #monitoringTable td:first-child,
                #monitoringTable th:first-child {
                    text-align: left;
                    white-space: nowrap;
                }

                #monitoringTable tbody tr:hover {
                    background-color: #eef6ff;
                }

                .big-check {
                    font-size: 18px;
                    color: green;
                }
            </style> --}}
    <style>
        #monitoringTable {
            width: 100% !important;
            table-layout: auto;
        }

        #monitoringTable td,
        #monitoringTable th {
            white-space: nowrap;
            padding: 4px 10px;
            line-height: 1.2;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">

@endsection
@section('content')
    @php
        $startYear = 1998;
        $endYear = now()->year;
    @endphp
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <b class="mb-1">DSCRR Monitoring</b>
        </div>
    </div>
    {{-- loading of changing year --}}
    <div class="d-flex justify-content-end align-items-center mb-2">
        <div id="monitoringTableLoading" class="d-none me-2">
            <span class="spinner-border spinner-border-sm text-secondary" role="status" aria-hidden="true"></span>
            <span class="text-muted small">Loading...</span>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control form-control-sm" id="filter_date_from">
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control form-control-sm" id="filter_date_to">
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Year</label>
                <select id="monitoringYearFilter" class="form-select form-select-sm">
                    @for ($y = $endYear; $y >= $startYear; $y--)
                        <option value="{{ $y }}" {{ $y === $endYear ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
        </div>
    </div>
    <br>
    <div class="table-responsive w-100">
        <table class="table table-sm table-striped table-bordered" id="monitoringTable">
            <thead>
                <tr>
                    <th class="p-2">Date</th>
                    @foreach ($branches as $code => $name)
                        <th class="p-2">{{ $name }}</th>
                    @endforeach
                </tr>
            </thead>
        </table>
    </div>

    <div id="itemsModalEmpty" class="text-muted d-none">
        No itemized rows found for this document.
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    {{-- <link href="https://cdn.datatables.net/v/dt/dt-3.0.1/datatables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/v/dt/dt-3.0.1/datatables.min.js"></script> --}}
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script>
        window.DSCRR_CODE_MODEL_MAP = @json($codeModelMap);

        $(document).ready(function() {

            let columns = [{
                data: 'date',
                title: 'Date',
                defaultContent: ''
            }];

            @foreach ($branches as $code => $name)
                columns.push({
                    data: "{{ strtoupper(trim($name)) }}",
                    title: "{{ $name }}",
                    defaultContent: ''
                });
            @endforeach

            let monitoringTable = $('#monitoringTable').DataTable({

                destroy: true,

                processing: true,

                // IMPORTANT
                serverSide: false,

                ajax: {
                    url: "{{ route('dscrrMonitoring') }}",
                    data: function(d) {
                        d.year = $('#monitoringYearFilter').val();
                    }
                },

                columns: columns,

                pageLength: 25,

                lengthMenu: [
                    [25, 50, 100, 200, 300, 366],
                    [25, 50, 100, 200, 300, 366]
                ]
            });


            // Change year
            $('#monitoringYearFilter').on('change', function() {

                const $filter = $(this);

                $filter.prop('disabled', true);

                $('#monitoringTableLoading').removeClass('d-none');

                monitoringTable.ajax.reload(function() {

                    $filter.prop('disabled', false);

                    $('#monitoringTableLoading').addClass('d-none');

                }, true);
            });

        });
    </script>

@endsection
