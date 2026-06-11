$(document).ready(function () {
  let questions = [];
  const made = $("#dethicontent").data("id");
  const dethi = "dethi" + made;
  const cautraloi = "cautraloi" + made;

  // Thuật toán xáo trộn mảng ngẫu nhiên (Fisher-Yates)
  function shuffleArray(array) {
    let currentIndex = array.length, randomIndex;
    while (currentIndex !== 0) {
      randomIndex = Math.floor(Math.random() * currentIndex);
      currentIndex--;
      [array[currentIndex], array[randomIndex]] = [array[randomIndex], array[currentIndex]];
    }
    return array;
  }

  function getQuestion() {
    $.ajax({
      type: "post",
      url: "./test/getQuestion",
      data: { made: made },
      success: function (response) {
        try {
          let questionsData = typeof response === "string" ? JSON.parse(response) : response;
          
          if (!questionsData || questionsData.length === 0) {
              document.body.innerHTML += `<div style="position:fixed; top:40%; left:50%; transform:translate(-50%, -50%); z-index:9999; background:white; padding:30px; border-radius:10px; border:3px solid red; box-shadow: 0 0 20px rgba(0,0,0,0.5); text-align:center;">
                  <h2 style="color:red; margin-bottom:15px;">⚠️ ĐỀ THI NÀY CHƯA CÓ CÂU HỎI!</h2>
                  <p style="font-size:16px;">Vui lòng nạp thêm câu hỏi vào bài test này.</p>
                  <a href="./dashboard" class="btn btn-primary mt-3">Quay lại</a>
              </div>`;
              return;
          }

          let currentAns = JSON.parse(localStorage.getItem(cautraloi));
          let savedQuestions = JSON.parse(localStorage.getItem(dethi));

          if (currentAns == null || currentAns.length !== questionsData.length || savedQuestions == null) {
            // Đảo câu hỏi
            questionsData = shuffleArray(questionsData);

            // Đảo đáp án
            questionsData.forEach(q => {
              if(q.cautraloi && q.cautraloi.length > 0) {
                q.cautraloi = shuffleArray(q.cautraloi);
              }
            });

            localStorage.setItem(dethi, JSON.stringify(questionsData));
            localStorage.setItem(cautraloi, JSON.stringify(initListAnswer(questionsData)));
          }

          let listQues = JSON.parse(localStorage.getItem(dethi));
          let listAns = JSON.parse(localStorage.getItem(cautraloi));
          
          showListQuestion(listQues, listAns);
          showBtnSideBar(listQues, listAns);
          
        } catch (e) {
           console.error("Lỗi Backend:", e, response);
        }
      }
    });
  }

  getQuestion();

  function showListQuestion(questions, answers) {
    let html = ``;
    questions.forEach((question, index) => {
      html += `<div class="question rounded border mb-3 bg-white" id="c${index + 1}">
        <div class="question-top p-3">
            <p class="question-content fw-bold mb-3">${index + 1}. ${question.noidung}</p>
            <div class="row">`;
      question.cautraloi.forEach((ctl, i) => {
        html += `<div class="col-6 mb-1">
                <p class="mb-1"><b>${String.fromCharCode(i + 65)}.</b> ${ctl.noidungtl}</p>
            </div>`;
      });
      html += `</div></div><div class="test-ans bg-primary rounded-bottom py-2 px-3 d-flex align-items-center"><p class="mb-0 text-white me-4">Đáp án của bạn:</p><div>`;
      question.cautraloi.forEach((ctl, i) => {
        let check = answers[index].cautraloi == ctl.macautl ? "checked" : "";
        html += `<input type="radio" class="btn-check" name="options-c${index + 1}" id="ctl-${ctl.macautl}" autocomplete="off" data-index="${index + 1}" data-macautl="${ctl.macautl}" ${check}>
                    <label class="btn btn-light rounded-pill me-2 btn-answer" for="ctl-${ctl.macautl}">${String.fromCharCode(i + 65)}</label>`;
      });
      html += `</div></div></div>`;
    });
    $("#list-question").html(html);
  }

  function showBtnSideBar(questions, answers) {
    let html = ``;
    questions.forEach((q, i) => {
      let isActive = answers[i].cautraloi == 0 ? "" : " active";
      html += `<li class="answer-item p-1"><a href="javascript:void(0)" class="answer-item-link btn btn-outline-primary w-100 btn-sm${isActive}" data-index="${i + 1}">${i + 1}</a></li>`;
    });
    $(".answer").html(html);
  }

  function initListAnswer(questions) {
    return questions.map((item) => ({ macauhoi: item.macauhoi, cautraloi: 0 }));
  }

  function changeAnswer(index, dapan) {
    let listAns = JSON.parse(localStorage.getItem(cautraloi));
    listAns[index].cautraloi = dapan;
    localStorage.setItem(cautraloi, JSON.stringify(listAns));
  }

  $(document).on("click", ".btn-check", function () {
    let ques = $(this).data("index");
    $(`[data-index='${ques}']`).addClass("active");
    changeAnswer(ques - 1, $(this).data("macautl"));
  });

  $(document).on("click", ".answer-item-link", function () {
    let ques = $(this).data("index");
    document.getElementById(`c${ques}`).scrollIntoView();
  });

  $("#btn-nop-bai").click(function (e) {
    e.preventDefault();
    Swal.fire({
      title: "<p class='fs-3 mb-0'>Bạn có chắc chắn muốn nộp bài ?</p>",
      icon: "info",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Vâng, nộp bài!",
      cancelButtonText: "Huỷ",
    }).then((result) => {
      if (result.isConfirmed) nopbai();
    });
  });

  // HÀM NỘP BÀI CHÍNH
  function nopbai() {
    let dethiCheck = $("#dethicontent").data("id");
    
    // Tạo lớp phủ mờ chặn người dùng thao tác trong lúc đang gửi API
    $("body").append('<div style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.8);z-index:99999;display:flex;justify-content:center;align-items:center;"><h3>Đang nộp bài...</h3></div>');

    $.ajax({
      type: "post",
      url: "./test/submit",
      data: {
        listCauTraLoi: JSON.parse(localStorage.getItem(cautraloi)) || [],
        thoigianlambai: new Date(),
        made: dethiCheck,
      },
      success: function () {
        localStorage.removeItem(cautraloi);
        localStorage.removeItem(dethi);
        location.href = `./test/start/${made}`;
      },
      error: function () {
        localStorage.removeItem(cautraloi);
        localStorage.removeItem(dethi);
        location.href = `./test/start/${made}`;
      }
    });
  }

  $("#btn-thoat").click(function (e) {
    e.preventDefault();
    Swal.fire({
      title: "Bạn có chắc chắn muốn thoát ?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Thoát!",
      cancelButtonText: "Huỷ",
    }).then((result) => {
      if (result.isConfirmed) location.href = "./dashboard";
    });
  });

  var endTime = -1;
  $.ajax({
    type: "post",
    url: "./test/getTimeTest",
    data: { dethi: $("#dethicontent").data("id") },
    success: function (response) {
      endTime = new Date(response).getTime();
      $.ajax({
        type: "post",
        url: "./test/getTimeEndTest",
        data: { dethi: $("#dethicontent").data("id") },
        success: function (responseEnd) {
          let endTimeTest = new Date(responseEnd).getTime();
          if (endTimeTest < endTime) endTime = endTimeTest;
        },
      });
      countDown();
    },
  });

  // CẬP NHẬT 1: HẾT GIỜ ÉP NỘP NGAY LẬP TỨC
  function countDown() {
    var x = setInterval(function () {
      var now = new Date().getTime();
      var distance = endTime - now;
      
      if (distance <= 0) {
          clearInterval(x); 
          $("#timer").html("00:00:00");
          
          Swal.fire({
            title: "Đã hết thời gian!",
            text: "Hệ thống tự động thu bài...",
            icon: "warning",
            showConfirmButton: false,
            allowOutsideClick: false
          });
          
          // GỌI HÀM NỘP BÀI TRỰC TIẾP (Không phụ thuộc vào hiệu ứng chờ của Swal)
          nopbai();
          return;
      }
      
      var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((distance % (1000 * 60)) / 1000);
      $("#timer").html((hours < 10 ? "0" : "") + hours + ":" + (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds);
    }, 1000);
  }

  // CẬP NHẬT 2: BẮT SỰ KIỆN CHUYỂN TAB TRÌNH DUYỆT
  document.addEventListener("visibilitychange", function() {
    if (document.visibilityState === 'hidden') {
      
      // Gọi API cộng thêm số lần vi phạm (tùy chọn)
      $.ajax({
        type: "post",
        url: "./test/chuyentab",
        data: { made: $("#dethicontent").data("id") }
      });

      // Hiển thị thông báo phạt
      Swal.fire({
        title: "Phát hiện gian lận!",
        text: "Bạn đã chuyển tab hoặc thu nhỏ trình duyệt. Bài thi bị thu tự động.",
        icon: "error",
        showConfirmButton: false,
        allowOutsideClick: false
      });

      // ÉP NỘP BÀI LUÔN
      nopbai();
    }
  });

});