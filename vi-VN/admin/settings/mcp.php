<?php

return [
    'nav_label' => 'MCP',
    'approved_oauth_clients' => 'OAuth Client đã được phê duyệt',
    'pending_oauth_clients' => 'OAuth Client đang chờ phê duyệt',
    'show_revoked_toggle_show' => 'Hiện đã thu hồi',
    'show_revoked_toggle_hide' => 'Ẩn đã thu hồi',

    // Settings page.
    'settings_title' => 'Model Context Protocol (MCP)',
    'settings_intro' => 'Các OAuth client tự đăng ký qua Dynamic Client Registration (DCR) sẽ vào hàng chờ phê duyệt bên dưới nếu URL chuyển hướng của chúng không phải là địa chỉ loopback (<code>localhost</code>, <code>127.0.0.1</code>) hoặc lược đồ URI đáng tin cậy. Client đang chờ không thể hoàn tất luồng OAuth cho đến khi được phê duyệt. Client do quản trị viên tạo và đăng ký tự động phê duyệt sẽ vào thẳng tab Đã phê duyệt.',

    'trusted_schemes_label' => 'Lược đồ URI tùy chỉnh đáng tin cậy',
    'trusted_schemes_help' => 'Một lược đồ mỗi dòng (ví dụ: <code>com.example.myapp</code>). Ứng dụng di động đăng ký với lược đồ trong danh sách này sẽ bỏ qua hàng chờ. Ứng dụng di động Snipe-IT chính thức luôn được tin cậy. Dòng bắt đầu bằng # được coi là chú thích.',
    'trusted_domains_label' => 'Tiền tố miền chuyển hướng đáng tin cậy',
    'trusted_domains_help' => 'Một tiền tố http(s) mỗi dòng (ví dụ: <code>https://client.example.com</code>). Bất kỳ URI chuyển hướng nào bắt đầu bằng một trong các tiền tố này sẽ bỏ qua hàng chờ. Loopback (localhost, 127.0.0.1, [::1]) luôn được tin cậy. Dòng bắt đầu bằng # được coi là chú thích.',
    'trusted_lists_saved' => 'Danh sách đáng tin cậy đã được lưu.',

    // Pending queue.
    'pending_header' => 'OAuth Client đang chờ phê duyệt',
    'pending_empty' => 'Không có OAuth client nào đang chờ phê duyệt.',
    'pending_col_name' => 'Tên client',
    'pending_col_redirect' => 'URI chuyển hướng',
    'pending_col_registered_ip' => 'IP đăng ký',
    'pending_col_registered_at' => 'Thời gian đăng ký',
    'pending_col_actions' => 'Thao tác',
    'pending_action_approve' => 'Phê duyệt',
    'pending_action_reject' => 'Từ chối',
    'pending_action_reject_reason_placeholder' => 'Lý do từ chối (tùy chọn)',

    'approved_success' => 'OAuth client đã được phê duyệt.',
    'rejected_success' => 'OAuth client đã bị từ chối.',
    'action_requires_superuser' => 'Chỉ quản trị cao cấp mới có thể phê duyệt hoặc từ chối OAuth client.',
    'client_not_found' => 'Không tìm thấy OAuth client đó.',

    // Reject modal.
    'reject_modal_title' => 'Từ chối OAuth Client',
    'reject_modal_intro' => 'Từ chối client sẽ chặn nó hoàn tất bất kỳ luồng OAuth nào trong tương lai. Nếu client được đăng ký bởi người dùng hợp lệ, hãy thêm lý do từ chối để họ biết tại sao.',
    'reject_modal_reason_label' => 'Lý do (tùy chọn)',

    // End-user-facing messages when a pending/rejected client's
    // authorize link is opened or token exchange is attempted.
    'client_not_approved_title' => 'OAuth Client Chưa Được Phê Duyệt',
    'client_not_approved_name' => 'Tên client:',
    'client_not_approved_redirect' => 'URI chuyển hướng:',
    'client_pending_message' => 'OAuth client này đang chờ quản trị viên phê duyệt. Hãy liên hệ quản trị viên Snipe-IT của bạn nếu bạn kỳ vọng ứng dụng này đã được phê duyệt.',
    'client_rejected_message' => 'OAuth client này đã bị quản trị viên từ chối và không thể sử dụng nữa.',

    // MCP consent screen callout + REST API rejection message.
    'consent_redirect_warning' => 'Sau khi ủy quyền, bạn sẽ được chuyển hướng đến địa chỉ này. Nếu bạn không nhận ra địa chỉ đó, ĐỪNG tiếp tục.',
    'rest_api_rejects_mcp_only_token' => 'Token OAuth này chỉ có phạm vi cho MCP và không thể dùng với REST API.',

    // AlertMenu entry.
    'alert_menu_pending_count_one' => ':count OAuth client đang chờ phê duyệt của bạn',
    'alert_menu_pending_count_many' => ':count OAuth client đang chờ phê duyệt của bạn',

    'dashboard_tile_label' => 'OAuth Client đang chờ phê duyệt',

    // Email notification fired to active superusers when a new DCR-
    // registered client lands in the pending queue.
    'notify_pending_subject' => 'Có OAuth client mới đang chờ phê duyệt của bạn',
    'notify_pending_greeting' => 'Xin chào,',
    'notify_pending_intro' => 'Một OAuth client mới đã tự đăng ký và đang chờ bạn xem xét trước khi có thể hoàn tất luồng OAuth.',
    'notify_pending_client_name' => 'Tên client:',
    'notify_pending_redirect' => 'URI chuyển hướng:',
    'notify_pending_ip' => 'Đăng ký từ IP:',
    'notify_pending_action' => 'Xem client đang chờ',
    'notify_pending_outro' => 'Nếu bạn không nhận ra client này, hãy từ chối nó trong bảng quản trị.',

    // Email notification fired to other superusers when a peer has
    // just approved or rejected a pending client.
    'notify_action_approved_subject' => 'Một OAuth client đã được phê duyệt',
    'notify_action_rejected_subject' => 'Một OAuth client đã bị từ chối',
    'notify_action_greeting' => 'Xin chào,',
    'notify_action_approved_intro' => ':actor đã phê duyệt một OAuth client đang chờ.',
    'notify_action_rejected_intro' => ':actor đã từ chối một OAuth client đang chờ.',
    'notify_action_client_name' => 'Tên client:',
    'notify_action_redirect' => 'URI chuyển hướng:',
    'notify_action_reason' => 'Lý do:',
    'notify_action_action' => 'Xem OAuth client',
];
