<?php

return [
    'does_not_exist' => 'Công ty này không tồn tại.',
    'deleted' => 'Đã xóa công ty',
    'assoc_users' => 'Công ty này hiện đang liên kết với ít nhất một mục khác (địa điểm, người dùng, bản quyền, tài sản, v.v.) trong Snipe-IT và không thể xóa. Vui lòng cập nhật các model để không còn tham chiếu đến công ty này và thử lại.',
    'create' => [
        'error' => 'Công ty chưa được tạo, hãy thử lại.',
        'success' => 'Công ty thành công.',
    ],
    'update' => [
        'error' => 'Công ty không được cập nhật, vui lòng thử lại',
        'success' => 'Công ty đã được cập nhật thành công.',
    ],
    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xóa công ty này?',
        'error' => 'Đã xảy ra sự cố khi xóa công ty. Vui lòng thử lại.',
        'success' => 'Công ty đã bị xóa thành công.',
        'bulk_success' => 'Công ty đã xóa thành công.|:count công ty đã được xóa thành công.',
        'partial_success' => 'Công ty đã xóa thành công. Xem thêm thông tin bên dưới. | :count công ty đã được xóa thành công. Xem thêm thông tin bên dưới.',
    ],
    'webhook_fields_require_superuser' => 'Các trường cấu hình webhook (:fields) chỉ có thể được chỉnh sửa bởi siêu quản trị.',
];
