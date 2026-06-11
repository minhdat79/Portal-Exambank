<?php
require_once 'vendor/autoload.php';
require_once 'vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';
class Module extends Controller
{
    public $nhomModel;

    function __construct()
    {
        $this->nhomModel = $this->model("NhomModel");
        parent::__construct();
        require_once "./mvc/core/Pagination.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("hocphan", "view")) {
            $this->view("main_layout", [
                "Page" => "module",
                "Title" => "Quản lý phòng ban",
                "Script" => "module",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "select" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1
                ]
            ]);
        } else
            $this->view("single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function detail($manhom)
    {
        $chitietnhom = $this->nhomModel->getDetailGroup($manhom);
        if (AuthCore::checkPermission("hocphan", "view") && $_SESSION['user_id'] == $chitietnhom['giangvien']) {
            $this->view("main_layout", [
                "Page" => "class_detail",
                "Title" => "Quản lý nhóm",
                "Plugin" => [
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "sweetalert2" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1,
                    "pagination" => [],
                ],
                "Script" => "class_detail",
                "Detail" => $chitietnhom
            ]);
        } else
            $this->view("single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function loadData()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $hienthi = $_POST['hienthi'];
            $user_id = $_SESSION['user_id'];
            $result = $this->nhomModel->getBySubject($user_id, $hienthi);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }

    public function add()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "create")) {
            $tennhom = $_POST['tennhom'];
            $ghichu = empty($_POST['ghichu']) ? "" : $_POST['ghichu'];
            $monhoc = empty($_POST['monhoc']) ? 0 : $_POST['monhoc'];
            $namhoc = empty($_POST['namhoc']) ? 0 : $_POST['namhoc'];
            $hocky = empty($_POST['hocky']) ? 0 : $_POST['hocky'];
            $giangvien = $_SESSION['user_id'];
            
            $result = $this->nhomModel->create($tennhom, $ghichu, $namhoc, $hocky, $giangvien, $monhoc);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "delete")) {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->delete($manhom);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "update")) {
            $manhom = $_POST['manhom'];
            $tennhom = $_POST['tennhom'];
            $ghichu = empty($_POST['ghichu']) ? "" : $_POST['ghichu'];
            $monhoc = empty($_POST['monhoc']) ? 0 : $_POST['monhoc'];
            $namhoc = empty($_POST['namhoc']) ? 0 : $_POST['namhoc'];
            $hocky = empty($_POST['hocky']) ? 0 : $_POST['hocky'];
            
            $result = $this->nhomModel->update($manhom, $tennhom, $ghichu, $namhoc, $hocky, $monhoc);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }

    public function hide()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "create")) {
            $manhom = $_POST['manhom'];
            $giatri = $_POST['giatri'];
            $result = $this->nhomModel->hide($manhom, $giatri);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "create")) {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->getById($manhom);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }

    public function updateInvitedCode()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "create")) {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->updateInvitedCode($manhom);
            echo $result;
        }
    }

    public function getInvitedCode()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("hocphan", "view")) {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->getInvitedCode($manhom);
            echo $result['mamoi'];
        }
    }

    public function getSvList() 
    {
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->getSvList($manhom);
            echo json_encode($result);
        }
    }

    public function addSV()
    {
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $mssv = $_POST['mssv'];
            $hoten = $_POST['hoten'];
            $password = $_POST['password'];
            $result = $this->nhomModel->addSV($mssv,$hoten,$password);
            $joinGroup = $this->nhomModel->join($manhom,$mssv);
            echo $joinGroup;
        }
    }

    public function addSvGroup(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $mssv = $_POST['mssv'];
            $joinGroup = $this->nhomModel->join($manhom,$mssv);
            echo ($joinGroup);
        }
    }

    public function checkAcc()
    {
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $mssv = $_POST['mssv'];
            $result = $this->nhomModel->checkAcc($mssv,$manhom);
            echo $result;
        }
    }
    
    public function exportExcelStudentS()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->getStudentByGroup($manhom);
            
            $excel = new PHPExcel();
            $excel->setActiveSheetIndex(0);
            $excel->getActiveSheet()->setTitle("Danh sách kết quả");

            $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
            $excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
            $excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
            $excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
            $excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
            $excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);

            $phpColor = new PHPExcel_Style_Color();
            $phpColor->setRGB('FFFFFF');
            $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);
            $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setColor($phpColor);
            $excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray(
                array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '33FF33')
                    )
                )
            );
            $excel->getActiveSheet()->getStyle('A1:F1')->getAlignment()->applyFromArray(
                array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                )
            );
            
            $excel->getActiveSheet()->setCellValue('A1', 'ID');
            $excel->getActiveSheet()->setCellValue('B1', 'Họ và tên');
            $excel->getActiveSheet()->setCellValue('C1', 'Email');
            $excel->getActiveSheet()->setCellValue('D1', 'Ngày tham gia');
            $excel->getActiveSheet()->setCellValue('E1', 'Ngày Sinh');
            $excel->getActiveSheet()->setCellValue('F1', 'Giới tính');
            
            $numRow = 2;
            foreach ($result as $row) {
                $excel->getActiveSheet()->setCellValue('A' . $numRow, $row["id"]);
                $excel->getActiveSheet()->setCellValue('B' . $numRow, $row["hoten"]);
                $excel->getActiveSheet()->setCellValue('C' . $numRow, $row["email"]);
                $excel->getActiveSheet()->setCellValue('D' . $numRow, $row["ngaythamgia"]);
                $excel->getActiveSheet()->setCellValue('E' . $numRow, $row["ngaysinh"]);
                if ($row["gioitinh"] == 0) {
                    $excel->getActiveSheet()->setCellValue('F' . $numRow, "Nữ");
                } else if ($row["gioitinh"] == 1) {
                    $excel->getActiveSheet()->setCellValue('F' . $numRow, "Nam");
                } else {
                    $excel->getActiveSheet()->setCellValue('F' . $numRow, "Null");
                }

                $excel->getActiveSheet()->getStyle("A" . $numRow . ":F" . "$numRow")->getAlignment()->applyFromArray(
                    array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                    )
                );
                $numRow++;
            }
            ob_start();
            $write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
            $write->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();
            $response = array(
                'status' => TRUE,
                'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
            );

            die(json_encode($response));
        }
    }

    public function getGroupSize() {
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $result = $this->nhomModel->getGroupSize($manhom);
            echo $result;
        }
    }

    public function kickUser()
    {
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $manhom = $_POST['manhom'];
            $mssv = $_POST['manguoidung'];
            $result = $this->nhomModel->kickUser($manhom,$mssv);
            echo $result;
        }
    }

    // ĐÃ THÊM HÀM MỚI ĐỂ ĐỌC FILE VÀ XỬ LÝ TRÙNG LẶP
public function importExcelGroup()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            error_reporting(0); // Tắt mọi cảnh báo vặt làm hỏng chuẩn JSON
            require_once 'vendor/autoload.php';
            require_once 'vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';

            $manhom = $_POST['manhom'];
            if(!isset($_FILES["fileToUpload"]["tmp_name"]) || empty($_FILES["fileToUpload"]["tmp_name"])) {
                echo json_encode(["status" => false, "msg" => "Không tìm thấy file tải lên."]);
                exit;
            }
            
            $inputFileName = $_FILES["fileToUpload"]["tmp_name"];
            
            try {
                $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                $objPHPExcel = $objReader->load($inputFileName);
            } catch (Exception $e) {
                echo json_encode(["status" => false, "msg" => 'Lỗi đọc file: ' . $e->getMessage()]);
                exit;
            }

            $sheet = $objPHPExcel->setActiveSheetIndex(0);
            $Totalrow = $sheet->getHighestRow();
            $count = 0;

            for ($i = 3; $i <= $Totalrow; $i++) {
                $hoten = $sheet->getCellByColumnAndRow(1, $i)->getValue(); 
                $sdt = $sheet->getCellByColumnAndRow(3, $i)->getValue();    
                $email = $sheet->getCellByColumnAndRow(4, $i)->getValue();  

                $mssv = preg_replace("/[^0-9]/", "", (string)$sdt);

                if (!empty($mssv) && !empty($hoten)) {
                    $password = "123456"; 
                    
                    $check = $this->nhomModel->checkAcc($mssv, $manhom);
                    if ($check == "1") {
                        $this->nhomModel->addSVExcel($mssv, $hoten, $password, (string)$email);
                        $this->nhomModel->join($manhom, $mssv);
                        $count++;
                    } else if ($check == "-1") {
                        $this->nhomModel->join($manhom, $mssv);
                        $count++;
                    }
                }
            }
            
            // Cập nhật lại Sỉ số
            $this->nhomModel->updateSiso($manhom);
            
            // Xoá mọi output rác trước đó để đảm bảo JSON thuần khiết
            ob_clean();
            echo json_encode(["status" => true, "count" => $count]);
            exit;
        }
    }
}
?>