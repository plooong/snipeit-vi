<?php

return [

    'does_not_exist' => 'Hợp phần không tồn tại.',

    'create' => [
        'error' => 'Hợp phần đã không được tạo, vui lòng thử lại.',
        'success' => 'Thành phần thành công.',
    ],

    'update' => [
        'error' => 'Hợp phần đã không được cập nhật, vui lòng thử lại',
        'success' => 'Thành phần được cập nhật thành công.',
    ],

    'restore' => [
        'error' => 'Linh kiện chưa được khôi phục, vui lòng thử lại',
        'success' => 'Linh kiện đã được khôi phục thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xoá thành phần này?',
        'error' => 'Đã xảy ra sự cố khi xóa thành phần này. Vui lòng thử lại.',
        'success' => 'Thành phần đã được xóa thành công.',
        'error_qty' => 'Một số linh kiện loại này vẫn đang được cấp phát. Vui lòng thu hồi chúng và thử lại.',
    ],

    'checkout' => [
        'error' => 'Hợp phần đã không được kiểm tra, hãy thử lại',
        'success' => 'Thành phần được kiểm tra thành công.',
        'user_does_not_exist' => 'Người dùng đó không hợp lệ. Vui lòng thử lại.',
        'unavailable' => 'Không đủ thành phần còn lại: :remaining, Yêu cầu :requested ',
    ],

    'bulk' => [
        'no_components_selected' => 'Không có linh kiện nào được chọn.',
        'no_action_selected' => 'Vui lòng chọn một thao tác từ danh sách thả xuống.',
        'no_fields_updated' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'skipped_unauthorized' => ':count linh kiện đã bị bỏ qua vì bạn không có quyền cập nhật chúng.',

        'update' => [
            'success' => ':count linh kiện đã được cập nhật.|:count linh kiện đã được cập nhật.',
            'none_updated' => 'Linh kiện đã chọn không thể được cập nhật. Xem lỗi bên dưới để biết chi tiết.|Không có linh kiện nào trong số đã chọn có thể được cập nhật. Xem lỗi bên dưới để biết chi tiết.',
        ],

        'delete' => [
            'success' => ':count linh kiện đã được xóa.|:count linh kiện đã được xóa.',
            'partial_success' => ':count linh kiện đã được xóa. Xem lỗi bên dưới cho phần còn lại.|:count linh kiện đã được xóa. Xem lỗi bên dưới cho phần còn lại.',
        ],

        'restore' => [
            'success' => ':count linh kiện đã được khôi phục.|:count linh kiện đã được khôi phục.',
        ],

        'checkin_selected' => [
            'no_rows_selected' => 'Không có linh kiện đang cấp phát nào được chọn.',
            'success' => ':unit_count đơn vị đã được thu hồi từ :count lần cấp phát.|:unit_count đơn vị đã được thu hồi từ :count lần cấp phát.',
        ],
    ],

    'checkin' => [
        'error' => 'Không kiểm tra thành phần, vui lòng thử lại',
        'success' => 'Đã kiểm tra thành công thành phần.',
        'user_does_not_exist' => 'Người dùng đó không hợp lệ. Vui lòng thử lại.',
    ],

];
