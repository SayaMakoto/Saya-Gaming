<?php
    class Upload {
    function doUpload($files) {
        if (empty($files["name"])) {
            return null; // Không upload nếu không chọn file
        }
        $target_dir = $_SERVER['DOCUMENT_ROOT']."/dothanhthuong/asset/images/";
        $target_file = $target_dir . basename($files["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        // Kiểm tra định dạng ảnh
        $check = getimagesize($files["tmp_name"]);
        if($check === false) {
            return "File is not an image.";
        }

        // Tồn tại file
        if (file_exists($target_file)) {
            return "File already exists.";
        }

        // Kích thước
        if ($files["size"] > 500000) {
            return "File is too large.";
        }

        // Định dạng cho phép
        if(!in_array($imageFileType, ["jpg", "jpeg", "png"])) {
            return "Invalid file type.";
        }

        // Upload
        if (move_uploaded_file($files["tmp_name"], $target_file)) {
            return "The file ". htmlspecialchars(basename($files["name"])) ." has been uploaded.";
        } else {
            return "Error uploading file.";
        }
    }
}

?>