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
        'success' => 'Danh mục đã được xóa thành công.',
        'bulk_success' => 'Danh mục đã xóa thành công.|:count danh mục đã được xóa thành công.',
        'partial_success' => 'Danh mục đã xóa thành công. Xem thêm thông tin bên dưới. | :count danh mục đã được xóa thành công. Xem thêm thông tin bên dưới.',
    ],

    'bulkedit' => [
        'warn' => 'Bạn sắp chỉnh sửa các thuộc tính của danh mục sau:|Bạn sắp chỉnh sửa các thuộc tính của :count danh mục sau:',
        'no_selection' => 'Bạn phải chọn ít nhất một danh mục để chỉnh sửa.',
        'no_changes' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'success' => 'Danh mục đã được cập nhật thành công.|:count danh mục đã được cập nhật thành công.',
    ],

];
