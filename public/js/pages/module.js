Dashmix.helpersOnLoad(["jq-select2"]);

Dashmix.onLoad((() => class {
    static initValidation() {
        Dashmix.helpers("jq-validation"), jQuery(".form-add-group").validate({
            rules: {
                "ten-nhom": {
                    required: !0,
                }
            },
            messages: {
                "ten-nhom": {
                    required: "Vui lòng nhập tên nhóm",
                }
            }
        })
    }

    static init() {
        this.initValidation()
    }
}.init()));

$(document).ready(function () {
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success me-2",
            cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
    });

    let groups = [];
    let mode = 1;

    function loadDataGroup(hienthi) {
        $.ajax({
            type: "post",
            url: "./module/loadData",
            data: {
                hienthi: hienthi
            },
            dataType: "json",
            success: function (response) {
                showGroup(response);
                groups = response;
            }
        });
    }

    loadDataGroup(mode);

    function showGroup(list) {
        let html = "";
        let d = 0;
        if (list.length == 0) {
            html += `<p class="text-center mt-5">Không có dữ liệu</p>`
        } else {
            list.forEach((item, index) => {
                let htmlbtnhide = mode == 1 ? `<button data-index="${index}" type="button" class="btn btn-alt-secondary btn-sm btn-hide-all ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Ẩn tất cả"><i
                class="far fa-eye-slash"></i></button>` : `<button data-index="${index}" type="button" class="btn btn-alt-secondary btn-sm btn-unhide-all ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Huỷ tất cả"><i
                class="fa fa-rotate-left"></i></button>`
                
                let textNam = item.namhoc && item.namhoc != 0 ? " - Năm " + "<span class='namhoc'>" + item.namhoc + "</span>" : "";
                let textThang = item.hocky && item.hocky != 0 ? " - Tháng " + "<span class='hocky'>" + item.hocky + "</span>" : "";
                
                html += `<div>
                    <div class="heading-group d-flex align-items-center">
                        <h2 class="content-heading pb-0" id="${d++}">${"<span class='mamonhoc'>" + (item.mamonhoc == 0 ? "Chung" : item.mamonhoc) + "</span>" + " - " + "<span class='tenmonhoc'>" + (item.tenmonhoc || "Nhóm độc lập") + "</span>" + textNam + textThang}</h2>
                        ${htmlbtnhide}
                    </div>
                    <div class="row">`;
                item.nhom.forEach((nhom_item) => {
                    let btn_hide = "";
                    if (nhom_item.hienthi == 1) {
                        btn_hide = `<a class="nav-main-link dropdown-item btn-hide-group" href="javascript:void(0)" data-id="${nhom_item.manhom}">
                            <i class="nav-main-link-icon si si-eye me-2 text-dark"></i>
                            <span class="nav-main-link-name fw-normal">Ẩn nhóm</span>
                        </a>`
                    } else {
                        btn_hide = `<a class="nav-main-link dropdown-item btn-unhide-group" href="javascript:void(0)" data-id="${nhom_item.manhom}">
                            <i class="nav-main-link-icon si si-action-undo me-2 text-dark"></i>
                            <span class="nav-main-link-name fw-normal">Khôi phục</span>
                        </a>`;
                    }
                    html += `
                        <div class="col-sm-6 col-lg-6 col-xl-3">
                        <div class="block block-rounded">
                            <div class="block-header block-header-default">
                                <h3 class="block-title block-class-name">${nhom_item.tennhom}</h3>
                                <div class="block-options">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-alt-secondary dropdown-toggle module__dropdown" id="dropdown-default-light" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-id="${nhom_item.manhom}">
                                    <i class="si si-settings"></i>
                                    </button>
                                    <div class="dropdown-menu  fs-sm" aria-labelledby="dropdown-default-light" style="">
                                    <a class="nav-main-link dropdown-item manhom" href="module/detail/${nhom_item.manhom}">
                                        <i class="nav-main-link-icon si si-info me-2 text-dark"></i>
                                        <span class="nav-main-link-name fw-normal">Danh sách nhân viên</span>
                                    </a>
                                    <a class="nav-main-link dropdown-item btn-update-group" href="javascript:void(0)" data-id="${nhom_item.manhom}" data-role="hocphan" data-action="update">
                                        <i class="nav-main-link-icon si si-pencil me-2 text-dark"></i>
                                        <span class="nav-main-link-name fw-normal">Sửa thông tin</span>
                                    </a>
                                    ${btn_hide}
                                    <a class="nav-main-link dropdown-item btn-delete-group" href="javascript:void(0)" data-id="${nhom_item.manhom}" data-role="hocphan" data-action="delete">
                                        <i class="nav-main-link-icon si si-trash me-2 text-danger"></i>
                                        <span class="nav-main-link-name fw-normal text-danger">Xoá nhóm</span>
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="block-content">
                            <p class="block-class-note">${nhom_item.ghichu || "Không có ghi chú"}</p>
                            <p class="Si-So">Sỉ số: <span>${nhom_item.siso}</span></p>
                        </div>
                        </div>
                    </div>`;
                });
                html += `</div></div>`;
            });
        }
        $("#class-group").html(html);
        $('[data-bs-toggle="tooltip"]').tooltip();
    }


    $.get(
        "./subject/getSubjectAssignment",
        function (data) {
            let html = "<option value=''>Để trống</option>";
            data.forEach((item) => {
                html += `<option value="${item.mamonhoc}">${item.mamonhoc + " - " + item.tenmonhoc}</option>`;
            });
            $("#mon-hoc").html(html);
        },
        "json"
    );

    function renderListYear() {
        let html = "<option value=''>Để trống</option>";
        let currentYear = new Date().getFullYear();
        let minYear = 2020; 
        
        for (let i = currentYear; i >= minYear; i--) {
            html += `<option value="${i}">${i}</option>`;
        }
        
        $("#nam-hoc").html(html);
        $("#nam-hoc").val("").trigger("change") 
    }

    renderListYear();

    $("#add-group").click(function (e) {
        e.preventDefault();

        // Gỡ focus của nút Thêm
        $(this).blur();

        if($(".form-add-group").valid()) {
            $.ajax({
                type: "post",
                url: "./module/add",
                data: {
                    tennhom: $("#ten-nhom").val(),
                    ghichu: $("#ghi-chu").val() || "",
                    monhoc: $("#mon-hoc").val() || 0,
                    namhoc: $("#nam-hoc").val() || 0,
                    hocky: $("#hoc-ky").val() || 0
                },
                success: function (response) {
                    if (response) {
                        $("#modal-add-group").modal("hide");
                        Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Thêm nhóm thành công!' });
                        
                        loadDataGroup(mode);
                        
                        // Tự động tải lại trang sau 1 giây
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        Dashmix.helpers('jq-notify', { type: 'danger', icon: 'fa fa-times me-1', message: 'Thêm nhóm không thành công!' });
                    }
                }
            });
        }
    });

    $(document).on("click", ".btn-hide-all", function () {
        let index = $(this).data("index");
        swalWithBootstrapButtons
            .fire({
                title: "Bạn có chắc chắn?",
                text: "Bạn có chắc chắn muốn ẩn hết các nhóm này không!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Chắc chắn!",
                cancelButtonText: "Không!",
            })
            .then((result) => {
                if (result.isConfirmed) {
                    groups[index].nhom.forEach(item => {
                        updateHide(item.manhom, 0);
                    });
                    groups.splice(index, 1);
                    Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Ẩn nhóm thành công!' });
                    showGroup(groups);
                }
            });
    })

    $(document).on("click", ".btn-unhide-all", function () {
        let index = $(this).data("index");
        swalWithBootstrapButtons
            .fire({
                title: "Bạn có chắc chắn?",
                text: "Bạn có chắc chắn muốn huỷ ẩn hết các nhóm này không!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Chắc chắn!",
                cancelButtonText: "Không!",
            })
            .then((result) => {
                if (result.isConfirmed) {
                    groups[index].nhom.forEach(item => {
                        updateHide(item.manhom, 1);
                    });
                    groups.splice(index, 1);
                    Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Hiển thị nhóm thành công!' });
                    showGroup(groups);
                }
            });
    })

    $(document).on("click", ".btn-delete-group", function () {
        swalWithBootstrapButtons
            .fire({
                title: "Bạn có chắc chắn xoá?",
                text: "Dữ liệu sẽ không thể khôi phục!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Xoá ngay!",
                cancelButtonText: "Huỷ bỏ",
            })
            .then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "./module/delete",
                        data: {
                            manhom: $(this).data("id"),
                        },
                        success: function (response) {
                            if (response) {
                                swalWithBootstrapButtons.fire(
                                    "Xoá thành công!",
                                    "Nhóm đã được xoá thành công",
                                    "success"
                                );
                                loadDataGroup(mode);
                            }
                        },
                    });
                }
            });
    })

    $(document).on("click", ".btn-hide-group", function () {
        let manhom = $(this).data("id");
        updateHide(manhom, 0).then(response => {
            removeItem(manhom);
            showGroup(groups);
            Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Ẩn nhóm thành công!' });
        }).catch(error => {
            Dashmix.helpers('jq-notify', { type: 'danger', icon: 'fa fa-times me-1', message: 'Ẩn nhóm không thành công!' });
        });
    });

    function removeItem(manhom) {
        for (let i = 0; i < groups.length; i++) {
            let index = groups[i].nhom.findIndex(item => item.manhom == manhom)
            if (index != -1) {
                groups[i].nhom.splice(index, 1);
                if (groups[i].nhom.length == 0) groups.splice(i, 1);
                break;
            }
        }
    }

    $(document).on("click", ".btn-unhide-group", function () {
        let manhom = $(this).data("id");
        updateHide(manhom, 1).then(response => {
            removeItem(manhom);
            showGroup(groups);
            Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Huỷ ẩn nhóm thành công!' });
        }).catch(error => {
            Dashmix.helpers('jq-notify', { type: 'danger', icon: 'fa fa-times me-1', message: 'Huỷ ẩn nhóm không thành công!' });
        });
    });

    function updateHide(manhom, giatri) {
        return new Promise((resolve, reject) => {
            $.ajax({
                type: "post",
                url: "./module/hide",
                data: {
                    manhom: manhom,
                    giatri: giatri
                },
                success: function (response) {
                    resolve(response);
                },
                error: function (error) {
                    reject(error);
                }
            });
        });
    }

    $(document).on("click", ".btn-update-group", function () {
        $(".add-group-element").hide();
        $(".update-group-element").show();
        $("#modal-add-group").modal("show");
        let id = $(this).data("id")
        $("#update-group").data("id", id)
        $.ajax({
            type: "post",
            url: "./module/getDetail",
            data: {
                manhom: id
            },
            dataType: "json",
            success: function (response) {
                $("#ten-nhom").val(response.tennhom),
                $("#ghi-chu").val(response.ghichu),
                $("#mon-hoc").val(response.mamonhoc == 0 ? "" : response.mamonhoc).trigger("change"),
                $("#nam-hoc").val(response.namhoc == 0 ? "" : response.namhoc).trigger("change"),
                $("#hoc-ky").val(response.hocky == 0 ? "" : response.hocky).trigger("change")
            }
        });
    });

    $("#update-group").click(function (e) {
        e.preventDefault();
        
        // Gỡ focus nút Cập nhật
        $(this).blur();

        if($(".form-add-group").valid()) { 
            $.ajax({
                type: "post",
                url: "./module/update",
                data: {
                    manhom: $(this).data("id"),
                    tennhom: $("#ten-nhom").val(),
                    ghichu: $("#ghi-chu").val() || "",
                    monhoc: $("#mon-hoc").val() || 0,
                    namhoc: $("#nam-hoc").val() || 0,
                    hocky: $("#hoc-ky").val() || 0
                },
                success: function (response) {
                    if (response == "true") {
                        $("#modal-add-group").modal("hide");
                        loadDataGroup(mode);
                        Dashmix.helpers('jq-notify', { type: 'success', icon: 'fa fa-check me-1', message: 'Cập nhật nhóm thành công!' });
                    } else {
                        Dashmix.helpers('jq-notify', { type: 'danger', icon: 'fa fa-times me-1', message: 'Cập nhật nhóm không thành công!' });
                    }
                }
            });
        }
    });

    $("[data-bs-target='#modal-add-group']").click(function (e) {
        e.preventDefault();
        $(".add-group-element").show();
        $(".update-group-element").hide();
    });

    // CHẶN MỌI FOCUS TRƯỚC KHI MODAL BẮT ĐẦU ĐÓNG (Trị dứt điểm lỗi aria-hidden đỏ lòm)
    $("#modal-add-group").on('hide.bs.modal', function () {
        if (document.activeElement) {
            document.activeElement.blur();
        }
    });

    // Reset form khi đóng modal
    $("#modal-add-group").on('hidden.bs.modal', function () {
        $("#ten-nhom").val(""),
            $("#ghi-chu").val(""),
            $("#mon-hoc").val("").trigger("change"),
            $("#nam-hoc").val("").trigger("change"),
            $("#hoc-ky").val("").trigger("change")
    });

    // Thay đổi text khi nhấn vào dropdown
    $(".filter-search").click(function (e) {
        e.preventDefault();
        $(".btn-filter").text($(this).text());
        mode = $(this).data("value")
        loadDataGroup(mode);
    });

    $("#form-search-group").on("input", function () {
        let result = [];
        let content = $(this).val().toLowerCase();
        for (let i = 0; i < groups.length; i++) {
            let tenMh = groups[i].tenmonhoc ? groups[i].tenmonhoc.toLowerCase() : "";
            let namH = groups[i].namhoc ? groups[i].namhoc.toString() : "";
            if (groups[i].mamonhoc.includes(content) || tenMh.includes(content) || namH.includes(content)) {
                result.push(groups[i]);
            }
        }
        showGroup(result);
    });

});