<?php

return [

    // -----------------------------------------------------------------
    // Generic errors
    // -----------------------------------------------------------------
    'not_authenticated' => 'Chưa xác thực',
    'unauthorized' => 'Không có quyền truy cập',
    'scope_denied' => 'Token này không có phạm vi :scope cần thiết cho thao tác này',
    'scope_handshake_required' => 'Token này không có phạm vi MCP nào. Hãy ủy quyền lại kết nối và cấp ít nhất một phạm vi mcp:* trước khi gọi công cụ MCP.',
    'scope_session_description' => 'Mở phiên MCP và khám phá các công cụ sẵn có. KHÔNG cấp quyền gọi bất kỳ công cụ nào. Các phạm vi năng lực (đọc, ghi, v.v.) là bắt buộc để gọi công cụ.',
    'scope_read_description' => 'Xem tài sản, người dùng, bản quyền và dữ liệu kiểm kê khác',
    'scope_write_description' => 'Tạo hoặc chỉnh sửa các mục kiểm kê và thuộc tính của chúng',
    'scope_delete_description' => 'Xóa mềm các mục và khôi phục mục đã xóa',
    'scope_checkout_description' => 'Cấp phát tài sản, phụ kiện, linh kiện, vật tư tiêu hao và bản quyền cho người dùng, địa điểm hoặc tài sản',
    'scope_checkin_description' => 'Thu hồi tài sản, phụ kiện, linh kiện và bản quyền',
    'scope_superadmin_description' => 'Quản lý nhóm quyền. Bắt buộc để tạo / cập nhật / xóa nhóm và xem danh sách nhóm',
    'id_or_name_required' => 'Cần cung cấp id hoặc name',
    'id_username_or_email_required' => 'Cung cấp id, username hoặc email',
    'provide_user_or_asset' => 'Cung cấp assigned_to (ID người dùng) hoặc asset_id',

    // -----------------------------------------------------------------
    // "Not found" errors
    // -----------------------------------------------------------------
    'object_not_found' => 'Không tìm thấy :type đã chỉ định',
    'asset_not_found' => 'Không tìm thấy tài sản',
    'user_not_found' => 'Không tìm thấy người dùng',
    'accessory_not_found' => 'Không tìm thấy phụ kiện',
    'accessory_checkout_not_found' => 'Không tìm thấy bản ghi cấp phát phụ kiện',
    'component_not_found' => 'Không tìm thấy linh kiện',
    'component_checkout_not_found' => 'Không tìm thấy bản ghi cấp phát linh kiện',
    'consumable_not_found' => 'Không tìm thấy vật tư tiêu hao',
    'license_not_found' => 'Không tìm thấy bản quyền',
    'license_seat_not_found' => 'Không tìm thấy chỗ bản quyền',
    'department_not_found' => 'Không tìm thấy bộ phận',
    'company_not_found' => 'Không tìm thấy công ty',
    'category_not_found' => 'Không tìm thấy danh mục',
    'manufacturer_not_found' => 'Không tìm thấy nhà sản xuất',
    'supplier_not_found' => 'Không tìm thấy nhà cung cấp',
    'status_label_not_found' => 'Không tìm thấy nhãn tình trạng',
    'location_not_found' => 'Không tìm thấy địa điểm',
    'asset_model_not_found' => 'Không tìm thấy model tài sản',
    'depreciation_not_found' => 'Không tìm thấy khấu hao',
    'group_not_found' => 'Không tìm thấy nhóm',
    'checkout_target_not_found' => 'Không tìm thấy :type đã chỉ định',

    // -----------------------------------------------------------------
    // Business rule errors
    // -----------------------------------------------------------------
    'asset_not_available' => 'Tài sản :asset_tag không sẵn có để cấp phát',
    'asset_not_checked_out' => 'Tài sản :asset_tag hiện không được cấp phát',
    'asset_not_deleted' => 'Tài sản chưa bị xóa',
    'user_not_deleted' => 'Người dùng chưa bị xóa',
    'user_cannot_delete_self' => 'Bạn không thể xóa tài khoản của chính mình',
    'user_has_items' => 'Người dùng có thiết bị đang được giao và không thể xóa. Thu hồi tất cả thiết bị trước.',
    'cannot_edit_auth_fields' => 'Bạn không có quyền chỉnh sửa các trường xác thực (username, email, password, activated) cho người dùng này',
    'username_taken' => 'Tên đăng nhập :username đã được sử dụng. Hãy chọn tên đăng nhập khác.',
    'password_reset_sent' => 'Đã gửi liên kết đặt lại mật khẩu đến :email',
    'password_reset_user_inactive' => 'Người dùng :username không hoạt động và không thể nhận email đặt lại mật khẩu',
    'password_reset_no_email' => 'Người dùng :username không có địa chỉ email trong hồ sơ',
    'password_reset_ldap_user' => 'Người dùng :username được quản lý bởi LDAP và không thể dùng tính năng đặt lại mật khẩu',
    'password_reset_send_failed' => 'Không thể gửi email đặt lại mật khẩu: :error',
    'invalid_permissions_format' => 'Quyền hạn phải là một JSON object hợp lệ',
    'invalid_permission_key' => 'Khóa quyền không hợp lệ: :key',
    'invalid_permission_value' => 'Giá trị quyền cho :key phải là 1 (cấp) hoặc -1 (từ chối)',
    'superadmin_required_for_groups' => 'Chỉ quản trị cao cấp mới có thể gán nhóm quyền',
    'no_available_seats' => 'Không có chỗ sẵn cho bản quyền này',
    'no_free_seat' => 'Không tìm thấy chỗ trống cho bản quyền này',
    'seat_not_checked_out' => 'Chỗ này hiện không được cấp phát',
    'no_units_available' => 'Không có đơn vị nào của phụ kiện này sẵn có để cấp phát',
    'no_units_remaining' => 'Không còn đơn vị nào',
    'accessory_has_checkouts' => 'Phụ kiện có đơn vị đang được cấp phát và không thể xóa. Thu hồi về trước.',
    'component_has_checkouts' => 'Linh kiện có đơn vị đang được cấp phát và không thể xóa. Thu hồi về trước.',
    'consumable_has_checkouts' => 'Vật tư tiêu hao có mục đang được cấp phát và không thể xóa',
    'license_has_seats_assigned' => 'Bản quyền có chỗ đang được gán và không thể xóa. Thu hồi tất cả chỗ trước.',
    'department_has_users' => 'Bộ phận có người dùng được gán và không thể xóa. Hãy phân lại người dùng trước.',
    'location_has_child_locations' => 'Địa điểm có địa điểm con và không thể xóa',
    'location_has_users' => 'Địa điểm có người dùng được gán và không thể xóa',
    'status_label_has_assets' => 'Nhãn tình trạng có tài sản được gán và không thể xóa',
    'model_has_assets' => 'Model có tài sản và không thể xóa',
    'bulk_confirm_count_required' => 'confirm_count là bắt buộc khi xóa theo bộ lọc. Xem trước đợt xóa với dry_run=true trước, sau đó gọi lại với giá trị total_matched chính xác là confirm_count.',
    'bulk_confirm_count_mismatch' => 'confirm_count :expected không khớp với số lượng hàng thực tế :actual. Kết quả bộ lọc có thể đã thay đổi kể từ lần xem trước. Chạy lại với dry_run=true và thử lại.',
    'bulk_batch_has_undeletable' => 'Đợt xóa bao gồm :count hàng không thể xóa (đang được cấp phát, có con, v.v.). Truyền skip_undeletable=true để bỏ qua và xóa phần còn lại, hoặc gỡ bỏ các rào cản và thử lại.',
    'bulk_dry_run_summary' => 'Xem trước: :total hàng khớp, :deletable sẽ bị xóa khi thực thi. Chưa có thay đổi nào được thực hiện.',
    'bulk_delete_completed' => 'Xóa hàng loạt hoàn tất. Đã xóa :count hàng.',
    'bulk_delete_failed' => 'Xóa hàng loạt thất bại và đã được hoàn tác. Lý do: :failures',

    // -----------------------------------------------------------------
    // Operation failures
    // -----------------------------------------------------------------
    'create_failed' => 'Tạo thất bại: :error',
    'update_failed' => 'Cập nhật thất bại: :error',
    'update_no_fields' => 'Không có trường nào có thể cập nhật được cung cấp',
    'delete_failed' => 'Xóa thất bại',
    'delete_failed_error' => 'Xóa thất bại: :error',
    'checkin_failed' => 'Thu hồi thất bại',
    'checkin_failed_error' => 'Thu hồi thất bại: :error',
    'checkout_failed' => 'Cấp phát thất bại',
    'audit_failed' => 'Kiểm kê thất bại: :error',
    'note_save_failed' => 'Không thể lưu ghi chú',

    // -----------------------------------------------------------------
    // Asset messages
    // -----------------------------------------------------------------
    'asset_found' => 'Đã tìm thấy tài sản :asset_tag',
    'asset_created' => 'Tài sản :asset_tag đã được tạo thành công',
    'asset_updated' => 'Tài sản :asset_tag đã được cập nhật thành công',
    'asset_deleted' => 'Tài sản :asset_tag đã được xóa thành công',
    'asset_restored' => 'Tài sản :asset_tag đã được khôi phục thành công',
    'asset_checked_out' => 'Tài sản :asset_tag đã được cấp phát thành công',
    'asset_checked_in' => 'Tài sản :asset_tag đã được thu hồi thành công',
    'asset_audited' => 'Đã ghi nhận kiểm kê cho tài sản :asset_tag',
    'note_added_to_asset' => 'Đã thêm ghi chú vào tài sản :asset_tag',
    'note_added_successfully' => 'Đã thêm ghi chú thành công',

    // -----------------------------------------------------------------
    // User messages
    // -----------------------------------------------------------------
    'current_user' => 'Người dùng hiện tại: :username',
    'user_found' => 'Đã tìm thấy người dùng :username',
    'user_created' => 'Người dùng :username đã được tạo thành công',
    'user_updated' => 'Người dùng :username đã được cập nhật thành công',
    'user_deleted' => 'Người dùng :username đã được xóa thành công',
    'user_restored' => 'Người dùng :username đã được khôi phục thành công',
    'two_factor_reset' => 'Đã đặt lại xác thực hai yếu tố cho :username',
    'user_assets_found' => 'Đã tìm thấy :count tài sản cho người dùng :username',
    'user_permissions_found' => 'Người dùng :username có :count quyền hiệu lực',
    'profile_updated' => 'Hồ sơ đã được cập nhật thành công',

    // -----------------------------------------------------------------
    // Accessory messages
    // -----------------------------------------------------------------
    'accessory_created' => 'Phụ kiện :name đã được tạo thành công',
    'accessory_updated' => 'Phụ kiện :name đã được cập nhật thành công',
    'accessory_deleted' => 'Phụ kiện :name đã được xóa thành công',
    'accessory_checked_out' => 'Phụ kiện :name đã được cấp phát thành công',
    'accessory_checked_in' => 'Phụ kiện :name đã được thu hồi thành công',

    // -----------------------------------------------------------------
    // Component messages
    // -----------------------------------------------------------------
    'component_created' => 'Linh kiện :name đã được tạo thành công',
    'component_updated' => 'Linh kiện :name đã được cập nhật thành công',
    'component_deleted' => 'Linh kiện :name đã được xóa thành công',
    'component_checked_out' => 'Linh kiện :name đã được cấp phát cho tài sản :asset_tag',
    'component_checked_in' => 'Linh kiện :name đã được thu hồi thành công',

    // -----------------------------------------------------------------
    // Consumable messages
    // -----------------------------------------------------------------
    'consumable_found' => 'Đã tìm thấy vật tư tiêu hao :name',
    'consumable_created' => 'Vật tư tiêu hao :name đã được tạo thành công',
    'consumable_updated' => 'Vật tư tiêu hao :name đã được cập nhật thành công',
    'consumable_deleted' => 'Vật tư tiêu hao :name đã được xóa thành công',
    'consumable_checked_out' => 'Vật tư tiêu hao :name đã được cấp phát cho :username',

    // -----------------------------------------------------------------
    // License messages
    // -----------------------------------------------------------------
    'license_found' => 'Đã tìm thấy bản quyền :name',
    'license_created' => 'Bản quyền :name đã được tạo thành công',
    'license_updated' => 'Bản quyền :name đã được cập nhật thành công',
    'license_deleted' => 'Bản quyền :name đã được xóa thành công',
    'license_seat_checked_out_user' => 'Chỗ bản quyền đã được cấp phát cho người dùng :username',
    'license_seat_checked_out_asset' => 'Chỗ bản quyền đã được cấp phát cho tài sản :asset_tag',
    'license_seat_checked_in' => 'Chỗ bản quyền :id đã được thu hồi thành công',

    // -----------------------------------------------------------------
    // Department messages
    // -----------------------------------------------------------------
    'department_created' => 'Bộ phận :name đã được tạo thành công',
    'department_updated' => 'Bộ phận :name đã được cập nhật thành công',
    'department_deleted' => 'Bộ phận :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Company messages
    // -----------------------------------------------------------------
    'company_found' => 'Đã tìm thấy công ty :name',
    'company_created' => 'Công ty :name đã được tạo thành công',
    'company_updated' => 'Công ty :name đã được cập nhật thành công',
    'company_deleted' => 'Công ty :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Category messages
    // -----------------------------------------------------------------
    'category_found' => 'Đã tìm thấy danh mục :name',
    'category_created' => 'Danh mục :name đã được tạo thành công',
    'category_updated' => 'Danh mục :name đã được cập nhật thành công',
    'category_deleted' => 'Danh mục :name đã được xóa thành công',
    'category_delete_failed' => 'Không thể xóa danh mục: :error',

    // -----------------------------------------------------------------
    // Manufacturer messages
    // -----------------------------------------------------------------
    'manufacturer_found' => 'Đã tìm thấy nhà sản xuất :name',
    'manufacturer_created' => 'Nhà sản xuất :name đã được tạo thành công',
    'manufacturer_updated' => 'Nhà sản xuất :name đã được cập nhật thành công',
    'manufacturer_deleted' => 'Nhà sản xuất :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Supplier messages
    // -----------------------------------------------------------------
    'supplier_found' => 'Đã tìm thấy nhà cung cấp :name',
    'supplier_created' => 'Nhà cung cấp :name đã được tạo thành công',
    'supplier_updated' => 'Nhà cung cấp :name đã được cập nhật thành công',
    'supplier_deleted' => 'Nhà cung cấp :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Status label messages
    // -----------------------------------------------------------------
    'status_label_found' => 'Đã tìm thấy nhãn tình trạng :name',
    'status_label_created' => 'Nhãn tình trạng :name đã được tạo thành công',
    'status_label_updated' => 'Nhãn tình trạng :name đã được cập nhật thành công',
    'status_label_deleted' => 'Nhãn tình trạng :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Location messages
    // -----------------------------------------------------------------
    'location_found' => 'Đã tìm thấy địa điểm :name',
    'location_created' => 'Địa điểm :name đã được tạo thành công',
    'location_updated' => 'Địa điểm :name đã được cập nhật thành công',
    'location_deleted' => 'Địa điểm :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Asset model messages
    // -----------------------------------------------------------------
    'asset_model_found' => 'Đã tìm thấy model tài sản :name',
    'asset_model_created' => 'Model tài sản :name đã được tạo thành công',
    'asset_model_updated' => 'Model tài sản :name đã được cập nhật thành công',
    'asset_model_deleted' => 'Model tài sản :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Depreciation messages
    // -----------------------------------------------------------------
    'depreciation_found' => 'Đã tìm thấy khấu hao :name',
    'depreciation_created' => 'Khấu hao :name đã được tạo thành công',
    'depreciation_updated' => 'Khấu hao :name đã được cập nhật thành công',
    'depreciation_deleted' => 'Khấu hao :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Group messages
    // -----------------------------------------------------------------
    'group_found' => 'Đã tìm thấy nhóm :name',
    'group_created' => 'Nhóm :name đã được tạo thành công',
    'group_updated' => 'Nhóm :name đã được cập nhật thành công',
    'group_deleted' => 'Nhóm :name đã được xóa thành công',

    // -----------------------------------------------------------------
    // Maintenance messages
    // -----------------------------------------------------------------
    'maintenance_created' => 'Bảo trì :name đã được tạo thành công',
    'maintenance_already_completed' => 'Bảo trì :name đã được hoàn thành vào ngày :completed_at',

    // -----------------------------------------------------------------
    // List messages
    // -----------------------------------------------------------------
    'list_assets' => 'Đã tìm thấy :total tài sản, trả về :count',
    'list_users' => 'Đã tìm thấy :total người dùng, trả về :count',
    'list_consumables' => 'Đã tìm thấy :total vật tư tiêu hao, trả về :count',
    'list_licenses' => 'Đã tìm thấy :total bản quyền, trả về :count',
    'list_companies' => 'Đã tìm thấy :total công ty, trả về :count',
    'list_categories' => 'Đã tìm thấy :total danh mục, trả về :count',
    'list_manufacturers' => 'Đã tìm thấy :total nhà sản xuất, trả về :count',
    'list_suppliers' => 'Đã tìm thấy :total nhà cung cấp, trả về :count',
    'list_status_labels' => 'Đã tìm thấy :total nhãn tình trạng, trả về :count',
    'list_locations' => 'Đã tìm thấy :total địa điểm, trả về :count',
    'list_asset_models' => 'Đã tìm thấy :total model tài sản, trả về :count',
    'list_depreciations' => 'Đã tìm thấy :total khấu hao, trả về :count',
    'list_groups' => 'Đã tìm thấy :total nhóm, trả về :count',
    'list_maintenances' => 'Đã tìm thấy :total bản ghi bảo trì, trả về :count',
    'list_activity' => 'Đã tìm thấy :total mục nhật ký hoạt động, trả về :count',
    'list_accessories' => 'Đã tìm thấy :total phụ kiện, trả về :count',
    'list_maintenance_types' => 'Đã tìm thấy :total loại bảo trì, trả về :count',
    'maintenance_type_created' => 'Loại bảo trì :name đã được tạo.',
    'find_similar_models_identifier_required' => 'Cung cấp model_id hoặc model_name để xác định AssetModel nguồn.',
    'find_similar_models_summary' => 'Đã chấm điểm :total ứng viên tương tự với :source, trả về :count hàng đầu.',

    // -----------------------------------------------------------------
    // Upload tools
    // -----------------------------------------------------------------
    'id_or_asset_tag_required' => 'Cần id hoặc asset_tag để xác định tài sản.',
    'upload_image_decode_failed' => 'Không thể giải mã image_base64 đã cung cấp. Hãy kiểm tra chuỗi có phải base64 hợp lệ không.',
    'upload_image_tempfile_failed' => 'Không thể lưu hình ảnh tải lên vào tệp tạm thời trên máy chủ.',
    'upload_image_save_failed' => 'Không thể đính kèm hình ảnh. Lý do: :error',
    'upload_image_success' => 'Đã đính kèm hình ảnh vào tài sản :asset_tag.',
    'list_asset_notes' => 'Đã tìm thấy :total ghi chú cho tài sản :asset_tag, trả về :count',
    'list_uploads' => 'Đã tìm thấy :total tệp đã tải lên cho :type, trả về :count',
    'list_history' => 'Đã tìm thấy :total mục lịch sử cho :type, trả về :count',

    // -----------------------------------------------------------------
    // Offboard user tool
    // -----------------------------------------------------------------
    'offboard_identifier_required' => 'Cung cấp username hoặc first_name cùng last_name để xác định người dùng cần offboard.',
    'offboard_ambiguous_user' => 'Có nhiều hơn một người dùng khớp với tên đã cung cấp. Hỏi quản trị viên người dùng nào cần offboard và gọi lại công cụ này với username của họ.',
    'offboard_dry_run_message' => 'Chỉ xem trước. Chưa có thay đổi nào được thực hiện. Gọi lại công cụ này với dry_run=false để thực thi.',
    'offboard_dry_run_summary' => 'Xem trước offboard cho :username: :assets tài sản, :accessories phụ kiện, :seats chỗ bản quyền sẽ được thu hồi.',
    'offboard_completed_message' => 'Offboard hoàn tất cho :username. Tài khoản người dùng đã bị xóa mềm.',
    'offboard_completed_summary' => 'Đã offboard :username: :assets tài sản, :accessories phụ kiện, :seats chỗ bản quyền đã được thu hồi, người dùng đã xóa mềm.',
    'offboard_failed' => 'Offboard thất bại, đã hoàn tác. Lý do: :failures',
    'offboard_cross_company_blocked' => 'Không thể offboard :username vì họ thuộc một hoặc nhiều công ty bạn không có quyền truy cập. Một quản trị cao cấp phải offboard người dùng này để tránh các bài giao việc bị mồ côi.',
    'fk_not_found' => 'Không tìm thấy bản ghi nào khớp với :field = ":value". Truyền tên chính xác, hoặc dùng biến thể :field\'s _id với ID số.',
    'fk_ambiguous' => 'Có nhiều hơn một bản ghi khớp với :field = ":value". Truyền :id_field số để phân biệt.',

    // -----------------------------------------------------------------
    // Transfer user assets tool
    // -----------------------------------------------------------------
    'transfer_identifier_required' => 'Cung cấp username hoặc first_name cùng last_name cho người dùng :side.',
    'transfer_user_not_found' => 'Không tìm thấy người dùng nào khớp với định danh đã cung cấp cho người dùng :side.',
    'transfer_ambiguous_user' => 'Có nhiều hơn một người dùng khớp với định danh :side. Hỏi quản trị viên người dùng nào cần dùng và gọi lại công cụ này với username của họ.',
    'transfer_same_user' => 'Người dùng nguồn và đích phải khác nhau.',
    'transfer_dry_run_message' => 'Chỉ xem trước. Chưa có thay đổi nào được thực hiện. Gọi lại công cụ này với dry_run=false để thực thi.',
    'transfer_dry_run_summary' => 'Xem trước chuyển giao từ :from đến :to: :assets tài sản, :accessories phụ kiện, :seats chỗ bản quyền sẽ được chuyển.',
    'transfer_completed_message' => 'Chuyển giao hoàn tất từ :from đến :to.',
    'transfer_completed_summary' => 'Đã chuyển giao từ :from đến :to: :assets tài sản, :accessories phụ kiện, :seats chỗ bản quyền đã được chuyển.',
    'transfer_failed' => 'Chuyển giao thất bại, đã hoàn tác. Lý do: :failures',

];
