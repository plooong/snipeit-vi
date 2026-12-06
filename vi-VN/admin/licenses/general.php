<?php

return [
    'about_licenses_title' => 'Về giấy phép',
    'about_licenses' => 'Giấy phép được sử dụng để theo dõi phần mềm. Họ có một số lượng ghế xác định mà có thể được kiểm tra ra cho cá nhân',
    'checkin' => 'Checkin bản quyền đặt vào',
    'checkout_history' => 'Lịch sử Checkout',
    'checkout' => 'Checkout bản quyền đặt vào',
    'edit' => 'Sửa bản quyền',
    'filetype_info' => 'Cho phép các loại tập tin png, gif, jpg, jpeg, doc, docx, pdf, txt, zip, and rar.',
    'clone' => 'Nhân đôi bản quyền',
    'history_for' => 'Lịch sử cho ',
    'in_out' => 'Nhập/Xuất',
    'info' => 'Thông tin bản quyền',
    'license_seats' => 'Số lượng chỗ cấp phép',
    'seat' => 'Chỗ',
    'seat_count' => 'Chỗ :count',
    'seats' => 'Chỗ',
    'software_licenses' => 'Bản quyền phần mềm',
    'user' => 'Người dùng',
    'view' => 'Xem bản quyền',
    'delete_disabled' => 'Bản quyền này chưa thể xóa vì một số chỗ vẫn còn đang được cấp phát.',
    'bulk' => [
        'checkin_all' => [
            'button' => 'Thu hồi tất cả chỗ',
            'modal' => 'Hành động này sẽ thu hồi một chỗ. | Hành động này sẽ thu hồi tất cả :checkedout_seats_count chỗ của bản quyền này.',
            'enabled_tooltip' => 'Thu hồi TẤT CẢ chỗ của bản quyền này từ cả người dùng và tài sản',
            'disabled_tooltip' => 'Tính năng này bị vô hiệu vì hiện không có chỗ nào đang được cấp phát',
            'disabled_tooltip_reassignable' => 'Tính năng này bị vô hiệu vì bản quyền không thể gán lại',
            'success' => 'Bản quyền đã được thu hồi thành công! | Tất cả bản quyền đã được thu hồi thành công!',
            'log_msg' => 'Thu hồi qua tính năng thu hồi hàng loạt bản quyền trong giao diện bản quyền',
        ],

        'checkin_selected' => [
            'success' => ':count chỗ đã được thu hồi thành công. | :count chỗ đã được thu hồi thành công.',
            'no_seats_selected' => 'Không có chỗ nào được chọn.',
        ],

        'checkout_all' => [
            'button' => 'Cấp phát tất cả chỗ',
            'modal' => 'Hành động này sẽ cấp phát một chỗ cho người dùng đầu tiên có sẵn. | Hành động này sẽ cấp phát tất cả :available_seats_count chỗ cho những người dùng đầu tiên có sẵn. Một người dùng được xem là có sẵn nếu họ chưa có bản quyền này được cấp phát và thuộc tính Tự động gán bản quyền được bật trên tài khoản của họ.',
            'enabled_tooltip' => 'Cấp phát TẤT CẢ chỗ (hoặc nhiều nhất có thể) cho TẤT CẢ người dùng',
            'disabled_tooltip' => 'Tính năng này bị vô hiệu vì hiện không có chỗ nào',
            'success' => 'Bản quyền đã được cấp phát thành công! | :count bản quyền đã được cấp phát thành công!',
            'error_no_seats' => 'Bản quyền này không còn chỗ trống.',
            'warn_not_enough_seats' => ':count người dùng được gán bản quyền này, nhưng đã hết chỗ bản quyền có sẵn.',
            'warn_no_avail_users' => 'Không có gì để làm. Không có người dùng nào chưa có bản quyền này được gán.',
            'log_msg' => 'Cấp phát qua tính năng cấp phát hàng loạt bản quyền trong giao diện bản quyền',

        ],

        'delete_with_checkin' => [
            'label' => 'Thu hồi chỗ và xóa',
            'log_msg' => 'Thu hồi qua tính năng xóa kèm thu hồi trong danh sách bản quyền',
        ],
    ],

    'below_threshold' => 'Bản quyền này chỉ còn :remaining_count chỗ với mức tối thiểu là :min_amt. Bạn có thể cần cân nhắc mua thêm chỗ.',
    'below_threshold_short' => 'Mục này đang dưới số lượng tối thiểu yêu cầu.',
];
