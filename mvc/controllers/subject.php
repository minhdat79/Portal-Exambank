<?php
require_once "./mvc/core/AuthCore.php";

class Subject extends Controller
{
    public $monHocModel;
    public $chuongModel;

    public function __construct()
    {
        $this->monHocModel = $this->model("MonHocModel");
        $this->chuongModel = $this->model("ChuongModel");
        require_once "./mvc/core/Pagination.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("monhoc", "view")) {
            $this->view("main_layout", [
                "Page" => "subject",
                "Title" => "Quản lý dự án",
                "Script" => "subject",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1,
                    "pagination" => [],
                ] 
            ]);
        } else {
            $this->view("single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
        }
    }

    public function add()
    {
        $mamon = $_POST['mamon'];
        $tenmon = $_POST['tenmon'];
        $sotinchi = $_POST['sotinchi'];
        // Gán bằng 0 nếu dữ liệu trống
        $sotietlythuyet = empty($_POST['sotietlythuyet']) ? 0 : $_POST['sotietlythuyet'];
        $sotietthuchanh = empty($_POST['sotietthuchanh']) ? 0 : $_POST['sotietthuchanh'];
        
        $result = $this->monHocModel->create($mamon, $tenmon, $sotinchi, $sotietlythuyet, $sotietthuchanh);
        echo $result;
    }

    public function checkSubject()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mamon = $_POST['mamon'];
            $result = $this->monHocModel->checkSubject($mamon);
            echo json_encode($result);
        }
    }

    public function update()
    {
        // Lấy ID gốc được gửi lên (ID của dự án đang sửa)
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        
        // FIX LỖI: Nếu input "Mã môn" bị disabled/rỗng, tự động lấy $id đắp vào 
        // để không bị mất mã dự án gây lỗi trùng lặp ở Database.
        $mamon = (isset($_POST['mamon']) && trim($_POST['mamon']) !== '') ? $_POST['mamon'] : $id;
        
        $tenmon = isset($_POST['tenmon']) ? $_POST['tenmon'] : '';
        $sotinchi = isset($_POST['sotinchi']) ? $_POST['sotinchi'] : 0;
        
        // Gán bằng 0 nếu dữ liệu trống
        $sotietlythuyet = empty($_POST['sotietlythuyet']) ? 0 : $_POST['sotietlythuyet'];
        $sotietthuchanh = empty($_POST['sotietthuchanh']) ? 0 : $_POST['sotietthuchanh'];

        $result = $this->monHocModel->update($id, $mamon, $tenmon, $sotinchi, $sotietlythuyet, $sotietthuchanh);
        echo $result;
    }

    public function delete()
    {
        $mamon = $_POST['mamon'];
        $result = $this->monHocModel->delete($mamon);
        echo $result;
    }

    public function getSubjectAssignment()
    {
        $id = $_SESSION['user_id'];
        $data = $this->monHocModel->getAllSubjectAssignment($id);
        echo json_encode($data);
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $data = $this->monHocModel->getById($_POST['mamon']);
            echo json_encode($data);
        }
        echo false;
    }

    //Chapter
    public function getAllChapter()
    {
        $result = $this->chuongModel->getAll($_POST['mamonhoc']);
        echo json_encode($result);
    }

    public function chapterDelete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chuongModel->delete($_POST['machuong']);
            echo $result;
        }
    }

    public function addChapter()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chuongModel->insert($_POST['mamonhoc'], $_POST['tenchuong']);
            echo $result;
        }
    }

    public function updateChapter()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chuongModel->update($_POST['machuong'], $_POST['tenchuong']);
            echo $result;
        }
    }

    public function search()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->monHocModel->search($_POST['input']);
            echo json_encode($result);
        }
    }

    public function getQuery($filter, $input, $args)
    {
        $result = $this->monHocModel->getQuery($filter, $input, $args);
        return $result;
    }
}
?>