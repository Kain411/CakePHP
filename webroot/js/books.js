$(document).ready(function() {
    // 1. Bắt sự kiện click vào link có class 'details-link'
    $('.details-link').on('click', function(e) {
        e.preventDefault(); 
        let bookId = $(this).data('id');

        // Hiển thị loading và cuộn xuống khu vực chi tiết (tùy chọn)
        $('#book-details-area').html('<p style="text-align:center;">Loading details...</p>'); 
        $('html, body').animate({
            scrollTop: $('#book-details-area').offset().top - 50 
        }, 500);

        // 2. Gửi yêu cầu AJAX
        $.ajax({
            // QUAN TRỌNG: Đường dẫn tĩnh phải khớp với action trong Controller
            url: '/books/detail/' + bookId, 
            method: 'GET',
            success: function(response) {
                // Chèn HTML nhận được vào khu vực hiển thị
                $('#book-details-area').html(response); 
            },
            error: function() {
                $('#book-details-area').html('<p style="color:red; text-align:center;">Không thể tải thông tin chi tiết. Lỗi ở Controller hoặc đường dẫn.</p>');
            }
        });
    });
});