<?php
class CauHoiModel extends DB{
    public function create($noidung, $dokho, $mamonhoc, $machuong, $nguoitao)
    {
        $noidung = mysqli_real_escape_string($this->con, $noidung);
        
        // 1. Xử lý chuẩn Khóa Ngoại: Nếu không có chương, phải chèn chữ NULL (không có dấu nháy) vào SQL thay vì số 0
        $machuong_val = (empty($machuong) || $machuong == 0) ? 'NULL' : "'$machuong'";

        // 2. Ép cứng `trangthai` = 1 để đảm bảo câu hỏi hiển thị lên danh sách
        $sql = "INSERT INTO `cauhoi`(`noidung`, `dokho`, `mamonhoc`, `machuong`, `nguoitao`, `trangthai`) 
                VALUES ('$noidung', '$dokho', '$mamonhoc', $machuong_val, '$nguoitao', '1')";
        
        $result = mysqli_query($this->con, $sql);
        
        // 3. DEBUG: Nếu SQL chết, in thẳng lỗi ra để biết DB đang vướng cái gì
        if (!$result) {
            // Dừng hệ thống và quăng lỗi chi tiết
            die("Lỗi SQL thêm câu hỏi: " . mysqli_error($this->con));
        }

        return $this->con;
    }

    public function update($macauhoi, $noidung, $dokho, $mamonhoc, $machuong, $nguoitao)
    {
        $noidung = mysqli_real_escape_string($this->con, $noidung);
        
        $machuong_val = (empty($machuong) || $machuong == 0) ? 'NULL' : "'$machuong'";

        $valid = true;
        $sql = "UPDATE `cauhoi` 
                SET `noidung`='$noidung', `dokho`='$dokho', `mamonhoc`='$mamonhoc', `machuong`=$machuong_val, `nguoitao`='$nguoitao' 
                WHERE `macauhoi`=$macauhoi";
                
        $result = mysqli_query($this->con, $sql);
        
        if (!$result) {
            die("Lỗi SQL cập nhật câu hỏi: " . mysqli_error($this->con));
        }
        return $valid;
    }

    public function delete($macauhoi)
    {
        $valid = true;
        $sql = "UPDATE `cauhoi` SET `trangthai`='0' WHERE `macauhoi`= $macauhoi";
        $result = mysqli_query($this->con, $sql);
        if(!$result) $valid = false;
        return $valid;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM cauhoi JOIN monhoc on  cauhoi.mamonhoc = monhoc.mamonhoc limit 5";
        $result = mysqli_query($this->con,$sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($macauhoi)
    {
        $sql = "SELECT * FROM `cauhoi` WHERE `macauhoi` = $macauhoi";
        $result = mysqli_query($this->con,$sql);
        return mysqli_fetch_assoc($result);
    }

    public function getAllBySubject($mamonhoc)
    {
        $sql = "SELECT * FROM `cauhoi` WHERE `mamonhoc` = $mamonhoc";
        $result = mysqli_query($this->con,$sql);
        return mysqli_fetch_assoc($result);
    }

    public function getTotalPage($content,$selected){
        switch($selected){
            case "Tất cả": $sql = "SELECT * FROM cauhoi where noidung like '%$content%'"; 
            break;
            case "Dự án": $sql = "SELECT * FROM cauhoi where noidung like '%$content%'"; 
            break;
            case "Mức độ": $sql = "SELECT * FROM cauhoi where noidung like '%$content%'"; 
            break;
        }
        $result = mysqli_query($this->con,$sql);
        $count =mysqli_num_rows($result);
        $data = $count%5==0?$count/5:floor($count/5)+1;
        echo $data;
    }

    public function getQuestionBySubject($mamonhoc, $machuong, $dokho, $content, $page)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $sql = "SELECT macauhoi, noidung, dokho, machuong FROM cauhoi WHERE mamonhoc = '$mamonhoc'";
        $sql .= $machuong == 0 ? "" : " AND machuong = $machuong";
        $sql .= $dokho == 0 ? "" : " AND dokho = $dokho";
        $sql .= $content == '' ? "" : " AND noidung LIKE '%$content%'";
        $sql .= " ORDER BY macauhoi DESC limit $offset,$limit";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getTotalPageQuestionBySubject($mamonhoc, $machuong, $dokho, $content)
    {
        $limit = 10;
        $sql = "SELECT macauhoi, noidung, dokho, machuong FROM cauhoi WHERE mamonhoc = '$mamonhoc' AND trangthai='1'";
        $sql .= $machuong == 0 ? "" : " AND machuong = $machuong";
        $sql .= $dokho == 0 ? "" : " AND dokho = $dokho";
        $sql .= $content == '' ? "" : " AND noidung LIKE '%$content%'";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return count($rows)/$limit;
    }

    public function getQueryWithInput($filter, $input, $args) {
        $input_entity_encode = htmlentities($input);
        $query = "SELECT *, fnStripTags(noidung) FROM cauhoi JOIN monhoc on cauhoi.mamonhoc = monhoc.mamonhoc WHERE (noidung LIKE N'%${input}%' OR fnStripTags(noidung) LIKE N'%${input_entity_encode}%') AND cauhoi.trangthai='1'";
        if (isset($filter)) {
            if (isset($filter['mamonhoc'])) {
                $query .= " AND monhoc.mamonhoc = ".$filter['mamonhoc'];
            }
            if (isset($filter['machuong'])) {
                $query .= " AND machuong = ".$filter['machuong'];
            }
            if (isset($filter['dokho']) && $filter['dokho'] != 0) {
                $query .= " AND dokho = ".$filter['dokho'];
            }
        }
        return $query;
    }

    public function getQuery($filter, $input, $args) {
        if ($input) {
            return $this->getQueryWithInput($filter, $input, $args);
        }
        $query = "SELECT * FROM cauhoi, monhoc,phancong WHERE cauhoi.mamonhoc = monhoc.mamonhoc AND cauhoi.trangthai = 1 AND phancong.manguoidung = '".$args['id']."' AND phancong.mamonhoc = cauhoi.mamonhoc";
        if (isset($filter)) {
            if (isset($filter['mamonhoc'])) {
                $query .= " AND monhoc.mamonhoc = ".$filter['mamonhoc'];
            }
            if (isset($filter['machuong'])) {
                $query .= " AND machuong = ".$filter['machuong'];
            }
            if (isset($filter['dokho']) && $filter['dokho'] != 0) {
                $query .= " AND dokho = ".$filter['dokho'];
            }
        }
        return $query;
    }

    public function getsoluongcauhoi($chuong,$monhoc,$dokho)
    {
        $c = "";
        $mh = null;
        if(count($chuong) != 0) {
            foreach ($chuong as $key => $machuong) {
                if($key == count($chuong) - 1) {
                    $c .= "machuong = $machuong";
                } else {
                    $c .= "machuong = $machuong OR ";
                }
            }
        } else {
            $mh = "mamonhoc = $monhoc";
        }
        $sql = "SELECT COUNT(*) as soluong FROM cauhoi WHERE dokho = $dokho AND $c $mh";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result)['soluong'];
    }
}
?>