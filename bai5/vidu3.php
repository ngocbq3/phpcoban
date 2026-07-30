<?php

$articles = [

    [

        'id' => 1,

        'title' => 'Việt Nam giành huy chương vàng SEA Games',

        'image' => 'images/AA28n9Td.webp',

        'description' => 'Đội tuyển Việt Nam xuất sắc giành huy chương vàng tại SEA Games năm nay.',

        'content' => 'Trong trận chung kết đầy kịch tính diễn ra tối qua, đội tuyển Việt Nam đã thi đấu xuất sắc để giành huy chương vàng. Đây là thành tích đáng tự hào cho thể thao nước nhà, thể hiện sự nỗ lực không ngừng của các vận động viên và ban huấn luyện trong suốt quá trình tập luyện.',

        'category_id' => 1, // Thể thao

    ],

    [

        'id' => 2,

        'title' => 'Giá vàng trong nước tăng mạnh phiên đầu tuần',

        'image' => 'https://example.com/images/gia-vang.jpg',

        'description' => 'Giá vàng SJC tăng gần 1 triệu đồng/lượng so với cuối tuần trước.',

        'content' => 'Sáng nay, giá vàng miếng SJC được các doanh nghiệp niêm yết tăng mạnh so với phiên giao dịch cuối tuần trước, theo đà tăng của giá vàng thế giới. Các chuyên gia dự báo giá vàng có thể tiếp tục biến động trong những ngày tới.',

        'category_id' => 2, // Kinh tế

    ],

    [

        'id' => 3,

        'title' => 'Ra mắt smartphone flagship mới với camera 200MP',

        'image' => 'https://example.com/images/smartphone-moi.jpg',

        'description' => 'Chiếc smartphone mới sở hữu cảm biến camera độ phân giải cao nhất thị trường.',

        'content' => 'Hãng công nghệ vừa chính thức ra mắt mẫu smartphone flagship mới nhất với nhiều nâng cấp đáng chú ý, đặc biệt là hệ thống camera 200MP cho chất lượng ảnh chụp vượt trội, cùng chip xử lý thế hệ mới mạnh mẽ hơn 30% so với đời trước.',

        'category_id' => 3, // Công nghệ

    ],

    [

        'id' => 4,

        'title' => 'Dự báo thời tiết: Miền Bắc đón không khí lạnh',

        'image' => 'https://example.com/images/thoi-tiet.jpg',

        'description' => 'Không khí lạnh tăng cường khiến nhiệt độ miền Bắc giảm sâu trong tuần này.',

        'content' => 'Theo Trung tâm Dự báo Khí tượng Thủy văn, một đợt không khí lạnh mạnh sẽ ảnh hưởng đến các tỉnh miền Bắc từ giữa tuần, gây mưa và rét đậm. Người dân được khuyến cáo giữ ấm cơ thể và hạn chế ra ngoài vào sáng sớm.',

        'category_id' => 4, // Thời tiết

    ],

    [

        'id' => 5,

        'title' => 'Phim bom tấn mới cán mốc trăm tỷ sau 3 ngày công chiếu',

        'image' => 'https://example.com/images/phim-boom-tan.jpg',

        'description' => 'Bộ phim gây sốt phòng vé ngay từ những suất chiếu đầu tiên.',

        'content' => 'Chỉ sau 3 ngày công chiếu, bộ phim đã cán mốc doanh thu trăm tỷ đồng, trở thành hiện tượng phòng vé năm nay. Nội dung hấp dẫn cùng dàn diễn viên thực lực được xem là yếu tố then chốt giúp phim thu hút đông đảo khán giả.',

        'category_id' => 5, // Giải trí

    ],

    [

        'id' => 6,

        'title' => 'Bộ Giáo dục công bố lịch thi tốt nghiệp THPT năm 2027',

        'image' => 'https://example.com/images/thi-tot-nghiep.jpg',

        'description' => 'Kỳ thi tốt nghiệp THPT năm 2027 dự kiến diễn ra vào cuối tháng 6.',

        'content' => 'Theo thông báo mới nhất từ Bộ Giáo dục và Đào tạo, kỳ thi tốt nghiệp THPT năm 2027 sẽ được tổ chức vào cuối tháng 6, với một số điều chỉnh về cấu trúc đề thi nhằm phù hợp với chương trình giáo dục phổ thông mới.',

        'category_id' => 6, // Giáo dục

    ],

    [

        'id' => 7,

        'title' => 'Xe điện nội địa chính thức ra mắt tại thị trường Việt Nam',

        'image' => 'https://example.com/images/xe-dien.jpg',

        'description' => 'Mẫu xe điện mới hứa hẹn cạnh tranh mạnh mẽ về giá và công nghệ.',

        'content' => 'Hãng xe trong nước vừa công bố mẫu xe điện mới với tầm hoạt động hơn 400km cho mỗi lần sạc, tích hợp nhiều công nghệ hỗ trợ lái thông minh, mức giá được đánh giá là cạnh tranh so với các đối thủ cùng phân khúc.',

        'category_id' => 7, // Xe cộ

    ],

    [

        'id' => 8,

        'title' => 'Bí quyết duy trì sức khỏe trong mùa dịch cúm',

        'image' => 'https://example.com/images/suc-khoe.jpg',

        'description' => 'Các chuyên gia y tế đưa ra lời khuyên phòng tránh cúm mùa hiệu quả.',

        'content' => 'Để phòng tránh cúm mùa hiệu quả, các chuyên gia khuyến cáo người dân nên tiêm vắc-xin đầy đủ, giữ vệ sinh cá nhân, ăn uống đủ chất và tăng cường vận động nhằm nâng cao sức đề kháng, đặc biệt là với người cao tuổi và trẻ nhỏ.',

        'category_id' => 8, // Sức khỏe

    ],

    [

        'id' => 9,

        'title' => 'Thị trường bất động sản có dấu hiệu phục hồi',

        'image' => 'https://example.com/images/bat-dong-san.jpg',

        'description' => 'Giao dịch bất động sản tăng trở lại sau thời gian dài trầm lắng.',

        'content' => 'Báo cáo mới nhất cho thấy thị trường bất động sản đang có dấu hiệu phục hồi tích cực, với lượng giao dịch tăng đáng kể ở phân khúc căn hộ chung cư và đất nền vùng ven, nhờ vào chính sách tín dụng được nới lỏng.',

        'category_id' => 2, // Kinh tế

    ],

    [

        'id' => 10,

        'title' => 'Đội tuyển bóng đá Việt Nam công bố danh sách tập trung',

        'image' => 'https://example.com/images/doi-tuyen-bong-da.jpg',

        'description' => 'Huấn luyện viên trưởng công bố 28 cầu thủ chuẩn bị cho vòng loại sắp tới.',

        'content' => 'Liên đoàn Bóng đá Việt Nam vừa công bố danh sách 28 cầu thủ được triệu tập lên đội tuyển quốc gia, chuẩn bị cho các trận đấu quan trọng thuộc vòng loại giải đấu khu vực sắp diễn ra trong tháng tới.',

        'category_id' => 1, // Thể thao

    ],

];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php foreach ($articles as $article): ?>
        <div class="col">
            <h3><?= $article['title'] ?></h3>
            <img src="<?= $article['image'] ?>" alt="">
            <div>
                <?= $article['description'] ?>
            </div>
        </div>
    <?php endforeach ?>
</body>

</html>