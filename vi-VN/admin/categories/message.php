<?php

return [

    'does_not_exist' => 'Hạng mục không tồn tại.',
    'assoc_models' => 'Danh mục này hiện đang liên kết với một kiểu nào đó nên không thể xoá. Vui lòng cập nhật kiểu có liên quan để ngừng liên kết với danh mục này và thử xoá lại.',
    'assoc_items' => 'Danh mục này hiện đang liên kết với :asset_type nào đó nên không thể xoá. Vui lòng cập nhật  :asset_type có liên quan để ngừng liên kết với danh mục này và thử xoá lại.',

    'create' => [
        'error' => 'Hạng mục chưa được tạo. Bạn hãy thử lại.',
        'success' => 'Hạng mục đã được khởi tạo thành công.',
    ],

    'update' => [
        'error' => 'Hạng mục chưa được cập nhật. Bạn hãy thử lại',
        'success' => 'Hạng mục được cập nhật thành công.',
        'cannot_change_category_type' => 'Bạn không thể thay đổi loại danh mục một khi nó đã được tạo',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xoá hạng mục này?',
        'error' => 'Có vấn đề xảy ra khi xoá hạng mục này. Bạn hãy thử lại.',
        'success' => 'Hạng mục đã được xóa thành công.',
        'bulk_success' => 'Hạng mục đã được xóa thành công.|:count hạng mục đã được xóa thành công.',
        'partial_success' => 'Hạng mục đã được xóa thành công. Xem thêm thông tin bên dưới. | :count hạng mục đã được xóa thành công. Xem thêm thông tin bên dưới.',
    ],

    'bulkedit' => [
        'warn' => 'Bạn sắp chỉnh sửa thuộc tính của hạng mục sau:|Bạn sắp chỉnh sửa thuộc tính của :count hạng mục sau:',
        'no_selection' => 'Bạn phải chọn ít nhất một hạng mục để chỉnh sửa.',
        'no_changes' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'success' => 'Hạng mục đã được cập nhật thành công.|:count hạng mục đã được cập nhật thành công.',
    ],

];
