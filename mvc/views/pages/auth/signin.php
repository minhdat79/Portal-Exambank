<style>
    /* Hiệu ứng trượt lên mượt mà cho form */
    .fade-up-animation {
        animation: fadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        opacity: 0;
        transform: translateY(30px);
    }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Tinh chỉnh ô nhập liệu */
    .custom-input {
        border-radius: 10px !important;
        border: 1px solid #e1e5eb !important;
        transition: all 0.3s ease;
    }
    .custom-input:focus {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15) !important;
        background-color: #fff !important;
    }

    /* Nút Đăng nhập chính */
    .btn-login-main {
        border-radius: 10px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    .btn-login-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(13, 110, 253, 0.3);
    }

    /* Nút Đăng nhập Google */
    .btn-google {
        background-color: #ffffff;
        border: 1px solid #d1d5db;
        color: #4b5563;
        font-weight: 500;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .btn-google:hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    /* Lớp phủ Gradient sang trọng cho hình nền */
    .overlay-gradient {
        background: linear-gradient(135deg, rgba(13, 50, 105, 0.9) 0%, rgba(0, 100, 200, 0.6) 100%);
    }

    /* Bóng đổ cho chữ nổi bật trên nền ảnh */
    .text-glow {
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }
</style>

<div>
    <div class="row g-0">
        <div class="hero-static col-md-6 d-flex align-items-center bg-body-extra-light">
            <div class="p-3 w-100 fade-up-animation"> <div class="mb-5 text-center">
                    <a class="link-fx fw-bold fs-1" href="/">
                        <span class="text-dark">SDTC </span><span class="text-primary">Exam</span>
                    </a>
                    <p class="text-uppercase fw-bold fs-sm text-muted mt-2">Cổng thông tin thi trắc nghiệm</p>
                </div>
                <div class="row g-0 justify-content-center">
                    <div class="col-sm-8 col-xl-6">
                        <form class="js-validation-signin">
                            <div class="py-3">
                                <div class="mb-4">
                                    <input type="text" class="form-control form-control-lg form-control-alt custom-input"
                                        id="login-username" name="login-username" placeholder="Mã nhân viên">
                                </div>
                                <div class="mb-4">
                                    <input type="password" class="form-control form-control-lg form-control-alt custom-input"
                                        id="login-password" name="login-password" placeholder="Mật khẩu">
                                </div>
                            </div>
                            <div class="mb-4">
                                <button type="submit" class="btn w-100 btn-lg btn-primary btn-login-main py-3">
                                    <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Đăng nhập hệ thống
                                </button>
                                
                                <div class="text-center my-4">
                                    <span class="text-muted fs-sm">hoặc</span>
                                </div>

                                <a class="btn w-100 py-2 btn-google d-flex align-items-center justify-content-center" href="<?php echo $data["authUrl"]?>">
                                    <img alt="Logo Google" src="./public/media/svg/google-icon.svg" style="height:20px; margin-right:10px">
                                    Đăng nhập với tài khoản Google
                                </a>
                                
                                <p class="mt-4 mb-0 d-flex justify-content-between">
                                    <a class="text-muted fs-sm fw-medium custom-link" href="./auth/recover">
                                        Quên mật khẩu?
                                    </a>
                                    <a class="text-primary fs-sm fw-medium custom-link" href="#">
                                        Đăng ký mới
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-static col-md-6 d-none d-md-flex align-items-md-center justify-content-md-center text-md-center bg-image" 
             style="background-image: url('./public/media/photos/photo22@2x.jpg'); background-size: cover; background-position: center;">
            
            <div class="w-100 h-100 overlay-gradient d-flex align-items-center justify-content-center">
                <div class="p-4 fade-up-animation" style="animation-delay: 0.2s;">
                    <h1 class="display-4 fw-bolder text-white mb-3 text-glow">
                        Kỳ thi nghiệp vụ
                    </h1>
                    <h2 class="fs-4 fw-medium text-white-75 mb-0 text-glow">
                        Trung tâm chuyển đổi số (SDTC)
                    </h2>
                </div>
            </div>
        </div>
    </div>
</div>