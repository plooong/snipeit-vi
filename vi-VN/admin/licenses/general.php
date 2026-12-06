<?php

return [
    'about_licenses_title' => 'Về giấy phép',
    'about_licenses' => 'Giấy phép dùng để theo dõi phần mềm. Mỗi giấy phép có một số lượng chỗ nhất định và có thể được cấp phát cho từng cá nhân.',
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
    'seat' => 'Seat',
    'seat_count' => 'Seat :count',
    'seats' => 'Seats',
    'software_licenses' => 'Bản quyền phần mềm',
    'user' => 'Người dùng',
    'view' => 'Xem bản quyền',
    'delete_disabled' => 'This license cannot be deleted yet because some seats are still checked out.',
    'bulk' => [
        'checkin_all' => [
            'button' => 'Thu hồi tất cả chỗ',
            'modal' => 'Thao tác này sẽ thu hồi một chỗ. | Thao tác này sẽ thu hồi tất cả :checkedout_seats_count chỗ của bản quyền này.',
            'enabled_tooltip' => 'Thu hồi TẤT CẢ chỗ của bản quyền này từ cả người dùng và tài sản',
            'disabled_tooltip' => 'Tính năng này bị vô hiệu vì hiện không có chỗ nào đang được cấp phát',
            'disabled_tooltip_reassignable' => 'Tính năng này bị vô hiệu vì bản quyền không thể gán lại',
            'success' => 'Bản quyền đã được thu hồi thành công! | Tất cả bản quyền đã được thu hồi thành công!',
            'log_msg' => 'Thu hồi qua chức năng thu hồi hàng loạt bản quyền',
        ],

        'checkin_selected' => [
            'success' => ':count chỗ đã được thu hồi thành công. | :count chỗ đã được thu hồi thành công.',
            'no_seats_selected' => 'Không có chỗ nào được chọn.',
        ],

        'checkout_all' => [
            'button' => 'Cấp phát tất cả chỗ',
            'modal' => 'Thao tác này sẽ cấp phát một chỗ cho người dùng đầu tiên có sẵn. | Thao tác này sẽ cấp phát tất cả :available_seats_count chỗ cho những người dùng đầu tiên có sẵn. Người dùng được coi là có sẵn nếu họ chưa có bản quyền này và thuộc tính Tự động cấp bản quyền được bật trên tài khoản của họ.',
            'enabled_tooltip' => 'Cấp phát TẤT CẢ chỗ (hoặc nhiều nhất có thể) cho TẤT CẢ người dùng',
            'disabled_tooltip' => 'Tính năng này bị vô hiệu vì hiện không có chỗ nào sẵn có',
            'success' => 'Bản quyền đã được cấp phát thành công! | :count bản quyền đã được cấp phát thành công!',
            'error_no_seats' => 'Không còn chỗ nào cho bản quyền này.',
            'warn_not_enough_seats' => ':count người dùng đã được cấp bản quyền này, nhưng đã hết chỗ sẵn có.',
            'warn_no_avail_users' => 'Không có gì để làm. Tất cả người dùng đều đã có bản quyền này.',
            'log_msg' => 'Cấp phát qua chức năng cấp phát hàng loạt bản quyền',
        ],

        'delete_with_checkin' => [
            'label' => 'Thu hồi chỗ và xóa',
            'log_msg' => 'Thu hồi qua chức năng xóa-kèm-thu hồi trong danh sách bản quyền',
        ],
    ],

    'below_threshold' => 'Bản quyền này chỉ còn :remaining_count chỗ trong khi số lượng tối thiểu là :min_amt. Bạn nên cân nhắc mua thêm chỗ.',
    'below_threshold_short' => 'Mục này đang dưới số lượng tối thiểu yêu cầu.',
];
