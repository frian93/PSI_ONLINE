@extends('layout.app')
@section('title', 'TS Monitoring')
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">

@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Transfer Stock Monitoring</b>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0" id="tblTransferStock">
            <thead>
                <tr>
                    <th style="width: 3px;">No.</th>
                    <th style="width: 50px;">Action</th>
                    <th style="width: 30px;">Status</th>
                    {{-- <th>Record ID</th> --}} <th style="width: 50px;">TS No</th>
                    <th style="width: 30px;">TDate</th>
                    <th style="width: 30px;">Source</th>
                    <th style="width: 30px;">Destination</th>
                    {{-- <th>MCode</th>
                    <th>MName</th>
                    <th>Qty</th> --}}
                    <th style="width: 100px;">Prepared by</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>


    {{-- modal view --}}
    <div class="modal fade" id="view_ts_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="max-width: 95%;">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Transfer Stock Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <h6>Transfer Stock Information</h6>

                    <div hidden>
                        <label for="ts_id">ts_id</label>
                        <input type="text" name="ts_id" id="ts_id">
                        <label for="ts_no">ts_no</label>
                        <input type="text" name="ts_no" id="ts_no">
                        <label for="rs_id">rs_id</label>
                        <input type="text" name="rs_id" id="rs_id">
                        <label for="rs_no">rs_no</label>
                        <input type="text" name="rs_no" id="rs_no">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>MCode</th>
                                    <th>Model Name</th>
                                    <th>Free Guide</th>
                                    <th>Quantity</th>
                                    <th>Received</th>
                                    <th>SRP</th>
                                    <th>Serial Number</th>
                                    {{-- serial number magkakasama per mcode saka quantity --}}
                                </tr>
                            </thead>
                            <tbody id="ts_details_body">
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


@endsection


@section('scripts')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}

    {{-- DataTables CSS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

    {{-- Responsive --}}
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // alert();

            //tblTransferStock
            $('#tblTransferStock').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                pageLength: 20, // Default entries displayed

                lengthMenu: [
                    [5, 10, 20, 25, 50, 100, -1],
                    [5, 10, 20, 25, 50, 100, "All"]
                ],

                ajax: {
                    url: "{{ route('display_ts_monitoring') }}",
                    type: "GET"
                },
                columns: [{
                        data: 'no'
                    },
                    {
                        data: 'action'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'ts_no'
                    },
                    {
                        data: 'date_process'
                    },
                    {
                        data: 'ship_from'
                    },
                    {
                        data: 'ship_to'
                    },
                    {
                        data: 'prepared_by'
                    },
                ]
            });


            $(document).on('click', '.btn_view_ts', function() {
                // alert()
                var ts_id = $(this).data('ts-id')
                var ts_no = $(this).data('ts-no')
                var rs_id = $(this).data('rs-id')
                var rs_no = $(this).data('rs-no')

                $('#ts_id').val(ts_id)
                $('#ts_no').val(ts_no)
                $('#rs_id').val(rs_id)
                $('#rs_no').val(rs_no)

                $.ajax({
                    url: "{{ route('get_ts_details') }}",
                    type: 'POST',
                    data: {
                        ts_id,
                        rs_id,
                        ts_no,
                        rs_no,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(rs) {
                        console.log(rs)
                    }
                })

                $('#view_ts_modal').modal('show');

            })

            $(document).on('click', '.btn_print_ts', function() {
                // alert()
            })

        });
    </script>


@endsection
