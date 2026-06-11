<?php
class User extends Controller{
    public $NguoiDungModel;

    public function __construct()
    {
        $this->NguoiDungModel = $this->model("NguoiDungModel");
        parent::__construct();
        require_once "./mvc/core/Pagination.php";
    }

    public function default()
    {
        if(AuthCore::checkPermission("nguoidung","view")) {
            $this->view("main_layout",[
                "Page" => "user",
                "Title" => "Quản lý người dùng",
                "Script" => "user",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1,
                    "select" => 1,
                    "pagination" => [],
                ],
                "Roles" => $this->NguoiDungModel->getAllRoles(),
            ]);
        } else $this->view("single_layout", ["Page" => "error/page_403","Title" => "Lỗi !"]);
    }

    public function add()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['masinhvien'];
            $email = $_POST['email'];
            $hoten = $_POST['hoten'];
            $ngaysinh = $_POST['ngaysinh'];
            $gioitinh = $_POST['gioitinh'];
            $password = $_POST['password'];
            $nhomquyen = $_POST['role'];
            $trangthai = $_POST['status'];
            $result = $this->NguoiDungModel->create($id,$email,$hoten,$password,$ngaysinh,$gioitinh,$nhomquyen,$trangthai);
            echo $result;
        }
    }

    public function checkUser() 
    {
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['mssv'];
            $email = $_POST['email'];
            $result = $this->NguoiDungModel->checkUser($id,$email);
            echo json_encode($result);
        }
    }

    public function getData()
    {
        $data = $this->NguoiDungModel->getAll();
        echo json_encode($data);
    }

    public function deleteData(){
        if(isset($_POST['id'])){
            $id = $_POST['id'];
            $result = $this->NguoiDungModel->delete($id);
            echo $result ? "success" : "error";
        }
    }

    public function update(){
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['id'];
            $email = $_POST['email'];
            $hoten = $_POST['hoten'];
            $ngaysinh = $_POST['ngaysinh'];
            $gioitinh = $_POST['gioitinh'];
            $password = $_POST['password'];
            $nhomquyen = $_POST['role'];
            $trangthai = $_POST['status'];
            $result = $this->NguoiDungModel->update($id,$email,$hoten,$password,$ngaysinh,$gioitinh,$nhomquyen,$trangthai);
            echo $result;
        }
    }

    public function getDetail()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->NguoiDungModel->getById($_POST['id']);
            echo json_encode($result);
        }
    }

 public function addExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // 1. Tắt TOÀN BỘ mọi loại lỗi (Bao gồm cả Warning, Notice, Deprecated)
            error_reporting(0);
            ini_set('display_errors', 0);
            
            require_once 'vendor/autoload.php';
            $inputFileName = $_FILES["fileToUpload"]["tmp_name"];
            try {
                $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                $objPHPExcel = $objReader->load($inputFileName);
            } catch (Exception $e) {
                // Trả về JSON lỗi thay vì die() văng HTML
                echo json_encode(['error' => 'Lỗi đọc file: ' . $e->getMessage()]);
                exit;
            }
            
            $sheet = $objPHPExcel->setActiveSheetIndex(0);
            $Totalrow = $sheet->getHighestRow();
            $data = [];
            
            for ($i = 3; $i <= $Totalrow; $i++) {
                
                $fullname = $sheet->getCellByColumnAndRow(1, $i)->getValue();
                
                $raw_phone = $sheet->getCellByColumnAndRow(3, $i)->getValue();
                $mssv = preg_replace('/[^0-9]/', '', (string)$raw_phone); 
                
                $email = $sheet->getCellByColumnAndRow(4, $i)->getValue();
                
                if (empty($fullname) || empty($email)) {
                    continue;
                }

                $data[] = [
                    'fullname'  => trim($fullname),
                    'email'     => trim($email),
                    'mssv'      => trim($mssv),
                    'nhomquyen' => 11,
                    'trangthai' => 1
                ];
            }
            
            // 2. Dọn sạch bộ nhớ đệm nếu lỡ có HTML/Text rác nào lọt vào
            if (ob_get_length()) {
                ob_end_clean(); 
            }
            
            // 3. In đúng JSON và DỪNG HẲN CHƯƠNG TRÌNH (exit)
            // Lệnh exit sẽ chặn mọi tiến trình chạy ngầm phía sau của PHPExcel
            echo json_encode($data);
            exit;
        }
    }

    public function addFileExcel(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $listUser = $_POST['listuser'];
            
            // Tự động set mật khẩu mặc định cho tất cả user (bạn có thể đổi chuỗi này)
            $password = "Sgb@2026"; 
            
            $result = $this->NguoiDungModel->addFile($listUser, $password);
            echo $result;
        }
    }

    public function addFileExcelGroup(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $listUser = $_POST['listuser'];
            $password = $_POST['password'];
            $manhom = $_POST['group'];
            $result = $this->NguoiDungModel->addFileGroup($listUser,$password,$manhom);
            echo $result;
        }
    }

    public function getQuery($filter, $input, $args) {
        $query = $this->NguoiDungModel->getQuery($filter, $input, $args);
        return $query;
    }
}
