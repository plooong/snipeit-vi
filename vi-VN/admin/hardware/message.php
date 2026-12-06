<?php

return [

    'undeployable' => 'Các tài sản sau không thể cấp phát và đã bị xóa khỏi danh sách cấp phát: :asset_tags',
    'does_not_exist' => 'Tài sản không tồn tại.',
    'does_not_exist_var' => 'Không tìm thấy tài sản có thẻ :asset_tag.',
    'no_tag' => 'Không có thẻ tài sản nào được cung cấp.',
    'does_not_exist_or_not_requestable' => 'Tài sản không tồn tại hoặc không cho phép đề xuất.',
    'assoc_users' => 'Tài sản này hiện tại đã được checkout đến một người dùng và không thể xóa. Đầu tiên xin vui lòng kiểm tra lại tài sản, và cố gắng thử lần nữa. ',
    'warning_audit_date_mismatch' => 'Ngày kiểm kê tiếp theo của tài sản này (:next_audit_date) là trước ngày kiểm kê gần nhất (:last_audit_date). Vui lòng cập nhật ngày kiểm kê tiếp theo.',
    'labels_generated' => 'Nhãn đã được tạo thành công.',
    'error_generating_labels' => 'Lỗi khi tạo nhãn.',
    'no_assets_selected' => 'Không có tài sản nào được chọn.',

    'create' => [
        'error' => 'Tài sản chưa được tạo, xin vui lòng thử lại. :(',
        'success' => 'Tài sản được tạo thành công. :)',
        'success_no_checkout' => 'Tài sản đã được tạo thành công, nhưng không được cấp phát vì bạn không có quyền cấp phát tài sản.',
        'checkout_skipped_no_permission' => 'Tài sản đã được tạo, nhưng không được cấp phát đến mục tiêu được yêu cầu vì bạn không có quyền cấp phát tài sản.',
        'success_linked' => 'Tài sản có thẻ :tag đã được tạo thành công. <strong><a href=":link" style="color: white;">Nhấp vào đây để xem</a></strong>.',
        'multi_success_linked' => 'Tài sản có thẻ :links đã được tạo thành công.|:count tài sản đã được tạo thành công. :links.',
        'partial_failure' => 'Một tài sản không thể được tạo. Lý do: :failures|:count tài sản không thể được tạo. Lý do: :failures',
        'target_not_found' => [
            'user' => 'Không tìm thấy người dùng được giao.',
            'asset' => 'Không tìm thấy tài sản được giao.',
            'location' => 'Không tìm thấy địa điểm được giao.',
        ],
    ],

    'update' => [
        'error' => 'Tài sản chưa được cập nhật. Bạn hãy thử lại',
        'success' => 'Tài sản được cập nhật thành công.',
        'encrypted_warning' => 'Tài sản đã được cập nhật thành công, nhưng các trường tùy chỉnh được mã hóa không được cập nhật do quyền hạn',
        'nothing_updated' => 'Bạn đã không chọn trường nào vì thế đã không có gì được cập nhật.',
        'no_assets_selected' => 'Không có tài sản nào được chọn, vì vậy không có gì cập nhật.',
        'assets_do_not_exist_or_are_invalid' => 'Các tài sản đã chọn không thể được cập nhật.',
    ],

    'bulk_update' => [
        'success' => 'Tài sản đã cập nhật thành công.|:count tài sản đã được cập nhật thành công.',
        'partial' => ':success tài sản đã cập nhật thành công, :failed thất bại. Xem mảng kết quả để biết chi tiết.',
        'error' => 'Không có tài sản nào được cập nhật. Xem mảng kết quả để biết chi tiết.',
    ],

    'restore' => [
        'error' => 'Tài sản không được khôi phục, bạn hãy thử lại',
        'success' => 'Tài sản được khôi phục thành công.',
        'bulk_success' => 'Đã khôi phục thành công tài sản.',
        'nothing_updated' => 'Không có tài sản nào được chọn nên không có tài sản nào được khôi phục.',
    ],

    'audit' => [
        'error' => 'Kiểm kê tài sản thất bại: :error ',
        'success' => 'Kiểm tra thành công tài sản.',
    ],

    'deletefile' => [
        'error' => 'Tập tin đã không được xoá. Bạn hãy thử lại.',
        'success' => 'Tập tin đã được xoá thành công.',
    ],

    'upload' => [
        'error' => 'Tập tin đã không được tải lên. Bạn hãy thử lại.',
        'success' => 'Tập tin đã được tải lên thành công.',
        'nofiles' => 'Bạn chưa chọn tập tin để tải lên, hoặc tập tin bạn đang chọn tải lên có dung lượng quá lớn',
        'invalidfiles' => 'Một hoặc nhiều tập tin của bạn có dung lượng quá lớn hoặc có định dạng không được hỗ trợ. Những tập tin được hỗ trợ bao gồm: png, gif, jpg, doc, docx, pdf, và txt.',
    ],

    'import' => [
        'import_button' => 'Xử lý nhập',
        'error' => 'Một số mặt hàng không nhập chính xác.',
        'errorDetail' => 'Các mục sau đây không được nhập khẩu vì lỗi.',
        'success' => 'Tệp của bạn đã được nhập',
        'file_delete_success' => 'Tập tin của bạn đã được xóa thành công',
        'file_delete_error' => 'Không thể xóa tệp',
        'file_missing' => 'Tệp đã chọn bị thiếu',
        'file_already_deleted' => 'Tệp đã chọn đã bị xóa trước đó',
        'file_missing_on_disk' => 'Tệp cho lần nhập này không còn trên đĩa. Có thể đã bị xóa ngoài Snipe-IT. Xóa mục này và tải lại tệp để thử lại.',
        'file_empty' => 'Tệp này không có hàng dữ liệu. Không thể nhập gì từ nó.',
        'already_processing' => 'Lần nhập này đang được xử lý bởi người dùng khác. Vui lòng chờ hoàn tất trước khi thử lại.',
        'header_row_missing' => 'Tệp này không có hàng tiêu đề được nhận dạng. Xóa mục này và tải lại tệp để thử lại.',
        'header_row_has_malformed_characters' => 'Một hoặc nhiều thuộc tính trong hàng tiêu đề chứa các ký tự không đúng định dạng UTF-8',
        'content_row_has_malformed_characters' => 'Một hoặc nhiều thuộc tính ở hàng đầu tiên của nội dung chứa ký tự không đúng định dạng UTF-8',
        'transliterate_failure' => 'Chuyển mã từ :encoding sang UTF-8 thất bại do ký tự không hợp lệ trong dữ liệu đầu vào',
        'bulk_delete' => [
            'button' => 'Xóa đã chọn (:count)',
            'confirm_title' => 'Xóa các tệp nhập đã chọn?',
            'confirm_body' => 'Bạn sắp xóa vĩnh viễn :count tệp nhập. Hành động này không thể hoàn tác.',
            'confirm_button' => 'Xóa',
            'success' => 'Tệp nhập đã xóa thành công.|:count tệp nhập đã được xóa thành công.',
            'skipped' => ':count tệp đã bị bỏ qua vì bạn không có quyền xóa chúng.',
            'select_all' => 'Chọn tất cả tệp trên trang này',
            'select_row' => 'Chọn :file để xóa hàng loạt',
        ],
        'row_count' => '{0} Không có hàng dữ liệu trong tệp này|{1} :count hàng dữ liệu để nhập|[2,*] :count hàng dữ liệu để nhập',
        'summary' => [
            'created' => 'Đã tạo',
            'updated' => 'Đã cập nhật',
            'skipped' => 'Bỏ qua do trùng lặp',
            'errored' => 'Lỗi',
            'no_changes' => 'Quá trình nhập đã hoàn tất nhưng không có gì được tạo hoặc cập nhật. Mọi hàng đều bị bỏ qua, thường vì các bản ghi cơ bản đã tồn tại. Kiểm tra số lượng bên dưới và điều chỉnh CSV hoặc loại nhập nếu đây không phải kết quả bạn mong đợi.',
        ],
        'type_required' => 'Vui lòng chọn loại nhập trước khi tiếp tục.',
        'processing' => 'Đang xử lý nhập của bạn. Vui lòng chờ cho đến khi hoàn tất trước khi đóng trang.',
        'backup_running' => 'Đang chạy sao lưu trước khi nhập. Có thể mất một lúc với tệp lớn hơn. Vui lòng chờ.',
        'backup_label' => 'Sao lưu trước khi nhập',
        'backup_complete' => 'Sao lưu hoàn tất',
        'import_label' => 'Nhập',
        'required_fields_missing' => 'Các trường bắt buộc sau chưa được ánh xạ: :fields',
        'history' => [
            'missing_asset_tag_identity' => '(thiếu thẻ tài sản)',
            'missing_asset_tag_message' => 'Hàng bị bỏ qua: không có thẻ tài sản nào được cung cấp.',
            'asset_not_found_message' => 'Tài sản có thẻ này không tồn tại. Hãy nhập tài sản trước, rồi chạy lại nhập lịch sử.',
            'target_not_matched_message' => 'Không khớp :target_type nào với ":name". Với người dùng, hãy bật/tắt các tùy chọn khớp ở bước 1 hoặc tạo người dùng trước. Với địa điểm, hãy đảm bảo tên địa điểm trong CSV khớp chính xác tên địa điểm hiện có.',
            'invalid_target_type_message' => 'Loại mục tiêu ":value" không được nhận dạng. Dùng "user" hoặc "location", hoặc để trống cột để mặc định là user.',
        ],
        'wizard' => [
            'step_type' => 'Chọn loại',
            'step_map' => 'Ánh xạ trường',
            'step_preview' => 'Xem trước',
            'back' => 'Quay lại',
            'next' => 'Tiếp',
            'preview_button' => 'Xem trước',
            'process' => 'Xử lý nhập',
            'preview_intro' => 'Đang xem trước :count hàng đầu tiên sau khi áp dụng ánh xạ của bạn. Dùng nút Quay lại nếu bạn cần chỉnh sửa các thuộc tính đã ánh xạ trước khi nhập.',
        ],
    ],

    'delete' => [
        'confirm' => 'Bạn có chắc chắn muốn xoá bỏ tài sản này?',
        'error' => 'Đã có vấn đề xảy ra khi xoá tài sản này. Bạn hãy thử lại xem.',
        'assigned_to_error' => '{1}Thẻ tài sản: :asset_tag đang được cấp phát. Hãy thu hồi thiết bị này trước khi xóa.|[2,*]Thẻ tài sản: :asset_tag đang được cấp phát. Hãy thu hồi các thiết bị này trước khi xóa.',
        'nothing_updated' => 'Không có nội dung nào được chọn, vì vậy không có gì bị xóa.',
        'success' => 'Tài sản này được xoá thành công.',
    ],

    'checkout' => [
        'error' => 'Tài sản chưa được checkout, xin vui lòng thử lại',
        'success' => 'Tài sản đã checkout thành công.',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Bạn hãy thử lại.',
        'not_available' => 'Tài sản đó không có sẵn để thanh toán!',
        'no_assets_selected' => 'Bạn phải chọn ít nhất một mục trong danh sách',
    ],

    'multi-checkout' => [
        'error' => 'Tài sản chưa được cấp phát, vui lòng thử lại|Các tài sản chưa được cấp phát, vui lòng thử lại',
        'success' => 'Tài sản đã cấp phát thành công.|Các tài sản đã cấp phát thành công.',
    ],

    'multi-checkin' => [
        'error' => 'Tài sản chưa được thu hồi, vui lòng thử lại|Các tài sản chưa được thu hồi, vui lòng thử lại',
        'success' => 'Tài sản đã thu hồi thành công.|Các tài sản đã thu hồi thành công.',
        'no_assets_selected' => 'Bạn phải chọn ít nhất một mục trong danh sách',
    ],

    'multi-audit' => [
        'success' => ':count tài sản đã được kiểm kê thành công.|:count tài sản đã được kiểm kê thành công.',
        'partial_error' => ':success tài sản đã kiểm kê, :failed thất bại. Kiểm tra lỗi bên dưới và thử lại.|:success tài sản đã kiểm kê, :failed thất bại. Kiểm tra lỗi bên dưới và thử lại.',
        'no_assets_selected' => 'Bạn phải chọn ít nhất một mục trong danh sách',
    ],

    'checkin' => [
        'error' => 'Tài sản chưa được checkin, xin vui lòng thử lại',
        'success' => 'Tài sản đã checkin thành công.',
        'updated_without_checkin' => 'Tài sản đã được thu hồi trước đó, nhưng các trường bạn đặt (trạng thái, địa điểm, tên, ghi chú) vẫn được áp dụng.',
        'user_does_not_exist' => 'Người dùng này không tồn tại. Bạn hãy thử lại.',
        'already_checked_in' => 'Nội dung đó đã được kiểm tra.',
        'force_checkin_orphaned_success' => 'Đã xóa phân công không hợp lệ thành công.',
        'force_checkin_not_orphaned' => 'Mục không ở trạng thái phân công không hợp lệ.',
        'force_checkin_error' => 'Không thể xóa phân công không hợp lệ.',

    ],

    'requests' => [
        'error' => 'Yêu cầu không thành công, vui lòng thử lại.',
        'success' => 'Yêu cầu đã được gửi thành công.',
        'canceled' => 'Yêu cầu đã được hủy thành công.',
        'cancel' => 'Hủy yêu cầu mục này',
        'duplicate' => 'Bạn đã có yêu cầu đang hoạt động cho mục này.',
        'no_active' => 'Bạn không có yêu cầu đang hoạt động nào để hủy cho mục này.',
        'insufficient_stock' => 'Không đủ hàng để thực hiện yêu cầu này. Hãy bổ sung thêm trước.',
        'confirm_cancel_by_admin' => 'Hủy yêu cầu của :user cho :item?',
        'no_selection' => 'Không có hàng nào được chọn để thực hiện.',
        'row_stale' => 'Yêu cầu #:id không còn đang chờ và đã bị bỏ qua.',
        'row_qty_invalid' => 'Yêu cầu #:id có số lượng không hợp lệ và đã bị bỏ qua.',
        'row_user_missing' => 'Yêu cầu #:id không có người dùng mục tiêu hợp lệ và đã bị bỏ qua.',
        'row_asset_missing' => 'Yêu cầu #:id không có tài sản mục tiêu hợp lệ và đã bị bỏ qua.',
        'row_asset_not_requesters' => 'Yêu cầu #:id bị bỏ qua: tài sản đã chọn không thuộc người yêu cầu.',
        'row_asset_not_available' => 'Yêu cầu #:id bị bỏ qua: tài sản đã chọn không phải đơn vị có sẵn của model này.',
        'row_asset_taken' => 'Yêu cầu #:id bị bỏ qua: tài sản đã chọn được giao cho người khác trước khi gửi.',
        'row_company_mismatch' => 'Yêu cầu #:id bị bỏ qua: :user không thể nhận mục từ công ty này.',
        'row_over_allocated' => 'Yêu cầu #:id bị bỏ qua: không đủ hàng tại thời điểm gửi.',
        'no_target_assets_for_user' => ':user không có tài sản nào để cài đặt vào.',
        'no_available_units' => 'Không có đơn vị nào có sẵn của model này để phân phát.',
        'bulk_summary' => 'Đã thực hiện :fulfilled trong :total yêu cầu.',
        'bulk_fulfill_notification_intro' => 'Những điều sau sẽ áp dụng cho mỗi yêu cầu được tích khi thực hiện:',
    ],

];
