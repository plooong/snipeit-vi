<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | such as the size rules. Feel free to tweak each of these messages.
    |
    */

    'accepted' => 'Trường :attribute phải được chấp nhận.',
    'accepted_if' => 'Trường :attribute phải được chấp nhận khi :other là :value.',
    'active_url' => 'Trường :attribute phải là URL hợp lệ.',
    'after' => 'Trường :attribute phải là ngày sau :date.',
    'after_or_equal' => 'Trường :attribute phải là ngày sau hoặc bằng :date.',
    'alpha' => 'Trường :attribute chỉ được chứa chữ cái.',
    'alpha_dash' => 'Trường :attribute chỉ được chứa chữ cái, số, dấu gạch ngang và dấu gạch dưới.',
    'alpha_num' => 'Trường :attribute chỉ được chứa chữ cái và số.',
    'array' => 'Trường :attribute phải là một mảng.',
    'ascii' => 'Trường :attribute chỉ được chứa ký tự chữ số và ký hiệu một byte.',
    'before' => 'Trường :attribute phải là ngày trước :date.',
    'before_or_equal' => 'Trường :attribute phải là ngày trước hoặc bằng :date.',
    'between' => [
        'array' => 'Trường :attribute phải có từ :min đến :max mục.',
        'file' => 'Trường :attribute phải có kích thước từ :min đến :max kilobyte.',
        'numeric' => 'Trường :attribute phải nằm trong khoảng :min đến :max.',
        'string' => 'Trường :attribute phải có từ :min đến :max ký tự.',
    ],
    'valid_regex' => 'Biểu thức chính quy không hợp lệ.',
    'boolean' => 'Trường thuộc tính: phải là đúng hoặc sai.',
    'can' => 'Trường :attribute chứa giá trị không được phép.',
    'confirmed' => 'Xác nhận trường :attribute không khớp.',
    'contains' => 'Trường :attribute thiếu giá trị bắt buộc.',
    'current_password' => 'Mật khẩu không chính xác.',
    'date' => 'Trường :attribute phải là ngày hợp lệ.',
    'date_equals' => 'Trường :attribute phải là ngày bằng :date.',
    'date_format' => 'Trường :attribute phải khớp với định dạng :format.',
    'decimal' => 'Trường :attribute phải có :decimal chữ số thập phân.',
    'declined' => 'Trường :attribute phải bị từ chối.',
    'declined_if' => 'Trường :attribute phải bị từ chối khi :other là :value.',
    'different' => 'Trường :attribute và :other phải khác nhau.',
    'digits' => 'Trường :attribute phải có :digits chữ số.',
    'digits_between' => 'Trường :attribute phải có từ :min đến :max chữ số.',
    'dimensions' => 'Trường :attribute có kích thước ảnh không hợp lệ.',
    'distinct' => 'Trường thuộc tính: có một giá trị trùng lặp.',
    'doesnt_end_with' => 'Trường :attribute không được kết thúc bằng: :values.',
    'doesnt_start_with' => 'Trường :attribute không được bắt đầu bằng: :values.',
    'email' => 'Trường :attribute phải là địa chỉ email hợp lệ.',
    'ends_with' => 'Trường :attribute phải kết thúc bằng một trong: :values.',
    'enum' => ':attribute đã chọn không hợp lý.',
    'exists' => ':attribute đã chọn không phù hợp.',
    'extensions' => 'Trường :attribute phải có phần mở rộng: :values.',
    'file' => 'Trường :attribute phải là tệp.',
    'filled' => 'Trường: attribute phải có giá trị.',
    'gt' => [
        'array' => 'Trường :attribute phải có nhiều hơn :value mục.',
        'file' => 'Trường :attribute phải lớn hơn :value kilobyte.',
        'numeric' => 'Trường :attribute phải lớn hơn :value.',
        'string' => 'Trường :attribute phải có nhiều hơn :value ký tự.',
    ],
    'gte' => [
        'array' => 'Trường :attribute phải có :value mục hoặc nhiều hơn.',
        'file' => 'Trường :attribute phải lớn hơn hoặc bằng :value kilobyte.',
        'numeric' => 'Trường :attribute phải lớn hơn hoặc bằng :value.',
        'string' => 'Trường :attribute phải có :value ký tự hoặc nhiều hơn.',
    ],
    'hex_color' => 'Trường :attribute phải là màu thập lục phân hợp lệ.',
    'image' => 'Trường :attribute phải là ảnh.',
    'import_field_empty' => 'Giá trị của :fieldname không thể trống.',
    'in' => ':attribute đã lựa chọn không hợp lý.',
    'in_array' => 'Trường :attribute phải tồn tại trong :other.',
    'integer' => 'Trường :attribute phải là số nguyên.',
    'ip' => 'Trường :attribute phải là địa chỉ IP hợp lệ.',
    'ipv4' => 'Trường :attribute phải là địa chỉ IPv4 hợp lệ.',
    'ipv6' => 'Trường :attribute phải là địa chỉ IPv6 hợp lệ.',
    'json' => 'Trường :attribute phải là chuỗi JSON hợp lệ.',
    'list' => 'Trường :attribute phải là danh sách.',
    'lowercase' => 'Trường :attribute phải viết thường.',
    'lt' => [
        'array' => 'Trường :attribute phải có ít hơn :value mục.',
        'file' => 'Trường :attribute phải nhỏ hơn :value kilobyte.',
        'numeric' => 'Trường :attribute phải nhỏ hơn :value.',
        'string' => 'Trường :attribute phải có ít hơn :value ký tự.',
    ],
    'lte' => [
        'array' => 'Trường :attribute không được có nhiều hơn :value mục.',
        'file' => 'Trường :attribute phải nhỏ hơn hoặc bằng :value kilobyte.',
        'numeric' => 'Trường :attribute phải nhỏ hơn hoặc bằng :value.',
        'string' => 'Trường :attribute phải có :value ký tự hoặc ít hơn.',
    ],
    'mac_address' => 'Trường :attribute phải là địa chỉ MAC hợp lệ.',
    'max' => [
        'array' => 'Trường :attribute không được có nhiều hơn :max mục.',
        'file' => 'Trường :attribute không được lớn hơn :max kilobyte.',
        'numeric' => 'Trường :attribute không được lớn hơn :max.',
        'string' => 'Trường :attribute không được có nhiều hơn :max ký tự.',
    ],
    'max_digits' => 'Trường :attribute không được có nhiều hơn :max chữ số.',
    'mimes' => 'Trường :attribute phải là tệp loại: :values.',
    'mimetypes' => 'Trường :attribute phải là tệp loại: :values.',
    'min' => [
        'array' => 'Trường :attribute phải có ít nhất :min mục.',
        'file' => 'Trường :attribute phải có kích thước ít nhất :min kilobyte.',
        'numeric' => 'Trường :attribute phải ít nhất :min.',
        'string' => 'Trường :attribute phải có ít nhất :min ký tự.',
    ],
    'min_digits' => 'Trường :attribute phải có ít nhất :min chữ số.',
    'missing' => 'Trường :attribute phải vắng mặt.',
    'missing_if' => 'Trường :attribute phải vắng mặt khi :other là :value.',
    'missing_unless' => 'Trường :attribute phải vắng mặt trừ khi :other là :value.',
    'missing_with' => 'Trường :attribute phải vắng mặt khi :values có mặt.',
    'missing_with_all' => 'Trường :attribute phải vắng mặt khi :values có mặt.',
    'multiple_of' => 'Trường :attribute phải là bội số của :value.',
    'not_in' => ':attribute đã chọn không hợp lý.',
    'not_regex' => 'Định dạng trường :attribute không hợp lệ.',
    'numeric' => 'Trường :attribute phải là số.',
    'password' => [
        'letters' => 'Trường :attribute phải chứa ít nhất một chữ cái.',
        'mixed' => 'Trường :attribute phải chứa ít nhất một chữ hoa và một chữ thường.',
        'numbers' => 'Trường :attribute phải chứa ít nhất một chữ số.',
        'symbols' => 'Trường :attribute phải chứa ít nhất một ký tự đặc biệt.',
        'uncompromised' => ':attribute đã xuất hiện trong một vụ rò rỉ dữ liệu. Vui lòng chọn :attribute khác.',
    ],
    'percent' => 'The depreciation minimum must be between 0 and 100 when depreciation type is percentage.',

    'present' => 'Trường thuộc tính: phải có mặt.',
    'present_if' => 'Trường :attribute phải có mặt khi :other là :value.',
    'present_unless' => 'Trường :attribute phải có mặt trừ khi :other là :value.',
    'present_with' => 'Trường :attribute phải có mặt khi :values có mặt.',
    'present_with_all' => 'Trường :attribute phải có mặt khi :values có mặt.',
    'prohibited' => 'Trường :attribute bị cấm.',
    'prohibited_if' => 'Trường :attribute bị cấm khi :other là :value.',
    'prohibited_unless' => 'Trường :attribute bị cấm trừ khi :other nằm trong :values.',
    'prohibits' => 'Trường :attribute cấm :other tồn tại.',
    'regex' => 'Định dạng trường :attribute không hợp lệ.',
    'required' => 'Trường :attribute thì bắt buộc.',
    'required_array_keys' => 'Trường :attribute phải chứa các mục: :values.',
    'required_if' => 'Trường :attribute thì bắt buộc khi :other là :value.',
    'required_if_accepted' => 'Trường :attribute là bắt buộc khi :other được chấp nhận.',
    'required_if_declined' => 'Trường :attribute là bắt buộc khi :other bị từ chối.',
    'required_unless' => 'Trường :attribute là bắt buộc trừ khi :other nằm trong :values.',
    'required_with' => 'Trường :attribute thì bắt buộc khi :values có mặt.',
    'required_with_all' => 'Trường :attribute là bắt buộc khi :values có mặt.',
    'required_without' => 'Trường :attribute thì bắt buộc khi :values không có mặt.',
    'required_without_all' => 'Trường :attribute là bắt buộc khi không có :values nào có mặt.',
    'same' => 'Trường :attribute phải khớp với :other.',
    'size' => [
        'array' => 'Trường :attribute phải chứa :size mục.',
        'file' => 'Trường :attribute phải có kích thước :size kilobyte.',
        'numeric' => 'Trường :attribute phải là :size.',
        'string' => 'Trường :attribute phải có :size ký tự.',
    ],
    'starts_with' => 'Trường :attribute phải bắt đầu bằng một trong: :values.',
    'string' => 'Trường :attribute phải là chuỗi.',
    'two_column_unique_undeleted' => 'Trường :attribute phải duy nhất trong :table1 và :table2.',
    'unique_undeleted' => 'Thuộc tính: phải là duy nhất.',
    'non_circular' => 'Trường :attribute không được tạo tham chiếu vòng tròn.',
    'parent_must_be_top_level' => 'Trường :attribute đã chọn phải là mục cấp cao nhất. Chỉ cho phép một cấp lồng nhau.',
    'must_have_no_children' => 'Mục này đã có con, vì vậy không thể gán một mục cha cho nó.',
    'parent_within_scope' => 'Trường :attribute đã chọn nằm ngoài phạm vi được giao của bạn.',
    'not_array' => ':attribute không thể là mảng.',
    'disallow_same_pwd_as_user_fields' => 'Mật khẩu không thể giống với tên người dùng.',
    'letters' => 'Mật khẩu phải chứa ít nhất một chữ cái.',
    'numbers' => 'Mật khẩu phải chứa ít nhất một chữ số.',
    'case_diff' => 'Mật khẩu phải sử dụng chữ hoa chữ thường.',
    'symbols' => 'Mật khẩu phải chứa các ký tự đặc biệt.',
    'timezone' => 'Trường :attribute phải là múi giờ hợp lệ.',
    'unique' => ':attribute đã được sử dụng.',
    'uploaded' => 'Trường :attribute không thể tải lên.',
    'uppercase' => 'Trường :attribute phải viết hoa.',
    'url' => 'Trường :attribute phải là URL hợp lệ.',
    'external_url' => 'Trường :attribute phải là URL ngoài hợp lệ (http:// hoặc https://) không trỏ đến địa chỉ riêng tư hoặc cục bộ.',
    'asset_tag_pattern_placeholder' => 'Mẫu thẻ tài sản phải chứa ít nhất một ký tự thay thế từ :placeholders, nếu không mọi tài sản đồng bộ sẽ nhận cùng một thẻ và chỉ cái đầu tiên được lưu.',
    'custom_http_extras_json' => [
        'not_json' => 'Custom Extras must be valid JSON. Parser error: :error',
        'not_array' => 'Custom Extras must be a JSON array (starting with [ and ending with ]).',
        'entry_not_object' => 'Custom Extras entry #:index must be a JSON object with key, label, and path fields.',
        'missing_field' => 'Custom Extras entry #:index is missing the required ":field" field.',
    ],
    'ulid' => 'Trường :attribute phải là ULID hợp lệ.',
    'uuid' => 'Trường :attribute phải là UUID hợp lệ.',
    'valid_css_color' => 'Trường :attribute phải là màu CSS hợp lệ (hex, rgb, rgba, hsl, hoặc hsla).',
    'eloquent_model_class' => 'Trường :attribute phải là tên lớp đầy đủ của một model Eloquent.',
    'fmcs_company' => 'Trường :attribute là bắt buộc vì hỗ trợ nhiều công ty đầy đủ được bật và floater không được phép.',
    'fmcs_location' => 'Địa điểm ":location" thuộc :location_company, không khớp với công ty đã chọn.',
    'fmcs_target_compat' => ':attribute không thuộc công ty mà người dùng này có thể báo cáo.',
    'is_unique_across_company_and_location' => ':attribute phải duy nhất trong công ty và địa điểm đã chọn.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'email_array' => 'Một hoặc nhiều địa chỉ email không hợp lệ.',
    'checkboxes' => ':attribute chứa các tùy chọn không hợp lệ.',
    'radio_buttons' => ':attribute không hợp lệ.',
    'image_file_too_large' => ':attribute không được lớn hơn :max.',

    'custom' => [
        'alpha_space' => 'Trường: attribute chứa một ký tự không được phép.',

        'hashed_pass' => 'Mật khẩu hiện tại của bạn không chính xác',
        'dumbpwd' => 'Mật khẩu đó quá phổ biến.',
        'statuslabel_type' => 'Bạn phải chọn một loại nhãn tình trạng hợp lệ',
        'custom_field_not_found' => 'Trường này có vẻ không tồn tại, hãy kiểm tra lại tên trường tùy chỉnh.',
        'custom_field_not_found_on_model' => 'Trường này có vẻ tồn tại, nhưng không có sẵn trong bộ trường của Model tài sản này.',

        // date_format validation with slightly less stupid messages. It duplicates a lot, but it gets the job done :(
        // We use this because the default error message for date_format reflects php Y-m-d, which non-PHP
        // people won't know how to format.
        'purchase_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'last_audit_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD hh:mm:ss',
        'expiration_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'termination_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'expected_checkin.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'start_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'end_date.date_format' => ':attribute phải là ngày hợp lệ ở định dạng YYYY-MM-DD',
        'invalid_value_in_field' => 'Giá trị không hợp lệ trong trường này',

        'ldap_username_field' => [
            'not_in' => '<code>sAMAccountName</code> (mixed case) will likely not work. You should use <code>samaccountname</code> (lowercase) instead.',
        ],
        'ldap_auth_filter_query' => ['not_in' => '<code>uid=samaccountname</code> is probably not a valid auth filter. You probably want <code>uid=</code> '],
        'ldap_filter' => ['regex' => 'This value should probably not be wrapped in parentheses.'],

    ],
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [
        'serials.*' => 'Serial Number',
        'asset_tags.*' => 'Thẻ tài sản',
    ],

    /*
    |--------------------------------------------------------------------------
    | Generic Validation Messages - we use these in the jquery validation where we don't have
    | access to the :attribute
    |--------------------------------------------------------------------------
    */

    'generic' => [
        'invalid_value_in_field' => 'Giá trị không hợp lệ trong trường này',
        'required' => 'Không được để trống',
        'email' => 'Vui lòng nhập địa chỉ email hợp lệ',
    ],

];
