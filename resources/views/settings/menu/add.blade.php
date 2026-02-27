<style>
    /* .form-check {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .form-check-input {
        width: 3em !important;
        height: 1.8em;
        cursor: pointer;
    } */
</style>


<div class="modal-dialog modal-xl">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            {{-- <pre>
            {{print_r($data['Group'])}}
            </pre> --}}
            <form id="FormAddMenu" method="post">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Group Menu</label>
                            <select name="group_id" id="group_id" class="form-select" required>
                                @foreach($data['Group'] as $value)
                                    <option value="{{ trim($value['id']) }}">{{ trim($value['name']) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Menu Name</label>
                            <input type="text" name="name" id="name" class="form-control" required
                                placeholder="Menu Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Level</label>
                            <select name="level" id="level" class="form-select" required>
                                <option value="1">Satu (1)</option>
                                <option value="2">Dua (2)</option>
                                <option value="3">Tiga (3)</option>
                                <option value="4">Empat (4)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Parent Menu</label>
                            <select name="parent_id" id="parent_id" class="form-select" disabled>
                                <option value="">Pilih</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">URL <i style="font-size: 12px;">(Opsional)</i></label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:.8rem;">/</span>
                                <input type="text" name="url" id="url" class="form-control" placeholder="URL">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Sort</label>
                            <input type="number" name="sort" id="sort" class="form-control" required
                                placeholder="Sort">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="">Icon <i style="font-size: 12px;">(Font Awesome 6)</i></label>
                            <input type="text" name="icon" id="icon" class="form-control" required
                                placeholder="fa-home">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-4">
                            {{-- <label for="">Status</label> --}}
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success btn-submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
