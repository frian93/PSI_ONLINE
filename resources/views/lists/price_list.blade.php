@extends('layout.app')
@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <b class="mb-1">Price List</b>
    </div>
</div>
<div class="d-flex align-items-end gap-2" id="upload-form-row">
    <div class="flex-grow-1" style="max-width: 50rem;">
        <label for="file" class="form-label text-sm">Select file</label>
        <input type="file" class="form-control form-control-sm" id="pricelist_file" name="file" accept=".xlsx,.xls,.csv,.xlsm"
            required>
    </div>

    <div class="flex-shrink-0">
        <button type="button" id="pricelist_file_upload_btn" class="btn btn-outline-dark btn-sm">
            Upload File
        </button>
    </div>
</div>
<div class="form-text mt-1 mb-2">
    <i class="bi bi-info-circle"></i> Uploading a new file will refresh the table below with the latest records.
</div>
<br>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('click', '#pricelist_file_upload_btn', function() {
        var file = $('#pricelist_file')[0].files[0];

        if (!file) {
            Swal.fire({
                icon: 'warning',
                title: 'No file selected',
                text: 'Please choose a file first.'
            });
            return;
        }

        var formData = new FormData();
        formData.append('pricelist_file', file);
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
            url: "{{ route('upload_pricelist') }}",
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
                        confirmButton: 'btn btn-outline-secondary btn-sm px-4',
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