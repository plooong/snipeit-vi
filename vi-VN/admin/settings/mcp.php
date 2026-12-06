<?php

return [
    'nav_label' => 'MCP',
    'approved_oauth_clients' => 'Client OAuth đã phê duyệt',
    'pending_oauth_clients' => 'Client OAuth đang chờ',
    'show_revoked_toggle_show' => 'Hiện đã thu hồi',
    'show_revoked_toggle_hide' => 'Ẩn đã thu hồi',

    // Settings page.
    'settings_title' => 'Model Context Protocol (MCP)',
    'settings_intro' => 'Các client OAuth tự đăng ký qua Dynamic Client Registration (DCR) sẽ vào hàng chờ bên dưới nếu URL chuyển hướng không phải địa chỉ loopback (<code>localhost</code>, <code>127.0.0.1</code>) hoặc scheme URI tin cậy. Client đang chờ không thể hoàn tất luồng OAuth cho đến khi bạn phê duyệt. Client do quản trị viên tạo và đăng ký tự động phê duyệt sẽ vào tab Đã phê duyệt ngay.',

    'trusted_schemes_label' => 'Scheme URI tùy chỉnh tin cậy',
    'trusted_schemes_help' => 'Một scheme mỗi dòng (ví dụ: <code>com.example.myapp</code>). Ứng dụng di động đăng ký với scheme trong danh sách này sẽ bỏ qua hàng chờ. Ứng dụng di động Snipe-IT chính thức luôn được tin cậy. Các dòng bắt đầu bằng # được coi là chú thích.',
    'trusted_domains_label' => 'Tiền tố domain chuyển hướng tin cậy',
    'trusted_domains_help' => 'Một tiền tố http(s) mỗi dòng (ví dụ: <code>https://client.example.com</code>). Bất kỳ URI chuyển hướng nào bắt đầu với một trong các tiền tố này sẽ bỏ qua hàng chờ. Loopback (localhost, 127.0.0.1, [::1]) luôn được tin cậy. Các dòng bắt đầu bằng # được coi là chú thích.',
    'trusted_lists_saved' => 'Danh sách tin cậy đã được lưu.',

    // Pending queue.
    'pending_header' => 'Client OAuth đang chờ',
    'pending_empty' => 'Không có client OAuth nào đang chờ phê duyệt.',
    'pending_col_name' => 'Tên client',
    'pending_col_redirect' => 'URI chuyển hướng',
    'pending_col_registered_ip' => 'IP đăng ký',
    'pending_col_registered_at' => 'Đã đăng ký',
    'pending_col_actions' => 'Thao tác',
    'pending_action_approve' => 'Phê duyệt',
    'pending_action_reject' => 'Từ chối',
    'pending_action_reject_reason_placeholder' => 'Lý do từ chối (tùy chọn)',

    'approved_success' => 'Client OAuth đã được phê duyệt.',
    'rejected_success' => 'Client OAuth đã bị từ chối.',
    'action_requires_superuser' => 'Chỉ siêu quản trị mới có thể phê duyệt hoặc từ chối client OAuth.',
    'client_not_found' => 'Không tìm thấy client OAuth đó.',

    // Reject modal.
    'reject_modal_title' => 'Từ chối client OAuth',
    'reject_modal_intro' => 'Từ chối client sẽ chặn nó hoàn thành bất kỳ luồng OAuth nào trong tương lai. Nếu client được đăng ký bởi người hợp lệ, hãy thêm lý do từ chối để họ biết tại sao.',
    'reject_modal_reason_label' => 'Lý do (tùy chọn)',

    // End-user-facing messages when a pending/rejected client's
    // authorize link is opened or token exchange is attempted.
    'client_not_approved_title' => 'Client OAuth chưa được phê duyệt',
    'client_not_approved_name' => 'Tên client:',
    'client_not_approved_redirect' => 'URI chuyển hướng:',
    'client_pending_message' => 'Client OAuth này đang chờ phê duyệt của quản trị viên. Liên hệ quản trị viên Snipe-IT nếu bạn mong đợi ứng dụng này được phê duyệt.',
    'client_rejected_message' => 'Client OAuth này đã bị quản trị viên từ chối và không thể dùng nữa.',

    // MCP consent screen callout + REST API rejection message.
    'consent_redirect_warning' => 'Sau khi ủy quyền, bạn sẽ được chuyển hướng đến địa chỉ này. Nếu bạn không nhận ra địa chỉ đó, ĐỪNG tiếp tục.',
    'rest_api_rejects_mcp_only_token' => 'Token OAuth này chỉ có phạm vi dùng cho MCP và không thể dùng với REST API.',

    // AlertMenu entry.
    'alert_menu_pending_count_one' => ':count client OAuth đang chờ phê duyệt của bạn',
    'alert_menu_pending_count_many' => ':count client OAuth đang chờ phê duyệt của bạn',

    'dashboard_tile_label' => 'Client OAuth đang chờ',

    // Email notification fired to active superusers when a new DCR-
    // registered client lands in the pending queue.
    'notify_pending_subject' => 'Một client OAuth mới đang chờ phê duyệt của bạn',
    'notify_pending_greeting' => 'Xin chào,',
    'notify_pending_intro' => 'Một client OAuth mới đã tự đăng ký và đang chờ xem xét trước khi có thể hoàn tất luồng OAuth.',
    'notify_pending_client_name' => 'Tên client:',
    'notify_pending_redirect' => 'URI chuyển hướng:',
    'notify_pending_ip' => 'Đăng ký từ IP:',
    'notify_pending_action' => 'Xem xét client đang chờ',
    'notify_pending_outro' => 'Nếu bạn không nhận ra client này, hãy từ chối nó trong bảng điều khiển quản trị.',

    // Email notification fired to other superusers when a peer has
    // just approved or rejected a pending client.
    'notify_action_approved_subject' => 'Một client OAuth đã được phê duyệt',
    'notify_action_rejected_subject' => 'Một client OAuth đã bị từ chối',
    'notify_action_greeting' => 'Xin chào,',
    'notify_action_approved_intro' => ':actor đã phê duyệt một client OAuth đang chờ.',
    'notify_action_rejected_intro' => ':actor đã từ chối một client OAuth đang chờ.',
    'notify_action_client_name' => 'Tên client:',
    'notify_action_redirect' => 'URI chuyển hướng:',
    'notify_action_reason' => 'Lý do:',
    'notify_action_action' => 'Xem xét client OAuth',
];
