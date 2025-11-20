
<div class="modal fade" id="recordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="recordForm" class="modal-content">
            <input type="hidden" name="_method" id="_method" value="">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Create Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="formAlert"></div>
                <input type="hidden" name="id" id="recordId" value="">
                @yield('form')
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="saveBtn" type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
