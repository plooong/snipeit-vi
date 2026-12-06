<?php

return [

    'does_not_exist' => 'Phụ kiện [:id] Không tồn tại.',
    'not_found' => 'Phụ kiện không được tìm thấy.',
    'assoc_users' => 'Phụ kiện này hiện có :count cái đã giao cho người dùng. Bạn hãy nhập lại vào trong phần phụ kiện và thử lại lần nữa. ',

    'create' => [
        'error' => 'Phụ kiện chưa tạo, hãy thử một lần nữa.',
        'success' => 'Phụ kiện đã được tạo thành công.',
    ],

    'update' => [
        'error' => 'Phụ kiện chưa được cập nhật, vui lòng thử lại',
        'success' => 'Phụ kiện đã được cập nhật thành công.',
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc muốn xoá phụ kiện này không?',
        'error' => 'Có lỗi xảy ra khi xoá phụ kiện. Vui lòng thử lại.',
        'success' => 'Phụ kiện đã được xoá thành công.',
        'bulk_success' => 'Accessory deleted successfully.|:count accessories were deleted successfully.',
        'partial_success' => ':count accessory was deleted successfully, but others could not be deleted. See below for details.|:count accessories were deleted successfully, but others could not be deleted. See below for details.',
    ],

    'checkout' => [
        'error' => 'Phụ kiện chưa được xuất kho. Bạn hãy thử lại',
        'success' => 'Phụ kiện được xuất kho thành công.',
        'unavailable' => 'Không có sẵn phụ kiện để xuất. Hãy kiểm tra số lượng có sẵn',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Bạn hãy thử lại.',
        'checkout_qty' => [
            'lte' => 'There is currently only one available accessory of this type, and you are trying to check out :checkout_qty. Please adjust the checkout quantity or the total stock of this accessory and try again.|There are :number_currently_remaining total available accessories, and you are trying to check out :checkout_qty. Please adjust the checkout quantity or the total stock of this accessory and try again.',
        ],

    ],

    'checkin' => [
        'error' => 'Phụ kiện chưa được kho. Bạn hãy thử lại',
        'success' => 'Phụ kiện được nhập kho thành công.',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Bạn hãy thử lại.',
    ],

    'restore' => [
        'error' => 'Phụ kiện chưa được khôi phục, vui lòng thử lại',
        'success' => 'Phụ kiện đã được khôi phục thành công.',
    ],

    'bulk' => [
        'no_accessories_selected' => 'Không có phụ kiện nào được chọn.',
        'no_action_selected' => 'Vui lòng chọn một thao tác từ danh sách thả xuống.',
        'no_fields_updated' => 'Không có trường nào được thay đổi, vì vậy không có gì được cập nhật.',
        'skipped_unauthorized' => ':count phụ kiện đã bị bỏ qua vì bạn không có quyền cập nhật chúng.',

        'update' => [
            'success' => ':count phụ kiện đã được cập nhật.|:count phụ kiện đã được cập nhật.',
            'none_updated' => 'Phụ kiện đã chọn không thể cập nhật. Xem lỗi bên dưới để biết chi tiết.|Không có phụ kiện nào được chọn có thể cập nhật. Xem lỗi bên dưới để biết chi tiết.',
        ],

        'restore' => [
            'success' => ':count phụ kiện đã được khôi phục.|:count phụ kiện đã được khôi phục.',
        ],

        'checkin_selected' => [
            'no_rows_selected' => 'Không có phụ kiện đang cấp phát nào được chọn.',
            'success' => ':count lần cấp phát phụ kiện đã được thu hồi.|:count lần cấp phát phụ kiện đã được thu hồi.',
        ],

        'checkout' => [
            'nothing_selectable' => 'Không có phụ kiện nào được chọn có thể cấp phát. Phụ kiện đã lưu trữ và phụ kiện hết hàng bị loại trừ.',
            'excluded_notice' => 'Các phụ kiện sau đây đã bị loại khỏi lần cấp phát này vì chúng đã lưu trữ hoặc hết hàng:',
            'skipped_archived' => ':name đã bị bỏ qua vì đã được lưu trữ.',
            'skipped_unavailable' => ':name đã bị bỏ qua vì hiện không có đơn vị nào sẵn có.',
            'skipped_company_mismatch' => ':name đã bị bỏ qua vì thuộc công ty khác (:item_company) so với mục tiêu đã chọn.',
            'summary' => ':checked_out trong :total phụ kiện đã được cấp phát.',
        ],
    ],
];
