<div class="modal fade" id="shared_mcode_picker" tabindex="-1" aria-labelledby="shared_mcode_picker_title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:96vw">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="shared_mcode_picker_title">Select an Item</h5>
                    <div class="small text-muted">Search the masterlist and select an item to use.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="search" class="form-control form-control-sm mb-3" id="shared_mcode_search" placeholder="Search MCode, item name, or new code">
                <div class="table-responsive" style="max-height:65vh">
                    <table class="table table-sm table-bordered table-hover align-middle mb-0" id="shared_mcode_table" style="min-width:2800px;font-size:.76rem">
                        <thead class="table-light sticky-top"><tr></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="small text-muted mt-2" id="shared_mcode_status"></div>
            </div>
        </div>
    </div>
</div>
