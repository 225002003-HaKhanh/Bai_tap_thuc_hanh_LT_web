<?php
$ho_ten = "Nguyễn Hà Khanh";
$mssv = "225002003";
$lop = "CNTT D2025B";
$email = "nguyenhakhanh0110@gmail.com";
$github = "https://github.com/225002003-HaKhanh/Bai_tap_thuc_hanh_LT_web";

$du_an = [
    [
        "ten" => "Website Lập trình Web (Dự án môn học)",
        "mo_ta" => "Xây dựng website ứng dụng PHP & MySQL (Đang thực hiện).",
        "cong_nghe" => "HTML, CSS, PHP, MySQL"
    ],
    [
        "ten" => "Bài tập thực hành Lập trình Web (9 buổi)",
        "mo_ta" => "Lưu trữ toàn bộ code thực hành qua các buổi học trên lớp.",
        "cong_nghe" => "PHP, MySQL, Git"
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân - <?php echo $ho_ten; ?></title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f4f6f9; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1, h2 { color: #2c3e50; }
        .project { border-left: 4px solid #3498db; padding-left: 15px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Giới thiệu bản thân</h1>
        <p><strong>Họ và tên:</strong> <?php echo $ho_ten; ?></p>
        <p><strong>Mã sinh viên:</strong> <?php echo $mssv; ?></p>
        <p><strong>Lớp:</strong> <?php echo $lop; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>GitHub:</strong> <a href="<?php echo $github; ?>" target="_blank"><?php echo $github; ?></a></p>
    </div>

    <div class="card">
        <h2>Các dự án đã và đang thực hiện</h2>
        <?php foreach ($du_an as $item): ?>
            <div class="project">
                <h3><?php echo $item['ten']; ?></h3>
                <p><?php echo $item['mo_ta']; ?></p>
                <p><em>Công nghệ: <?php echo $item['cong_nghe']; ?></em></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>