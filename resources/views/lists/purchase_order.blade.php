@extends('layout.app')
@section('content')
<style>

</style>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <b class="mb-1">Purchase Orders</b>
    </div>
</div>

<div class="row">
    <div class="col-8"></div>
</div>

<div class="d-flex align-items-end gap-2" id="upload-form-row">
    <div class="flex-grow-1" style="max-width: 50rem;">
        <label for="file" class="form-label text-sm">Select PO file</label>
        <input type="file" class="form-control form-control-sm" id="po_file" name="file" accept=".xlsx,.xls,.csv,.xlsm"
            required>
    </div>

    <div class="flex-shrink-0">
        <button type="submit" id="po_file_upload_btn" class="btn btn-dark btn-sm">
            Upload File
        </button>
    </div>
</div>
<div class="form-text mt-1 mb-2">
    <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Uploading a new file will refresh the table below with the latest records.</span>
</div>
<br>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('click', '#po_file_upload_btn', function() {
        var file = $('#po_file')[0].files[0];

        if (!file) {
            Swal.fire({
                title: "Warning",
                text: 'No file selected.',
                icon: "warning",
                confirmButtonText: "OK",
                width: '500px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-dark btn-sm px-4',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            });
            return;
        }

        var formData = new FormData();
        formData.append('po_file', file);
        formData.append('_token', '{{ csrf_token() }}');

        Swal.fire({
            title: 'Uploading...',
            text: "Please wait while your file is being uploaded.",
            allowOutsideClick: false,
            allowEscapeKey: false,
            width: '500px',
            padding: '2rem',
            customClass: {
                title: 'fs-4',
            },
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: "{{ route('upload_po_file') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.close();
                Swal.fire({
                    title: "Success!",
                    text: 'Your file was uploaded successfully.',
                    icon: "success",
                    confirmButtonText: "OK",
                    width: '500px',
                    padding: '2rem',
                    customClass: {
                        confirmButton: 'btn btn-dark btn-sm px-4',
                        title: 'fs-4',
                        htmlContainer: 'fs-6'
                    },
                    buttonsStyling: false,
                });
                table.ajax.reload();
            },
            error: function(xhr) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Upload failed',
                    text: 'Something went wrong. Please try again.'
                });
                console.log('Upload error:', xhr.responseText);
            }
        });
    });
</script>
@endsection
