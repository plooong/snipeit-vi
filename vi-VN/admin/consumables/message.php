<?php

return [

    'invalid_category_type' => 'Danh mục phải là danh mục vật tư tiêu hao.',
    'does_not_exist' => 'Vật tư phụ không tồn tại.',

    'create' => [
        'error' => 'Vật tư phụ chưa tạo, xin vui lòng thử lại.',
        'success' => 'Vật tư phụ đã tạo thành công.',
    ],

    'update' => [
        'error' => 'Vật tư phụ chưa cập nhật, xin vui lòng thử lại',
        'success' => 'Vật tư phụ đã cập nhật thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xóa tài liệu này không?',
        'error' => 'Có vấn đề khi xóa vật tư phụ. Xin vui lòng thử lại.',
        'success' => 'Tài liệu tiêu thụ đã bị xoá thành công.',
        'bulk_success' => 'Vật tư tiêu hao đã được xóa thành công.|:count vật tư tiêu hao đã được xóa thành công.',
        'partial_success' => ':count vật tư tiêu hao đã xóa thành công, nhưng những cái khác không thể xóa. Xem chi tiết bên dưới.|:count vật tư tiêu hao đã xóa thành công, nhưng những cái khác không thể xóa. Xem chi tiết bên dưới.',
    ],

    'checkout' => [
        'error' => 'Vật tư phụ chưa checkout, xin thử lại',
        'success' => 'Vật tư phụ đã checkout thành công.',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Xin vui lòng thử lại.',
        'unavailable' => 'Không đủ vật tư tiêu hao cho checkout. Vui lòng kiểm tra số lượng còn lại. ',
    ],

    'consumed' => [
        'success' => 'Lần phân phối đã được đánh dấu là đã tiêu dùng.',
        'bulk_success' => ':count lần phân phối đã được đánh dấu là đã tiêu dùng.|:count lần phân phối đã được đánh dấu là đã tiêu dùng.',
        'already' => 'Lần phân phối đó đã được đánh dấu là đã tiêu dùng trước đó.',
        'error' => 'Không thể đánh dấu lần phân phối là đã tiêu dùng, vui lòng thử lại.',
        'no_rows_selected' => 'Không có lần phân phối hợp lệ nào được chọn.',
    ],

    'checkin' => [
        'error' => 'Vật tư phụ chưa checkin, xin thử lại',
        'success' => 'Vật tư phụ đã checkin thành công.',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Xin vui lòng thử lại.',
    ],

    'restore' => [
        'error' => 'Vật tư tiêu hao chưa được khôi phục, vui lòng thử lại',
        'success' => 'Vật tư tiêu hao đã được khôi phục thành công.',
    ],

    'bulk' => [
        'no_consumables_selected' => 'Không có vật tư tiêu hao nào được chọn.',
        'no_action_selected' => 'Vui lòng chọn một thao tác từ danh sách thả xuống.',
        'no_fields_updated' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'skipped_unauthorized' => ':count vật tư tiêu hao đã bị bỏ qua vì bạn không có quyền cập nhật chúng.',

        'update' => [
            'success' => ':count vật tư tiêu hao đã được cập nhật.|:count vật tư tiêu hao đã được cập nhật.',
            'none_updated' => 'Vật tư tiêu hao đã chọn không thể cập nhật. Xem lỗi bên dưới để biết chi tiết.|Không có vật tư tiêu hao nào được chọn có thể cập nhật. Xem lỗi bên dưới để biết chi tiết.',
        ],

        'restore' => [
            'success' => ':count vật tư tiêu hao đã được khôi phục.|:count vật tư tiêu hao đã được khôi phục.',
        ],
    ],
];
