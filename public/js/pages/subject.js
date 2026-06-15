Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker", "jq-select2"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-add-subject").validate({
          rules: {
            mamonhoc: {
              required: !0,
              digits: true,
            },
            tenmonhoc: {
              required: !0,
            },
            sotinchi: {
              required: !0,
            },
          },
          messages: {
            mamonhoc: {
              required: "Vui lòng nhập mã phòng",
              digits: "Mã phòng phải là các ký tự số",
            },
            tenmonhoc: {
              required: "Vui lòng cung cấp tên dự án",
            },
            sotinchi: {
              required: "Vui lòng cho biết số trang",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

function showData(subjects) {
  let html = "";
  subjects.forEach((subject) => {
    html += `<tr tid="${subject.mamonhoc}">
              <td class="text-center fs-sm"><strong>${subject.mamonhoc}</strong></td>
              <td>${subject.tenmonhoc}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.sotinchi}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.sotietlythuyet}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.sotietthuchanh}</td>
              <td class="text-center col-action">
                  <a data-role="chuong" data-action="view" class="btn btn-sm btn-alt-secondary subject-info" data-bs-toggle="modal" data-bs-target="#modal-chapter" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Thêm nghiệp vụ" data-bs-original-title="Chi tiết nghiệp vụ" data-id="${subject.mamonhoc}">
                      <i class="fa fa-circle-info"></i>
                  </a>
                  <a data-role="monhoc" data-action="update" class="btn btn-sm btn-alt-secondary btn-edit-subject" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Sửa dự án" data-bs-original-title="Sửa dự án" data-id="${subject.mamonhoc}">
                      <i class="fa fa-fw fa-pencil"></i>
                  </a>
                  <a data-role="monhoc" data-action="delete" class="btn btn-sm btn-alt-secondary btn-delete-subject" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Xoá dự án" data-bs-original-title="Xoá dự án" data-id="${subject.mamonhoc}">
                      <i class="fa fa-fw fa-times"></i>
                  </a>
              </td>
          </tr>`;
  });
  $("#list-subject").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
}

$(document).ready(function () {
  $("[data-bs-target='#modal-add-subject']").click(function (e) {
    e.preventDefault();
    $(".update-subject-element").hide();
    $(".add-subject-element").show();
  });

  function checkTonTai(mamon) {
    let check = true;
    $.ajax({
      type: "post",
      url: "./subject/checkSubject",
      data: {
        mamon: mamon,
      },
      async: false,
      dataType: "json",
      success: function (response) {
        if (response.length !== 0) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: `Dự án đã tồn tại!`,
          });
          check = false;
        }
      },
    });
    return check;
  }

  $("#add_subject").on("click", function () {
    let mamon = $("#mamonhoc").val();
    if ($(".form-add-subject").valid() && checkTonTai(mamon)) {
      $.ajax({
        type: "post",
        url: "./subject/add",
        data: {
          mamon: mamon,
          tenmon: $("#tenmonhoc").val(),
          sotinchi: $("#sotinchi").val(),
          sotietlythuyet: $("#sotiet_lt").val() || 0,
          sotietthuchanh: $("#sotiet_th").val() || 0,
        },
        success: function (response) {
          if (response) {
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Thêm dự án thành công!",
            });
            $("#modal-add-subject").modal("hide");
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Thêm dự án không thành công!",
            });
          }
        },
      });
    }
  });

  $(document).on("click", ".btn-edit-subject", function () {
    $(".update-subject-element").show();
    $(".add-subject-element").hide();
    let mamon = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./subject/getDetail",
      data: {
        mamon: mamon,
      },
      dataType: "json",
      success: function (response) {
        if (response) {
          $("#mamonhoc").val(response.mamonhoc),
            $("#tenmonhoc").val(response.tenmonhoc),
            $("#sotinchi").val(response.sotinchi),
            $("#sotiet_lt").val(response.sotietlythuyet),
            $("#sotiet_th").val(response.sotietthuchanh),
            $("#modal-add-subject").modal("show"),
            $("#update_subject").data("id", response.mamonhoc);
        }
      },
    });
  });

  // Đóng modal thì reset form
  $("#modal-add-subject").on("hidden.bs.modal", function () {
    $("#mamonhoc").val(""),
      $("#tenmonhoc").val(""),
      $("#sotinchi").val(""),
      $("#sotiet_lt").val(""),
      $("#sotiet_th").val(""),
      $("#update_subject").data("id", "");
  });

  // ĐÃ SỬA: Xử lý logic check trùng lặp khi Cập nhật
  $("#update_subject").click(function (e) {
    e.preventDefault();
    let originalId = $(this).data("id"); // Lấy mã dự án ban đầu
    let currentId = $("#mamonhoc").val(); // Lấy mã dự án trên ô input
    
    // 1. Kiểm tra validation của form trước
    if ($(".form-add-subject").valid()) {
        
        // 2. CHỈ kiểm tra trùng lặp nếu người dùng sửa sang một mã dự án khác
        let isValid = true;
        if (currentId != "" && currentId != originalId) {
            isValid = checkTonTai(currentId);
        }
        
        // 3. Nếu hợp lệ thì mới gọi Ajax cập nhật
        if (isValid) {
            $.ajax({
              type: "post",
              url: "./subject/update",
              data: {
                id: originalId,
                mamon: currentId,
                tenmon: $("#tenmonhoc").val(),
                sotinchi: $("#sotinchi").val(),
                sotietlythuyet: $("#sotiet_lt").val() || 0,
                sotietthuchanh: $("#sotiet_th").val() || 0,
              },
              success: function (response) {
                if (response) {
                  $("#modal-add-subject").modal("hide");
                  Dashmix.helpers("jq-notify", {
                    type: "success",
                    icon: "fa fa-check me-1",
                    message: "Cập nhật dự án thành công!",
                  });
                  mainPagePagination.getPagination(
                    mainPagePagination.option,
                    mainPagePagination.valuePage.curPage
                  );
                } else {
                  Dashmix.helpers("jq-notify", {
                    type: "danger",
                    icon: "fa fa-times me-1",
                    message: "Cập nhật dự án không thành công!",
                  });
                }
              },
            });
        }
    }
  });

  $(document).on("click", ".btn-delete-subject", function () {
    let trid = $(this).data("id");
    let e = Swal.mixin({
      buttonsStyling: !1,
      target: "#page-container",
      customClass: {
        confirmButton: "btn btn-success m-1",
        cancelButton: "btn btn-danger m-1",
        input: "form-control",
      },
    });

    e.fire({
      title: "Are you sure?",
      text: "Bạn có chắc chắn muốn xoá nhóm dự án?",
      icon: "warning",
      showCancelButton: !0,
      customClass: {
        confirmButton: "btn btn-danger m-1",
        cancelButton: "btn btn-secondary m-1",
      },
      confirmButtonText: "Vâng, tôi chắc chắn!",
      html: !1,
      preConfirm: (e) =>
        new Promise((e) => {
          setTimeout(() => {
            e();
          }, 50);
        }),
    }).then((t) => {
      if (t.value == true) {
        $.ajax({
          type: "post",
          url: "./subject/delete",
          data: {
            mamon: trid,
          },
          success: function (response) {
            if (response) {
              e.fire("Deleted!", "Xóa dự án thành công!", "success");
              mainPagePagination.getPagination(
                mainPagePagination.option,
                mainPagePagination.valuePage.curPage
              );
            } else {
              e.fire("Lỗi !", "Xoá dự án không thành công !)", "error");
            }
          },
        });
      }
    });
  });

  //chapter
  $(document).on("click", ".subject-info", function () {
    var id = $(this).data("id");
    $("#mamon_chuong").val(id);
    showChapter(id);
  });

  function resetFormChapter() {
    $("#collapseChapter").collapse("hide");
    $("#name_chapter").val("");
  }

  $("#modal-chapter").on("hidden.bs.modal", function () {
    resetFormChapter();
  });

  function showChapter(mamonhoc) {
    $.ajax({
      type: "post",
      url: "./subject/getAllChapter",
      data: {
        mamonhoc: mamonhoc,
      },
      dataType: "json",
      success: function (response) {
        let html = "";
        if (response.length > 0) {
          response.forEach((chapter, index) => {
            html += `<tr>
                        <td class="text-center fs-sm"><strong>${
                          index + 1
                        }</strong></td>
                        <td>${chapter["tenchuong"]}</td>
                        <td class="text-center col-action">
                            <a data-role="chuong" data-action="update" class="btn btn-sm btn-alt-secondary chapter-edit"
                                data-bs-toggle="tooltip" aria-label="Edit" data-bs-original-title="Edit" data-id="${
                                  chapter["machuong"]
                                }">
                                <i class="fa fa-fw fa-pencil"></i>
                            </a>
                            <a data-role="chuong" data-action="delete" class="btn btn-sm btn-alt-secondary chapter-delete" href="javascript:void(0)"
                                data-bs-toggle="tooltip" aria-label="Delete"
                                data-bs-original-title="Delete" data-id="${
                                  chapter["machuong"]
                                }">
                                <i class="fa fa-fw fa-times"></i>
                            </a>
                        </td>
                    </tr>`;
          });
        } else {
          html += `<tr><td class="text-center fs-sm" colspan="3">
                    <img style="width:180px" src="./public/media/svg/empty_data.png" alt=""/>
                    <p class="text-center mt-3">Không có dữ liệu</p>
                    </td>
                    </tr>`;
        }
        $("#showChapper").html(html);
      },
    });
  }

  $("#btn-add-chapter").click(function () {
    $("#add-chapter").show();
    $("#edit-chapter").hide();
    $("#name_chapter").val("");
  });

  $("#add-chapter").on("click", function (e) {
    e.preventDefault();
    let mamonhoc = $("#mamon_chuong").val();
    if ($("#name_chapter").val() == "") {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Tên nghiệp vụ không để trống!",
      });
    } else {
      $.ajax({
        type: "post",
        url: "./subject/addChapter",
        data: {
          mamonhoc: mamonhoc,
          tenchuong: $("#name_chapter").val(),
        },
        success: function (response) {
          if (response) {
            resetFormChapter();
            showChapter(mamonhoc);
          }
        },
      });
    }
  });

  $(".close-chapter").click(function (e) {
    e.preventDefault();
    $("#collapseChapter").collapse("hide");
  });

  $(document).on("click", ".chapter-delete", function () {
    let machuong = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./subject/chapterDelete",
      data: {
        machuong: machuong,
      },
      success: function (response) {
        if (response) {
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Xoá nghiệp vụ thành công!",
          });
          showChapter($("#mamon_chuong").val());
        } else {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Xoá nghiệp vụ không thành công!",
          });
        }
      },
    });
  });

  $(document).on("click", ".chapter-edit", function () {
    $("#add-chapter").hide();
    $("#edit-chapter").show();
    let id = $(this).data("id");
    $("#machuong").val(id);
    $("#collapseChapter").collapse("show");
    let name = $(this).closest("td").closest("tr").children().eq(1).text();
    $("#name_chapter").val(name);
  });

  $("#edit-chapter").on("click", function (e) {
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./subject/updateChapter",
      data: {
        machuong: $("#machuong").val(),
        tenchuong: $("#name_chapter").val(),
      },
      success: function (response) {
        if (response) {
          showChapter($("#mamon_chuong").val());
          resetFormChapter();
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Cập nhật nghiệp vụ thành công!",
          });
        } else {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Cập nhật nghiệp vụ không thành công!",
          });
        }
      },
    });
  });
});

// Pagination
const mainPagePagination = new Pagination();
mainPagePagination.option.controller = "subject";
mainPagePagination.option.model = "MonHocModel";
mainPagePagination.option.limit = 10;
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);