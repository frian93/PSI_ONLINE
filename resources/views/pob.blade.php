@extends('layout.app')
@section('title', 'POB Report')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <style>
        #pob-table th {
            white-space: nowrap;
        }

        .pob-form-panel {
            margin-bottom: .75rem;
        }

        .pob-form-panel .row-field {
            display: flex;
            align-items: center;
            margin-bottom: 0.3rem;
        }

        .pob-form-panel .row-field label {
            width: 90px;
            text-align: right;
            flex-shrink: 0;
            margin: 0 0.75rem 0 0;
            font-size: .85rem;
            color: #333;
        }

        .pob-form-panel .row-field .form-control,
        .pob-form-panel .row-field .form-select {
            height: auto;
            padding: 0.35rem 0.6rem;
            font-size: .85rem;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">POB (Purchase Order Balance) Report</b>
    </div>

    <form action="{{ route('pob.upload') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end mb-3">
        @csrf
        <div class="col-md-6 col-lg-5">
            <label for="pob_file" class="form-label">Upload POB workbook</label>
            <input type="file" name="pob_file" id="pob_file" class="form-control form-control-sm" accept=".xlsx,.xls"
                required>
            <div class="form-text">Each worksheet is imported.</div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark btn-sm">Upload and import</button>
        </div>
    </form>

    @if ($errors->has('pob_file'))
        <div class="alert alert-danger py-2">{{ $errors->first('pob_file') }}</div>
    @endif

    @if (session('pob_upload'))
        <div class="alert alert-success py-2">
            Imported {{ session('pob_upload.total') }} rows.
            @foreach (session('pob_upload.sheets') as $sheet => $count)
                <span class="ms-2">{{ $sheet }}: {{ $count }}</span>
            @endforeach
        </div>
    @endif

    @include('lists.po_header_form')

    <div class="table-responsive" id="pob-table-container">
        <table class="table table-bordered table-sm" id="pob-table" style="width:100%; font-size:.85rem">
            <thead class="table-light">
                <tr>
                    <th>DES</th>
                    <th>ARRIVAL</th>
                    <th>SUPPLIER</th>
                    <th>CODE</th>
                    <th>MODEL</th>
                    <th>REMARKS</th>
                    <th>PO #</th>
                    <th>PO DATE</th>
                    <th>PO QTY</th>
                    <th>CONFIRMED</th>
                    <th>RECEIVED BB</th>
                    <th>RECEIVED QTY</th>
                    <th>RECEIVE NOW</th>
                    <th>RECEIVED EB</th>
                    <th>BACK ORDER</th>
                    <th>BALANCE</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            const pobTable = $('#pob-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                pageLength: 25,
                ajax: @json(route('pob.data')),
                columns: [{
                        data: 'des'
                    }, {
                        data: 'arrv'
                    }, {
                        data: 'supp'
                    }, {
                        data: 'mcode'
                    }, {
                        data: 'mname'
                    },
                    {
                        data: 'rem'
                    }, {
                        data: 'po#'
                    }, {
                        data: 'po_date'
                    }, {
                        data: 'poq',
                        className: 'text-end'
                    },
                    {
                        data: 'cfrm',
                        className: 'text-end'
                    }, {
                        data: 'rcvg_bb',
                        className: 'text-end'
                    },
                    {
                        data: 'rcvg_qty',
                        className: 'text-end'
                    }, {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (type !== 'display') return '';
                            const remaining = Math.max(0, Number(row.remaining) || 0);
                            return `<input type="number" min="0" max="${remaining}" step="1" value="" inputmode="numeric" class="form-control form-control-sm text-end receive-qty-input" data-id="${Number(row.id)}" data-remaining="${remaining}" aria-label="Receive quantity">`;
                        }
                    }, {
                        data: 'remaining',
                        className: 'text-end',
                        orderable: false,
                        searchable: false,
                        render: function(data, type) {
                            const remaining = Math.max(0, Number(data) || 0);
                            return type === 'display' ? `<span class="remaining-preview">${remaining}</span>` : remaining;
                        }
                    },
                    {
                        data: 'back',
                        className: 'text-end',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const remaining = Math.max(0, Number(row.remaining) || 0);
                            return type === 'display' ? `<span class="remaining-preview">${remaining}</span>` : remaining;
                        }
                    }, {
                        data: 'balance',
                        className: 'text-end'
                    }
                ]
            });

            function previewRemaining(input) {
                const $input = $(input);
                const startingBalance = Number($input.data('remaining')) || 0;
                const receivedNow = Number($input.val()) || 0;
                const exceedsBalance = receivedNow > startingBalance;
                $input.toggleClass('is-invalid', exceedsBalance);
                $input.closest('tr').find('.remaining-preview').text(Math.max(0, startingBalance - receivedNow));
                return !exceedsBalance;
            }

            $(document).on('input', '.receive-qty-input', function() {
                previewRemaining(this);
            });

            $('#po-header-form').on('submit', function(event) {
                event.preventDefault();

                const items = [];
                let valid = true;
                $('.receive-qty-input').each(function() {
                    if (!previewRemaining(this)) valid = false;
                    const qty = Number($(this).val()) || 0;
                    if (qty > 0) {
                        items.push({purchase_order_id: Number($(this).data('id')), received_qty: qty});
                    }
                });

                if (!valid) {
                    Swal.fire({icon: 'warning', title: 'Quantity exceeds balance', text: 'Reduce the receive quantity to the remaining balance.'});
                    return;
                }
                if (items.length === 0) {
                    Swal.fire({icon: 'warning', title: 'No quantities entered', text: 'Enter a receive quantity for at least one row.'});
                    return;
                }

                const payload = {
                    _token: $('#po-header-form input[name="_token"]').val(),
                    date: $('#po_date').val(),
                    branch: $('#po_branch').val(),
                    po_ref: $('#po_ref').val(),
                    doc_id: $('#doc_id').val(),
                    doc_ref: $('#doc_ref').val(),
                    remarks: $('#remarks').val(),
                    prepared_by: $('#prepared_by').val(),
                    received_by: $('#received_by').val(),
                    checked_by: $('#checked_by').val(),
                    items: items
                };
                const $saveButton = $('#po-header-form button[type="submit"]');
                $saveButton.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: this.action,
                    type: 'POST',
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    dataType: 'json',
                    headers: {'Accept': 'application/json'},
                    success: function(response) {
                        Swal.fire({icon: 'success', title: 'Receipt saved', text: response.message});
                        pobTable.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        const message = errors ? Object.values(errors).flat()[0] : (xhr.responseJSON?.message || 'Unable to save the receipt.');
                        Swal.fire({icon: 'error', title: 'Save failed', text: message});
                    },
                    complete: function() {
                        $saveButton.prop('disabled', false).text('Receive Items');
                    }
                });
            });

            $('#po-header-form').on('reset', function() {
                setTimeout(function() {
                    $('.receive-qty-input').val('').removeClass('is-invalid').each(function() {
                        previewRemaining(this);
                    });
                }, 0);
            });

            const adjustColumns = () => {
                if (pobTable && $.fn.DataTable.isDataTable('#pob-table')) {
                    pobTable.columns.adjust();
                }
            };

            let resizeTimer;
            const scheduleColumnAdjust = () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(adjustColumns, 100);
            };

            window.addEventListener('resize', scheduleColumnAdjust);

            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.addEventListener('transitionend', function(event) {
                    if (event.propertyName === 'width' || event.propertyName === 'min-width') {
                        adjustColumns();
                    }
                });
            }

            const tableContainer = document.getElementById('pob-table-container');
            if (tableContainer && 'ResizeObserver' in window) {
                const tableResizeObserver = new ResizeObserver(scheduleColumnAdjust);
                tableResizeObserver.observe(tableContainer);
            }

            setTimeout(adjustColumns, 0);
        });
    </script>
@endsection
