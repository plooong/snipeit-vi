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
        'name' => 'Quản trị cao cấp',
        'note' => 'Xác định xem người dùng có quyền truy cập đầy đủ vào tất cả khía cạnh của hệ thống quản trị hay không. Cài đặt này ghi đè TẤT CẢ các quyền cụ thể và hạn chế hơn trong toàn hệ thống.',
    ],
    'admin' => [
        'name' => 'Quyền truy cập Quản trị',
        'note' => 'Xác định xem người dùng có quyền truy cập vào hầu hết các khía cạnh của hệ thống NGOẠI TRỪ Cài đặt Quản trị Hệ thống hay không. Người dùng này có thể quản lý người dùng, địa điểm, danh mục, v.v., nhưng BỊ ràng buộc bởi Hỗ trợ Nhiều Công ty Đầy đủ nếu được bật.',
    ],

    'import' => [
        'name' => 'Nhập CSV',
        'note' => 'Cho phép người dùng nhập dữ liệu ngay cả khi quyền truy cập vào người dùng, tài sản, v.v. bị từ chối ở nơi khác.',
    ],

    'reports' => [
        'name' => 'Quyền truy cập Báo cáo',
        'note' => 'Xác định xem người dùng có quyền truy cập vào phần Báo cáo của ứng dụng hay không.',
    ],

    'assets' => [
        'name' => 'Tài sản',
        'note' => 'Grants access to the Assets section of the application. ',
    ],

    'assetsview' => [
        'name' => 'Xem tài sản',
        'note' => 'Người dùng có quyền này cũng có thể xem (không chỉnh sửa hoặc xóa) các tệp tải lên cho model tài sản. Điều này giúp dễ dàng chia sẻ tài liệu chung như hướng dẫn sử dụng mà không cần tải lên riêng lẻ. Người dùng cũng có thể xem lịch sử chỉnh sửa và thu hồi.',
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
        'note' => 'Thu hồi tài sản đang được cấp phát về kho.',
    ],

    'assetscheckout' => [
        'name' => 'Cấp phát',
        'note' => 'Cấp phát tài sản trong kho cho người dùng.',
    ],

    'assetsaudit' => [
        'name' => 'Kiểm kê tài sản',
        'note' => 'Cho phép người dùng đánh dấu tài sản đã được kiểm kê vật lý.',
    ],

    'assetsviewrequestable' => [
        'name' => 'Xem thiết bị có thể yêu cầu',
        'note' => 'Cho phép người dùng xem các thiết bị được đánh dấu là có thể yêu cầu.',
    ],

    'assetsviewencrypted-custom-fields' => [
        'name' => 'Xem trường tùy chỉnh được mã hóa',
        'note' => 'Cho phép người dùng xem và chỉnh sửa các trường tùy chỉnh được mã hóa trên tài sản.',
    ],

    'accessories' => [
        'name' => 'Phụ kiện',
        'note' => 'Grants access to the Accessories section of the application.',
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
        'note' => 'Cấp phát phụ kiện trong kho cho người dùng.',
    ],
    'accessoriescheckin' => [
        'name' => 'Thu hồi phụ kiện',
        'note' => 'Thu hồi phụ kiện đang được cấp phát về kho.',
    ],
    'accessoriesfiles' => [
        'name' => 'Quản lý tệp phụ kiện',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến phụ kiện.',
    ],

    'assetsfiles' => [
        'name' => 'Quản lý tệp tài sản',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến tài sản.',
    ],

    'usersfiles' => [
        'name' => 'Quản lý tệp người dùng',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến người dùng.',
    ],

    'modelsfiles' => [
        'name' => 'Quản lý tệp model',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến model tài sản.',
    ],

    'departmentsfiles' => [
        'name' => 'Quản lý tệp bộ phận',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến bộ phận.',
    ],

    'suppliersfiles' => [
        'name' => 'Quản lý tệp nhà cung cấp',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến nhà cung cấp.',
    ],

    'locationsfiles' => [
        'name' => 'Quản lý tệp địa điểm',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến địa điểm.',
    ],

    'companiesfiles' => [
        'name' => 'Quản lý tệp công ty',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến công ty.',
    ],

    'consumablesfiles' => [
        'name' => 'Quản lý tệp vật tư tiêu hao',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến vật tư tiêu hao.',
    ],

    'consumables' => [
        'name' => 'Vật tư phụ',
        'note' => 'Grants access to the Consumables section of the application.',
    ],
    'consumablesview' => [
        'name' => 'Xem vật tư tiêu hao',
    ],
    'consumablescreate' => [
        'name' => 'Tạo vật tư tiêu hao mới',
    ],
    'consumablesedit' => [
        'name' => 'Chỉnh sửa vật tư tiêu hao',
    ],
    'consumablesdelete' => [
        'name' => 'Xóa vật tư tiêu hao',
    ],
    'consumablescheckout' => [
        'name' => 'Cấp phát vật tư tiêu hao',
        'note' => 'Cấp phát vật tư tiêu hao trong kho cho người dùng.',
    ],

    'licenses' => [
        'name' => 'Bản quyền',
        'note' => 'Grants access to the Licenses section of the application.',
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
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến bản quyền.',
    ],
    'componentsfiles' => [
        'name' => 'Quản lý tệp linh kiện',
        'note' => 'Cho phép người dùng tải lên, tải về và xóa tệp liên quan đến linh kiện.',
    ],

    'licenseskeys' => [
        'name' => 'Quản lý khóa bản quyền',
        'note' => 'Cho phép người dùng xem khóa sản phẩm liên quan đến bản quyền.',
    ],
    'components' => [
        'name' => 'Các thành phần',
        'note' => 'Grants access to the Components section of the application.',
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
        'note' => 'Cấp phát linh kiện trong kho.',
    ],
    'componentscheckin' => [
        'name' => 'Thu hồi linh kiện',
        'note' => 'Thu hồi linh kiện đang được cấp phát về kho.',
    ],
    'kits' => [
        'name' => 'Bộ dụng cụ đã tạo sẵn',
        'note' => 'Grants access to the Predefined Kits section of the application.',
    ],
    'kitsview' => [
        'name' => 'Xem bộ kit đã tạo sẵn',
    ],
    'kitscreate' => [
        'name' => 'Tạo bộ kit đã tạo sẵn mới',
    ],
    'kitsedit' => [
        'name' => 'Chỉnh sửa bộ kit đã tạo sẵn',
    ],
    'kitsdelete' => [
        'name' => 'Xóa bộ kit đã tạo sẵn',
    ],
    'users' => [
        'name' => 'Người dùng',
        'note' => 'Grants access to the Users section of the application.',
    ],
    'usersview' => [
        'name' => 'Xem Người dùng',
        'note' => 'Users with this permission will also be able to view edit and checkin history. Access to files uploaded to a user is gated separately by the Manage User Files permission.',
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
        'name' => 'Model',
        'note' => 'Cấp quyền truy cập vào phần Model của ứng dụng.',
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
        'note' => 'Grants access to the Categories section of the application.',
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
        'note' => 'Grants access to the Departments section of the application.',
    ],
    'departmentsview' => [
        'name' => 'Xem bộ phận',
    ],
    'departmentscreate' => [
        'name' => 'Tạo bộ phận mới',
    ],
    'departmentsedit' => [
        'name' => 'Chỉnh sửa bộ phận',
    ],
    'departmentsdelete' => [
        'name' => 'Xóa bộ phận',
    ],
    'locations' => [
        'name' => 'Địa phương',
        'note' => 'Grants access to the Locations section of the application.',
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
        'note' => 'Cấp quyền truy cập vào phần Nhãn tình trạng được sử dụng bởi Tài sản.',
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
        'note' => 'Cấp quyền truy cập vào phần Trường tùy chỉnh được sử dụng bởi Tài sản.',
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
        'note' => 'Grants access to the Suppliers section of the application.',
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
        'note' => 'Grants access to the Manufacturers section of the application.',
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
        'note' => 'Grants access to the Companies section of the application.',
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
        'name' => 'Tài khoản tự quản',
        'note' => 'Cấp cho người dùng không phải quản trị viên khả năng quản lý một số khía cạnh nhất định trong tài khoản của chính họ.',
    ],
    'selftwo-factor' => [
        'name' => 'Quản lý xác thực hai yếu tố',
        'note' => 'Cho phép người dùng bật, tắt và quản lý xác thực hai yếu tố cho tài khoản của chính họ.',
    ],
    'selfapi' => [
        'name' => 'Quản lý mã API',
        'note' => 'Cho phép người dùng tạo, xem và thu hồi mã API của chính họ. Mã API sẽ có cùng quyền với người dùng tạo ra chúng.',
    ],
    'selfedit-location' => [
        'name' => 'Chỉnh sửa địa điểm',
        'note' => 'Cho phép người dùng chỉnh sửa địa điểm liên kết với tài khoản của chính họ.',
    ],
    'selfcheckout-assets' => [
        'name' => 'Tự cấp phát tài sản',
        'note' => 'Cho phép người dùng cấp phát tài sản cho chính mình mà không cần sự can thiệp của quản trị viên.',
    ],
    'selfview-purchase-cost' => [
        'name' => 'Xem chi phí mua hàng',
        'note' => 'Cho phép người dùng xem chi phí mua hàng của các thiết bị trong trang xem tài khoản của họ.',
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
        'name' => 'Xóa bản ghi khấu hao',
    ],
    'depreciationscreate' => [
        'name' => 'Tạo bản ghi khấu hao',
    ],

    'grant_all' => 'Cấp tất cả quyền cho :area',
    'deny_all' => 'Từ chối tất cả quyền cho :area',
    'inherit_all' => 'Kế thừa tất cả quyền cho :area từ nhóm quyền',
    'grant' => 'Cấp quyền cho :area',
    'deny' => 'Từ chối quyền cho :area',
    'inherit' => 'Kế thừa quyền cho :area từ nhóm quyền',
    'use_groups' => 'Chúng tôi khuyến nghị sử dụng Nhóm quyền thay vì gán quyền riêng lẻ để dễ quản lý hơn.',

];
