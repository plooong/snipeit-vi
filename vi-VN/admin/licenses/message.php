<?php

return [

    'does_not_exist' => 'Bản quyền không tồn tại hoặc bạn không có quyền xem.',
    'user_does_not_exist' => 'Người dùng không tồn tại hoặc bạn không có quyền xem.',
    'asset_does_not_exist' => 'Tài sản bản đang cố gắng liên kết với bản quyền này không tồn tại.',
    'owner_doesnt_match_asset' => 'Tài sản bạn đang cố gắng liên kết với bản quyền đã được sở hữu hởi một người nào đó khác với người đang được lựa chọn để gán trong danh sách xổ xuống.',
    'assoc_users' => 'Bản quyền này hiện tại đã được checkout đến một người dùng và có thể đã bị xóa. Xin vui lòng kiểm tra lại bản quyền đầu tiên, và kế đến có gắng xóa thêm lần nữa. ',
    'select_asset_or_person' => 'Bạn phải chọn một nội dung hoặc người dùng, nhưng không phải cả hai.',
    'not_found' => 'Không tìm thấy bản quyền',
    'seats_available' => ':seat_count chỗ sẵn có',

    'create' => [
        'error' => 'Bản quyền chưa được tạo, xin vui lòng thử lại.',
        'success' => 'Bản quyền đã được tạo thành công.',
    ],

    'deletefile' => [
        'error' => 'Tập tin không xóa được. Xin vui lòng thử lại.',
        'success' => 'Tập tin đã xóa thành công.',
    ],

    'upload' => [
        'error' => 'Tập tin không tải lên được. Xin vui lòng thử lại.',
        'success' => 'Tập tin đã tải lên thành công.',
        'nofiles' => 'Bạn chưa chọn bất kỳ tập tin nào để tải lên, hoặc tập tin bạn đang cố gắng tải lên có dung lượng quá lớn',
        'invalidfiles' => 'Một hoặc nhiều tệp của bạn quá lớn hoặc là loại tập tin không được phép. Các loại tệp được cho phép là png, gif, jpg, jpeg, doc, docx, pdf, txt, zip, rar, rtf, xml và lic.',
    ],

    'update' => [
        'error' => 'Bản quyền chưa được cập nhật, xin vui lòng thử lại',
        'success' => 'Bản quyền đã cập nhật thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc muốn xóa bản quyền này?',
        'error' => 'Có vấn đề xảy ra khi xóa bản quyền này. Xin vui lòng thử lại.',
        'success' => 'Bản quyền đã xóa thành công.',
        'bulk_success' => 'Các bản quyền đã chọn được xóa thành công.',
        'partial_success' => 'Bản quyền đã được xóa thành công. Xem thêm thông tin bên dưới. | :count bản quyền đã được xóa thành công. Xem thêm thông tin bên dưới.',
        'bulk_checkout_warning' => ':license_name có các chỗ đang được cấp phát và không thể xóa. Vui lòng thu hồi tất cả chỗ trước khi xóa.',
    ],

    'delete_with_checkin' => [
        'bulk_success' => ':count bản quyền đã được xóa thành công sau khi thu hồi :seats chỗ.',
        'partial_success' => ':count bản quyền đã được xóa thành công sau khi thu hồi :seats chỗ. Xem thêm thông tin bên dưới.',
    ],

    'checkout' => [
        'error' => 'Có vấn đề xảy ra khi checkout bản quyền. Xin vui lòng thử lại.',
        'success' => 'Bản quyền đã được checkout thành công',
        'not_enough_seats' => 'Không đủ chỗ bản quyền sẵn có để cấp phát',
        'mismatch' => 'Chỗ bản quyền được cung cấp không khớp với bản quyền',
        'unavailable' => 'Chỗ này không sẵn có để cấp phát.',
        'license_is_inactive' => 'Bản quyền này đã hết hạn hoặc bị chấm dứt.',
    ],

    'checkin' => [
        'error' => 'Có vấn đề xảy ra khi checkin bản quyền. Xin vui lòng thử lại.',
        'not_reassignable' => 'Chỗ này đã được sử dụng',
        'success' => 'Bản quyền đã được checkin thành công',
    ],

    'import' => [
        'no_free_seats' => 'Bản quyền ":license" không còn chỗ trống. ":target" không được gán vào chỗ nào.',
    ],

];
