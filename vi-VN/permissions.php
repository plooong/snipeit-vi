<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    | The following language lines are used in the user permissions system.
    | Each permission has a 'name' and a 'note' that describes
    | the permission in detail.
    |
    | DO NOT edit the keys (left-hand side) of each permission as these are
    | used throughout the system for translations.
    |---------------------------------------------------------------------------
    */

    'superuser' => [
        'name' => 'Siêu quản trị',
        'note' => 'Xác định xem người dùng có toàn quyền truy cập vào tất cả các khía cạnh của quản trị hay không. Cài đặt này ghi đè TẤT CẢ các quyền cụ thể và hạn chế hơn trong toàn hệ thống.',
    ],
    'admin' => [
        'name' => 'Truy cập quản trị',
        'note' => 'Xác định xem người dùng có quyền truy cập vào hầu hết các khía cạnh của hệ thống NGOẠI TRỪ Cài đặt quản trị hệ thống. Những người dùng này có thể quản lý người dùng, địa điểm, danh mục, v.v., nhưng BỊ GIỚI HẠN bởi Hỗ trợ nhiều công ty đầy đủ nếu được bật.',
    ],

    'import' => [
        'name' => 'Nhập CSV',
        'note' => 'Điều này cho phép người dùng nhập dữ liệu ngay cả khi quyền truy cập vào người dùng, tài sản, v.v. bị từ chối ở nơi khác.',
    ],

    'reports' => [
        'name' => 'Truy cập báo cáo',
        'note' => 'Xác định xem người dùng có quyền truy cập vào phần Báo cáo của ứng dụng hay không.',
    ],

    'assets' => [
        'name' => 'Tài sản',
        'note' => 'Cấp quyền truy cập vào phần Tài sản của ứng dụng.',
    ],

    'assetsview' => [
        'name' => 'Xem tài sản',
        'note' => 'Lưu ý rằng người dùng với quyền này cũng có thể xem (không sửa đổi hoặc xóa) các tệp được tải lên model tài sản. Điều này giúp dễ dàng chia sẻ tài liệu chung như hướng dẫn sử dụng qua nhiều tài sản mà không phải tải lên từng tài sản, và tránh phải cấp quyền sửa đổi tệp tài sản cho người dùng. Người dùng với quyền này cũng có thể xem lịch sử chỉnh sửa và thu hồi.',
    ],

    'assetscreate' => [
        'name' => 'Tạo tài sản mới',
    ],

    'assetsedit' => [
        'name' => 'Chỉnh sửa tài sản',
    ],

    'assetsdelete' => [
        'name' => 'Xóa tài sản',
    ],

    'assetscheckin' => [
        'name' => 'Thu hồi',
        'note' => 'Thu hồi tài sản đang được cấp phát trở lại vào kho.',
    ],

    'assetscheckout' => [
        'name' => 'Cấp phát',
        'note' => 'Gán tài sản trong kho bằng cách cấp phát chúng.',
    ],

    'assetsaudit' => [
        'name' => 'Kiểm kê tài sản',
        'note' => 'Cho phép người dùng đánh dấu tài sản đã được kiểm kê vật lý.',
    ],

    'assetsviewrequestable' => [
        'name' => 'Xem mục có thể yêu cầu',
        'note' => 'Cho phép người dùng xem các mục được đánh dấu là có thể yêu cầu.',
    ],

    'assetsviewencrypted-custom-fields' => [
        'name' => 'Xem trường tùy chỉnh được mã hóa',
        'note' => 'Cho phép người dùng xem và sửa đổi các trường tùy chỉnh được mã hóa trên tài sản.',
    ],

    'accessories' => [
        'name' => 'Phụ kiện',
        'note' => 'Cấp quyền truy cập vào phần Phụ kiện của ứng dụng.',
    ],

    'accessoriesview' => [
        'name' => 'Xem phụ kiện',
    ],
    'accessoriescreate' => [
        'name' => 'Tạo phụ kiện mới',
    ],
    'accessoriesedit' => [
        'name' => 'Chỉnh sửa phụ kiện',
    ],
    'accessoriesdelete' => [
        'name' => 'Xóa phụ kiện',
    ],
    'accessoriescheckout' => [
        'name' => 'Cấp phát phụ kiện',
        'note' => 'Gán phụ kiện trong kho bằng cách cấp phát chúng.',
    ],
    'accessoriescheckin' => [
        'name' => 'Thu hồi phụ kiện',
        'note' => 'Thu hồi phụ kiện đang được cấp phát trở lại vào kho.',
    ],
    'accessoriesfiles' => [
        'name' => 'Quản lý tệp phụ kiện',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến phụ kiện. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'assetsfiles' => [
        'name' => 'Quản lý tệp tài sản',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến tài sản. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'usersfiles' => [
        'name' => 'Quản lý tệp người dùng',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến người dùng. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'modelsfiles' => [
        'name' => 'Quản lý tệp model',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến model tài sản trên màn hình xem model và xem tài sản. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'departmentsfiles' => [
        'name' => 'Quản lý tệp phòng ban',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến phòng ban. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'suppliersfiles' => [
        'name' => 'Quản lý tệp nhà cung cấp',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến nhà cung cấp. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'locationsfiles' => [
        'name' => 'Quản lý tệp địa điểm',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến địa điểm. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'companiesfiles' => [
        'name' => 'Quản lý tệp công ty',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến công ty. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'consumablesfiles' => [
        'name' => 'Quản lý tệp vật tư phụ',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến vật tư phụ. (Chỉ có ý nghĩa khi có quyền xem trở lên.)',
    ],

    'consumables' => [
        'name' => 'Vật tư phụ',
        'note' => 'Cấp quyền truy cập vào phần Vật tư phụ của ứng dụng.',
    ],
    'consumablesview' => [
        'name' => 'Xem vật tư phụ',
    ],
    'consumablescreate' => [
        'name' => 'Tạo vật tư phụ mới',
    ],
    'consumablesedit' => [
        'name' => 'Chỉnh sửa vật tư phụ',
    ],
    'consumablesdelete' => [
        'name' => 'Xóa vật tư phụ',
    ],
    'consumablescheckout' => [
        'name' => 'Cấp phát vật tư phụ',
        'note' => 'Gán vật tư phụ trong kho bằng cách cấp phát chúng.',
    ],

    'licenses' => [
        'name' => 'Bản quyền',
        'note' => 'Cấp quyền truy cập vào phần Bản quyền của ứng dụng.',
    ],
    'licensesview' => [
        'name' => 'Xem bản quyền',
    ],
    'licensescreate' => [
        'name' => 'Tạo bản quyền mới',
    ],
    'licensesedit' => [
        'name' => 'Chỉnh sửa bản quyền',
    ],
    'licensesdelete' => [
        'name' => 'Xóa bản quyền',
    ],
    'licensescheckout' => [
        'name' => 'Gán bản quyền',
        'note' => 'Cho phép người dùng gán bản quyền cho tài sản hoặc người dùng.',
    ],
    'licensescheckin' => [
        'name' => 'Hủy gán bản quyền',
        'note' => 'Cho phép người dùng hủy gán bản quyền khỏi tài sản hoặc người dùng.',
    ],
    'licensesfiles' => [
        'name' => 'Quản lý tệp bản quyền',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến bản quyền.',
    ],
    'componentsfiles' => [
        'name' => 'Quản lý tệp linh kiện',
        'note' => 'Cho phép người dùng tải lên, tải xuống và xóa tệp liên quan đến linh kiện.',
    ],

    'licenseskeys' => [
        'name' => 'Quản lý khóa bản quyền',
        'note' => 'Cho phép người dùng xem khóa sản phẩm liên quan đến bản quyền.',
    ],
    'components' => [
        'name' => 'Các thành phần',
        'note' => 'Cấp quyền truy cập vào phần Linh kiện của ứng dụng.',
    ],
    'componentsview' => [
        'name' => 'Xem linh kiện',
    ],
    'componentscreate' => [
        'name' => 'Tạo linh kiện mới',
    ],
    'componentsedit' => [
        'name' => 'Chỉnh sửa linh kiện',
    ],
    'componentsdelete' => [
        'name' => 'Xóa linh kiện',
    ],

    'componentscheckout' => [
        'name' => 'Cấp phát linh kiện',
        'note' => 'Gán linh kiện trong kho bằng cách cấp phát chúng.',
    ],
    'componentscheckin' => [
        'name' => 'Thu hồi linh kiện',
        'note' => 'Thu hồi linh kiện đang được cấp phát trở lại vào kho.',
    ],
    'kits' => [
        'name' => 'Bộ dụng cụ đã tạo sẵn',
        'note' => 'Cấp quyền truy cập vào phần Bộ dụng cụ đã tạo sẵn của ứng dụng.',
    ],
    'kitsview' => [
        'name' => 'Xem bộ dụng cụ đã tạo sẵn',
    ],
    'kitscreate' => [
        'name' => 'Tạo bộ dụng cụ đã tạo sẵn mới',
    ],
    'kitsedit' => [
        'name' => 'Chỉnh sửa bộ dụng cụ đã tạo sẵn',
    ],
    'kitsdelete' => [
        'name' => 'Xóa bộ dụng cụ đã tạo sẵn',
    ],
    'users' => [
        'name' => 'Người dùng',
        'note' => 'Cấp quyền truy cập vào phần Người dùng của ứng dụng.',
    ],
    'usersview' => [
        'name' => 'Xem Người dùng',
        'note' => 'Người dùng với quyền này cũng có thể xem lịch sử chỉnh sửa và thu hồi. Quyền truy cập tệp được tải lên cho người dùng được kiểm soát riêng bởi quyền Quản lý tệp người dùng.',
    ],
    'userscreate' => [
        'name' => 'Tạo người dùng mới',
    ],
    'usersedit' => [
        'name' => 'Chỉnh sửa người dùng',
    ],
    'usersdelete' => [
        'name' => 'Xóa người dùng',
    ],
    'models' => [
        'name' => 'Models',
        'note' => 'Cấp quyền truy cập vào phần Models của ứng dụng.',
    ],
    'modelsview' => [
        'name' => 'Xem model',
    ],

    'modelscreate' => [
        'name' => 'Tạo model mới',
    ],
    'modelsedit' => [
        'name' => 'Chỉnh sửa model',
    ],
    'modelsdelete' => [
        'name' => 'Xóa model',
    ],
    'categories' => [
        'name' => 'Danh mục',
        'note' => 'Cấp quyền truy cập vào phần Danh mục của ứng dụng.',
    ],
    'categoriesview' => [
        'name' => 'Xem danh mục',
    ],
    'categoriescreate' => [
        'name' => 'Tạo danh mục mới',
    ],
    'categoriesedit' => [
        'name' => 'Chỉnh sửa danh mục',
    ],
    'categoriesdelete' => [
        'name' => 'Xóa danh mục',
    ],
    'departments' => [
        'name' => 'Phòng ban',
        'note' => 'Cấp quyền truy cập vào phần Phòng ban của ứng dụng.',
    ],
    'departmentsview' => [
        'name' => 'Xem phòng ban',
    ],
    'departmentscreate' => [
        'name' => 'Tạo phòng ban mới',
    ],
    'departmentsedit' => [
        'name' => 'Chỉnh sửa phòng ban',
    ],
    'departmentsdelete' => [
        'name' => 'Xóa phòng ban',
    ],
    'locations' => [
        'name' => 'Địa phương',
        'note' => 'Cấp quyền truy cập vào phần Địa điểm của ứng dụng.',
    ],
    'locationsview' => [
        'name' => 'Xem địa điểm',
    ],
    'locationscreate' => [
        'name' => 'Tạo địa điểm mới',
    ],
    'locationsedit' => [
        'name' => 'Chỉnh sửa địa điểm',
    ],
    'locationsdelete' => [
        'name' => 'Xóa địa điểm',
    ],
    'status-labels' => [
        'name' => 'Nhãn tình trạng',
        'note' => 'Cấp quyền truy cập vào phần Nhãn tình trạng của ứng dụng được sử dụng bởi Tài sản.',
    ],
    'statuslabelsview' => [
        'name' => 'Xem nhãn tình trạng',
    ],
    'statuslabelscreate' => [
        'name' => 'Tạo nhãn tình trạng mới',
    ],
    'statuslabelsedit' => [
        'name' => 'Chỉnh sửa nhãn tình trạng',
    ],
    'statuslabelsdelete' => [
        'name' => 'Xóa nhãn tình trạng',
    ],
    'custom-fields' => [
        'name' => 'Trường tùy chỉnh',
        'note' => 'Cấp quyền truy cập vào phần Trường tùy chỉnh của ứng dụng được sử dụng bởi Tài sản.',
    ],
    'customfieldsview' => [
        'name' => 'Xem trường tùy chỉnh',
    ],
    'customfieldscreate' => [
        'name' => 'Tạo trường tùy chỉnh mới',
    ],
    'customfieldsedit' => [
        'name' => 'Chỉnh sửa trường tùy chỉnh',
    ],
    'customfieldsdelete' => [
        'name' => 'Xóa trường tùy chỉnh',
    ],
    'suppliers' => [
        'name' => 'Nhà cung cấp',
        'note' => 'Cấp quyền truy cập vào phần Nhà cung cấp của ứng dụng.',
    ],
    'suppliersview' => [
        'name' => 'Xem nhà cung cấp',
    ],
    'supplierscreate' => [
        'name' => 'Tạo nhà cung cấp mới',
    ],
    'suppliersedit' => [
        'name' => 'Chỉnh sửa nhà cung cấp',
    ],
    'suppliersdelete' => [
        'name' => 'Xóa nhà cung cấp',
    ],
    'manufacturers' => [
        'name' => 'Nhà sản xuất',
        'note' => 'Cấp quyền truy cập vào phần Nhà sản xuất của ứng dụng.',
    ],
    'manufacturersview' => [
        'name' => 'Xem nhà sản xuất',
    ],
    'manufacturerscreate' => [
        'name' => 'Tạo nhà sản xuất mới',
    ],
    'manufacturersedit' => [
        'name' => 'Chỉnh sửa nhà sản xuất',
    ],
    'manufacturersdelete' => [
        'name' => 'Xóa nhà sản xuất',
    ],
    'companies' => [
        'name' => 'Các công ty',
        'note' => 'Cấp quyền truy cập vào phần Công ty của ứng dụng.',
    ],
    'companiesview' => [
        'name' => 'Xem công ty',
    ],
    'companiescreate' => [
        'name' => 'Tạo công ty mới',
    ],
    'companiesedit' => [
        'name' => 'Chỉnh sửa công ty',
    ],
    'companiesdelete' => [
        'name' => 'Xóa công ty',
    ],
    'user-self-accounts' => [
        'name' => 'Tài khoản cá nhân người dùng',
        'note' => 'Cho phép người dùng không phải quản trị viên quản lý một số khía cạnh nhất định trong tài khoản người dùng của chính họ.',
    ],
    'selftwo-factor' => [
        'name' => 'Quản lý xác thực hai yếu tố',
        'note' => 'Cho phép người dùng bật, tắt và quản lý xác thực hai yếu tố cho tài khoản của chính họ.',
    ],
    'selfapi' => [
        'name' => 'Quản lý API Token',
        'note' => 'Cho phép người dùng tạo, xem và thu hồi API token của chính họ. Token người dùng sẽ có cùng quyền với người dùng đã tạo chúng.',
    ],
    'selfedit-location' => [
        'name' => 'Chỉnh sửa địa điểm',
        'note' => 'Cho phép người dùng chỉnh sửa địa điểm liên kết với tài khoản người dùng của chính họ.',
    ],
    'selfcheckout-assets' => [
        'name' => 'Tự cấp phát tài sản',
        'note' => 'Cho phép người dùng cấp phát tài sản cho chính họ mà không cần sự can thiệp của quản trị viên.',
    ],
    'selfview-purchase-cost' => [
        'name' => 'Xem chi phí mua hàng',
        'note' => 'Cho phép người dùng xem chi phí mua hàng của các mục trong chế độ xem tài khoản của họ.',
    ],

    'depreciations' => [
        'name' => 'Quản lý khấu hao',
        'note' => 'Cho phép người dùng quản lý và xem chi tiết khấu hao tài sản.',
    ],
    'depreciationsview' => [
        'name' => 'Xem chi tiết khấu hao',
    ],
    'depreciationsedit' => [
        'name' => 'Chỉnh sửa cài đặt khấu hao',
    ],
    'depreciationsdelete' => [
        'name' => 'Xóa hồ sơ khấu hao',
    ],
    'depreciationscreate' => [
        'name' => 'Tạo hồ sơ khấu hao',
    ],

    'grant_all' => 'Cấp tất cả quyền cho :area',
    'deny_all' => 'Từ chối tất cả quyền cho :area',
    'inherit_all' => 'Kế thừa tất cả quyền cho :area từ nhóm quyền',
    'grant' => 'Cấp quyền cho :area',
    'deny' => 'Từ chối quyền cho :area',
    'inherit' => 'Kế thừa quyền cho :area từ nhóm quyền',
    'use_groups' => 'Chúng tôi đặc biệt khuyến nghị sử dụng Nhóm quyền thay vì gán quyền riêng lẻ để dễ quản lý hơn.',

];
