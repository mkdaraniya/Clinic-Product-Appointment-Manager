@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Products</h3>
            <button class="btn btn-primary" id="btnCreate">New Product</button>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-3 row g-2 align-items-center">
                    <div class="col-auto">
                        <select id="filterCategory" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                        </select>
                    </div>

                    {{-- <div class="col-auto">
                        <select id="filterSubcategory" class="form-select form-select-sm">
                            <option value="">All Subcategories</option>
                        </select>
                    </div> --}}
                </div>

                <table id="productsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th data-field="id">ID</th>
                            <th data-field="name">Name</th>
                            <th data-field="category">Category</th>
                            <th data-field="subcategory">Subcategory</th>
                            <th data-field="price">Price</th>
                            <th data-field="quantity">Quantity</th>
                            <th data-field="is_active">Status</th>
                            <th data-field="actions">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            (() => {
                const apiBase = '{{ url('/api/v1') }}';
                const token = null; // Using Sanctum cookie-based auth or supply token in header

                // set categories dropdown
                setDropdown("#category_id", "{{ route('api.lookups.categories') }}", 'Select Category');
                $("#category_id").on("change", function() {
                    let categoryId = $(this).val();
                    if (!categoryId) {
                        // reset subcategory dropdown
                        $("#subcategory_id").html(`<option value="">--Select--</option>`);
                        return;
                    }
                    setDropdown("#subcategory_id", `{{ url('/api/v1/lookups/subcategories') }}/${categoryId}`,
                        'Select Subcategory');
                });

                submitForm("#recordForm", "{{ url('/api/v1/products') }}", function(res) {
                    $("#recordModal").modal("hide");
                    $("#productsTable").DataTable().ajax.reload();
                }, null, validateProductForm);

                $("#btnCreate").on("click", function() {
                    $('#recordForm').attr('action', `${apiBase}/products`);
                    $('#_method').val('POST');
                    openModal("Create Product");
                });

                setDropdown('#filterCategory', `${apiBase}/lookups/categories`);

                let table = null;

                let columns = [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'category.name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'subcategory.name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'price'
                    },
                    {
                        data: 'quantity'
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            return data ? '<span class="badge bg-success">Active</span>' :
                                '<span class="badge bg-secondary">Inactive</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return `
                                <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${data.id}">Edit</button>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${data.id}">Delete</button>
                            `;
                        }
                    }
                ];

                initDataTable($('#productsTable'), `${apiBase}/products`, columns);

                // dynamic subcategory for filters
                $('#filterCategory').on('change', async function() {
                    const catId = this.value;
                    const newUrl = `${apiBase}/products?category_id=${catId}`;
                    $('#productsTable').DataTable().ajax.url(newUrl).load();
                });

                // Edit product
                $('#productsTable').on('click', '.btn-edit', async function() {
                    const id = this.dataset.id;
                    const btn = $(this);
                    btn.prop("disabled", true);
                    let body = null;
                    try {
                        const res = await fetch(`${apiBase}/products/${id}`);
                        body = await res.json();
                        if (!res.ok || body.success !== true) {
                            btn.prop("disabled", false);
                            return handleApiError(res, body);
                        }
                    } catch (err) {
                        btn.prop("disabled", false);
                        return Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Unable to contact server.",
                        });
                    }

                    const productData = body.data;
                    $('#recordForm').attr('action', `${apiBase}/products/${productData.id}`);
                    $("#_method").val("PUT");
                    $('#recordId').val(productData.id);
                    $('#name').val(productData.name);
                    $('#price').val(productData.price);
                    $('#quantity').val(productData.quantity);
                    $('#is_active').prop('checked', productData.is_active);
                    // set categories and subcategories
                    $('#category_id').val(productData.category_id);
                    setDropdown("#subcategory_id", `/api/v1/lookups/subcategories/${productData.category_id}`,
                        "Select Subcategory",
                        function() {
                            $('#subcategory_id').val(productData.subcategory_id);
                        }
                    );
                    $("#modalTitle").text("Edit Product");
                    $("#recordModal").modal("show");
                    btn.prop("disabled", false);
                });

                // delete record
                $('#productsTable').on('click', '.btn-delete', function(e) {
                    e.stopImmediatePropagation();
                    if ($(this).prop('disabled')) return;
                    const id = this.dataset.id;
                    initDelete($('#productsTable'), `{{ route('api.products.destroy', '') }}/${id}`);
                });

            })();

            // Product validation
            function validateProductForm(form) {

                // Reset previous errors
                form.find(".is-invalid").removeClass("is-invalid");
                form.find(".text-danger strong").text("");

                let isValid = true;

                // FIELD VALUES
                const category = $("#category_id").val();
                const subcategory = $("#subcategory_id").val();
                const name = $("#name").val()?.trim();
                const price = $("#price").val()?.trim();
                const quantity = $("#quantity").val()?.trim();
                const status = $("#status").is(":checked") ? 1 : 0;

                // Category validation
                if (!category) {
                    isValid = false;
                    $("#category_id").addClass("is-invalid");
                    $("#error_category_id").text("Category is required.");
                }

                const nameRegex = /^[A-Za-z0-9 ]{3,50}$/; // letters, numbers, spaces, 3-50 chars
                if (!name) {
                    isValid = false;
                    $("#name").addClass("is-invalid");
                    $("#error_name").text("Product name is required.");
                } else if (!nameRegex.test(name)) {
                    isValid = false;
                    $("#name").addClass("is-invalid");
                    $("#error_name").text("Name must be 3-50 characters, letters and numbers only.");
                }

                const priceRegex = /^\d+(\.\d{1,2})?$/; // valid number with up to 2 decimal places
                if (!price) {
                    isValid = false;
                    $("#price").addClass("is-invalid");
                    $("#error_price").text("Price is required.");
                } else if (!priceRegex.test(price)) {
                    isValid = false;
                    $("#price").addClass("is-invalid");
                    $("#error_price").text("Price must be a valid number (max 2 decimals).");
                }

                // Quantity validation
                const qtyRegex = /^[1-9][0-9]*$/;
                if (!quantity) {
                    isValid = false;
                    $("#quantity").addClass("is-invalid");
                    $("#error_quantity").text("Quantity is required.");
                } else if (!qtyRegex.test(quantity)) {
                    isValid = false;
                    $("#quantity").addClass("is-invalid");
                    $("#error_quantity").text("Quantity must be a positive integer.");
                }

                // status validation
                if (![0, 1].includes(status)) {
                    isValid = false;
                    $("#status").addClass("is-invalid");
                    $("#error_status").text("Invalid status value.");
                }

                return isValid;
            }
        </script>
    @endpush
@endsection

@include('products.form')
@include('layouts.modal')
