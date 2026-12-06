<?php

return [

    'field' => [
        'invalid' => 'Lĩnh vực đó không tồn tại.',
        'already_added' => 'Trường đã được thêm',
        'none_selected' => 'Chưa chọn trường nào',

        'create' => [
            'error' => 'Trường không được tạo, vui lòng thử lại.',
            'success' => 'Trường được tạo thành công.',
            'assoc_success' => 'Trường đã được thêm vào fieldset.',
        ],

        'update' => [
            'error' => 'Trường không được cập nhật, vui lòng thử lại',
            'success' => 'Trường cập nhật thành công.',
        ],

        'delete' => [
            'confirm' => 'Bạn có chắc chắn muốn xoá trường này không?',
            'error' => 'Đã xảy ra sự cố khi xóa trường. Vui lòng thử lại.',
            'success' => 'Trường đã bị xóa thành công.',
            'in_use' => 'Trường vẫn đang được sử dụng.',
            'in_use_named' => ':name vẫn còn liên kết với ít nhất một nhóm trường và không thể xóa.',
            'bulk_success' => 'Trường đã xóa thành công.|:count trường đã được xóa thành công.',
            'partial_success' => ':count trường đã được xóa thành công, nhưng những trường khác không thể xóa. Xem chi tiết bên dưới.|:count trường đã được xóa thành công, nhưng những trường khác không thể xóa. Xem chi tiết bên dưới.',
        ],

    ],

    'fieldset' => [

        'does_not_exist' => 'Fieldset không tồn tại',

        'create' => [
            'error' => 'Fieldset chưa được tạo, vui lòng thử lại.',
            'success' => 'Fieldset được tạo thành công.',
        ],

        'update' => [
            'error' => 'Fieldset chưa được cập nhật, vui lòng thử lại',
            'success' => 'Đã cập nhật thành công Fieldset.',
        ],

        'delete' => [
            'confirm' => 'Bạn có chắc chắn muốn xóa bộ công việc này không?',
            'error' => 'Có vấn đề xóa fieldset. Vui lòng thử lại.',
            'success' => 'Fieldset đã bị xóa thành công.',
            'in_use' => 'Fieldset vẫn đang được sử dụng.',
            'in_use_named' => ':name vẫn còn liên kết với ít nhất một model tài sản và không thể xóa.',
            'bulk_success' => 'Nhóm trường đã xóa thành công.|:count nhóm trường đã được xóa thành công.',
            'partial_success' => ':count nhóm trường đã được xóa thành công, nhưng những nhóm khác không thể xóa. Xem chi tiết bên dưới.|:count nhóm trường đã được xóa thành công, nhưng những nhóm khác không thể xóa. Xem chi tiết bên dưới.',
        ],

        'clone' => [
            'success' => 'Nhóm trường đã được nhân bản thành công.',
        ],

    ],

    'fieldset_default_value' => [

        'error' => 'Lỗi khi xác thực giá trị mặc định của nhóm trường.',

    ],

];
