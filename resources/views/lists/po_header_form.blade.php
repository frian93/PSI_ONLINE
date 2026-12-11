@php($currentBranch = Auth::user()?->branch ?? '')

@if (session('pob_receipt_saved'))
    <div class="alert alert-success py-2">{{ session('pob_receipt_saved') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
@endif

<form action="{{ route('pob.receive') }}" method="POST" id="po-header-form" class="pob-form-panel">
    @csrf
    <div class="mb-2 d-flex gap-2">
        <button type="submit" class="btn btn-dark btn-sm">Receive Items</button>
        <button type="reset" class="btn btn-dark btn-sm">Cancel</button>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="row-field">
                <label for="po_date">Date:</label>
                <input type="date" class="form-control" id="po_date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
            </div>
            <div class="row-field">
                <label for="po_branch">Branch:</label>
                <select class="form-select" id="po_branch" name="branch" required>
                    <option value="">Select branch</option>
                    @if ($currentBranch && !$branches->contains('branch_name', $currentBranch))
                        <option value="{{ $currentBranch }}" @selected(old('branch', $currentBranch) === $currentBranch)>{{ $currentBranch }}</option>
                    @endif
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}" @selected(old('branch', $currentBranch) === $branch->branch_name)>
                            {{ $branch->branch_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row-field">
                <label for="po_ref">PO Ref:</label>
                <input type="text" class="form-control" id="po_ref" name="po_ref" value="{{ old('po_ref') }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row-field">
                <label for="doc_id">Doc ID:</label>
                <input type="text" class="form-control" id="doc_id" name="doc_id" value="{{ old('doc_id') }}">
            </div>
            <div class="row-field">
                <label for="doc_ref">Doc Ref:</label>
                <input type="text" class="form-control" id="doc_ref" name="doc_ref" value="{{ old('doc_ref') }}">
            </div>
            <div class="row-field">
                <label for="remarks">Remarks:</label>
                <input type="text" class="form-control" id="remarks" name="remarks" value="{{ old('remarks') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="row-field">
                <label for="prepared_by">Prepared By:</label>
                <input type="text" class="form-control" id="prepared_by" name="prepared_by" value="{{ old('prepared_by', Auth::user()?->name ?? '') }}" required>
            </div>
            <div class="row-field">
                <label for="received_by">Received By:</label>
                <input type="text" class="form-control" id="received_by" name="received_by" value="{{ old('received_by', Auth::user()?->name ?? '') }}" required>
            </div>
            <div class="row-field">
                <label for="checked_by">Checked By:</label>
                <input type="text" class="form-control" id="checked_by" name="checked_by" value="{{ old('checked_by') }}">
            </div>
        </div>
    </div>
</form>
