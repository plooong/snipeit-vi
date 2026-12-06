<?php

return [

    'does_not_exist' => 'Địa phương không tồn tại.',
    'assoc_users' => 'Địa điểm này hiện không thể xóa vì nó là địa điểm ghi nhận của ít nhất một mục hoặc người dùng, có tài sản được giao, hoặc là địa điểm cha của địa điểm khác. Vui lòng cập nhật hồ sơ của bạn để không còn tham chiếu đến địa điểm này và thử lại.',
    'assoc_assets' => 'Địa phương này hiện tại đã được liên kết với ít nhất một tài sản và không thể xóa. Xin vui lòng cập nhật tài sản của bạn để không còn liên kết với địa phương này nữa và thử lại. ',
    'assoc_child_loc' => 'Địa phương này hiện tại là cấp parent của ít nhật một địa phương con và không thể xóa. Xin vui lòng cập nhật địa phương của bạn để không liên kết đến địa phương này và thử lại. ',
    'assigned_assets' => 'Tài sản được giao',
    'current_location' => 'Vị trí hiện tại',
    'deleted_warning' => 'Địa điểm này đã bị xóa. Vui lòng khôi phục nó trước khi thực hiện bất kỳ thay đổi nào.',

    'create' => [
        'error' => 'Địa phương chưa tạo, xin vui lòng thử lại.',
        'success' => 'Địa phương đã tạo thành công.',
    ],

    'update' => [
        'error' => 'Địa phương chưa cập nhật, xin vui lòng thử lại',
        'success' => 'Địa phương đã cập nhật thành công.',
    ],

    'restore' => [
        'error' => 'Địa điểm chưa được khôi phục, vui lòng thử lại',
        'success' => 'Địa điểm đã được khôi phục thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc muốn xóa địa phương này?',
        'error' => 'Có vấn đề xảy ra khi xóa địa phương. Xin vui lòng thử lại.',
        'success' => 'Địa phương đã xóa thành công.',
    ],

    'bulkedit' => [
        'error' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'success' => 'Địa điểm đã được cập nhật thành công.|:count địa điểm đã được cập nhật thành công.',
        'warn' => 'Chỉnh sửa các trường bên dưới để cập nhật địa điểm này. Các trường để trống sẽ không thay đổi trên địa điểm.|Chỉnh sửa các trường bên dưới để cập nhật tất cả :count địa điểm đã chọn. Các trường để trống sẽ không thay đổi trên bất kỳ địa điểm nào.',
        'show_selected' => '1 địa điểm đã chọn|:count địa điểm đã chọn',
        'company_scope_mismatch_partial' => 'Công ty không được thay đổi trên 1 địa điểm vì các mục hoặc người dùng tại địa điểm đó thuộc các công ty khác. Hãy cập nhật hoặc di chuyển chúng trước.|Công ty không được thay đổi trên :count địa điểm vì các mục hoặc người dùng tại các địa điểm đó thuộc các công ty khác. Hãy cập nhật hoặc di chuyển chúng trước.',
        'company_scope_mismatch_all' => 'Không có địa điểm nào được gán lại. Công ty được yêu cầu không khớp với các mục hoặc người dùng tại địa điểm đã chọn.|Không có địa điểm nào được gán lại. Công ty được yêu cầu không khớp với các mục hoặc người dùng tại bất kỳ địa điểm nào trong :count địa điểm đã chọn.',
        'parent_company_mismatch_partial' => 'Địa điểm cha hoặc công ty không được thay đổi trên 1 địa điểm vì điều đó sẽ khiến địa điểm ở một công ty khác với địa điểm cha của nó.|Địa điểm cha hoặc công ty không được thay đổi trên :count địa điểm vì điều đó sẽ khiến các địa điểm đó ở một công ty khác với địa điểm cha của chúng.',
        'parent_company_mismatch_all' => 'Không có thay đổi nào được lưu. Địa điểm cha hoặc công ty được yêu cầu sẽ khiến địa điểm ở một công ty khác với địa điểm cha của nó.|Không có thay đổi nào được lưu. Địa điểm cha hoặc công ty được yêu cầu sẽ khiến mỗi địa điểm trong :count địa điểm đã chọn ở một công ty khác với địa điểm cha của chúng.',
    ],

];
