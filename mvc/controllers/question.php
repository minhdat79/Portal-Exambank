<?php

use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;

class Question extends Controller
{
    public $cauHoiModel;
    public $cauTraLoiModel;

    function __construct()
    {
        $this->cauHoiModel = $this->model("CauHoiModel");
        $this->cauTraLoiModel = $this->model("CauTraLoiModel");
        parent::__construct();
        require_once "./mvc/core/Pagination.php";
    }

    function default()
    {
        if (AuthCore::checkPermission("cauhoi", "view")) {
            $this->view("main_layout", [
                "Page" => "question",
                "Title" => "Câu hỏi",
                "Plugin" => [
                    "ckeditor" => 1,
                    "select" => 1,
                    "notify" => 1,
                    "sweetalert2" => 1,
                    "pagination" => [],
                    "jquery-validate" => 1,
                ],
                "Script" => "question",
                "user_id" => $_SESSION['user_id'],
            ]);
        } else {
            $this->view("single_layout", ["Page" => "error/page_404","Title" => "Lỗi !"]);
        }
    }

    // ĐÃ VIẾT LẠI THUẬT TOÁN ĐỌC DOCX THÔNG MINH BAO TRỌN AUTO-NUMBERING
    public function xulyDocx()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("cauhoi", "create")) {
            require_once 'vendor/autoload.php';
            $filename = $_FILES["fileToUpload"]["tmp_name"];
            $objReader = WordIOFactory::createReader('Word2007');
            $phpWord = $objReader->load($filename);
            $text = '';
            
            // Hàm lấy kí tự được nâng cấp để không bỏ sót bất kỳ định dạng nào
            function getWordText($element)
            {
                $result = '';
                if (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $e) {
                        $result .= getWordText($e);
                    }
                } elseif (method_exists($element, 'getText')) {
                    $result .= $element->getText();
                }
                return $result;
            }

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $text .= trim(getWordText($element)) . "\n";
                }
            }

            $lines = explode("\n", $text);
            $arrques = array();
            $current_level = 1; // Mặc định là 1 (Cơ bản)
            $current_q = null;
            $state = 'FIND_QUESTION';

            foreach ($lines as $line) {
                $line = trim($line);
                // Lọc sạch khoảng trắng ẩn (Zero-width spaces)
                $line = preg_replace('/^[\pZ\pC]+/u', '', $line);
                if (empty($line)) continue;

                // 1. Quét tìm dòng phân loại độ khó
                if (preg_match('/^(CƠ BẢN|CO BAN)/i', $line)) {
                    $current_level = 1;
                    continue;
                } elseif (preg_match('/^(TRUNG BÌNH|TRUNG BINH)/i', $line)) {
                    $current_level = 2;
                    continue;
                } elseif (preg_match('/^(NÂNG CAO|NANG CAO)/i', $line)) {
                    $current_level = 3;
                    continue;
                }

                // 2. Quét tìm dòng Đáp Án (Mốc chốt để đóng gói 1 câu hỏi)
                if (preg_match('/^(ĐÁP ÁN|DAPAN|ĐÁP ÁN:|ĐÁP ÁN\s*:|Answer|Đáp án)[\s\:]*([A-D])/i', $line, $matches)) {
                    if ($current_q !== null) {
                        $current_q['answer'] = ord(strtoupper($matches[2])) - 64; 
                        $arrques[] = $current_q;
                        $current_q = null;
                        $state = 'FIND_QUESTION';
                    }
                    continue;
                }

                // 3. Nhận diện Câu hỏi có số rõ ràng
                if (preg_match('/^(Câu\s*\d+|\d+)\s*[\.\:\-]\s*(.*)/i', $line, $matches)) {
                    if ($current_q !== null) {
                        $arrques[] = $current_q;
                    }
                    $current_q = [
                        'level' => $current_level,
                        'question' => trim($matches[2]) !== '' ? trim($matches[2]) : trim($line),
                        'option' => [],
                        'answer' => 1
                    ];
                    $state = 'IN_OPTIONS';
                    continue;
                }

                // 4. Nhận diện Lựa chọn có A B C D rõ ràng
                if (preg_match('/^([A-D])\s*[\.\:\-]\s*(.*)/i', $line, $matches)) {
                    if ($current_q !== null) {
                        $current_q['option'][] = trim($matches[2]) !== '' ? trim($matches[2]) : trim($line);
                        $state = 'IN_OPTIONS';
                    }
                    continue;
                }
                
                // 5. Trí tuệ nhân tạo (Xử lý khi Word dùng Auto-Numbering làm mất ký tự 1. hay A.)
                if ($current_q === null || $state == 'FIND_QUESTION') {
                    // Dòng này chắc chắn là câu hỏi
                    $current_q = [
                        'level' => $current_level,
                        'question' => $line,
                        'option' => [],
                        'answer' => 1
                    ];
                    $state = 'IN_OPTIONS';
                } else {
                    // Đang ở trong câu hỏi, nếu option < 4 thì đẩy vào option, nếu >= 4 thì ghép chuỗi
                    if (count($current_q['option']) < 4) {
                        $current_q['option'][] = $line;
                    } else {
                        $last_idx = count($current_q['option']) - 1;
                        $current_q['option'][$last_idx] .= ' ' . $line;
                    }
                }
            }

            // Đẩy câu hỏi cuối cùng vào mảng (Phòng hờ file Word bị rớt mất dòng "ĐÁP ÁN:")
            if ($current_q !== null && count($current_q['option']) > 0) {
                $arrques[] = $current_q;
            }

            echo json_encode($arrques);
        }
    }

    public function addExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("cauhoi", "create")) {
            require_once 'vendor/autoload.php';
            $inputFileName = $_FILES["fileToUpload"]["tmp_name"];
            try {
                $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                $objPHPExcel = $objReader->load($inputFileName);
            } catch (Exception $e) {
                die('Lỗi không thể đọc file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
            }
            $sheet = $objPHPExcel->setActiveSheetIndex(0);
            $Totalrow = $sheet->getHighestRow();
            $LastColumn = $sheet->getHighestColumn();
            $TotalCol = PHPExcel_Cell::columnIndexFromString($LastColumn);
            $data = [];
            for ($i = 2; $i <= $Totalrow; $i++) {
                for ($j = 0; $j < $TotalCol; $j++) {
                    $check = '';
                    if($j == 0){
                        $check = "level";
                        $data[$i - 2][$check] = $sheet->getCellByColumnAndRow($j, $i)->getValue();
                    } else if($j == 1){
                        $check = "question";
                        $data[$i - 2][$check] = $sheet->getCellByColumnAndRow($j, $i)->getValue();
                    } else if($j == $TotalCol-1){
                        $check = "answer";
                        $data[$i - 2][$check] = $sheet->getCellByColumnAndRow($j, $i)->getValue();
                    } else {
                        $check = "option";
                        $data[$i - 2][$check][] = $sheet->getCellByColumnAndRow($j, $i)->getValue();
                    }
                }
            }
            echo json_encode($data);
        }
    }

    public function addQues()
    {
        if (AuthCore::checkPermission("cauhoi", "create")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $mamon = $_POST['mamon'];
                $machuong = isset($_POST['machuong']) && $_POST['machuong'] !== '' ? $_POST['machuong'] : 0;
                $dokho = $_POST['dokho'];
                $noidung = $_POST['noidung'];
                $cautraloi = $_POST['cautraloi'];
                $nguoitao = $_SESSION['user_id'];
                $result = $this->cauHoiModel->create($noidung, $dokho, $mamon, $machuong, $nguoitao);
                $macauhoi = mysqli_insert_id($result);
                $check = '';
                foreach ($cautraloi as $x) {
                    $this->cauTraLoiModel->create($macauhoi, $x['content'], $x['check'] == 'true' ? 1 : 0);
                }
                echo $check;
            }
        }
    }

    public function addQuesFile()
    {
        if (AuthCore::checkPermission("cauhoi", "create")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nguoitao = $_SESSION['user_id'];
                $monhoc = $_POST['monhoc'];
                $chuong = isset($_POST['chuong']) && $_POST['chuong'] !== '' ? $_POST['chuong'] : 0;
                $questions = isset($_POST["questions"]) ? $_POST["questions"] : [];
                foreach ($questions as $question) {
                    $level = isset($question['level']) ? $question['level'] : 1;
                    $noidung = $question['question'];
                    $answer = $question['answer'];
                    $options = isset($question['option']) ? $question['option'] : [];
                    $result = $this->cauHoiModel->create($noidung, $level, $monhoc, $chuong, $nguoitao);
                    $macauhoi = mysqli_insert_id($result);
                    
                    if ($macauhoi) {
                        $index = 1;
                        foreach ($options as $option) {
                            $check = 0;
                            if ($index == $answer) {
                                $check = 1;
                            }
                            $this->cauTraLoiModel->create($macauhoi, $option, $check);
                            $index++;
                        }
                    }
                }
                echo json_encode(["status" => true]); // Báo cho JS biết đã hoàn thành
            }
        }
    }


    public function getQuestion()
    {
        if (AuthCore::checkPermission("cauhoi", "view")) {
            if($_SERVER['REQUEST_METHOD'] == 'GET'){
                $result = $this->cauHoiModel->getAll();
                echo json_encode($result);    
            }
        }
    }

    public function delete()
    {
        if (AuthCore::checkPermission("cauhoi", "delete")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['macauhoi'];
                $this->cauHoiModel->delete($id);
            }
        }
    }

    public function getQuestionById()
    {
        if (AuthCore::checkPermission("cauhoi", "view")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $result = $this->cauHoiModel->getById($id);
                echo json_encode($result);
            }
        }
    }

    public function getAnswerById()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['id'];
            $result = $this->cauTraLoiModel->getAll($id);
            echo json_encode($result);
        }
    }

    public function editQuesion()
    {
        if (AuthCore::checkPermission("cauhoi", "update")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $this->cauTraLoiModel->deletebyanswer($id);
                $mamon = $_POST['mamon'];
                $machuong = isset($_POST['machuong']) && $_POST['machuong'] !== '' ? $_POST['machuong'] : 0;
                $dokho = $_POST['dokho'];
                $noidung = $_POST['noidung'];
                $cautraloi = $_POST['cautraloi'];
                $nguoitao = $_SESSION['user_id'];
                $result = $this->cauHoiModel->update($id, $noidung, $dokho, $mamon, $machuong, $nguoitao);
                $macauhoi = $id;
                foreach ($cautraloi as $x) {
                    $this->cauTraLoiModel->create($macauhoi, $x['content'], $x['check'] == 'true' ? 1 : 0);
                }
            }
        }
    }

    public function getTotalPage()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $content = $_POST['content'];
            $select = $_POST['selected'];
            echo $this->cauHoiModel->getTotalPage($content, $select);
        }
    }

    public function getQuestionBySubject()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mamonhoc = $_POST['mamonhoc'];
            $machuong = $_POST['machuong'];
            $dokho = $_POST['dokho'];
            $content = $_POST['content'];
            $page = $_POST['page'];
            $result = $this->cauHoiModel->getQuestionBySubject($mamonhoc,$machuong,$dokho,$content,$page);
            echo json_encode($result);
        }
    }
    
    public function getTotalPageQuestionBySubject()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mamonhoc = $_POST['mamonhoc'];
            $machuong = $_POST['machuong'];
            $dokho = $_POST['dokho'];
            $content = $_POST['content'];
            $result = $this->cauHoiModel->getTotalPageQuestionBySubject($mamonhoc,$machuong,$dokho,$content);
            echo $result;
        }
    }

    public function getQuery($filter, $input, $args) {
        $result = $this->cauHoiModel->getQuery($filter, $input, $args);
        return $result;
    }

    public function getAnswersForMultipleQuestions() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $arr_question_id = $_POST['questions'];
            $result = $this->cauTraLoiModel->getAnswersForMultipleQuestions($arr_question_id);
            echo json_encode($result);
        }
    }
    
    public function getsoluongcauhoi()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $chuong = isset($_POST['chuong']) ? $_POST['chuong'] : array();
            $monhoc = $_POST['monhoc'];
            $dokho = $_POST['dokho'];
            $result = $this->cauHoiModel->getsoluongcauhoi($chuong,$monhoc,$dokho);
            echo $result;
        }
    }
}
?>