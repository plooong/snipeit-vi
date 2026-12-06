<?php

return [

    'support_url_help' => 'Có thể sử dụng các biến <code>{LOCALE}</code>, <code>{SERIAL}</code>, <code>{MODEL_NUMBER}</code> và <code>{MODEL_NAME}</code> trong URL để tự động điền các giá trị khi xem tài sản - ví dụ: https://checkcoverage.apple.com/{LOCALE}/{SERIAL}.',
    'does_not_exist' => 'Hãng sản xuất không tồn tại.',
    'assoc_users' => 'Nhà sản xuất này hiện tại đang được liên kết với ít nhất một kiểu tài sản và không thể xóa. Xin vui lòng cập nhật kiểu tài sản của bạn để không liên kết đến nhà sản xuất này và thử lại. ',

    'create' => [
        'error' => 'Hãng sản xuất không được tạo. Bạn hãy thử lại.',
        'success' => 'Hãng sản xuất được tạo thành công.',
    ],

    'update' => [
        'error' => 'Hãng sản xuất chưa được cập nhật. Bạn hãy thử lại',
        'success' => 'Hãng sản xuất đã được cập nhật thành công.',
    ],

    'restore' => [
        'error' => 'Hãng sản xuất chưa được phục hồi, vui lòng thử lại',
        'success' => 'Hãng sản xuất đã phục hồi thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xoá hãng sản xuất này?',
        'error' => 'Có vấn đề xảy ra khi xoá hãng sản xuất này. Bạn hãy thử lại.',
        'success' => 'Nhà sản xuất đã được xóa thành công.',
        'bulk_success' => 'Nhà sản xuất đã được xóa thành công.|:count nhà sản xuất đã được xóa thành công.',
        'partial_success' => 'Nhà sản xuất đã được xóa thành công. Xem thêm thông tin bên dưới. | :count nhà sản xuất đã được xóa thành công. Xem thêm thông tin bên dưới.',
    ],

];
