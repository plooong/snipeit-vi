<?php

return [

    'deleted' => 'Model tài sản đã xóa',
    'does_not_exist' => 'Kiểu tài sản không tồn tại.',
    'no_association' => 'CẢNH BÁO! Model tài sản cho cho thiết bị này không hợp lệ hoặc bị thiếu!',
    'no_association_fix' => 'Điều này sẽ phá vỡ mọi thứ theo những cách kỳ lạ và khủng khiếp. Hãy chỉnh sửa tài sản này ngay bây giờ để gán cho nó một model.',
    'assoc_users' => 'Tài sản này hiện tại đang liên kết với ít nhất một hoặc nhiều tài sản và không thể xóa. Xin vui lòng xóa tài sản, và cố gắng thử lại lần nữa. ',
    'invalid_category_type' => 'Danh mục này phải là danh mục tài sản.',

    'create' => [
        'error' => 'Kiểu tài sản chưa được tạo, xin thử lại.',
        'success' => 'Kiểu tài sản đã tạo thành công.',
        'duplicate_set' => 'Kiểu tài sản này với tên, nhà sản xuất và mã tài sản thật sự đã tồn tại.',
    ],

    'update' => [
        'error' => 'Kiểu tài sản chưa cập nhật, xin thử lại',
        'success' => 'Kiểu tài sản đã cập nhật thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc muốn xóa kiểu tài sản này?',
        'error' => 'Có vấn đề xảy ra khi xóa kiểu tài sản. Xin thử lại.',
        'success' => 'Kiểu tài sản đã xóa thành công.',
    ],

    'restore' => [
        'error' => 'Kiểu tài sản chưa được phục hồi, xin thử lại',
        'success' => 'Kiểu tài sản đã được phục hồi thành công.',
    ],

    'bulkedit' => [
        'error' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'success' => 'Model đã được cập nhật thành công. |:model_count models đã được cập nhật thành công.',
        'warn' => 'Bạn sắp cập nhật các thuộc tính của model sau:|Bạn sắp chỉnh sửa các thuộc tính của :model_count model sau:',

    ],

    'bulkdelete' => [
        'error' => 'Không có mục nào được chọn, nên không có gì bị xóa cả.',
        'nothing_deletable' => 'Không có model nào trong số đã chọn có thể xóa vì chúng vẫn còn tài sản liên kết.',
        'success' => 'Model đã xóa!|:success_count model đã xóa!',
        'success_partial' => ':success_count model(s) kiểu tài sản đã được xóa, tuy nhiên có :fail_count loại không cho phép xóa vì chúng vẫn còn gắn liên kết đết tài sản.',
    ],

    'merge' => [
        'min_two' => 'Chọn ít nhất hai model để gộp.',
        'no_target' => 'Chọn model muốn giữ lại trước khi gộp.',
        'not_found' => 'Một hoặc nhiều model đã chọn không thể tải. Làm mới danh sách model và thử lại.',
        'information' => 'Bạn sắp gộp :count model. Chọn model bạn muốn giữ. Mọi tài sản gắn với các model khác sẽ được gán lại cho model bạn chọn, rồi các model nguồn sẽ bị xóa.',
        'warning' => 'Hành động này không thể hoàn tác. Các tài sản được gán lại sẽ kế thừa danh mục, nhóm trường và cài đặt khấu hao của model còn lại.',
        'pick_target' => 'Bạn muốn giữ model nào?',
        'success' => 'Đã gộp :source_count model vào ":target". :asset_count tài sản đã được gán lại.',
    ],

];
