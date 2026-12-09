<?php
declare(strict_types=1);

define('KIPA_API_BOOTSTRAP', true);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/content.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    kipa_json_response(405, ['error' => 'Phương thức gửi không được hỗ trợ.']);
}
kipa_require_origin();

$contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
if ($contentType !== 'application/json') {
    kipa_json_response(415, ['error' => 'Định dạng yêu cầu không được hỗ trợ.']);
}
$contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($contentLength > 16384) {
    kipa_json_response(413, ['error' => 'Thông tin gửi lên quá dài.']);
}
$raw = file_get_contents('php://input', false, null, 0, 16385);
if ($raw === false || strlen($raw) > 16384) {
    kipa_json_response(413, ['error' => 'Thông tin gửi lên quá dài.']);
}

try {
    $request = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    kipa_json_response(400, ['error' => 'Dữ liệu gửi lên không hợp lệ.']);
}
if (!is_array($request) || array_diff(array_keys($request), ['form_type', 'source_page', 'fields', 'website'])) {
    kipa_json_response(400, ['error' => 'Dữ liệu gửi lên không hợp lệ.']);
}
if (isset($request['website']) && (!is_string($request['website']) || $request['website'] !== '')) {
    kipa_json_response(202, ['ok' => true]);
}

$formTypes = [
    'consultation' => [
        'path' => '/dang-ky-tu-van/',
        'keys' => ['name', 'phone', 'email', 'area', 'contact_time', 'program', 'notes', 'consent'],
        'required' => ['name', 'phone', 'area', 'contact_time', 'program', 'consent'],
        'contact' => 'name',
    ],
    'home_consultation' => [
        'path' => '/',
        'keys' => ['name', 'phone', 'program', 'consent'],
        'required' => ['name', 'phone', 'program', 'consent'],
        'contact' => 'name',
    ],
    'duhoc_consultation' => [
        'path' => '/du-hoc-han-quoc/',
        'keys' => ['name', 'phone', 'email', 'program', 'notes', 'consent'],
        'required' => ['name', 'phone', 'program', 'consent'],
        'contact' => 'name',
    ],
    'contact' => [
        'path' => '/lien-he/',
        'keys' => ['fullname', 'phone', 'email', 'program', 'topics', 'branch', 'message', 'consent'],
        'required' => ['fullname', 'phone', 'program', 'topics', 'branch', 'message', 'consent'],
        'contact' => 'fullname',
    ],
    'korean_course' => [
        'path' => '/tieng-han/',
        'keys' => ['name', 'phone', 'email', 'level', 'format', 'course', 'timing', 'consent'],
        'required' => ['name', 'phone', 'consent'],
        'contact' => 'name',
    ],
    'korean_gift' => [
        'path' => '/tieng-han/',
        'keys' => ['name', 'phone', 'email', 'level', 'format', 'course', 'timing', 'consent'],
        'required' => ['name', 'phone', 'email', 'consent'],
        'contact' => 'name',
    ],
    'korean_online_trial' => [
        'path' => '/tieng-han/',
        'keys' => ['name', 'phone', 'email', 'class_choice', 'level', 'timing', 'notes', 'quiz_summary', 'consent'],
        'required' => ['name', 'phone', 'email', 'class_choice', 'consent'],
        'contact' => 'name',
    ],
    'labor' => [
        'path' => '/xuat-khau-lao-dong/',
        'keys' => ['fullname', 'phone', 'birth_year', 'market', 'industry', 'notes', 'consent'],
        'required' => ['fullname', 'phone', 'birth_year', 'consent'],
        'contact' => 'fullname',
    ],
    'partnership' => [
        'path' => '/hop-tac-quoc-te/',
        'keys' => ['organization', 'org_type', 'contact_name', 'position', 'phone', 'email', 'cooperation_type', 'proposal', 'consent'],
        'required' => ['organization', 'org_type', 'contact_name', 'phone', 'email', 'cooperation_type', 'consent'],
        'contact' => 'contact_name',
    ],
    'future_letter' => [
        'path' => '/',
        'keys' => ['author', 'fullname', 'phone', 'email', 'target_year', 'receive_date', 'graduation_date', 'letter', 'consent'],
        'required' => ['author', 'email', 'letter', 'consent'],
        'contact' => 'author',
    ],
    'event_registration' => [
        'path' => '/tin-tuc/',
        'keys' => ['name', 'phone', 'email', 'program', 'school', 'notes', 'consent'],
        'required' => ['name', 'phone', 'program', 'consent'],
        'contact' => 'name',
    ],
    'unlock_future_event' => [
        'path' => '/hoi-thao-tu-van-du-hoc/',
        'keys' => ['name', 'phone', 'email', 'audience', 'school', 'topics', 'notes', 'utm_source', 'utm_medium', 'utm_campaign', 'station_summary', 'consent'],
        'required' => ['name', 'phone', 'audience', 'topics', 'consent'],
        'contact' => 'name',
    ],
];

$type = $request['form_type'] ?? null;
$page = $request['source_page'] ?? null;
$fields = $request['fields'] ?? null;
if (!is_string($type) || !isset($formTypes[$type]) || $page !== $formTypes[$type]['path'] || !is_array($fields)) {
    kipa_json_response(400, ['error' => 'Biểu mẫu không hợp lệ. Hãy tải lại trang và thử lại.']);
}
$form = $formTypes[$type];
if (array_diff(array_keys($fields), $form['keys'])) {
    kipa_json_response(400, ['error' => 'Biểu mẫu chứa trường không được hỗ trợ.']);
}

$cleanFields = [];
foreach ($fields as $key => $value) {
    if ($key === 'consent') {
        if ($value !== 'yes') {
            kipa_json_response(422, ['error' => 'Bạn cần đồng ý với chính sách bảo mật trước khi gửi.']);
        }
        $cleanFields[$key] = $value;
        continue;
    }
    if ($key === 'topics') {
        if (!is_array($value) || count($value) > 8) {
            kipa_json_response(422, ['error' => 'Vui lòng chọn nội dung tư vấn hợp lệ.']);
        }
        $items = [];
        foreach ($value as $item) {
            if (!is_string($item) || trim($item) === '' || strlen($item) > 120) {
                kipa_json_response(422, ['error' => 'Nội dung tư vấn không hợp lệ.']);
            }
            $items[] = trim($item);
        }
        if ($items === []) {
            kipa_json_response(422, ['error' => 'Vui lòng chọn ít nhất một nội dung cần tư vấn.']);
        }
        $cleanFields[$key] = $items;
        continue;
    }
    if (!is_string($value)) {
        kipa_json_response(422, ['error' => 'Một hoặc nhiều trường có định dạng không hợp lệ.']);
    }
    $value = trim($value);
    if (kipa_text_length($value) > ($key === 'letter' ? 10000 : ($key === 'message' || $key === 'proposal' || $key === 'notes' || $key === 'station_summary' ? 2000 : 254))) {
        kipa_json_response(422, ['error' => 'Một hoặc nhiều trường vượt quá độ dài cho phép.']);
    }
    if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
        kipa_json_response(422, ['error' => 'Một hoặc nhiều trường chứa ký tự không hợp lệ.']);
    }
    $cleanFields[$key] = $value;
}
foreach ($form['required'] as $required) {
    if (!isset($cleanFields[$required]) || $cleanFields[$required] === '') {
        kipa_json_response(422, ['error' => 'Vui lòng điền đầy đủ các trường bắt buộc.']);
    }
}
$name = $cleanFields[$form['contact']];
$phone = $cleanFields['phone'] ?? null;
if ($phone !== null && $phone !== '') {
    $digits = preg_replace('/\D+/', '', $phone);
    if (strlen($phone) > 32 || $digits === null || strlen($digits) < 7 || strlen($digits) > 15 || !preg_match('/^\+?[\d\s().-]+$/', $phone)) {
        kipa_json_response(422, ['error' => 'Vui lòng nhập số điện thoại hợp lệ.']);
    }
} elseif (in_array('phone', $form['required'], true)) {
    kipa_json_response(422, ['error' => 'Vui lòng nhập số điện thoại.']);
}
$email = $cleanFields['email'] ?? null;
if ($email !== null && $email !== '' && (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) {
    kipa_json_response(422, ['error' => 'Vui lòng nhập địa chỉ email hợp lệ.']);
}
if (($type === 'partnership' || $type === 'korean_gift' || $type === 'korean_online_trial') && ($email === null || $email === '')) {
    kipa_json_response(422, ['error' => 'Vui lòng nhập địa chỉ email để KIPA gửi tài liệu và thông tin lớp học.']);
}
if (isset($cleanFields['birth_year']) && $cleanFields['birth_year'] !== 'older') {
    $year = filter_var($cleanFields['birth_year'], FILTER_VALIDATE_INT);
    if ($year === false || $year < 1900 || $year > (int)gmdate('Y')) {
        kipa_json_response(422, ['error' => 'Năm sinh không hợp lệ.']);
    }
}

unset($cleanFields['consent']);
$program = $cleanFields['program']
    ?? $cleanFields['course']
    ?? $cleanFields['class_choice']
    ?? $cleanFields['market']
    ?? $cleanFields['cooperation_type']
    ?? ($type === 'unlock_future_event' ? ('Hội thảo Unlock Your Future' . (!empty($cleanFields['audience']) ? ' - ' . $cleanFields['audience'] : '')) : null)
    ?? ($type === 'future_letter' ? ('Lá thư tương lai' . (isset($cleanFields['receive_date']) && $cleanFields['receive_date'] !== '' ? ' (Dự kiến: ' . $cleanFields['receive_date'] . ')' : (isset($cleanFields['target_year']) && $cleanFields['target_year'] !== '' ? ' (' . $cleanFields['target_year'] . ')' : ''))) : null);
$email = $email === '' ? null : $email;

try {
    $config = kipa_config();
    $db = kipa_db($config);
    $remoteKey = kipa_remote_key($config);
    $db->beginTransaction();
    $db->exec('DELETE FROM kipa_leads WHERE created_at < UTC_TIMESTAMP() - INTERVAL 12 MONTH');
    if (kipa_rate_limited($db, 'submit', $remoteKey, 10, 60)) {
        $db->rollBack();
        kipa_json_response(429, ['error' => 'Bạn đã gửi nhiều yêu cầu trong thời gian ngắn. Vui lòng thử lại sau.']);
    }
    kipa_record_rate_event($db, 'submit', $remoteKey);
    $db->exec('DELETE FROM kipa_rate_limits WHERE occurred_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
    $statement = $db->prepare(
        'INSERT INTO kipa_leads
            (form_type, contact_name, phone, email, program, source_page, details_json, consented_at, created_at)
         VALUES
            (:form_type, :contact_name, :phone, :email, :program, :source_page, :details_json, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
    );
    $statement->execute([
        'form_type' => $type,
        'contact_name' => $name,
        'phone' => $phone,
        'email' => $email,
        'program' => $program,
        'source_page' => $page,
        'details_json' => json_encode($cleanFields, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
    ]);
    $id = (int)$db->lastInsertId();
    if (kipa_content_ready($db)) {
        $stored = $db->prepare('SELECT * FROM kipa_leads WHERE id = ?');
        $stored->execute([$id]);
        kipa_content_capture($db, $stored->fetch());
    }
    $db->commit();

    if (file_exists(__DIR__ . '/mailer.php')) {
        require_once __DIR__ . '/mailer.php';
    }
    if ($email !== null && function_exists('kipa_send_mail') && function_exists('kipa_smtp_config')) {
        try {
            if (isset($config['smtp_host']) && is_string($config['smtp_host']) && $config['smtp_host'] !== '') {
                $smtp = kipa_smtp_config($config);
                if ($type === 'korean_online_trial') {
                    $classChoice = $cleanFields['class_choice'] ?? 'Lớp tiếng Hàn Online';
                    $subject = '[KIPA Việt Hàn] Xác nhận đăng ký Lớp Tiếng Hàn Online Miễn Phí (Google Meet)';
                    $body = "Xin chào {$name},\n\n"
                        . "Chúc mừng bạn đã đăng ký thành công Lớp Học Tiếng Hàn Online Miễn Phí qua Google Meet do KIPA Việt Hàn tổ chức!\n\n"
                        . "THÔNG TIN KHÓA HỌC TRẢI NGHIỆM:\n"
                        . "- Hình thức: Học trực tuyến 100% qua Google Meet (Tương tác trực tiếp 2 chiều cùng giảng viên)\n"
                        . "- Mục tiêu khóa học: Hoàn thành lộ trình đạt chuẩn TOPIK 1 (Sơ cấp 1 & 2)\n"
                        . "- Thời lượng: 7 - 8 tháng (Mỗi tuần 1 buổi duy nhất)\n"
                        . "- Khung giờ học: 19:00 - 21:00 (7h - 9h tối)\n"
                        . "- Lớp học đăng ký: {$classChoice}\n"
                        . "  + Lớp Thứ 4 (19h-21h): Thầy Lê Tấn phụ trách (Cử nhân Ngôn ngữ Hàn, TOPIK 6)\n"
                        . "  + Lớp Thứ 6 (19h-21h): Cô Trang Hàn phụ trách (Thạc sĩ Ngôn ngữ Hàn Quốc)\n\n"
                        . "BƯỚC QUAN TRỌNG TIẾP THEO:\n"
                        . "Để nhận link phòng học Google Meet và tài liệu bài tập trước mỗi buổi học 15 phút, bạn hãy tham gia ngay Nhóm Zalo lớp học tại liên kết bên dưới:\n"
                        . "👉 Link nhóm Zalo Lớp Online: https://zalo.me/g/ehkt1g0n2qjcbomdlgal\n\n"
                        . "Hotline hỗ trợ kỹ thuật và giáo vụ KIPA: 036 851 3865 | 0889 2222 55\n"
                        . "Website: https://kipaviethan.edu.vn\n\n"
                        . "Trân trọng,\nĐội ngũ KIPA Việt Hàn - Đến là bay\n";
                    kipa_send_mail($smtp, $email, $subject, $body);
                }
            }
        } catch (Throwable $mailError) {
            error_log('[kipa-form] Automated mail skipped: ' . $mailError->getMessage());
        }
    }

    kipa_json_response(201, [
        'ok' => true,
        'id' => $id,
        'contact_name' => $name,
        'zalo_link' => 'https://zalo.me/g/ehkt1g0n2qjcbomdlgal',
        'zalo_qr' => '/assets/tieng-han/qr_zalo_lop_online_kipa.jpg'
    ]);
} catch (PDOException $error) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('[kipa-form] Database operation failed: ' . $error->getCode());
    kipa_json_response(503, ['error' => 'Hiện chưa thể gửi thông tin. Vui lòng thử lại sau hoặc liên hệ trực tiếp với KIPA.']);
} catch (RuntimeException | JsonException $error) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('[kipa-form] Backend configuration failed.');
    kipa_json_response(503, ['error' => 'Hiện chưa thể gửi thông tin. Vui lòng thử lại sau hoặc liên hệ trực tiếp với KIPA.']);
}
