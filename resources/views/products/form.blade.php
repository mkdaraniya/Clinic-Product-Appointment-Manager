
@section('form')
    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select id="category_id" name="category_id" class="form-select"></select>
        <div class="invalid-feedback" id="error_category_id"></div>
    </div>

    <div class="mb-3">
        <label for="subcategory_id" class="form-label">Subcategory</label>
        <select id="subcategory_id" name="subcategory_id" class="form-select"></select>
        <div class="invalid-feedback" id="error_subcategory_id"></div>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Product Name</label>
        <input id="name" name="name" class="form-control">
        <div class="invalid-feedback" id="error_name"></div>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Price</label>
        <input id="price" name="price" type="number" step="1" class="form-control">
        <div class="invalid-feedback" id="error_price"></div>
    </div>

    <div class="mb-3">
        <label for="quantity" class="form-label">Quantity</label>
        <input id="quantity" name="quantity" type="number" step="1" class="form-control">
        <div class="invalid-feedback" id="error_quantity"></div>
    </div>

    <div class="mb-3 form-check">
        <input id="status" name="status" type="checkbox" class="form-check-input" checked>
        <label for="status" class="form-check-label">Status</label>
    </div>
@endsection
