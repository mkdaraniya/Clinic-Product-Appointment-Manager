async function apiHeaders() {
    await window.tokenPromise;
    return {
        Accept: "application/json",
        "X-Requested-With": "XMLHttpRequest",
        "X-CSRF-TOKEN": document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content"),
    };
}

// Initialize DataTable with server-side processing
async function initDataTable(
    table,
    ajaxUrl,
    columns,
    orderColumn = [0, "desc"]
) {
    if ($.fn.DataTable.isDataTable(table)) {
        table.DataTable().destroy(); // Destroy existing instance
        table.empty(); // Clear table content before reinitialization
    }
    return table.DataTable({
        processing: true,
        serverSide: true,
        searchDelay: 800,
        scrollX: true,
        ajax: async function (data, callback) {
            $.ajax({
                url: ajaxUrl,
                type: "GET",
                data: data,
                headers: await apiHeaders(),
                xhrFields: { withCredentials: true },
                success: callback,
                error: function (xhr) {
                    console.error("DataTable API Error:", xhr);
                },
            });
        },
        columns: columns,
        order: [orderColumn],
        responsive: true,
        language: {
            emptyTable: "No records found",
        },
    });
}

async function initDelete(table, deleteUrl) {
    var $btn = $(this);
    const headers = await apiHeaders();

    Swal.fire({
        title: "Are you sure you want to delete this record?",
        text: "If you delete this, it will be gone forever.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    })
        .then((result) => {
            $btn.prop("disabled", true);
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: deleteUrl,
                    headers: headers,
                    xhrFields: { withCredentials: true },
                    success: function (data) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Your record has been deleted.",
                            icon: "success",
                        });
                        table.DataTable().ajax.reload();
                    },
                    error: function (e) {
                        errorAlert();
                    },
                }).always(function () {
                    // Re-enable button after AJAX completes (success or error)
                    $btn.prop("disabled", false);
                });
            } else {
                $btn.prop("disabled", false);
            }
        })
        .catch(function () {
            $btn.prop("disabled", false);
        });
}

function errorAlert(message = "") {
    Swal.fire({
        title: "Error!",
        text:
            message !== ""
                ? message
                : "Something went wrong. Please try again later.",
        icon: "error",
        confirmButtonText: "OK",
    });
}

function displayValidationErrors(xhr) {
    // Clear previous error messages
    $("#errorMessages").empty().addClass("d-none");
    $(".text-danger").empty();

    if (xhr.status === 422) {
        var errors = xhr.responseJSON.errors;
        var errorMessages = "<ul>";
        $.each(errors, function (field, messages) {
            errorMessages += `<li>${messages[0]}</li>`;
            $(`#${field}Error`).text(messages[0]);
        });
        errorMessages += "</ul>";

        $("#errorMessages").html(errorMessages).removeClass("d-none");
    } else {
        console.error("Error:", xhr.responseText);
        $("#errorMessages")
            .html("An unexpected error occurred.")
            .removeClass("d-none");

        // Display SweetAlert message for unexpected errors
        errorAlert();
    }
}

async function setDropdown(
    element,
    url,
    defaultOption = "All",
    callback = null
) {
    var $el = $(element);
    // Show a loading message or spinner
    $el.html(`<option>Loading...</option>`);

    $.ajax({
        url: url,
        method: "GET",
        headers: await apiHeaders(),
        xhrFields: { withCredentials: true },
        success: function (response) {
            $(element).empty();
            // Set default option
            $(element).append(`<option value="">${defaultOption}</option>`);
            let data = response.data ? response.data : response;

            $.each(data, function (index, item) {
                $(element).append(`<option value="${index}">${item}</option>`);
            });

            if (callback && typeof callback === "function") {
                callback(); // run after dropdown is fully loaded
            }
        },
        error: function () {
            $(element).html(`<option>Error loading options</option>`);
        },
    });
}

var timeout;
var delay = 1000;
$("#recordSearch").keyup(function () {
    clearTimeout(timeout);
    timeout = setTimeout(function () {
        $(table).search($("#recordSearch").val()).draw();
    }, delay);
});

function errorAlert() {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "Oops! Something went wrong. Please try again later or contact support.",
    });
}

// Open bootstrap modal
function openModal(
    title = "Create Record",
    modalId = "recordModal",
    formId = "recordForm"
) {
    const $modal = $("#" + modalId);
    const $form = $("#" + formId);

    // Reset form fields
    if ($form.length) {
        $form[0].reset();
    }

    // Reset hidden ID
    $("#recordId").val("");

    // Clear previous errors + invalid classes
    $form.find(".is-invalid").removeClass("is-invalid");
    $form.find(".text-danger").text("");

    // Clear custom alert box
    $("#formAlert").html("");
    $modal.find(".modal-title").text(title);
    $modal.modal("show");
}

// Close bootstrap modal
function closeModal(modalId = "recordModal", formId = "recordForm") {
    const $modal = $("#" + modalId);
    const $form = $("#" + formId);

    $modal.modal("hide");
    $form[0].reset();
    // Optional cleanup
    $form.find(".is-invalid").removeClass("is-invalid");
    $("#formAlert").html("");
}

$("#recordCancel").on("click", function () {
    $("#recordModal").modal("hide");
});

$("#recordCancel").on("click", function () {
    closeModal();
});

async function submitForm(
    formSelector,
    url,
    onSuccess,
    onError,
    preValidate = null
) {
    $(formSelector).on("submit", async function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find("button[type=submit]");
        $btn.prop("disabled", true);
        $form.addClass("disabled");
        // Check validation
        if (preValidate && typeof preValidate === "function") {
            const isValid = preValidate($(this));
            if (!isValid) {
                // stop submit, do not call API
                $form.removeClass("disabled");
                $btn.prop("disabled", false);
                return;
            }
        }

        // Reset any previous error messages
        $form.find(".text-danger").children("strong").text("");
        $form.find(".is-invalid").removeClass("is-invalid");

        // determine URL (url can be a function returning string or a string)
        var finalUrl = typeof url === "function" ? url($form) : url;

        var formAction = $form.attr("action");
        if (formAction && formAction.length) {
            finalUrl = formAction;
        }
        var fd = new FormData(this);
        const statusInput = $("#status");
        if (statusInput.attr("type") === "checkbox") {
            fd.set("status", statusInput.is(":checked") ? 1 : 0);
        }

        $.ajax({
            url: finalUrl,
            headers: await apiHeaders(),
            method: "POST",
            data: fd,
            contentType: false,
            cache: false,
            processData: false,
            success: function (response) {
                $form.removeClass("disabled");
                $btn.prop("disabled", false);
                if (response.success) {
                    Swal.fire({
                        title: "Success!",
                        text: response.message,
                        icon: "success",
                    });
                    if (onSuccess) onSuccess(response);
                    $form[0].reset();
                    $form.closest(".modal").modal("hide");
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response.message,
                    });
                }
            },
            error: function (xhr) {
                $form.removeClass("disabled");
                $btn.prop("disabled", false);
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        var input = $("#" + key);
                        var errorDiv = $("#error_" + key);

                        if (input.length) {
                            input.addClass("is-invalid");
                        }

                        if (errorDiv.length) {
                            errorDiv.children("strong").text(value[0]);
                        }
                    });
                } else {
                    errorAlert();
                    if (onError) onError(xhr);
                }
            },
        });
    });
}

// Global reusable sweetalert error handler
function handleApiError(res, body) {
    let msg = "Something went wrong.";
    if (body && body.message) {
        msg = body.message;
    }
    if (res.status === 403) {
        msg = body?.message || "You are not allowed to perform this action.";
    }
    if (res.status === 422) {
        msg = Object.values(body.errors || {})
            .flat()
            .join("<br>");
    }
    Swal.fire({
        icon: "error",
        title: "Error",
        html: msg,
        confirmButtonColor: "#d33",
    });
}
