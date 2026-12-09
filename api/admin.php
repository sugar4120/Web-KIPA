<?php
declare(strict_types=1);

define('KIPA_API_BOOTSTRAP', true);
require __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/mailer.php';

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob: https://api.qrserver.com; form-action 'self'; base-uri 'none'; frame-ancestors 'none'; object-src 'none'");
kipa_admin_session();

function kipa_admin_page(string $title, string $content): never
{
    echo '<!doctype html><html lang="vi"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . kipa_h($title) . ' | KIPA</title>';
    echo '<style>
        *{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#0f172a;font:15px/1.5 system-ui,sans-serif}
        main{max-width:1160px;margin:32px auto;padding:0 16px}.card{background:#fff;border:1px solid #dbe3ec;border-radius:12px;padding:22px;margin-bottom:18px;box-shadow:0 1px 3px rgba(0,0,0,0.05)}
        h1{font-size:24px;margin:0 0 16px;color:#081d36}h2{font-size:18px;margin:0 0 12px;color:#081d36}.muted{color:#64748b;font-size:13px}
        label{display:block;font-weight:600;margin:10px 0 4px;color:#1e293b}input,select{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:7px;font-size:14px;background:#fff}
        input:focus,select:focus{outline:none;border-color:#0274bd;box-shadow:0 0 0 2px rgba(2,116,189,0.2)}
        button{border:0;border-radius:7px;background:#0274bd;color:#fff;padding:10px 16px;font-weight:700;cursor:pointer;font-size:14px;transition:background .15s}
        button:hover{background:#025c96}
        button.danger{background:#b91c1c}button.danger:hover{background:#991b1b}
        button.secondary{background:#334155}button.secondary:hover{background:#1e293b}
        .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
        .message{padding:12px;background:#fff7ed;border:1px solid #fed7aa;border-radius:7px;margin:12px 0;font-size:14px}
        .message.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
        a{color:#0274bd;text-decoration:none;font-weight:600}a:hover{text-decoration:underline}
        .table-wrap{overflow:auto;border:1px solid #e2e8f0;border-radius:8px;}table{width:100%;border-collapse:collapse;min-width:800px}th,td{text-align:left;vertical-align:middle;padding:11px 14px;border-bottom:1px solid #e2e8f0}
        thead th{background:#f8fafc;font-size:13px;color:#475569;}
        pre{white-space:pre-wrap;overflow-wrap:anywhere;max-width:420px;font:12px/1.5 ui-monospace,monospace;margin:0}
        form.inline{display:inline}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
        .nav-tabs{display:flex;gap:10px;margin-bottom:20px;border-bottom:2px solid #e2e8f0;padding-bottom:12px;flex-wrap:wrap}
        .nav-tab{padding:9px 16px;border-radius:8px;font-weight:600;text-decoration:none;background:#f1f5f9;color:#475569;display:inline-flex;align-items:center;gap:6px}
        .nav-tab:hover{background:#e2e8f0;text-decoration:none}
        .nav-tab.active{background:#0274bd;color:#fff}
        .badge{padding:3px 8px;border-radius:12px;font-size:11px;font-weight:bold;display:inline-block;}
        @media(max-width:600px){main{margin:16px auto}.card{padding:14px}h1{font-size:21px}}
    </style></head><body><main>' . $content . '</main></body></html>';
    exit;
}

function kipa_roles_list(): array
{
    return [
        'super_admin' => [
            'code' => '01',
            'title' => 'Super Admin',
            'badge' => 'Toàn quyền hệ thống',
            'desc' => 'Quản trị hệ thống toàn quyền, quản trị tài khoản nhân sự, phân quyền kỹ thuật và nhật ký bảo mật.',
            'color' => '#dc2626',
            'bg_color' => '#fef2f2',
            'border_color' => '#fecaca',
            'scope_default' => 'Toàn hệ thống'
        ],
        'website_manager' => [
            'code' => '02',
            'title' => 'Website Manager',
            'badge' => 'Vận hành Website & CMS',
            'desc' => 'Quản lý vận hành toàn bộ Website, duyệt nội dung và quản lý chuyên mục trong phạm vi Super Admin giao.',
            'color' => '#0284c7',
            'bg_color' => '#f0f9ff',
            'border_color' => '#bae6fd',
            'scope_default' => 'Toàn Website'
        ],
        'admissions_manager' => [
            'code' => '03',
            'title' => 'Admissions Manager',
            'badge' => 'Trưởng Tuyển sinh & Lead',
            'desc' => 'Quản lý bộ phận tuyển sinh, phân chia và điều phối Lead khách hàng, giám sát tỷ lệ chuyển đổi.',
            'color' => '#059669',
            'bg_color' => '#ecfdf5',
            'border_color' => '#a7f3d0',
            'scope_default' => 'Toàn bộ Lead'
        ],
        'admissions_consultant' => [
            'code' => '04',
            'title' => 'Admissions Consultant',
            'badge' => 'Tư vấn viên & CSKH',
            'desc' => 'Tư vấn tuyển sinh trực tiếp, chăm sóc khách hàng, cập nhật tình trạng và lịch hẹn Lead được phân công.',
            'color' => '#10b981',
            'bg_color' => '#f0fdf4',
            'border_color' => '#bbf7d0',
            'scope_default' => 'Lead được giao'
        ],
        'content_manager' => [
            'code' => '05',
            'title' => 'Content Manager',
            'badge' => 'Quản lý Nội dung & Biên tập',
            'desc' => 'Quản trị nội dung bài viết, biên tập tin tức, kiểm duyệt bài viết và quản lý lịch xuất bản.',
            'color' => '#d97706',
            'bg_color' => '#fffbeb',
            'border_color' => '#fde68a',
            'scope_default' => 'Marketing & Nội dung'
        ],
        'content_seo_executive' => [
            'code' => '06',
            'title' => 'Content & SEO Executive',
            'badge' => 'Biên soạn & SEO Onpage',
            'desc' => 'Soạn thảo bài viết theo phân công, tối ưu SEO Onpage cơ bản (Title, Heading, Alt ảnh) và gửi duyệt.',
            'color' => '#f59e0b',
            'bg_color' => '#fffbeb',
            'border_color' => '#fef3c7',
            'scope_default' => 'Du học'
        ],
        'seo_manager' => [
            'code' => '07',
            'title' => 'SEO Manager',
            'badge' => 'SEO Chiến lược & Kỹ thuật',
            'desc' => 'Quản trị SEO kỹ thuật nâng cao (Canonical, Robots, Sitemap XML, Schema, Redirect 301) và tối ưu từ khóa.',
            'color' => '#7c3aed',
            'bg_color' => '#f5f3ff',
            'border_color' => '#ddd6fe',
            'scope_default' => 'Toàn Website'
        ],
        'academic_coordinator' => [
            'code' => '08',
            'title' => 'Academic & Student Coordinator',
            'badge' => 'Quản lý Học viên & Học vụ',
            'desc' => 'Quản lý danh sách học viên, hồ sơ du học/XKLĐ, lịch học tiếng Hàn, theo dõi tiến độ Visa và điều phối học vụ.',
            'color' => '#2563eb',
            'bg_color' => '#eff6ff',
            'border_color' => '#bfdbfe',
            'scope_default' => 'Đào tạo & Học vụ'
        ],
    ];
}

function kipa_avatar_meta(array $admin): array
{
    $username = trim((string)($admin['username'] ?? ''));
    $fullName = trim((string)($admin['full_name'] ?? $username));
    $parts = preg_split('/\s+/u', $fullName, -1, PREG_SPLIT_NO_EMPTY);
    if ($parts && count($parts) >= 2) {
        $first = mb_substr($parts[0], 0, 1, 'UTF-8');
        $last = mb_substr($parts[count($parts) - 1], 0, 1, 'UTF-8');
        $initials = mb_strtoupper($first . $last, 'UTF-8');
    } elseif (mb_strlen($fullName, 'UTF-8') >= 2) {
        $initials = mb_strtoupper(mb_substr($fullName, 0, 2, 'UTF-8'), 'UTF-8');
    } else {
        $initials = mb_strtoupper(mb_substr($username, 0, 2, 'UTF-8'), 'UTF-8');
    }

    if ($username === 'admin') {
        return ['SA', 'linear-gradient(135deg, #ef4444, #991b1b)', '#ffffff'];
    } elseif ($username === 'nguyena') {
        return ['NA', 'linear-gradient(135deg, #f59e0b, #d97706)', '#ffffff'];
    } elseif ($username === 'nguyenb') {
        return ['NB', 'linear-gradient(135deg, #ea580c, #c2410c)', '#ffffff'];
    } elseif ($username === 'nguyenc') {
        return ['NC', 'linear-gradient(135deg, #8b5cf6, #6d28d9)', '#ffffff'];
    } elseif ($username === 'nguyend') {
        return ['ND', 'linear-gradient(135deg, #10b981, #047857)', '#ffffff'];
    }

    $colors = [
        ['linear-gradient(135deg, #3b82f6, #1d4ed8)', '#ffffff'],
        ['linear-gradient(135deg, #06b6d4, #0891b2)', '#ffffff'],
        ['linear-gradient(135deg, #ec4899, #be185d)', '#ffffff'],
        ['linear-gradient(135deg, #14b8a6, #0f766e)', '#ffffff'],
    ];
    $idx = abs(crc32($username)) % count($colors);
    return [$initials, $colors[$idx][0], $colors[$idx][1]];
}

function kipa_permission_sections(): array
{
    return [
        [
            'group_code' => 'P01',
            'group_title' => '1. Dashboard & Báo cáo Tổng quan',
            'rows' => [
                ['Xem Dashboard', ['✅', '✅', '🟡', '🟡', '🟡', '🟡', '🟡', '🟡']],
                ['Xem Báo cáo Tuyển sinh / Lead', ['✅', '🟡', '✅', '🟡', '🔒', '🔒', '🔒', '🔒']],
                ['Xuất dữ liệu báo cáo thống kê', ['✅', '🟡', '✅', '🔒', '🔒', '🔒', '🟡', '🔒']],
            ]
        ],
        [
            'group_code' => 'P11_P12',
            'group_title' => '2. Quản trị Hệ thống, Tài khoản & Phân quyền',
            'rows' => [
                ['Xem tài khoản nhân viên', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Tạo tài khoản mới', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Sửa thông tin tài khoản', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Khóa / Mở tài khoản', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Gán vai trò nhân sự', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Tạo vai trò mới', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Chỉnh sửa nhóm quyền', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Phân quyền nâng cao', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Xem nhật ký hệ thống (Audit log)', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Cấu hình hệ thống', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
            ]
        ],
        [
            'group_code' => 'P02_P03_P04',
            'group_title' => '3. Quản lý Nội dung, Duyệt & Xuất bản (CMS)',
            'rows' => [
                ['Xem nội dung Website', ['✅', '✅', '🔒', '🔒', '🟡', '🟡', '🟡', '🔒']],
                ['Tạo bài viết mới', ['✅', '🟡', '🔒', '🔒', '✅', '🟡', '🔒', '🔒']],
                ['Sửa bài viết', ['✅', '🟡', '🔒', '🔒', '✅', '🟡', '🔒', '🔒']],
                ['Xóa nội dung (vào Trash)', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🔒', '🔒']],
                ['Xem nội dung theo phòng ban', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🔒', '🔒']],
                ['Quản lý nội dung được phân công', ['✅', '🟡', '🔒', '🔒', '✅', '✅', '🔒', '🔒']],
                ['Quản lý nội dung nhiều phòng ban', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🔒', '🔒']],
                ['Tạo trang nội dung (Pages)', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🔒', '🔒']],
                ['Chỉnh sửa trang hiện có', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🔒', '🔒']],
                ['Quản lý tin tức & sự kiện', ['✅', '🟡', '🔒', '🔒', '✅', '🟡', '🔒', '🔒']],
                ['Quản lý bài hoạt động học viên', ['✅', '🟡', '🔒', '🔒', '✅', '🟡', '🔒', '🔒']],
                ['Quản lý bài tuyển sinh & chương trình', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🔒', '🔒']],
                ['Gửi bài duyệt', ['🟡', '🟡', '🔒', '🔒', '🟡', '✅', '🟡', '🔒']],
                ['Duyệt bài viết', ['✅', '🟡', '🔒', '🔒', '✅', '🔒', '🔒', '🔒']],
                ['Từ chối bài viết', ['✅', '🟡', '🔒', '🔒', '✅', '🔒', '🔒', '🔒']],
                ['Trả lại yêu cầu chỉnh sửa', ['✅', '🟡', '🔒', '🔒', '✅', '🔒', '🔒', '🔒']],
                ['Xuất bản trực tiếp (Publish)', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Lên lịch xuất bản bài', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Gỡ bài viết đã xuất bản', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Khôi phục nội dung từ thùng rác', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🔒', '🔒']],
                ['Xóa vĩnh viễn nội dung', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
            ]
        ],
        [
            'group_code' => 'P05',
            'group_title' => '4. SEO Cơ bản (Basic Onpage SEO)',
            'rows' => [
                ['Chỉnh sửa Meta Title', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
                ['Chỉnh sửa Meta Description', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
                ['Chỉnh sửa Slug / Đường dẫn URL', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '✅', '🔒']],
                ['Tối ưu Heading H1, H2, H3', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
                ['Tối ưu Alt Text hình ảnh', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
                ['Gán từ khóa chính & từ khóa phụ', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
                ['Kiểm tra điểm chất lượng Onpage', ['✅', '🟡', '🔒', '🔒', '🟡', '✅', '✅', '🔒']],
            ]
        ],
        [
            'group_code' => 'P06',
            'group_title' => '5. SEO Nâng cao & Kỹ thuật (Technical SEO)',
            'rows' => [
                ['Cấu hình thẻ Canonical URL', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Cấu hình Robots Meta (noindex, nofollow)', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Quản lý chuyển hướng Redirect 301/302', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Cấu hình Schema Structured Data', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Quản lý Sitemap XML', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Theo dõi thu thập dữ liệu & Search Console', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
                ['Audit kỹ thuật toàn diện Website', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
            ]
        ],
        [
            'group_code' => 'P07_P08_P09',
            'group_title' => '6. Danh mục, Thư viện Media & Landing Page',
            'rows' => [
                ['Xem danh mục chuyên đề', ['✅', '✅', '🔒', '🔒', '🟡', '🟡', '✅', '🔒']],
                ['Tạo danh mục mới', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Sửa danh mục chuyên đề', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Xóa danh mục chuyên đề', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Tải file ảnh/video lên thư viện', ['✅', '🟡', '🔒', '🔒', '✅', '🟡', '🟡', '🔒']],
                ['Tối ưu nén dung lượng hình ảnh', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '✅', '🔒']],
                ['Xóa file trong thư viện Media', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🔒', '🔒']],
                ['Tạo Landing Page chiến dịch', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🟡', '🔒']],
                ['Chỉnh sửa Landing Page', ['✅', '🟡', '🔒', '🔒', '🟡', '🟡', '🟡', '🔒']],
                ['Xuất bản Landing Page', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '🟡', '🔒']],
                ['Gắn mã Tracking Pixel / GTM trên Landing Page', ['✅', '🟡', '🔒', '🔒', '🔒', '🔒', '✅', '🔒']],
            ]
        ],
        [
            'group_code' => 'P10',
            'group_title' => '7. Marketing, Tuyển sinh & Lead Khách hàng',
            'rows' => [
                ['Xem danh sách Lead & Số ĐT', ['✅', '🟡', '✅', '🟡', '🔒', '🔒', '🔒', '🔒']],
                ['Phân chia Lead cho tư vấn viên', ['🟡', '🔒', '✅', '🔒', '🔒', '🔒', '🔒', '🔒']],
                ['Nhận Lead được phân công', ['🟡', '🔒', '✅', '✅', '🔒', '🔒', '🔒', '🔒']],
                ['Cập nhật trạng thái & ghi chú chăm sóc', ['🟡', '🔒', '✅', '✅', '🔒', '🔒', '🔒', '🔒']],
                ['Xem báo cáo tỷ lệ chuyển đổi Lead', ['✅', '🟡', '✅', '🔒', '🔒', '🔒', '🟡', '🔒']],
                ['Quản lý liên kết chiến dịch UTM', ['✅', '🟡', '🔒', '🔒', '🟡', '🔒', '✅', '🔒']],
                ['Xóa Lead / Chuyển vào rác', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒']],
            ]
        ],
        [
            'group_code' => 'ACADEMIC',
            'group_title' => '8. Học viên, Đào tạo & Điều phối Học vụ',
            'rows' => [
                ['Xem danh sách & hồ sơ học viên', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '✅']],
                ['Quản lý tiến độ Visa du học & XKLĐ', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '✅']],
                ['Quản lý lớp học tiếng Hàn', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '✅']],
                ['Cập nhật điểm danh & điểm thi học viên', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '✅']],
                ['Gửi thông báo học vụ & lịch phỏng vấn', ['🟡', '🔒', '🔒', '🔒', '🔒', '🔒', '🔒', '✅']],
            ]
        ]
    ];
}

function kipa_ensure_admin_columns(PDO $db): void
{
    static $ensured = false;
    if ($ensured) return;
    try {
        // 1. Đảm bảo bảng kipa_otp_codes tồn tại để lưu mã xác thực OTP
        $db->exec("CREATE TABLE IF NOT EXISTS kipa_otp_codes (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            email VARCHAR(254) NOT NULL,
            code_hash CHAR(64) NOT NULL,
            attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
            expires_at DATETIME NOT NULL,
            verified_at DATETIME NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY idx_kipa_otp_email_created (email, created_at),
            KEY idx_kipa_otp_expires (expires_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 2. Đảm bảo bảng kipa_rate_limits tồn tại
        $db->exec("CREATE TABLE IF NOT EXISTS kipa_rate_limits (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            scope VARCHAR(16) NOT NULL,
            remote_key CHAR(64) NOT NULL,
            occurred_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY idx_kipa_rate_scope_remote_time (scope, remote_key, occurred_at),
            KEY idx_kipa_rate_time (occurred_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 3. Đảm bảo các cột mở rộng của bảng kipa_admins
        $cols = $db->query("SHOW COLUMNS FROM kipa_admins")->fetchAll(PDO::FETCH_COLUMN);
        if ($cols && is_array($cols)) {
            if (!in_array('full_name', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN full_name VARCHAR(160) NOT NULL DEFAULT '' AFTER username");
            }
            if (!in_array('email', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN email VARCHAR(191) NULL DEFAULT NULL AFTER full_name");
            }
            if (!in_array('phone', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN phone VARCHAR(32) NULL DEFAULT NULL AFTER email");
            }
            if (!in_array('department', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN department VARCHAR(64) NOT NULL DEFAULT 'Ban Giám Đốc' AFTER phone");
            }
            if (!in_array('role', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN role VARCHAR(64) NOT NULL DEFAULT 'super_admin' AFTER department");
            }
            if (!in_array('scope', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN scope VARCHAR(255) NOT NULL DEFAULT 'Toàn hệ thống' AFTER role");
            }
            if (!in_array('status', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN status VARCHAR(32) NOT NULL DEFAULT 'active' AFTER scope");
            }
            if (!in_array('must_change_password', $cols, true)) {
                $db->exec("ALTER TABLE kipa_admins ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
            }

            // 4. Khởi tạo email mặc định cho tài khoản admin gốc nếu chưa có
            $db->exec("UPDATE kipa_admins SET full_name = 'Tổng quản trị KIPA', email = 'duhocquoctekipaviethan@gmail.com', phone = '036 851 3865', role = 'super_admin', department = 'Ban Giám Đốc', scope = 'Toàn hệ thống', status = 'active' WHERE (id = 1 OR username = 'admin') AND (email IS NULL OR email = '')");
        }
    } catch (Throwable $e) {
        error_log('[kipa-admin-ensure] Schema error: ' . $e->getMessage());
    }
    $ensured = true;
}

function kipa_admin_error(string $message, int $status = 400): never
{
    http_response_code($status);
    kipa_admin_page('Lỗi', '<section class="card"><h1>Không thể xử lý yêu cầu</h1><p class="message">' . kipa_h($message) . '</p><p><a href="/api/admin.php">Tải lại trang quản trị</a></p></section>');
}

function kipa_admin_form_start(string $action, string $csrf): string
{
    return '<form method="post" action="/api/admin.php"><input type="hidden" name="action" value="' .
        kipa_h($action) . '"><input type="hidden" name="csrf" value="' . kipa_h($csrf) . '">';
}

try {
    $config = kipa_config();
    $db = kipa_db($config);
    kipa_ensure_admin_columns($db);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $remoteKey = kipa_remote_key($config);
    $currentAdmin = kipa_current_admin($db);

    if ($method === 'POST') {
        kipa_require_origin();
        kipa_check_csrf();
        $action = $_POST['action'] ?? '';

        if ($action === 'setup') {
            $count = (int)$db->query('SELECT COUNT(*) FROM kipa_admins')->fetchColumn();
            $token = $_POST['setup_token'] ?? '';
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $confirm = (string)($_POST['password_confirm'] ?? '');
            if ($count !== 0 || !is_string($token) || !hash_equals($config['setup_token'], $token)) {
                kipa_admin_error('Thông tin thiết lập không hợp lệ hoặc tài khoản quản trị đã được tạo.');
            }
            if (!preg_match('/^[A-Za-z0-9._-]{3,64}$/', $username)) {
                kipa_admin_error('Tên đăng nhập phải có từ 3 đến 64 ký tự gồm chữ cái, số, dấu chấm, gạch ngang hoặc gạch dưới.');
            }
            if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0") || !hash_equals($password, $confirm)) {
                kipa_admin_error('Mật khẩu phải có từ 12 đến 72 byte và hai lần nhập phải giống nhau.');
            }
            $statement = $db->prepare(
                'INSERT INTO kipa_admins (username, password_hash, created_at)
                 VALUES (:username, :password_hash, UTC_TIMESTAMP())'
            );
            $statement->execute([
                'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $_SESSION['admin_id'] = (int)$db->lastInsertId();
            $_SESSION['admin_username'] = $username;
            header('Location: /api/admin.php', true, 303);
            exit;
        }

        if ($action === 'login') {
            if (kipa_rate_limited($db, 'login', $remoteKey, 8, 15)) {
                kipa_admin_error('Đăng nhập quá nhiều lần. Vui lòng đợi 15 phút rồi thử lại.', 429);
            }
            kipa_record_rate_event($db, 'login', $remoteKey);
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            kipa_ensure_admin_columns($db);
            try {
                $statement = $db->prepare('SELECT id, username, full_name, email, password_hash, role, department, scope, status, must_change_password FROM kipa_admins WHERE username = :username LIMIT 1');
                $statement->execute(['username' => $username]);
                $admin = $statement->fetch();
            } catch (Throwable) {
                $fallbackStmt = $db->prepare('SELECT id, username, password_hash, must_change_password FROM kipa_admins WHERE username = :username LIMIT 1');
                $fallbackStmt->execute(['username' => $username]);
                $admin = $fallbackStmt->fetch();
            }
            if (!$admin || !password_verify($password, $admin['password_hash'])) {
                kipa_admin_error('Tên đăng nhập hoặc mật khẩu không đúng.');
            }
            if (isset($admin['status']) && $admin['status'] === 'locked') {
                kipa_admin_error('Tài khoản này hiện đang bị tạm khóa. Vui lòng liên hệ Super Admin.', 403);
            }
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_full_name'] = !empty($admin['full_name']) ? $admin['full_name'] : $admin['username'];
            $_SESSION['admin_role'] = $admin['role'] ?? 'super_admin';
            $_SESSION['admin_department'] = $admin['department'] ?? 'Ban Giám Đốc';
            $_SESSION['admin_scope'] = $admin['scope'] ?? 'Toàn hệ thống';
            $_SESSION['must_change_password'] = (bool)$admin['must_change_password'];
            header('Location: /api/admin.php', true, 303);
            exit;
        }

        if ($action === 'send_otp') {
            kipa_ensure_admin_columns($db);
            if (kipa_rate_limited($db, 'admin_otp_send', $remoteKey, 5, 15)) {
                kipa_admin_error('Yêu cầu gửi mã OTP quá nhiều lần. Vui lòng đợi 15 phút rồi thử lại.', 429);
            }
            kipa_record_rate_event($db, 'admin_otp_send', $remoteKey);
            $account = trim((string)($_POST['account'] ?? ''));
            if ($account === '') {
                kipa_admin_error('Vui lòng nhập tên đăng nhập hoặc email quản trị.');
            }

            // Check if column email exists in kipa_admins
            $hasEmailCol = (bool)$db->query("SHOW COLUMNS FROM kipa_admins LIKE 'email'")->fetch();
            if ($hasEmailCol) {
                $statement = $db->prepare('SELECT id, username, email FROM kipa_admins WHERE username = :acc_user OR email = :acc_email LIMIT 1');
                $statement->execute(['acc_user' => $account, 'acc_email' => $account]);
            } else {
                $statement = $db->prepare('SELECT id, username, NULL as email FROM kipa_admins WHERE username = :acc_user LIMIT 1');
                $statement->execute(['acc_user' => $account]);
            }
            $admin = $statement->fetch();
            if (!$admin) {
                kipa_admin_error('Không tìm thấy tài khoản quản trị khớp với thông tin này.');
            }
            $adminEmail = trim((string)($admin['email'] ?? ''));
            if ($adminEmail === '' || filter_var($adminEmail, FILTER_VALIDATE_EMAIL) === false) {
                if (($admin['username'] ?? '') === 'admin' || (int)($admin['id'] ?? 0) === 1) {
                    $adminEmail = 'duhocquoctekipaviethan@gmail.com';
                    $db->prepare('UPDATE kipa_admins SET email = :em, full_name = "Tổng quản trị KIPA" WHERE id = :id')->execute(['em' => $adminEmail, 'id' => $admin['id']]);
                } else {
                    kipa_admin_error('Tài khoản quản trị chưa được gán email để nhận OTP. Vui lòng dùng Mã thiết lập (setup_token) để đặt lại mật khẩu.');
                }
            }

            $otp = kipa_otp_generate_code();
            try {
                $db->prepare(
                    'INSERT INTO kipa_otp_codes (email, code_hash, attempts, expires_at, created_at)
                     VALUES (:email, :code_hash, 0, UTC_TIMESTAMP() + INTERVAL 10 MINUTE, UTC_TIMESTAMP())'
                )->execute(['email' => $adminEmail, 'code_hash' => kipa_otp_hash_code($adminEmail, $otp, $config['app_key'])]);
            } catch (Throwable $e) {
                error_log('[kipa-otp-insert] ' . $e->getMessage());
                $db->exec("CREATE TABLE IF NOT EXISTS kipa_otp_codes (
                    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                    email VARCHAR(254) NOT NULL,
                    code_hash CHAR(64) NOT NULL,
                    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
                    expires_at DATETIME NOT NULL,
                    verified_at DATETIME NULL,
                    created_at DATETIME NOT NULL,
                    PRIMARY KEY (id),
                    KEY idx_kipa_otp_email_created (email, created_at),
                    KEY idx_kipa_otp_expires (expires_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
                $db->prepare(
                    'INSERT INTO kipa_otp_codes (email, code_hash, attempts, expires_at, created_at)
                     VALUES (:email, :code_hash, 0, UTC_TIMESTAMP() + INTERVAL 10 MINUTE, UTC_TIMESTAMP())'
                )->execute(['email' => $adminEmail, 'code_hash' => kipa_otp_hash_code($adminEmail, $otp, $config['app_key'])]);
            }

            $mailSent = false;
            $mailError = '';
            try {
                $smtp = kipa_smtp_config($config);
                kipa_send_mail(
                    $smtp,
                    $adminEmail,
                    'Mã OTP đặt lại mật khẩu Quản trị viên KIPA Việt Hàn',
                    "Xin chào Quản trị viên KIPA Việt Hàn,\n\n"
                    . "Hệ thống ghi nhận yêu cầu đặt lại mật khẩu cho tài khoản quản trị: {$admin['username']}\n\n"
                    . "Mã xác thực OTP của bạn là: {$otp}\n\n"
                    . "Mã có hiệu lực trong 10 phút. Tuyệt đối không chia sẻ mã này cho bất kỳ ai.\n"
                    . "Nếu bạn không thực hiện yêu cầu này, vui lòng kiểm tra an ninh máy chủ ngay lập tức.\n\n"
                    . "KIPA Việt Hàn - Ban Quản Trị Hệ Thống\n"
                    . "Hotline: 036 851 3865 | 0889 2222 55\n"
                );
                $mailSent = true;
            } catch (Throwable $e) {
                $mailError = $e->getMessage();
                error_log('[kipa-admin-otp] Failed to send admin OTP: ' . $mailError);
            }

            if (!$mailSent) {
                $msg = '<section class="card"><h1>Chưa thể gửi email OTP tự động</h1>';
                $msg .= '<p class="message">Máy chủ hosting chưa hoàn tất kết nối gửi thư SMTP (' . kipa_h($mailError) . ').</p>';
                $msg .= '<p>Để giải quyết nhanh chóng và đặt lại mật khẩu ngay lúc này, bạn hãy chuyển sang xác thực bằng <strong>Mã thiết lập máy chủ (setup_token)</strong>:</p>';
                $msg .= '<p style="margin:20px 0;"><a href="/api/admin.php?view=reset&mode=token&account=' . urlencode($admin['username']) . '" style="display:inline-block;padding:12px 20px;background:#0274bd;color:#ffffff;border-radius:8px;font-weight:700;text-decoration:none;">🔑 Đặt lại bằng setup_token ngay →</a></p>';
                $msg .= '<p><a href="/api/admin.php">Quay lại trang Đăng nhập</a></p></section>';
                kipa_admin_page('Chưa thể gửi email OTP', $msg);
            }

            $parts = explode('@', $adminEmail);
            $obfuscated = substr($parts[0], 0, 2) . '***@' . ($parts[1] ?? '');
            header('Location: /api/admin.php?view=reset&step=2&account=' . urlencode($admin['username']) . '&email_hint=' . urlencode($obfuscated), true, 303);
            exit;
        }

        if ($action === 'reset_password') {
            kipa_ensure_admin_columns($db);
            if (kipa_rate_limited($db, 'admin_reset', $remoteKey, 5, 15)) {
                kipa_admin_error('Yêu cầu đặt lại mật khẩu quá nhiều lần. Vui lòng đợi 15 phút rồi thử lại.', 429);
            }
            kipa_record_rate_event($db, 'admin_reset', $remoteKey);
            $account = trim((string)($_POST['account'] ?? ''));
            $otpCode = trim((string)($_POST['otp_code'] ?? ''));
            $token = (string)($_POST['setup_token'] ?? '');
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['new_password_confirm'] ?? '');

            if ($account === '') {
                kipa_admin_error('Vui lòng cung cấp tên đăng nhập hoặc email quản trị.');
            }
            if (strlen($newPassword) < 12 || strlen($newPassword) > 72 || str_contains($newPassword, "\0") || !hash_equals($newPassword, $confirmPassword)) {
                kipa_admin_error('Mật khẩu mới phải có từ 12 đến 72 byte và hai lần nhập phải giống nhau.');
            }

            $hasEmailCol = (bool)$db->query("SHOW COLUMNS FROM kipa_admins LIKE 'email'")->fetch();
            if ($hasEmailCol) {
                $statement = $db->prepare('SELECT id, username, email, password_hash FROM kipa_admins WHERE username = :acc_user OR email = :acc_email LIMIT 1');
                $statement->execute(['acc_user' => $account, 'acc_email' => $account]);
            } else {
                $statement = $db->prepare('SELECT id, username, NULL as email, password_hash FROM kipa_admins WHERE username = :acc_user LIMIT 1');
                $statement->execute(['acc_user' => $account]);
            }
            $admin = $statement->fetch();
            if (!$admin) {
                kipa_admin_error('Tài khoản quản trị không tồn tại.');
            }

            $verified = false;
            // 1. Xác thực bằng OTP Email
            if ($otpCode !== '') {
                $adminEmail = trim((string)($admin['email'] ?? ''));
                if ($adminEmail === '') {
                    kipa_admin_error('Tài khoản này chưa có email để xác thực OTP. Vui lòng sử dụng Mã thiết lập (setup_token).');
                }
                try {
                    $st = $db->prepare(
                        'SELECT id, code_hash, attempts FROM kipa_otp_codes
                         WHERE email = :email AND verified_at IS NULL AND expires_at >= UTC_TIMESTAMP()
                         ORDER BY id DESC LIMIT 1'
                    );
                    $st->execute(['email' => $adminEmail]);
                    $row = $st->fetch();
                } catch (Throwable $e) {
                    $row = null;
                }
                if (!$row) {
                    kipa_admin_error('Mã OTP không đúng hoặc đã hết hạn. Vui lòng gửi lại mã mới.');
                }
                if ((int)$row['attempts'] >= KIPA_OTP_MAX_ATTEMPTS) {
                    kipa_admin_error('Mã OTP đã bị khóa do nhập sai nhiều lần. Vui lòng yêu cầu mã mới.');
                }
                $db->prepare('UPDATE kipa_otp_codes SET attempts = attempts + 1 WHERE id = ?')->execute([$row['id']]);
                if (!hash_equals($row['code_hash'], kipa_otp_hash_code($adminEmail, $otpCode, $config['app_key']))) {
                    kipa_admin_error('Mã OTP không chính xác. Vui lòng kiểm tra lại email.');
                }
                $db->prepare('UPDATE kipa_otp_codes SET verified_at = UTC_TIMESTAMP() WHERE id = ?')->execute([$row['id']]);
                $verified = true;
            }
            // 2. Xác thực bằng Master Setup Token dự phòng
            elseif ($token !== '') {
                if (!hash_equals($config['setup_token'], $token)) {
                    kipa_admin_error('Mã thiết lập bí mật không đúng. Vui lòng kiểm tra lại trong cấu hình máy chủ.');
                }
                $verified = true;
            } else {
                kipa_admin_error('Vui lòng nhập mã OTP gửi về email hoặc mã thiết lập máy chủ.');
            }

            if ($verified) {
                $update = $db->prepare('UPDATE kipa_admins SET password_hash = :password_hash, must_change_password = 0 WHERE id = :id');
                $update->execute([
                    'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                    'id' => (int)$admin['id'],
                ]);

                // Gửi thông báo an ninh nếu có email
                if (!empty($admin['email'])) {
                    try {
                        $smtp = kipa_smtp_config($config);
                        kipa_send_mail(
                            $smtp,
                            $admin['email'],
                            'Cảnh báo: Mật khẩu quản trị KIPA vừa được đặt lại',
                            "Xin chào Quản trị viên KIPA,\n\n"
                            . "Mật khẩu cho tài khoản '{$admin['username']}' vừa được đặt lại thành công vào lúc " . gmdate('Y-m-d H:i:s') . " UTC.\n"
                            . "Nếu không phải bạn thực hiện, vui lòng liên hệ ngay với bộ phận kỹ thuật để bảo vệ hệ thống.\n\n"
                            . "KIPA Việt Hàn\n"
                        );
                    } catch (Throwable $e) {
                        // ignore notify failure
                    }
                }

                session_regenerate_id(true);
                $_SESSION = [];
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                header('Location: /api/admin.php?reset_success=1', true, 303);
                exit;
            }
        }

        if (!isset($_SESSION['admin_id'])) {
            kipa_admin_error('Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }
        if ($action === 'logout') {
            $_SESSION = [];
            session_destroy();
            header('Location: /api/admin.php', true, 303);
            exit;
        }
        if ($currentAdmin && (bool)$currentAdmin['must_change_password'] && $action !== 'change_password') {
            kipa_admin_error('Bạn phải đổi mật khẩu trước khi sử dụng chức năng quản trị.', 403);
        }
        if ($action === 'delete') {
            $id = filter_var($_POST['lead_id'] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                kipa_admin_error('Mã đăng ký không hợp lệ.');
            }
            $statement = $db->prepare('SELECT id FROM kipa_leads WHERE id = :id');
            $statement->execute(['id' => $id]);
            if (!$statement->fetch()) {
                kipa_admin_error('Đăng ký không tồn tại hoặc đã được xóa.');
            }
            $csrf = kipa_h($_SESSION['csrf']);
            $content = '<section class="card"><h1>Xác nhận xóa đăng ký</h1><p>Bạn có chắc chắn muốn xóa đăng ký #' .
                (int)$id . '? Thao tác này không thể hoàn tác.</p>' . kipa_admin_form_start('confirm_delete', $csrf);
            $content .= '<input type="hidden" name="lead_id" value="' . (int)$id .
                '"><button class="danger" type="submit">Xóa vĩnh viễn</button></form> ';
            $content .= '<a href="/api/admin.php">Hủy</a></section>';
            kipa_admin_page('Xác nhận xóa', $content);
        }
        if ($action === 'confirm_delete') {
            $id = filter_var($_POST['lead_id'] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                kipa_admin_error('Mã đăng ký không hợp lệ.');
            }
            $statement = $db->prepare('DELETE FROM kipa_leads WHERE id = :id');
            $statement->execute(['id' => $id]);
            header('Location: /api/admin.php?deleted=1', true, 303);
            exit;
        }
        if ($action === 'change_password') {
            $oldPassword = (string)($_POST['old_password'] ?? '');
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['new_password_confirm'] ?? '');
            $statement = $db->prepare('SELECT password_hash FROM kipa_admins WHERE id = :id');
            $statement->execute(['id' => (int)$_SESSION['admin_id']]);
            $admin = $statement->fetch();
            if (!$admin || !password_verify($oldPassword, $admin['password_hash'])) {
                kipa_admin_error('Mật khẩu hiện tại không đúng.');
            }
            if (strlen($newPassword) < 12 || strlen($newPassword) > 72 || str_contains($newPassword, "\0") || !hash_equals($newPassword, $confirmPassword)) {
                kipa_admin_error('Mật khẩu mới phải có từ 12 đến 72 byte và hai lần nhập phải giống nhau.');
            }
            if (password_verify($newPassword, $admin['password_hash'])) {
                kipa_admin_error('Mật khẩu mới phải khác mật khẩu hiện tại.');
            }
            $statement = $db->prepare('UPDATE kipa_admins SET password_hash = :password_hash, must_change_password = 0 WHERE id = :id');
            $statement->execute([
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => (int)$_SESSION['admin_id'],
            ]);
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            unset($_SESSION['must_change_password']);
            header('Location: /api/admin.php?password_changed=1', true, 303);
            exit;
        }

        if ($action === 'create_admin') {
            $currentRole = (($_SESSION['admin_username'] ?? '') === 'admin' || ((int)($_SESSION['admin_id'] ?? 0) === 1)) ? 'super_admin' : ($_SESSION['admin_role'] ?? 'super_admin');
            if ($currentRole !== 'super_admin' && $currentRole !== 'website_manager') {
                kipa_admin_error('Bạn không có quyền tạo tài khoản nhân sự.', 403);
            }
            kipa_ensure_admin_columns($db);
            $newUsername = trim((string)($_POST['username'] ?? ''));
            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $department = trim((string)($_POST['department'] ?? 'Ban Giám Đốc'));
            $role = trim((string)($_POST['role'] ?? 'super_admin'));
            $scope = trim((string)($_POST['scope'] ?? 'Toàn hệ thống'));
            $password = (string)($_POST['password'] ?? '');
            $mustChange = isset($_POST['must_change_password']) ? 1 : 0;

            if (!preg_match('/^[A-Za-z0-9._-]{3,64}$/', $newUsername)) {
                kipa_admin_error('Tên đăng nhập phải từ 3 đến 64 ký tự (chữ cái, số, ., -, _).');
            }
            if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 160) {
                kipa_admin_error('Họ và tên nhân sự không được để trống (từ 2 đến 160 ký tự).');
            }
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                kipa_admin_error('Địa chỉ email không hợp lệ.');
            }
            if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
                kipa_admin_error('Mật khẩu khởi tạo phải từ 8 đến 72 byte.');
            }

            $validRoles = array_keys(kipa_roles_list());
            if (!in_array($role, $validRoles, true)) {
                kipa_admin_error('Vai trò được chọn không hợp lệ.');
            }

            $dup = $db->prepare('SELECT id FROM kipa_admins WHERE username = :u OR (email IS NOT NULL AND email != "" AND email = :e) LIMIT 1');
            $dup->execute(['u' => $newUsername, 'e' => $email]);
            if ($dup->fetch()) {
                kipa_admin_error('Tên đăng nhập hoặc Email này đã tồn tại trong hệ thống.');
            }

            $stmt = $db->prepare(
                'INSERT INTO kipa_admins (username, full_name, email, phone, password_hash, department, role, scope, status, must_change_password, created_at)
                 VALUES (:username, :full_name, :email, :phone, :password_hash, :department, :role, :scope, "active", :must_change, UTC_TIMESTAMP())'
            );
            $stmt->execute([
                'username' => $newUsername,
                'full_name' => $fullName,
                'email' => $email !== '' ? $email : null,
                'phone' => $phone !== '' ? $phone : null,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'department' => $department,
                'role' => $role,
                'scope' => $scope,
                'must_change' => $mustChange,
            ]);

            header('Location: /api/admin.php?tab=accounts&subview=users&admin_created=1', true, 303);
            exit;
        }

        if ($action === 'toggle_admin_status') {
            $currentRole = (($_SESSION['admin_username'] ?? '') === 'admin' || ((int)($_SESSION['admin_id'] ?? 0) === 1)) ? 'super_admin' : ($_SESSION['admin_role'] ?? 'super_admin');
            if ($currentRole !== 'super_admin' && $currentRole !== 'website_manager') {
                kipa_admin_error('Bạn không có quyền thay đổi trạng thái tài khoản.', 403);
            }
            $targetId = filter_var($_POST['target_id'] ?? null, FILTER_VALIDATE_INT);
            if ($targetId === false || $targetId < 1) {
                kipa_admin_error('Mã tài khoản không hợp lệ.');
            }
            if ($targetId === (int)$_SESSION['admin_id'] || $targetId === 1) {
                kipa_admin_error('Không thể tự khóa tài khoản của bạn hoặc tài khoản Tổng quản trị hệ thống gốc.');
            }
            $target = $db->prepare('SELECT id, status FROM kipa_admins WHERE id = :id');
            $target->execute(['id' => $targetId]);
            $adminRow = $target->fetch();
            if (!$adminRow) {
                kipa_admin_error('Tài khoản không tồn tại.');
            }
            $newStatus = ($adminRow['status'] ?? 'active') === 'active' ? 'locked' : 'active';
            $update = $db->prepare('UPDATE kipa_admins SET status = :st WHERE id = :id');
            $update->execute(['st' => $newStatus, 'id' => $targetId]);
            header('Location: /api/admin.php?tab=accounts&status_updated=1', true, 303);
            exit;
        }

        if ($action === 'delete_admin') {
            $isSuperAdmin = (($_SESSION['admin_username'] ?? '') === 'admin' || ((int)($_SESSION['admin_id'] ?? 0) === 1) || ($_SESSION['admin_role'] ?? 'super_admin') === 'super_admin');
            if (!$isSuperAdmin) {
                kipa_admin_error('Chỉ Super Admin mới có quyền xóa tài khoản.', 403);
            }
            $targetId = filter_var($_POST['target_id'] ?? null, FILTER_VALIDATE_INT);
            if ($targetId === false || $targetId < 1) {
                kipa_admin_error('Mã tài khoản không hợp lệ.');
            }
            if ($targetId === (int)$_SESSION['admin_id'] || $targetId === 1) {
                kipa_admin_error('Không thể xóa tài khoản của bạn hoặc tài khoản Tổng quản trị hệ thống gốc.');
            }
            $del = $db->prepare('DELETE FROM kipa_admins WHERE id = :id');
            $del->execute(['id' => $targetId]);
            header('Location: /api/admin.php?tab=accounts&deleted_admin=1', true, 303);
            exit;
        }

        if ($action === 'import_admins') {
            $isSuperAdmin = (($_SESSION['admin_username'] ?? '') === 'admin' || ((int)($_SESSION['admin_id'] ?? 0) === 1) || ($_SESSION['admin_role'] ?? 'super_admin') === 'super_admin');
            if (!$isSuperAdmin) {
                kipa_admin_error('Chỉ Super Admin mới có quyền nhập dữ liệu vào bảng kipa_admins.', 403);
            }
            kipa_ensure_admin_columns($db);

            $importContent = '';
            if (isset($_FILES['import_file']) && is_uploaded_file($_FILES['import_file']['tmp_name'])) {
                $importContent = (string)file_get_contents($_FILES['import_file']['tmp_name']);
            } elseif (!empty($_POST['import_text'])) {
                $importContent = (string)$_POST['import_text'];
            }

            if (trim($importContent) === '') {
                kipa_admin_error('Vui lòng chọn tệp tin (.sql / .csv) hoặc dán nội dung để nhập.');
            }

            $importedCount = 0;
            if (stripos($importContent, 'INSERT INTO') !== false || stripos($importContent, 'ALTER TABLE') !== false || stripos($importContent, 'REPLACE INTO') !== false || stripos($importContent, 'UPDATE') !== false) {
                $statements = array_filter(array_map('trim', explode(';', $importContent)));
                foreach ($statements as $st) {
                    if ($st === '' || str_starts_with($st, '--')) continue;
                    try {
                        $db->exec($st);
                        $importedCount++;
                    } catch (Throwable) {
                    }
                }
            } else {
                $lines = explode("\n", str_replace("\r", "", $importContent));
                $header = null;
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') continue;
                    $cols = str_getcsv($line);
                    if ($header === null) {
                        $header = array_map('trim', $cols);
                        continue;
                    }
                    if (count($cols) >= 2) {
                        $rowU = trim($cols[1] ?? $cols[0]);
                        $rowName = trim($cols[2] ?? $rowU);
                        $rowEmail = !empty($cols[3]) ? trim($cols[3]) : null;
                        $rowPhone = !empty($cols[4]) ? trim($cols[4]) : null;
                        $rowDept = !empty($cols[5]) ? trim($cols[5]) : 'Marketing';
                        $rowRole = !empty($cols[6]) ? trim($cols[6]) : 'super_admin';
                        $rowScope = !empty($cols[7]) ? trim($cols[7]) : 'Toàn hệ thống';
                        $rowStatus = !empty($cols[8]) ? trim($cols[8]) : 'active';

                        if ($rowU !== '' && preg_match('/^[A-Za-z0-9._-]{3,64}$/', $rowU)) {
                            $check = $db->prepare('SELECT id FROM kipa_admins WHERE username = :u LIMIT 1');
                            $check->execute(['u' => $rowU]);
                            $exists = $check->fetch();
                            if ($exists) {
                                $up = $db->prepare('UPDATE kipa_admins SET full_name = :fn, email = :em, phone = :ph, department = :dp, role = :ro, scope = :sc, status = :st WHERE id = :id');
                                $up->execute([
                                    'fn' => $rowName,
                                    'em' => $rowEmail,
                                    'ph' => $rowPhone,
                                    'dp' => $rowDept,
                                    'ro' => $rowRole,
                                    'sc' => $rowScope,
                                    'st' => $rowStatus,
                                    'id' => (int)$exists['id']
                                ]);
                            } else {
                                $ins = $db->prepare('INSERT INTO kipa_admins (username, full_name, email, phone, password_hash, department, role, scope, status, must_change_password, created_at) VALUES (:u, :fn, :em, :ph, :pw, :dp, :ro, :sc, :st, 0, UTC_TIMESTAMP())');
                                $ins->execute([
                                    'u' => $rowU,
                                    'fn' => $rowName,
                                    'em' => $rowEmail,
                                    'ph' => $rowPhone,
                                    'pw' => password_hash('KipaAdmin@2026', PASSWORD_DEFAULT),
                                    'dp' => $rowDept,
                                    'ro' => $rowRole,
                                    'sc' => $rowScope,
                                    'st' => $rowStatus
                                ]);
                            }
                            $importedCount++;
                        }
                    }
                }
            }

            header('Location: /api/admin.php?tab=accounts&admins_imported=' . $importedCount, true, 303);
            exit;
        }

        if ($action === 'create_student') {
            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $password = (string)($_POST['password'] ?? 'hocvien123456');
            $birthday = trim((string)($_POST['birthday'] ?? '2005-01-15'));
            $gender = trim((string)($_POST['gender'] ?? 'Nam'));
            $address = trim((string)($_POST['address'] ?? 'Hà Nội'));
            $currentProgram = trim((string)($_POST['current_program'] ?? 'Du học Hàn Quốc (D2-2)'));
            $country = trim((string)($_POST['country'] ?? 'Hàn Quốc'));
            $targetDeparture = trim((string)($_POST['target_departure'] ?? 'Tháng 09/2027'));
            $dossierStatus = trim((string)($_POST['dossier_status'] ?? 'Đang chuẩn bị'));
            $progressPercent = max(0, min(100, (int)($_POST['progress_percent'] ?? 30)));
            $advisorName = trim((string)($_POST['advisor_name'] ?? 'Cô Trần Thu Hà'));

            if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                kipa_admin_error('Vui lòng điền họ tên và địa chỉ email học viên hợp lệ.');
            }

            // 1. Kiểm tra và chèn vào kipa_users (cho phép đăng nhập Cổng học viên)
            $hasUsers = (bool)$db->query("SHOW TABLES LIKE 'kipa_users'")->fetch();
            if ($hasUsers) {
                $chkUser = $db->prepare('SELECT id FROM kipa_users WHERE email = :email');
                $chkUser->execute(['email' => $email]);
                if ($chkUser->fetch()) {
                    kipa_admin_error('Email này đã được sử dụng cho một tài khoản học viên khác.');
                }
                $insUser = $db->prepare(
                    'INSERT INTO kipa_users (email, password_hash, full_name, phone, email_verified_at, created_at)
                     VALUES (:email, :password_hash, :full_name, :phone, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
                );
                $insUser->execute([
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'full_name' => $fullName,
                    'phone' => $phone !== '' ? $phone : null,
                ]);
            }

            // 2. Chèn vào kipa_students nếu bảng tồn tại
            $hasStudents = (bool)$db->query("SHOW TABLES LIKE 'kipa_students'")->fetch();
            if ($hasStudents) {
                $chkStudent = $db->prepare('SELECT id FROM kipa_students WHERE email = :email');
                $chkStudent->execute(['email' => $email]);
                if (!$chkStudent->fetch()) {
                    $insStudent = $db->prepare(
                        'INSERT INTO kipa_students (
                            email, full_name, phone, birthday, gender, address,
                            student_status, current_program, country, target_departure,
                            dossier_status, progress_percent, advisor_name, created_at
                        ) VALUES (
                            :email, :full_name, :phone, :birthday, :gender, :address,
                            "Đang học", :current_program, :country, :target_departure,
                            :dossier_status, :progress_percent, :advisor_name, UTC_TIMESTAMP()
                        )'
                    );
                    $insStudent->execute([
                        'email' => $email,
                        'full_name' => $fullName,
                        'phone' => $phone,
                        'birthday' => $birthday,
                        'gender' => $gender,
                        'address' => $address,
                        'current_program' => $currentProgram,
                        'country' => $country,
                        'target_departure' => $targetDeparture,
                        'dossier_status' => $dossierStatus,
                        'progress_percent' => $progressPercent,
                        'advisor_name' => $advisorName,
                    ]);
                }
            }

            header('Location: /api/admin.php?tab=students&student_created=1', true, 303);
            exit;
        }

        if ($action === 'delete_student') {
            $studentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
            if ($studentId && $studentId > 0) {
                $hasStudents = (bool)$db->query("SHOW TABLES LIKE 'kipa_students'")->fetch();
                if ($hasStudents) {
                    $stCheck = $db->prepare('SELECT email FROM kipa_students WHERE id = :id');
                    $stCheck->execute(['id' => $studentId]);
                    $stRow = $stCheck->fetch();
                    if ($stRow) {
                        $stEmail = $stRow['email'];
                        $db->prepare('DELETE FROM kipa_students WHERE id = :id')->execute(['id' => $studentId]);
                        $hasUsers = (bool)$db->query("SHOW TABLES LIKE 'kipa_users'")->fetch();
                        if ($hasUsers) {
                            $db->prepare('DELETE FROM kipa_users WHERE email = :email')->execute(['email' => $stEmail]);
                        }
                    }
                }
            }
            header('Location: /api/admin.php?tab=students&deleted_student=1', true, 303);
            exit;
        }
        kipa_admin_error('Tác vụ không hợp lệ.');
    }

    if ($method !== 'GET') {
        header('Allow: GET, POST');
        kipa_admin_error('Phương thức gửi không được hỗ trợ.');
    }

    if ($currentAdmin && (bool)$currentAdmin['must_change_password']) {
        $content = '<section class="card"><h1>Bắt buộc đổi mật khẩu</h1>';
        $content .= '<p class="message">Đổi mật khẩu ban đầu trước khi truy cập dữ liệu hoặc sử dụng chức năng quản trị.</p>';
        $content .= kipa_admin_form_start('change_password', $_SESSION['csrf']);
        $content .= '<label>Mật khẩu hiện tại<input name="old_password" type="password" required autocomplete="current-password"></label>';
        $content .= '<label>Mật khẩu mới (12–72 byte)<input name="new_password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>';
        $content .= '<label>Nhập lại mật khẩu mới<input name="new_password_confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>';
        $content .= '<p><button type="submit">Đổi mật khẩu</button></p></form>';
        $content .= kipa_admin_form_start('logout', $_SESSION['csrf']) . '<button class="secondary">Đăng xuất</button></form></section>';
        kipa_admin_page('Bắt buộc đổi mật khẩu', $content);
    }

    $db->exec('DELETE FROM kipa_rate_limits WHERE occurred_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
    $adminCount = (int)$db->query('SELECT COUNT(*) FROM kipa_admins')->fetchColumn();
    if ($adminCount === 0) {
        $csrf = kipa_h($_SESSION['csrf']);
        $content = '<section class="card"><h1>Thiết lập quản trị KIPA</h1>';
        $content .= '<p class="muted">Tạo tài khoản quản trị đầu tiên. Hãy lưu thông tin đăng nhập ở nơi an toàn.</p>';
        $content .= '<p class="message">Chỉ người có mã thiết lập trong tệp cấu hình riêng mới có thể tạo tài khoản này.</p>';
        $content .= kipa_admin_form_start('setup', $csrf);
        $content .= '<label>Mã thiết lập<input name="setup_token" type="password" required autocomplete="off"></label>';
        $content .= '<label>Tên đăng nhập<input name="username" required minlength="3" maxlength="64" autocomplete="username"></label>';
        $content .= '<label>Mật khẩu (12–72 byte)<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>';
        $content .= '<label>Nhập lại mật khẩu<input name="password_confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>';
        $content .= '<p><button type="submit">Tạo tài khoản quản trị</button></p></form></section>';
        kipa_admin_page('Thiết lập quản trị', $content);
    }

    if (!isset($_SESSION['admin_id'])) {
        $csrf = kipa_h($_SESSION['csrf']);
        $view = $_GET['view'] ?? '';
        $mode = $_GET['mode'] ?? 'email';
        $step = $_GET['step'] ?? '1';
        $account = trim((string)($_GET['account'] ?? ''));
        $emailHint = trim((string)($_GET['email_hint'] ?? ''));

        if ($view === 'reset') {
            $content = '<section class="card"><h1>Đặt lại mật khẩu quản trị KIPA</h1>';

            if ($mode === 'token') {
                $content .= '<p class="muted">Xác thực bằng Mã thiết lập bí mật (setup_token) từ tệp cấu hình máy chủ để đặt lại mật khẩu khẩn cấp.</p>';
                $content .= kipa_admin_form_start('reset_password', $csrf);
                $content .= '<label>Tên đăng nhập hoặc Email quản trị<input name="account" required minlength="3" maxlength="64" autocomplete="username" placeholder="Ví dụ: admin"></label>';
                $content .= '<label>Mã thiết lập bí mật (setup_token)<input name="setup_token" type="password" required autocomplete="off" placeholder="Khóa bảo mật trong file cấu hình"></label>';
                $content .= '<label>Mật khẩu mới (12–72 byte)<input name="new_password" type="password" required minlength="12" maxlength="72" autocomplete="new-password" placeholder="Tối thiểu 12 ký tự"></label>';
                $content .= '<label>Nhập lại mật khẩu mới<input name="new_password_confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password" placeholder="Nhập lại chính xác"></label>';
                $content .= '<p class="actions" style="margin-top:18px"><button type="submit">Xác nhận đặt lại mật khẩu</button> <a href="/api/admin.php?view=reset" style="margin-left:12px;font-size:14px">← Đổi bằng Mã OTP Email</a> <a href="/api/admin.php" style="margin-left:12px;font-size:14px">Quay lại Đăng nhập</a></p></form>';
            } elseif ($step === '2') {
                $content .= '<p class="message success">✓ Đã gửi mã xác thực OTP 6 số đến email ' . ($emailHint ? '<strong>' . kipa_h($emailHint) . '</strong>' : 'quản trị') . '. Vui lòng kiểm tra hộp thư đến (hoặc hòm thư Spam).</p>';
                $content .= kipa_admin_form_start('reset_password', $csrf);
                $content .= '<input type="hidden" name="account" value="' . kipa_h($account) . '">';
                $content .= '<p class="muted" style="margin-bottom:10px;">Tài khoản quản trị: <strong>' . kipa_h($account) . '</strong></p>';
                $content .= '<label>Mã xác thực OTP (6 chữ số)<input name="otp_code" required pattern="\\d{6}" maxlength="6" autocomplete="one-time-code" placeholder="Nhập 6 số từ email" autofocus></label>';
                $content .= '<label>Mật khẩu mới (12–72 byte)<input name="new_password" type="password" required minlength="12" maxlength="72" autocomplete="new-password" placeholder="Tối thiểu 12 ký tự"></label>';
                $content .= '<label>Nhập lại mật khẩu mới<input name="new_password_confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password" placeholder="Nhập lại chính xác"></label>';
                $content .= '<p class="actions" style="margin-top:18px"><button type="submit">Xác nhận đổi mật khẩu</button> <a href="/api/admin.php?view=reset" style="margin-left:12px;font-size:14px">Gửi lại mã OTP</a> <a href="/api/admin.php" style="margin-left:12px;font-size:14px">Quay lại Đăng nhập</a></p></form>';
            } else {
                $content .= '<p class="muted">Nhập Tên đăng nhập hoặc Email quản trị để nhận mã xác thực OTP gửi về hòm thư của bạn.</p>';
                if (kipa_rate_limited($db, 'admin_otp_send', $remoteKey, 5, 15)) {
                    $content .= '<p class="message">Yêu cầu gửi OTP quá nhiều lần. Vui lòng thử lại sau 15 phút.</p>';
                } else {
                    $content .= kipa_admin_form_start('send_otp', $csrf);
                    $content .= '<label>Tên đăng nhập hoặc Email quản trị<input name="account" required minlength="3" maxlength="191" autocomplete="username" placeholder="Ví dụ: admin hoặc email@kipaviethan.edu.vn" autofocus></label>';
                    $content .= '<p class="actions" style="margin-top:18px"><button type="submit">Gửi mã OTP về Email</button> <a href="/api/admin.php" style="margin-left:12px;font-size:14px">← Quay lại Đăng nhập</a></p></form>';
                    $content .= '<div style="margin-top:20px;border-top:1px solid #e2e8f0;padding-top:14px;"><p class="muted" style="margin-bottom:6px;">Chưa liên kết email hoặc không nhận được thư?</p><a href="/api/admin.php?view=reset&mode=token" style="font-size:13px;">Đặt lại mật khẩu bằng Mã thiết lập máy chủ (setup_token) →</a></div>';
                }
            }
            $content .= '</section>';
            kipa_admin_page('Đặt lại mật khẩu quản trị', $content);
        }

        $content = '<section class="card"><h1>Quản trị đăng ký tư vấn KIPA</h1>';
        if (isset($_GET['reset_success'])) {
            $content .= '<p class="message success">✓ Đã đặt lại mật khẩu quản trị thành công! Vui lòng đăng nhập bằng mật khẩu mới.</p>';
        }
        if (kipa_rate_limited($db, 'login', $remoteKey, 8, 15)) {
            $content .= '<p class="message">Đăng nhập quá nhiều lần. Vui lòng thử lại sau.</p>';
        } else {
            $content .= kipa_admin_form_start('login', $csrf);
            $content .= '<label>Tên đăng nhập<input name="username" required maxlength="64" autocomplete="username"></label>';
            $content .= '<label>Mật khẩu<input name="password" type="password" required autocomplete="current-password"></label>';
            $content .= '<p class="actions" style="margin-top:18px;display:flex;align-items:center;justify-content:space-between;"><button type="submit">Đăng nhập</button> <a href="/api/admin.php?view=reset" style="font-size:13px;font-weight:600;color:#0274bd;text-decoration:none;">Quên mật khẩu?</a></p></form>';
        }
        $content .= '<div style="margin-top:20px;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;">';
        $content .= '<div><strong style="color:#166534;font-size:13px;">🔑 Quên hoặc cần đặt lại mật khẩu?</strong><p style="margin:2px 0 0;font-size:12px;color:#15803d;">Khôi phục nhanh chóng qua mã OTP gửi về Email hoặc qua setup_token.</p></div>';
        $content .= '<a href="/api/admin.php?view=reset" style="display:inline-block;padding:8px 14px;background:#16a34a;color:#ffffff;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;">Đặt lại mật khẩu →</a>';
        $content .= '</div>';
        $content .= '<p class="muted" style="margin-top:16px;border-top:1px solid #e2e8f0;padding-top:14px;">Chỉ tài khoản được ủy quyền mới có thể xem thông tin đăng ký.</p></section>';
        kipa_admin_page('Đăng nhập', $content);
    }

    $exportAction = (string)($_GET['action'] ?? '');
    if ($exportAction === 'export_admins_sql') {
        kipa_ensure_admin_columns($db);
        $stmt = $db->query('SELECT id, username, full_name, email, phone, password_hash, department, role, scope, status, must_change_password, created_at FROM kipa_admins ORDER BY id ASC');
        $rows = $stmt ? $stmt->fetchAll() : [];
        $sql = "-- ==============================================================================\n";
        $sql .= "-- KIPA VIỆT HÀN - XUẤT DỮ LIỆU BẢNG kipa_admins\n";
        $sql .= "-- Cơ sở dữ liệu: nhkip9ij_kipa_forms | Bảng: kipa_admins\n";
        $sql .= "-- Thời gian xuất: " . gmdate('Y-m-d H:i:s') . " UTC\n";
        $sql .= "-- ==============================================================================\n\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `full_name` VARCHAR(160) NOT NULL DEFAULT '' AFTER `username`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `email` VARCHAR(191) NULL DEFAULT NULL AFTER `full_name`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(32) NULL DEFAULT NULL AFTER `email`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `department` VARCHAR(64) NOT NULL DEFAULT 'Ban Giám Đốc' AFTER `phone`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `role` VARCHAR(64) NOT NULL DEFAULT 'super_admin' AFTER `department`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `scope` VARCHAR(255) NOT NULL DEFAULT 'Toàn hệ thống' AFTER `role`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `status` VARCHAR(32) NOT NULL DEFAULT 'active' AFTER `scope`;\n";
        $sql .= "ALTER TABLE `kipa_admins` ADD COLUMN IF NOT EXISTS `must_change_password` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`;\n\n";
        if (!empty($rows)) {
            $sql .= "INSERT INTO `kipa_admins` (`id`, `username`, `full_name`, `email`, `phone`, `password_hash`, `department`, `role`, `scope`, `status`, `must_change_password`, `created_at`)\nVALUES\n";
            $parts = [];
            foreach ($rows as $r) {
                $parts[] = "  (" . (int)$r['id'] . ", " .
                    $db->quote($r['username']) . ", " .
                    $db->quote($r['full_name'] ?? '') . ", " .
                    ($r['email'] !== null ? $db->quote($r['email']) : "NULL") . ", " .
                    ($r['phone'] !== null ? $db->quote($r['phone']) : "NULL") . ", " .
                    $db->quote($r['password_hash']) . ", " .
                    $db->quote($r['department'] ?? 'Ban Giám Đốc') . ", " .
                    $db->quote($r['role'] ?? 'super_admin') . ", " .
                    $db->quote($r['scope'] ?? 'Toàn hệ thống') . ", " .
                    $db->quote($r['status'] ?? 'active') . ", " .
                    (int)($r['must_change_password'] ?? 0) . ", " .
                    $db->quote($r['created_at']) . ")";
            }
            $sql .= implode(",\n", $parts) . "\n";
            $sql .= "ON DUPLICATE KEY UPDATE `full_name`=VALUES(`full_name`), `email`=VALUES(`email`), `phone`=VALUES(`phone`), `department`=VALUES(`department`), `role`=VALUES(`role`), `scope`=VALUES(`scope`), `status`=VALUES(`status`);\n";
        }
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="kipa_admins_export_' . date('Ymd_His') . '.sql"');
        echo $sql;
        exit;
    }

    if ($exportAction === 'export_admins_csv') {
        kipa_ensure_admin_columns($db);
        $stmt = $db->query('SELECT id, username, full_name, email, phone, department, role, scope, status, created_at FROM kipa_admins ORDER BY id ASC');
        $rows = $stmt ? $stmt->fetchAll() : [];
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="kipa_admins_export_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['ID', 'Tên đăng nhập', 'Họ và tên', 'Email', 'Số điện thoại', 'Phòng ban', 'Vai trò (Role)', 'Phạm vi phụ trách', 'Trạng thái', 'Ngày tạo']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['username'],
                $r['full_name'],
                $r['email'] ?? '',
                $r['phone'] ?? '',
                $r['department'],
                $r['role'],
                $r['scope'],
                $r['status'],
                $r['created_at']
            ]);
        }
        fclose($out);
        exit;
    }

    $db->exec('DELETE FROM kipa_leads WHERE created_at < UTC_TIMESTAMP() - INTERVAL 12 MONTH');
    $page = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT);
    $page = $page === false ? 1 : max(1, min(100000, $page));
    $perPage = 50;
    $total = (int)$db->query('SELECT COUNT(*) FROM kipa_leads')->fetchColumn();
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min($page, $totalPages);
    $statement = $db->prepare(
        'SELECT id, form_type, contact_name, phone, email, program, source_page, details_json, created_at
         FROM kipa_leads ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset'
    );
    $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
    $statement->execute();
    $leads = $statement->fetchAll();

    kipa_ensure_admin_columns($db);
    $adminListStmt = $db->query('SELECT id, username, full_name, email, phone, department, role, scope, status, created_at FROM kipa_admins ORDER BY id ASC');
    $allAdmins = $adminListStmt ? $adminListStmt->fetchAll() : [];

    $hasStudents = (bool)$db->query("SHOW TABLES LIKE 'kipa_students'")->fetch();
    $allStudents = [];
    $totalStudents = 0;
    if ($hasStudents) {
        $stListStmt = $db->query('SELECT * FROM kipa_students ORDER BY id DESC');
        $allStudents = $stListStmt ? $stListStmt->fetchAll() : [];
        $totalStudents = count($allStudents);
    }

    $csrf = kipa_h($_SESSION['csrf']);
    $tab = $_GET['tab'] ?? 'accounts';
    $rolesMeta = kipa_roles_list();

    $tabLeadsClass = $tab === 'leads' ? 'nav-tab active' : 'nav-tab';
    $tabAccountsClass = $tab === 'accounts' ? 'nav-tab active' : 'nav-tab';
    $tabMatrixClass = $tab === 'roles_matrix' ? 'nav-tab active' : 'nav-tab';

        $subview = (string)($_GET['subview'] ?? 'users');
    if ($tab === 'roles_matrix') {
        $tab = 'accounts';
        $subview = 'matrix';
    } elseif ($tab === 'roles_cards') {
        $tab = 'accounts';
        $subview = 'roles';
    }

    $totalRoles = 8;
    $totalAssignedUsers = count($allAdmins);
    $totalPermissionGroups = 12;
    $activeCount = 0;
    $roleUserMap = [];
    foreach (array_keys($rolesMeta) as $rk) {
        $roleUserMap[$rk] = [];
    }
    foreach ($allAdmins as $a) {
        if (($a['status'] ?? 'active') === 'active') {
            $activeCount++;
        }
        $rk = (string)($a['role'] ?? 'super_admin');
        if (isset($roleUserMap[$rk])) {
            $roleUserMap[$rk][] = $a;
        }
    }
    $healthPercent = $totalAssignedUsers > 0 ? (int)round(($activeCount / $totalAssignedUsers) * 100) : 100;

    $bannerHtml = '';
    if (isset($_GET['admins_imported'])) {
        $cnt = (int)$_GET['admins_imported'];
        $bannerHtml .= '<div class="banner banner-success">✓ Đã đồng bộ & nhập thành công ' . $cnt . ' bản ghi vào bảng kipa_admins trong CSDL!</div>';
    }
    if (isset($_GET['admin_created'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã tạo tài khoản nhân sự mới thành công và lưu trực tiếp vào CSDL!</div>';
    }
    if (isset($_GET['status_updated'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã cập nhật trạng thái hoạt động của tài khoản trong CSDL!</div>';
    }
    if (isset($_GET['deleted_admin'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã xóa tài khoản nhân sự khỏi CSDL!</div>';
    }
    if (isset($_GET['deleted'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã xóa đăng ký tư vấn khỏi CSDL.</div>';
    }
    if (isset($_GET['student_created'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã tạo tài khoản học viên mới thành công! Học viên có thể đăng nhập ngay vào Cổng thông tin học viên.</div>';
    }
    if (isset($_GET['deleted_student'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã xóa hồ sơ học viên khỏi CSDL!</div>';
    }
    if (isset($_GET['password_changed'])) {
        $bannerHtml .= '<div class="banner banner-success">✓ Đã đổi mật khẩu quản trị thành công.</div>';
    }

    // Build View 1: Team Members Table (AdminOS & Sneat)
    $userRows = '';
    foreach ($allAdmins as $a) {
        $rKey = (string)($a['role'] ?? 'super_admin');
        $rInfo = $rolesMeta[$rKey] ?? [
            'code' => '00', 'title' => $rKey, 'badge' => $rKey, 'color' => '#64748b',
            'bg_color' => '#f1f5f9', 'border_color' => '#cbd5e1'
        ];
        [$initials, $avBg, $avFg] = kipa_avatar_meta($a);
        $st = (string)($a['status'] ?? 'active');
        $isActive = ($st === 'active');
        $stDotColor = $isActive ? '#10b981' : '#ef4444';
        $stText = $isActive ? 'Hoạt động' : 'Đã khóa';
        $stBg = $isActive ? '#ecfdf5' : '#fef2f2';
        $stFg = $isActive ? '#065f46' : '#991b1b';

        $actionsHtml = '';
        if ((int)$a['id'] !== (int)$_SESSION['admin_id']) {
            $toggleTxt = $isActive ? 'Khóa' : 'Mở khóa';
            $toggleColor = $isActive ? '#dc2626' : '#059669';
            $actionsHtml .= kipa_admin_form_start('toggle_admin_status', $csrf) .
                '<input type="hidden" name="target_id" value="' . (int)$a['id'] . '">' .
                '<button type="submit" class="btn-sm" style="background:' . $toggleColor . ';color:#fff;">' . $toggleTxt . '</button></form> ';

            if (($_SESSION['admin_role'] ?? 'super_admin') === 'super_admin') {
                $actionsHtml .= kipa_admin_form_start('delete_admin', $csrf) .
                    '<input type="hidden" name="target_id" value="' . (int)$a['id'] . '">' .
                    '<button type="submit" class="btn-sm" style="background:#64748b;color:#fff;" onclick="return confirm(\'Bạn có chắc chắn muốn xóa tài khoản này khỏi CSDL?\');">Xóa</button></form>';
            }
        } else {
            $actionsHtml = '<span class="chip-root">Đang đăng nhập</span>';
        }

        $fullNameDisplay = !empty($a['full_name']) ? $a['full_name'] : $a['username'];
        $userRows .= '<tr class="user-row" data-dept="' . kipa_h((string)($a['department'] ?? '')) . '" data-role="' . kipa_h($rKey) . '" data-search="' . mb_strtolower(kipa_h($fullNameDisplay . ' ' . $a['username'] . ' ' . ($a['email'] ?? '')), 'UTF-8') . '">
            <td style="width:40px;text-align:center;"><input type="checkbox" class="user-cb"></td>
            <td>
                <div class="user-cell">
                    <div class="avatar-circle" style="background:' . $avBg . ';color:' . $avFg . ';">' . kipa_h($initials) . '</div>
                    <div class="user-meta">
                        <div class="user-name">' . kipa_h($fullNameDisplay) . '</div>
                        <div class="user-handle">@' . kipa_h((string)$a['username']) . '</div>
                    </div>
                </div>
            </td>
            <td>
                <div class="contact-email">' . kipa_h((string)($a['email'] ?? '—')) . '</div>
                <div class="contact-phone">' . kipa_h((string)($a['phone'] ?? '—')) . '</div>
            </td>
            <td><span class="badge-dept">' . kipa_h((string)($a['department'] ?? 'Ban Giám Đốc')) . '</span></td>
            <td>
                <span class="badge-role" style="background:' . $rInfo['bg_color'] . ';color:' . $rInfo['color'] . ';border-color:' . $rInfo['border_color'] . ';">
                    ' . kipa_h($rInfo['code'] . '. ' . $rInfo['title']) . '
                </span>
            </td>
            <td><span class="badge-scope">' . kipa_h((string)($a['scope'] ?? 'Toàn hệ thống')) . '</span></td>
            <td>
                <span class="status-pill" style="background:' . $stBg . ';color:' . $stFg . ';">
                    <span class="status-dot" style="background:' . $stDotColor . ';"></span>
                    ' . $stText . '
                </span>
            </td>
            <td style="white-space:nowrap;text-align:right;">' . $actionsHtml . '</td>
        </tr>';
    }

    // Role options for Create Admin form
    $roleSelectOptions = '';
    foreach ($rolesMeta as $k => $v) {
        $roleSelectOptions .= '<option value="' . kipa_h($k) . '">' . kipa_h($v['code'] . '. ' . $v['title'] . ' — ' . $v['badge']) . '</option>';
    }

    // Build View 2: Sneat-style Roles Cards Grid
    $roleCards = '';
    foreach ($rolesMeta as $rk => $rv) {
        $assigned = $roleUserMap[$rk] ?? [];
        $countU = count($assigned);
        $avatarsStack = '';
        if ($countU > 0) {
            $avatarsStack = '<div class="avatar-stack">';
            $slice = array_slice($assigned, 0, 3);
            foreach ($slice as $u) {
                [$uIn, $uBg, $uFg] = kipa_avatar_meta($u);
                $uName = !empty($u['full_name']) ? $u['full_name'] : $u['username'];
                $avatarsStack .= '<div class="avatar-sm" style="background:' . $uBg . ';color:' . $uFg . ';" title="' . kipa_h($uName) . '">' . kipa_h($uIn) . '</div>';
            }
            if ($countU > 3) {
                $avatarsStack .= '<div class="avatar-sm avatar-more">+' . ($countU - 3) . '</div>';
            }
            $avatarsStack .= '</div>';
        } else {
            $avatarsStack = '<span class="text-muted-xs" style="font-size:12px;color:#94a3b8;">Chưa có nhân sự</span>';
        }

        $roleCards .= '<div class="role-card" style="border-top:3px solid ' . $rv['color'] . ';">
            <div class="role-card-top">
                <div class="role-user-count">Tổng: <strong>' . $countU . '</strong> nhân sự</div>
                ' . $avatarsStack . '
            </div>
            <div class="role-card-header">
                <span class="role-code-badge" style="background:' . $rv['bg_color'] . ';color:' . $rv['color'] . ';">' . $rv['code'] . '</span>
                <h3 class="role-card-title">' . kipa_h($rv['title']) . '</h3>
            </div>
            <div class="role-badge-pill" style="background:' . $rv['bg_color'] . ';color:' . $rv['color'] . ';border-color:' . $rv['border_color'] . ';">
                ' . kipa_h($rv['badge']) . '
            </div>
            <p class="role-card-desc">' . kipa_h($rv['desc']) . '</p>
            <div class="role-card-footer">
                <a href="javascript:void(0)" onclick="openAddUserWithRole(\'' . kipa_h($rk) . '\')" class="role-link" style="color:#2563eb;font-weight:700;">+ Thêm vào vai trò này</a>
                <a href="javascript:void(0)" onclick="filterByRole(\'' . kipa_h($rk) . '\')" class="role-link">Lọc (' . $countU . ')</a>
                <a href="javascript:void(0)" onclick="switchSubview(\'matrix\')" class="role-link secondary">Ma trận quyền →</a>
            </div>
        </div>';
    }

    $roleCards .= '<div class="role-card role-card-add">
        <div class="add-role-illustration" style="width:60px;height:60px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="M12 8v8"></path>
                <path d="M8 12h8"></path>
            </svg>
        </div>
        <h3 class="role-card-title" style="margin-top:8px;text-align:center;">+ Tạo vai trò mới</h3>
        <p class="role-card-desc" style="text-align:center;">Tùy biến nhóm quyền P01-P12 và cấu hình vai trò riêng cho bộ phận.</p>
        <button type="button" class="btn-create-role" style="background:#2563eb;color:#fff;border:0;padding:8px 16px;border-radius:7px;font-weight:700;cursor:pointer;font-size:12px;margin:0 auto;" onclick="switchSubview(\'add\')">+ Thêm tài khoản nhân sự</button>
    </div>';

    // Build View 3: Taskora-style Permission Matrix Table
    $matrixSectionsHtml = '';
    $sectionsData = kipa_permission_sections();
    foreach ($sectionsData as $sec) {
        $secRows = '';
        foreach ($sec['rows'] as $r) {
            $rTitle = $r[0];
            $rBadges = $r[1];
            $tds = '';
            foreach ($rBadges as $b) {
                if ($b === '✅') {
                    $tds .= '<td class="mat-cell"><span class="mat-badge mat-allow" title="Được phép">✅</span></td>';
                } elseif ($b === '🟡') {
                    $tds .= '<td class="mat-cell"><span class="mat-badge mat-cond" title="Có điều kiện / theo phạm vi">🟡</span></td>';
                } else {
                    $tds .= '<td class="mat-cell"><span class="mat-badge mat-deny" title="Không được phép">🔒</span></td>';
                }
            }
            $secRows .= '<tr class="mat-row">
                <td class="mat-func">' . kipa_h($rTitle) . '</td>
                ' . $tds . '
            </tr>';
        }

        $matrixSectionsHtml .= '<div class="mat-section">
            <div class="mat-sec-header">
                <span class="mat-sec-code">' . kipa_h($sec['group_code']) . '</span>
                <span class="mat-sec-title">' . kipa_h($sec['group_title']) . '</span>
            </div>
            <div class="table-wrap">
                <table class="mat-table">
                    <thead>
                        <tr>
                            <th class="mat-th-func">Chức năng chi tiết</th>
                            <th class="mat-th">1. Super Admin</th>
                            <th class="mat-th">2. Website Mgr</th>
                            <th class="mat-th">3. Admissions Mgr</th>
                            <th class="mat-th">4. Admissions Cons</th>
                            <th class="mat-th">5. Content Mgr</th>
                            <th class="mat-th">6. Content & SEO</th>
                            <th class="mat-th">7. SEO Mgr</th>
                            <th class="mat-th">8. Academic Coord</th>
                        </tr>
                    </thead>
                    <tbody>' . $secRows . '</tbody>
                </table>
            </div>
        </div>';
    }

    // Leads Tab Table + Hot Lead Scoring + School/UTM Stats
    $leadsRows = '';
    $hotLeadsCount = 0;
    $warmLeadsCount = 0;
    $utmSchoolStats = [];

    foreach ($leads as $lead) {
        $details = json_decode($lead['details_json'], true);
        if (!is_array($details)) { $details = []; }
        $program = (string)($lead['program'] ?? '');
        $contact = '<strong>' . kipa_h($lead['contact_name']) . '</strong><br>' . kipa_h($lead['phone']);
        if ($lead['email'] !== null) {
            $contact .= '<br>' . kipa_h($lead['email']);
        }

        $utmSource = trim((string)($details['utm_source'] ?? ''));
        $utmMedium = trim((string)($details['utm_medium'] ?? ''));
        $utmCampaign = trim((string)($details['utm_campaign'] ?? ''));
        $schoolName = trim((string)($details['school'] ?? ''));
        $audienceVal = (string)($details['audience'] ?? '');
        $stationSummary = trim((string)($details['station_summary'] ?? ''));
        $notesVal = (string)($details['notes'] ?? '');
        $topicsVal = isset($details['topics']) ? (is_array($details['topics']) ? implode(', ', array_map('strval', $details['topics'])) : (string)$details['topics']) : '';

        $combinedSignals = mb_strtolower($stationSummary . ' ' . $notesVal . ' ' . $topicsVal . ' ' . $audienceVal . ' ' . $program, 'UTF-8');
        $hasPlanner = str_contains($combinedSignals, 'study planner') || str_contains($combinedSignals, 'dự toán:');
        $hasStation = str_contains($combinedSignals, 'trạm 01') || str_contains($combinedSignals, 'trạm 02') || str_contains($combinedSignals, 'trạm 04');
        $isParent = str_contains($combinedSignals, 'phụ huynh');
        $wantsStudyAbroad = str_contains($combinedSignals, 'du học');

        if ($hasPlanner || $isParent || ($hasStation && $wantsStudyAbroad)) {
            $tempKey = 'hot';
            $tempLabel = '🔥 LEAD NÓNG';
            $tempStyle = 'background:#fef2f2;color:#dc2626;border:1px solid #fecaca;';
            $hotLeadsCount++;
        } elseif ($hasStation || $lead['form_type'] === 'unlock_future_event' || $lead['form_type'] === 'consultation' || $lead['form_type'] === 'duhoc_consultation') {
            $tempKey = 'warm';
            $tempLabel = '⚡ LEAD ẤM';
            $tempStyle = 'background:#fffbeb;color:#b45309;border:1px solid #fde68a;';
            $warmLeadsCount++;
        } else {
            $tempKey = 'standard';
            $tempLabel = '❄️ MỚI';
            $tempStyle = 'background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;';
        }

        $sourceBucket = $utmSource !== '' && $utmSource !== 'direct'
            ? $utmSource
            : ($schoolName !== '' ? $schoolName : '');
        if ($sourceBucket !== '') {
            if (!isset($utmSchoolStats[$sourceBucket])) {
                $utmSchoolStats[$sourceBucket] = ['total' => 0, 'hot' => 0];
            }
            $utmSchoolStats[$sourceBucket]['total']++;
            if ($tempKey === 'hot') {
                $utmSchoolStats[$sourceBucket]['hot']++;
            }
        }

        $detailsText = [];
        foreach ($details as $k => $val) {
            if (in_array((string)$k, ['utm_source', 'utm_medium', 'utm_campaign', 'station_summary'], true)) {
                continue;
            }
            $formatted = is_array($val) ? implode(', ', array_map('strval', $val)) : (string)$val;
            if (trim($formatted) !== '') {
                $detailsText[] = (string)$k . ': ' . $formatted;
            }
        }

        $sourceBadges = '<span class="badge-dept" style="background:#e0f2fe;color:#0369a1;">' . kipa_h($lead['form_type']) . '</span>';
        if ($utmSource !== '' && $utmSource !== 'direct') {
            $sourceBadges .= '<br><span class="badge-dept" style="margin-top:4px;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;">📍 ' . kipa_h($utmSource) . '</span>';
        }
        if ($schoolName !== '') {
            $sourceBadges .= '<br><span style="font-size:11px;font-weight:700;color:#0f172a;">🏫 ' . kipa_h($schoolName) . '</span>';
        }
        if ($utmMedium !== '' && $utmMedium !== 'web') {
            $sourceBadges .= '<br><span style="font-size:11px;color:#64748b;">Điểm quét: ' . kipa_h($utmMedium) . '</span>';
        }
        $sourceBadges .= '<br><span style="font-size:11px;color:#94a3b8;">' . kipa_h((string)$lead['source_page']) . '</span>';

        $detailCellHtml = '';
        if ($stationSummary !== '') {
            $detailCellHtml .= '<div style="margin-bottom:6px;padding:6px 8px;border-radius:6px;background:#eff6ff;border:1px solid #bfdbfe;font-size:11px;color:#1e3a8a;max-width:340px;"><strong>🧭 5 Trạm / Study Planner:</strong><br>' . kipa_h($stationSummary) . '</div>';
        }
        $detailCellHtml .= '<pre style="max-width:340px;font:11px monospace;white-space:pre-wrap;color:#334155;">' . kipa_h(implode("\n", $detailsText)) . '</pre>';

        $rowSearchBlob = mb_strtolower(
            $lead['contact_name'] . ' ' . $lead['phone'] . ' ' . (string)$lead['email'] . ' ' .
            $program . ' ' . $utmSource . ' ' . $schoolName . ' ' . $stationSummary . ' ' . $topicsVal . ' ' . $notesVal,
            'UTF-8'
        );

        $leadsRows .= '<tr class="lead-row" data-temp="' . $tempKey . '" data-utm="' . kipa_h($sourceBucket) . '" data-search="' . kipa_h($rowSearchBlob) . '" data-name="' . kipa_h($lead['contact_name']) . '" data-phone="' . kipa_h($lead['phone']) . '" data-school="' . kipa_h($schoolName !== '' ? $schoolName : $utmSource) . '" data-program="' . kipa_h($program) . '" data-summary="' . kipa_h($stationSummary !== '' ? $stationSummary : $topicsVal) . '" data-temp-label="' . kipa_h($tempLabel) . '" data-created="' . kipa_h($lead['created_at']) . '">
            <td>#' . (int)$lead['id'] . '</td>
            <td style="font-size:12px;color:#64748b;white-space:nowrap;">' . kipa_h($lead['created_at']) . '</td>
            <td><span style="display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:800;white-space:nowrap;' . $tempStyle . '">' . $tempLabel . '</span></td>
            <td>' . $contact . '</td>
            <td>' . $sourceBadges . '</td>
            <td style="font-size:12px;font-weight:600;color:#0f172a;">' . kipa_h($program) . '</td>
            <td>' . $detailCellHtml . '</td>
            <td>' . kipa_admin_form_start('delete', $csrf) . '<input type="hidden" name="lead_id" value="' . (int)$lead['id'] . '"><button class="danger btn-sm" type="submit">Xóa</button></form></td>
        </tr>';
    }
    arsort($utmSchoolStats);

    $paginationHtml = '';
    if ($totalPages > 1) {
        $paginationHtml .= '<nav class="actions" style="margin-top:16px;">';
        if ($page > 1) {
            $paginationHtml .= '<a href="/api/admin.php?tab=leads&page=' . ($page - 1) . '" class="btn-secondary">← Trang trước</a>';
        }
        $paginationHtml .= '<span style="font-size:13px;font-weight:600;padding:6px 12px;">Trang ' . $page . ' / ' . $totalPages . '</span>';
        if ($page < $totalPages) {
            $paginationHtml .= '<a href="/api/admin.php?tab=leads&page=' . ($page + 1) . '" class="btn-secondary">Trang sau →</a>';
        }
        $paginationHtml .= '</nav>';
    }

    // Output Complete AdminOS HTML
    echo '<!doctype html><html lang="vi"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>KIPA AdminOS | Hệ thống Phân quyền 8 Vai trò</title>';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    echo '<style>
        :root {
            --bg-body: #f8fafc;
            --bg-sidebar: #091E3A;
            --sidebar-border: #132d52;
            --sidebar-text: #94a3b8;
            --sidebar-hover: #102a4e;
            --sidebar-active: #2563eb;
            --primary: #0F5B9C;
            --border-color: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --radius-md: 10px;
            --radius-lg: 14px;
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg-body);color:var(--text-main);font-family:"Plus Jakarta Sans",system-ui,sans-serif;font-size:14px;line-height:1.5;display:flex;min-height:100vh;}
        .sidebar{width:260px;background:var(--bg-sidebar);border-right:1px solid var(--sidebar-border);display:flex;flex-direction:column;flex-shrink:0;color:#fff;position:sticky;top:0;height:100vh;overflow-y:auto;}
        .brand-header{padding:22px 20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--sidebar-border);}
        .brand-icon{width:38px;height:38px;background:linear-gradient(135deg,#2563eb,#38bdf8);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800;color:#fff;box-shadow:0 4px 10px rgba(37,99,235,0.3);}
        .brand-title{font-size:16px;font-weight:800;letter-spacing:-0.3px;color:#fff;}
        .brand-badge{font-size:10px;background:rgba(56,189,248,0.15);color:#38bdf8;padding:2px 6px;border-radius:4px;font-weight:700;margin-top:2px;display:inline-block;}
        .nav-section-title{padding:20px 20px 8px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#64748b;}
        .nav-menu{display:flex;flex-direction:column;gap:4px;padding:0 12px;}
        .nav-link{display:flex;align-items:center;gap:12px;padding:10px 14px;color:var(--sidebar-text);text-decoration:none;font-weight:600;font-size:13px;border-radius:8px;transition:all .15s ease;}
        .nav-link:hover{background:var(--sidebar-hover);color:#fff;text-decoration:none;}
        .nav-link.active{background:var(--sidebar-active);color:#fff;box-shadow:0 2px 8px rgba(37,99,235,0.35);}
        .nav-link .nav-badge{margin-left:auto;background:rgba(255,255,255,0.2);padding:2px 7px;border-radius:10px;font-size:11px;font-weight:700;}
        .sidebar-footer{margin-top:auto;padding:16px;border-top:1px solid var(--sidebar-border);display:flex;align-items:center;gap:12px;background:rgba(0,0,0,0.15);}
        .user-avatar-sm{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#ef4444,#991b1b);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;}
        .user-info{flex:1;min-width:0;}
        .user-info-name{font-weight:700;font-size:13px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .user-info-role{font-size:11px;color:#94a3b8;}
        .btn-logout{background:transparent;border:1px solid #334155;color:#cbd5e1;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:11px;font-weight:600;}
        .btn-logout:hover{background:#ef4444;border-color:#ef4444;color:#fff;}
        .main-layout{flex:1;min-width:0;display:flex;flex-direction:column;overflow-y:auto;}
        .topbar{background:#fff;border-bottom:1px solid var(--border-color);padding:14px 32px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:20;}
        .topbar-search{display:flex;align-items:center;gap:10px;background:#f1f5f9;padding:8px 14px;border-radius:8px;width:340px;}
        .topbar-search input{border:0;background:transparent;outline:none;width:100%;font-size:13px;font-family:inherit;}
        .topbar-right{display:flex;align-items:center;gap:16px;}
        .content-container{padding:28px 32px;max-width:1400px;margin:0 auto;width:100%;}
        .page-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;flex-wrap:wrap;gap:16px;}
        .page-title{font-size:24px;font-weight:800;color:#081d36;letter-spacing:-0.4px;}
        .page-subtitle{color:var(--text-muted);font-size:13px;margin-top:4px;}
        .btn-primary{background:#2563eb;color:#fff;border:0;padding:10px 18px;border-radius:8px;font-weight:700;cursor:pointer;font-size:13px;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(37,99,235,0.25);}
        .btn-primary:hover{background:#1d4ed8;}
        .btn-secondary{background:#fff;color:#334155;border:1px solid #cbd5e1;padding:10px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;display:inline-flex;align-items:center;gap:6px;}
        .btn-secondary:hover{background:#f8fafc;border-color:#94a3b8;text-decoration:none;}
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:24px;}
        .stat-card{background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:20px;box-shadow:0 1px 3px rgba(0,0,0,0.03);display:flex;align-items:flex-start;justify-content:space-between;}
        .stat-meta-title{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;}
        .stat-value{font-size:28px;font-weight:800;color:#081d36;margin:6px 0 2px;letter-spacing:-0.5px;}
        .stat-desc{font-size:12px;color:#94a3b8;}
        .stat-icon-wrap{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
        .banner{padding:12px 18px;border-radius:var(--radius-md);margin-bottom:20px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;}
        .banner-success{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;}
        .banner-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;}
        .subviews-bar{display:flex;gap:8px;background:#fff;padding:6px;border-radius:10px;border:1px solid var(--border-color);margin-bottom:22px;width:fit-content;flex-wrap:wrap;}
        .subview-btn{border:0;background:transparent;padding:8px 16px;border-radius:7px;font-weight:700;font-size:13px;color:#64748b;cursor:pointer;transition:all .15s ease;display:inline-flex;align-items:center;gap:6px;}
        .subview-btn:hover{background:#f1f5f9;color:#1e293b;}
        .subview-btn.active{background:#2563eb;color:#fff;box-shadow:0 1px 3px rgba(37,99,235,0.25);}
        .add-user-card{background:#fff;border:1px solid #cbd5e1;border-radius:var(--radius-lg);padding:24px;margin-bottom:24px;box-shadow:0 4px 12px rgba(0,0,0,0.04);display:none;}
        .add-user-card.open{display:block;}
        .form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-top:16px;}
        .form-group label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px;}
        .form-group input,.form-group select{width:100%;padding:10px 14px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#f8fafc;outline:none;font-family:inherit;}
        .form-group input:focus,.form-group select:focus{border-color:#2563eb;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,0.15);}
        .table-card{background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:0 1px 4px rgba(0,0,0,0.03);overflow:hidden;}
        .table-toolbar{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;border-bottom:1px solid var(--border-color);flex-wrap:wrap;}
        .table-search{display:flex;align-items:center;gap:8px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:8px 12px;width:300px;}
        .table-search input{border:0;background:transparent;outline:none;width:100%;font-size:13px;font-family:inherit;}
        .filter-select{padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;outline:none;font-family:inherit;}
        .table-wrap{overflow-x:auto;}
        table.data-table{width:100%;border-collapse:collapse;font-size:13px;text-align:left;}
        table.data-table thead th{background:#f8fafc;color:#475569;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;padding:12px 16px;border-bottom:1px solid var(--border-color);white-space:nowrap;}
        table.data-table tbody td{padding:14px 16px;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
        table.data-table tbody tr:hover{background:#f8fafc;}
        .user-cell{display:flex;align-items:center;gap:12px;}
        .avatar-circle{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;}
        .user-name{font-weight:700;color:#0f172a;}
        .user-handle{font-size:12px;color:#64748b;}
        .contact-email{font-weight:500;color:#334155;}
        .contact-phone{font-size:12px;color:#64748b;}
        .badge-dept{background:#f1f5f9;color:#334155;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;display:inline-block;}
        .badge-role{padding:4px 10px;border-radius:6px;font-size:12px;font-weight:700;border:1px solid transparent;display:inline-block;white-space:nowrap;}
        .badge-scope{background:#f8fafc;color:#475569;border:1px solid #e2e8f0;padding:4px 8px;border-radius:6px;font-size:12px;display:inline-block;}
        .status-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;}
        .status-dot{width:7px;height:7px;border-radius:50%;}
        .chip-root{font-size:11px;font-weight:700;color:#64748b;background:#f1f5f9;padding:4px 8px;border-radius:4px;}
        .btn-sm{border:0;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;transition:opacity .15s ease;}
        .btn-sm:hover{opacity:.85;}
        .btn-sm.danger{background:#dc2626;color:#fff;}
        .roles-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;}
        .role-card{background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:22px;box-shadow:0 1px 3px rgba(0,0,0,0.03);display:flex;flex-direction:column;transition:transform .15s ease;}
        .role-card:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,0.06);}
        .role-card-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
        .role-user-count{font-size:13px;color:#64748b;}
        .avatar-stack{display:flex;align-items:center;}
        .avatar-sm{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;margin-left:-8px;border:2px solid #fff;}
        .avatar-stack .avatar-sm:first-child{margin-left:0;}
        .avatar-more{background:#e2e8f0;color:#475569;}
        .role-card-header{display:flex;align-items:center;gap:8px;margin-bottom:8px;}
        .role-code-badge{font-size:11px;font-weight:800;padding:2px 6px;border-radius:4px;}
        .role-card-title{font-size:16px;font-weight:700;color:#081d36;}
        .role-badge-pill{display:inline-block;font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;border:1px solid transparent;margin-bottom:12px;align-self:flex-start;}
        .role-card-desc{font-size:13px;color:#64748b;line-height:1.5;margin-bottom:18px;flex:1;}
        .role-card-footer{display:flex;align-items:center;justify-content:space-between;border-top:1px solid #f1f5f9;padding-top:14px;}
        .role-link{color:#2563eb;text-decoration:none;font-size:12px;font-weight:700;}
        .role-link:hover{text-decoration:underline;}
        .role-link.secondary{color:#64748b;font-weight:600;}
        .role-card-add{border:2px dashed #cbd5e1;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;min-height:240px;}
        .matrix-intro{background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
        .matrix-legend{display:flex;gap:16px;font-size:13px;}
        .mat-section{background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-lg);margin-bottom:20px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.03);}
        .mat-sec-header{background:#f8fafc;padding:12px 18px;border-bottom:1px solid var(--border-color);display:flex;align-items:center;gap:10px;}
        .mat-sec-code{background:#e2e8f0;color:#334155;padding:2px 7px;border-radius:4px;font-size:11px;font-weight:800;}
        .mat-sec-title{font-weight:800;font-size:14px;color:#081d36;}
        table.mat-table{width:100%;border-collapse:collapse;font-size:13px;}
        table.mat-table thead th{background:#fff;color:#475569;font-size:11px;font-weight:700;padding:10px 12px;border-bottom:1px solid var(--border-color);white-space:nowrap;text-align:center;}
        table.mat-table thead th.mat-th-func{text-align:left;width:280px;padding-left:18px;}
        table.mat-table tbody td{padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;}
        table.mat-table tbody td.mat-func{text-align:left;font-weight:600;color:#1e293b;padding-left:18px;}
        .mat-badge{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;font-size:14px;}
        .mat-allow{background:#ecfdf5;}
        .mat-cond{background:#fffbeb;}
        .mat-deny{background:#f8fafc;}
        @media(max-width:900px){body{flex-direction:column;}.sidebar{width:100%;height:auto;position:static;}.content-container{padding:18px;}.topbar{padding:12px 18px;}}
    </style></head><body>';

    echo '<aside class="sidebar">
        <div class="brand-header">
            <div class="brand-icon">K</div>
            <div>
                <div class="brand-title">KIPA AdminOS</div>
                <span class="brand-badge">RBAC Enterprise v2.5</span>
            </div>
        </div>
        <div class="nav-section-title">Tổng quan & Vận hành</div>
        <nav class="nav-menu">
            <a href="/api/admin.php?tab=leads" class="nav-link ' . ($tab === 'leads' ? 'active' : '') . '">
                <span>📋</span>
                <span>Đăng ký tư vấn (Leads)</span>
                <span class="nav-badge">' . $total . '</span>
            </a>
            <a href="/api/admin.php?tab=accounts" class="nav-link ' . ($tab === 'accounts' ? 'active' : '') . '">
                <span>👥</span>
                <span>Nhân sự & Phân quyền</span>
                <span class="nav-badge">' . count($allAdmins) . '</span>
            </a>
            <a href="/api/admin.php?tab=students" class="nav-link ' . ($tab === 'students' ? 'active' : '') . '">
                <span>🎓</span>
                <span>Tài khoản Học viên</span>
                <span class="nav-badge">' . $totalStudents . '</span>
            </a>
            <a href="/api/cms.php" target="_blank" class="nav-link">
                <span>🌐</span>
                <span>Quản trị CMS A–J</span>
                <span style="font-size:10px;color:#94a3b8;">↗</span>
            </a>
            <a href="/api/admin.php?tab=accounts&subview=matrix" class="nav-link">
                <span>📊</span>
                <span>Ma trận 8 Vai trò (RBAC)</span>
            </a>
            <a href="javascript:void(0)" class="nav-link" onclick="alert(\'Nhật ký bảo mật Audit Log đang được ghi nhận trực tiếp vào máy chủ.\');">
                <span>🛡️</span>
                <span>Nhật ký bảo mật</span>
            </a>
            <div style="margin-top:14px;padding:12px 14px 4px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Bảo mật tài khoản</div>
            <a href="/api/admin.php?view=reset" class="nav-link">
                <span>🔑</span>
                <span>Đặt lại / Đổi mật khẩu</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-avatar-sm">SA</div>
            <div class="user-info">
                <div class="user-info-name">' . kipa_h((string)($_SESSION['admin_full_name'] ?? $_SESSION['admin_username'])) . '</div>
                <div class="user-info-role">' . kipa_h((string)($_SESSION['admin_role'] ?? 'super_admin')) . '</div>
            </div>
            ' . kipa_admin_form_start('logout', $csrf) . '<button type="submit" class="btn-logout" title="Đăng xuất">Thoát</button></form>
        </div>
    </aside>';

    echo '<div class="main-layout">
        <header class="topbar">
            <div class="topbar-search">
                <span style="color:#94a3b8;">🔍</span>
                <input type="text" placeholder="Tìm kiếm tài khoản, vai trò, dữ liệu..." id="globalSearchInput" onkeyup="handleSearch(this.value)">
            </div>
            <div class="topbar-right">
                <button type="button" class="btn-secondary" onclick="exportDataCSV()">📥 Xuất CSV</button>
                <div style="font-size:12px;color:#64748b;font-weight:600;">UTC: ' . gmdate('Y-m-d') . '</div>
            </div>
        </header>

        <main class="content-container">
            <div class="page-header">
                <div>
                    <h1 class="page-title">' . ($tab === 'accounts' ? 'Quản lý Nhân sự & Phân quyền (Roles & Permissions)' : 'Quản lý Đăng ký Tư vấn (Leads)') . '</h1>
                    <p class="page-subtitle">' . ($tab === 'accounts' ? 'Hệ thống kiểm soát truy cập theo vai trò (RBAC 8 vai trò chính & 12 nhóm quyền P01-P12) KIPA Việt Hàn.' : 'Danh sách học viên và phụ huynh đăng ký tư vấn du học & xuất khẩu lao động.') . '</p>
                </div>
                ' . ($tab === 'accounts' ? '<div class="header-actions" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <a href="?action=export_admins_sql" class="btn-secondary" style="padding:8px 12px;background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;" title="Tải file .sql để nhập thẳng vào phpMyAdmin">📥 Xuất SQL</a>
                    <a href="?action=export_admins_csv" class="btn-secondary" style="padding:8px 12px;background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;" title="Xuất file CSV cho Excel">📥 Xuất CSV</a>
                    <button type="button" class="btn-secondary" onclick="switchSubview(\'import\')" style="padding:8px 12px;background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">📤 Nhập dữ liệu</button>
                    <button type="button" class="btn-primary" onclick="switchSubview(\'add\')" style="padding:8px 14px;background:#2563eb;color:#fff;border:none;border-radius:6px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">➕ Thêm tài khoản mới</button>
                </div>' : '') . '
            </div>

            ' . $bannerHtml . '

            <div class="stats-grid">
                <div class="stat-card">
                    <div>
                        <div class="stat-meta-title">TỔNG SỐ VAI TRÒ</div>
                        <div class="stat-value">' . $totalRoles . '</div>
                        <div class="stat-desc">8 vai trò chuẩn hóa hệ thống</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:#eff6ff;color:#2563eb;">🛡️</div>
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-meta-title">NHÂN SỰ ĐƯỢC GÁN</div>
                        <div class="stat-value">' . $totalAssignedUsers . '</div>
                        <div class="stat-desc">1 Super Admin + 4 Nhân viên</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:#ecfdf5;color:#059669;">👥</div>
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-meta-title">NHÓM QUYỀN HỆ THỐNG</div>
                        <div class="stat-value">' . $totalPermissionGroups . '</div>
                        <div class="stat-desc">P01 Dashboard → P12 System</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:#f5f3ff;color:#7c3aed;">🧩</div>
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-meta-title">TRẠNG THÁI VẬN HÀNH</div>
                        <div class="stat-value">' . $healthPercent . '%</div>
                        <div class="stat-desc">100% tài khoản hoạt động</div>
                    </div>
                    <div class="stat-icon-wrap" style="background:#ecfdf5;color:#10b981;">⚡</div>
                </div>
            </div>';

    if ($tab === 'accounts') {
        echo '<div class="subviews-bar">
            <button type="button" class="subview-btn ' . ($subview === 'users' ? 'active' : '') . '" onclick="switchSubview(\'users\')" id="btnSubUsers">
                👥 Danh sách Nhân sự (' . count($allAdmins) . ')
            </button>
            <button type="button" class="subview-btn ' . ($subview === 'add' ? 'active' : '') . '" onclick="switchSubview(\'add\')" id="btnSubAdd" style="background:' . ($subview === 'add' ? '#2563eb' : '#f1f5f9') . ';color:' . ($subview === 'add' ? '#fff' : '#1e293b') . ';font-weight:700;">
                ➕ Thêm tài khoản mới
            </button>
            <button type="button" class="subview-btn ' . ($subview === 'import' ? 'active' : '') . '" onclick="switchSubview(\'import\')" id="btnSubImport">
                🔄 Xuất / Nhập CSDL (kipa_admins)
            </button>
            <button type="button" class="subview-btn ' . ($subview === 'roles' ? 'active' : '') . '" onclick="switchSubview(\'roles\')" id="btnSubRoles">
                🏷️ 8 Thẻ Vai trò chính (Sneat)
            </button>
            <button type="button" class="subview-btn ' . ($subview === 'matrix' ? 'active' : '') . '" onclick="switchSubview(\'matrix\')" id="btnSubMatrix">
                📊 Ma trận Phân quyền chi tiết (Taskora)
            </button>
        </div>';

        // VIEW: THÊM TÀI KHOẢN MỚI
        echo '<div id="viewAdd" class="subview-panel" style="display:' . ($subview === 'add' ? 'block' : 'none') . ';">
            <div class="add-user-card open" id="addUserCard" style="display:block;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="font-size:18px;font-weight:800;color:#081d36;">➕ Tạo tài khoản Quản trị & Nhân sự mới</h2>
                    <button type="button" onclick="switchSubview(\'users\')" style="background:none;border:none;font-size:18px;cursor:pointer;color:#64748b;" title="Đóng">✕</button>
                </div>
                <p style="font-size:13px;color:#64748b;margin-top:4px;">Là <strong>Super Admin</strong>, bạn có toàn quyền khởi tạo tài khoản nhân sự, phân bổ 1 trong 8 vai trò và lưu trực tiếp vào CSDL MySQL máy chủ.</p>
                ' . kipa_admin_form_start('create_admin', $csrf) . '
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tên đăng nhập (Username) *</label>
                        <input name="username" id="addUsernameInput" required minlength="3" maxlength="64" placeholder="Ví dụ: nguyene">
                    </div>
                    <div class="form-group">
                        <label>Họ và tên nhân sự *</label>
                        <input name="full_name" required minlength="2" maxlength="160" placeholder="Ví dụ: Nguyễn Văn E">
                    </div>
                    <div class="form-group">
                        <label>Email nhận OTP & Thông báo *</label>
                        <input name="email" type="email" required placeholder="nhansu@kipaviethan.edu.vn">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại liên hệ</label>
                        <input name="phone" placeholder="Ví dụ: 0912 345 679">
                    </div>
                    <div class="form-group">
                        <label>Phòng ban</label>
                        <select name="department">
                            <option value="Marketing">Marketing</option>
                            <option value="SEO">SEO & Kỹ thuật</option>
                            <option value="Tuyển sinh">Tuyển sinh</option>
                            <option value="Đào tạo & Học vụ">Đào tạo & Học vụ</option>
                            <option value="Ban Giám Đốc">Ban Giám Đốc</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Vai trò hệ thống (Role) *</label>
                        <select name="role" id="addRoleSelect">' . $roleSelectOptions . '</select>
                    </div>
                    <div class="form-group">
                        <label>Phạm vi dữ liệu (Scope)</label>
                        <input name="scope" value="Du học" placeholder="Ví dụ: Du học, Toàn Website, Lead được giao...">
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu khởi tạo *</label>
                        <input name="password" type="text" value="Kipa@2026!pass" required minlength="8" maxlength="72">
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="mcp" name="must_change_password" value="1" checked style="width:auto;">
                    <label for="mcp" style="font-size:13px;font-weight:normal;color:#334155;margin:0;">Bắt buộc nhân sự phải đổi mật khẩu ở lần đăng nhập đầu tiên</label>
                </div>
                <div style="margin-top:18px;display:flex;gap:10px;">
                    <button type="submit" class="btn-primary" style="padding:10px 22px;font-weight:700;">+ Lưu và Tạo tài khoản vào CSDL</button>
                    <button type="button" class="btn-secondary" onclick="switchSubview(\'users\')">Quay lại danh sách</button>
                </div>
                </form>
            </div>
        </div>';

        // VIEW: XUẤT NHẬP CSDL (kipa_admins)
        echo '<div id="viewImport" class="subview-panel" style="display:' . ($subview === 'import' ? 'block' : 'none') . ';">
            <div class="add-user-card open" style="display:block;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="font-size:18px;font-weight:800;color:#081d36;">🔄 Xuất & Nhập Dữ liệu CSDL (Bảng kipa_admins)</h2>
                    <button type="button" onclick="switchSubview(\'users\')" style="background:none;border:none;font-size:18px;cursor:pointer;color:#64748b;" title="Đóng">✕</button>
                </div>
                <p style="font-size:13px;color:#64748b;margin-top:4px;">Dữ liệu được đọc/ghi trực tiếp từ bảng <code>kipa_admins</code> trên CSDL MySQL (nhkip9ij_kipa_forms). Bạn có thể xuất file SQL để đối chiếu hoặc nhập file dữ liệu để đồng bộ 1:1 với phpMyAdmin.</p>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px;">
                    <!-- Cột 1: Xuất dữ liệu -->
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:20px;">
                        <h3 style="font-size:16px;font-weight:700;color:#0f172a;margin-bottom:8px;">📥 1. Xuất dữ liệu từ bảng kipa_admins</h3>
                        <p style="font-size:13px;color:#64748b;margin-bottom:16px;">Tải về bản sao lưu toàn bộ cấu trúc và tài khoản đang có trong bảng kipa_admins để lưu trữ hoặc nhập vào phpMyAdmin.</p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <a href="?action=export_admins_sql" class="btn-primary" style="padding:10px 16px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:13px;">
                                📄 Tải tệp .SQL (phpMyAdmin)
                            </a>
                            <a href="?action=export_admins_csv" class="btn-secondary" style="padding:10px 16px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:13px;background:#fff;border:1px solid #cbd5e1;color:#1e293b;">
                                📊 Tải tệp .CSV (Excel)
                            </a>
                        </div>
                        <div style="margin-top:16px;padding:10px 14px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:6px;font-size:12px;color:#065f46;">
                            ✓ Tệp .SQL xuất ra tương thích 100% với phpMyAdmin, tự động bổ sung cột và tài khoản.
                        </div>
                    </div>

                    <!-- Cột 2: Nhập dữ liệu -->
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:20px;">
                        <h3 style="font-size:16px;font-weight:700;color:#0f172a;margin-bottom:8px;">📤 2. Nhập dữ liệu vào bảng kipa_admins</h3>
                        <p style="font-size:13px;color:#64748b;margin-bottom:14px;">Tải lên tệp .sql / .csv hoặc dán các câu lệnh SQL INSERT/UPDATE để nạp tài khoản vào bảng kipa_admins.</p>
                        <form method="post" action="/api/admin.php" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="import_admins">
                            <input type="hidden" name="csrf" value="' . $csrf . '">
                            <div class="form-group" style="margin-bottom:12px;">
                                <label style="font-size:12px;font-weight:600;color:#475569;">Chọn tệp tin (.sql hoặc .csv):</label>
                                <input type="file" name="import_file" accept=".sql,.csv" style="padding:6px;font-size:13px;width:100%;background:#fff;">
                            </div>
                            <div class="form-group" style="margin-bottom:12px;">
                                <label style="font-size:12px;font-weight:600;color:#475569;">Hoặc dán nội dung câu lệnh SQL / CSV:</label>
                                <textarea name="import_text" rows="3" style="width:100%;font-family:monospace;font-size:12px;padding:8px;border:1px solid #cbd5e1;border-radius:6px;" placeholder="Ví dụ: INSERT INTO kipa_admins (username, full_name, email)..."></textarea>
                            </div>
                            <button type="submit" class="btn-primary" style="padding:10px 18px;font-weight:700;width:100%;">🚀 Tiến hành Nhập dữ liệu</button>
                        </form>
                    </div>
                </div>

                <div style="margin-top:20px;padding:16px;background:#fff;border:1px solid #cbd5e1;border-radius:8px;">
                    <h4 style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:8px;">💡 Hướng dẫn đối chiếu 1:1 với phpMyAdmin (cPanel Hosting):</h4>
                    <ol style="font-size:13px;color:#475569;margin-left:20px;line-height:1.6;">
                        <li>Đăng nhập hosting cPanel $\rightarrow$ Mở <strong>phpMyAdmin</strong>.</li>
                        <li>Ở cây cơ sở dữ liệu bên trái, chọn CSDL <code>nhkip9ij_kipa_forms</code> $\rightarrow$ Chọn bảng <code>kipa_admins</code>.</li>
                        <li>Nếu muốn đồng bộ nhanh các cột và tài khoản, nhấp tab <strong>"Nhập" (Import)</strong> ở thanh trên cùng.</li>
                        <li>Chọn tệp <code>kipa_admins_export.sql</code> vừa tải về (hoặc tệp <code>backend/sync_kipa_admins.sql</code>) rồi nhấn nút <strong>"Thực hiện" (Go)</strong>.</li>
                        <li>Hệ thống sẽ cập nhật đầy đủ các trường và tài khoản nhân sự vào thẳng CSDL.</li>
                    </ol>
                </div>
            </div>
        </div>';

        // View 1: Team Members Table
        echo '<div id="viewUsers" class="subview-panel" style="display:' . ($subview === 'users' ? 'block' : 'none') . ';">
            <div class="table-card">
                <div class="table-toolbar">
                    <div class="table-search">
                        <span style="color:#94a3b8;">🔍</span>
                        <input type="text" id="userSearchInput" placeholder="Tìm theo tên, username, email..." onkeyup="filterUserTable()">
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                        <select class="filter-select" id="deptFilter" onchange="filterUserTable()">
                            <option value="">Tất cả phòng ban</option>
                            <option value="Ban Giám Đốc">Ban Giám Đốc</option>
                            <option value="Marketing">Marketing</option>
                            <option value="SEO">SEO</option>
                            <option value="Tuyển sinh">Tuyển sinh</option>
                            <option value="Đào tạo & Học vụ">Đào tạo & Học vụ</option>
                        </select>
                        <select class="filter-select" id="roleFilter" onchange="filterUserTable()">
                            <option value="">Tất cả vai trò (8 vai trò)</option>
                            <option value="super_admin">01. Super Admin</option>
                            <option value="website_manager">02. Website Manager</option>
                            <option value="admissions_manager">03. Admissions Manager</option>
                            <option value="admissions_consultant">04. Admissions Consultant</option>
                            <option value="content_manager">05. Content Manager</option>
                            <option value="content_seo_executive">06. Content & SEO Executive</option>
                            <option value="seo_manager">07. SEO Manager</option>
                            <option value="academic_coordinator">08. Academic Coordinator</option>
                        </select>
                        <button type="button" class="btn-primary" onclick="switchSubview(\'add\')" style="padding:8px 16px;white-space:nowrap;display:inline-flex;align-items:center;gap:6px;">
                            ➕ Thêm tài khoản mới
                        </button>
                    </div>
                </div>
                            <option value="SEO">SEO</option>
                            <option value="Tuyển sinh">Tuyển sinh</option>
                            <option value="Đào tạo & Học vụ">Đào tạo & Học vụ</option>
                        </select>
                        <select class="filter-select" id="roleFilter" onchange="filterUserTable()">
                            <option value="">Tất cả vai trò (8 vai trò)</option>
                            <option value="super_admin">01. Super Admin</option>
                            <option value="website_manager">02. Website Manager</option>
                            <option value="admissions_manager">03. Admissions Manager</option>
                            <option value="admissions_consultant">04. Admissions Consultant</option>
                            <option value="content_manager">05. Content Manager</option>
                            <option value="content_seo_executive">06. Content & SEO Executive</option>
                            <option value="seo_manager">07. SEO Manager</option>
                            <option value="academic_coordinator">08. Academic Coordinator</option>
                        </select>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="data-table" id="usersTable">
                        <thead>
                            <tr>
                                <th style="width:40px;text-align:center;"><input type="checkbox" id="selectAllUsers" onclick="toggleSelectAll(this)"></th>
                                <th>Nhân sự</th>
                                <th>Email / SĐT</th>
                                <th>Phòng ban</th>
                                <th>Vai trò</th>
                                <th>Phạm vi dữ liệu</th>
                                <th>Trạng thái</th>
                                <th style="text-align:right;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>' . $userRows . '</tbody>
                    </table>
                </div>
            </div>
        </div>';

        // View 2: Roles Cards Grid
        echo '<div id="viewRoles" class="subview-panel" style="display:' . ($subview === 'roles' ? 'block' : 'none') . ';">
            <div class="roles-grid">' . $roleCards . '</div>
        </div>';

        // View 3: Taskora Matrix
        echo '<div id="viewMatrix" class="subview-panel" style="display:' . ($subview === 'matrix' ? 'block' : 'none') . ';">
            <div class="matrix-intro">
                <div>
                    <strong style="color:#081d36;font-size:14px;">Quy tắc phân định thẩm quyền:</strong>
                    <span style="color:#64748b;font-size:13px;margin-left:6px;">Áp dụng chuẩn hóa cho 8 vai trò và 12 nhóm quyền chức năng KIPA.</span>
                </div>
                <div class="matrix-legend">
                    <span><span class="mat-badge mat-allow">✅</span> Được phép</span>
                    <span><span class="mat-badge mat-cond">🟡</span> Có điều kiện / theo phạm vi</span>
                    <span><span class="mat-badge mat-deny">🔒</span> Không được phép</span>
                </div>
            </div>
            ' . $matrixSectionsHtml . '
        </div>';

    } elseif ($tab === 'students') {
        // Students Table View
        $stRows = '';
        foreach ($allStudents as $s) {
            $prog = (int)($s['progress_percent'] ?? 0);
            $st = (string)($s['dossier_status'] ?? 'Đang chuẩn bị');
            $stBg = '#eff6ff'; $stFg = '#1d4ed8';
            if (str_contains($st, 'cấp Visa') || str_contains($st, 'Hoàn tất') || str_contains($st, 'xuất cảnh')) {
                $stBg = '#f0fdf4'; $stFg = '#15803d';
            } elseif (str_contains($st, 'Phỏng vấn') || str_contains($st, 'nộp trường')) {
                $stBg = '#fffbeb'; $stFg = '#b45309';
            }
            $init = mb_strtoupper(mb_substr((string)($s['full_name'] ?? 'HV'), 0, 2));
            $stRows .= '<tr>
                <td style="font-weight:bold;color:#1e293b;">#' . (int)$s['id'] . '</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:#e0f2fe;color:#0369a1;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:13px;">' . kipa_h($init) . '</div>
                        <div>
                            <div style="font-weight:700;color:#081d36;">' . kipa_h((string)$s['full_name']) . '</div>
                            <div style="font-size:12px;color:#64748b;">' . kipa_h((string)$s['email']) . ' · ' . kipa_h((string)($s['gender'] ?? 'N/A')) . '</div>
                        </div>
                    </div>
                </td>
                <td style="font-weight:600;color:#334155;">' . kipa_h((string)($s['phone'] ?? 'Chưa có')) . '</td>
                <td>
                    <div style="font-weight:600;color:#0284c7;">' . kipa_h((string)($s['current_program'] ?? 'Chưa phân')) . '</div>
                    <div style="font-size:11px;color:#64748b;">Kỳ bay: ' . kipa_h((string)($s['target_departure'] ?? 'Chưa rõ')) . '</div>
                </td>
                <td>
                    <div style="display:inline-block;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:bold;background:' . $stBg . ';color:' . $stFg . ';margin-bottom:4px;">' . kipa_h($st) . '</div>
                    <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748b;">
                        <div style="width:80px;height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden;">
                            <div style="width:' . $prog . '%;height:100%;background:#0284c7;border-radius:3px;"></div>
                        </div>
                        <span>' . $prog . '%</span>
                    </div>
                </td>
                <td style="font-size:13px;color:#475569;"><strong>' . kipa_h((string)($s['advisor_name'] ?? 'Cô Trần Thu Hà')) . '</strong></td>
                <td>
                    <div style="display:flex;gap:6px;align-items:center;">
                        <a href="/ho-so.html" target="_blank" style="background:#eff6ff;color:#2563eb;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;text-decoration:none;">👁️ Portal</a>
                        ' . kipa_admin_form_start('delete_student', $csrf) . '
                        <input type="hidden" name="student_id" value="' . (int)$s['id'] . '">
                        <button type="submit" style="background:#fef2f2;color:#dc2626;border:none;padding:5px 8px;border-radius:6px;cursor:pointer;" onclick="return confirm(\'Bạn có chắc chắn muốn xóa học viên này khỏi CSDL?\');">🗑️</button></form>
                    </div>
                </td>
            </tr>';
        }

        echo '<div class="subviews-bar">
            <button type="button" class="subview-btn active" onclick="switchStudentTab(\'list\')" id="btnStudentTabList">
                🎓 Danh sách Học viên (' . count($allStudents) . ')
            </button>
            <button type="button" class="subview-btn" onclick="switchStudentTab(\'add\')" id="btnStudentTabAdd" style="background:#059669;color:#fff;font-weight:700;">
                ➕ Tạo tài khoản Học viên mới
            </button>
        </div>

        <div id="viewStudentAdd" class="subview-panel" style="display:none;margin-bottom:20px;">
            <div class="add-user-card open" style="display:block;border-left:4px solid #059669;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="font-size:18px;font-weight:800;color:#081d36;">🎓 Tạo tài khoản Học viên mới & Cấp Cổng Portal</h2>
                    <button type="button" onclick="switchStudentTab(\'list\')" style="background:none;border:none;font-size:18px;cursor:pointer;color:#64748b;" title="Đóng">✕</button>
                </div>
                <p style="font-size:13px;color:#64748b;margin-top:4px;">Tạo tài khoản học viên để học sinh/phụ huynh đăng nhập vào <strong>Cổng thông tin học viên</strong> (<code>/dang-nhap.html</code> &rarr; <code>/ho-so.html</code>) để theo dõi lộ trình visa, tiến độ và tài liệu.</p>
                ' . kipa_admin_form_start('create_student', $csrf) . '
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ và tên học viên *</label>
                        <input name="full_name" required minlength="2" maxlength="160" placeholder="Ví dụ: Nguyễn Phương Linh">
                    </div>
                    <div class="form-group">
                        <label>Email đăng nhập (Tài khoản Portal) *</label>
                        <input name="email" type="email" required placeholder="phuonglinh@gmail.com">
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu khởi tạo *</label>
                        <input name="password" required minlength="6" maxlength="72" value="hocvien123456" placeholder="Mặc định: hocvien123456">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại liên hệ *</label>
                        <input name="phone" required placeholder="0987 654 321">
                    </div>
                    <div class="form-group">
                        <label>Ngày sinh</label>
                        <input name="birthday" type="date" value="2005-06-15">
                    </div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <select name="gender">
                            <option value="Nữ">Nữ</option>
                            <option value="Nam">Nam</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Chương trình theo học *</label>
                        <select name="current_program">
                            <option value="Du học Hàn Quốc (D2-2)">Du học Hàn Quốc (Visa D2-2 Chuyên ngành Đại học)</option>
                            <option value="Du học Hàn Quốc (D4-1)">Du học Hàn Quốc (Visa D4-1 Hệ tiếng)</option>
                            <option value="Du học Úc">Du học Úc (Vocational / Đại học)</option>
                            <option value="Du học Nhật Bản">Du học Nhật Bản (Học bổng / Hệ tiếng)</option>
                            <option value="XKLĐ Hàn Quốc (E-9 EPS)">Xuất khẩu lao động Hàn Quốc (E-9 EPS)</option>
                            <option value="XKLĐ Hàn Quốc (E-7 Kỹ sư)">Xuất khẩu lao động Hàn Quốc (E-7 Kỹ sư)</option>
                            <option value="Đào tạo Tiếng Hàn Topik">Đào tạo Tiếng Hàn KIPA (Topik 1-4)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quốc gia</label>
                        <select name="country">
                            <option value="Hàn Quốc">Hàn Quốc</option>
                            <option value="Úc">Úc</option>
                            <option value="Nhật Bản">Nhật Bản</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Trạng thái hồ sơ ban đầu</label>
                        <select name="dossier_status">
                            <option value="Đang chuẩn bị">Đang chuẩn bị hồ sơ</option>
                            <option value="Đang học tiếng Hàn">Đang học tiếng Hàn & Dịch thuật</option>
                            <option value="Đã nộp trường">Đã gửi hồ sơ sang trường</option>
                            <option value="Phỏng vấn Visa">Đang luyện phỏng vấn Đại sứ quán</option>
                            <option value="Đã cấp Visa">Đã được cấp Visa (Chuẩn bị bay)</option>
                            <option value="Đã xuất cảnh">Đã xuất cảnh an toàn</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tiến độ ban đầu (%)</label>
                        <input name="progress_percent" type="number" min="0" max="100" value="25">
                    </div>
                    <div class="form-group">
                        <label>Kỳ nhập học / Dự kiến bay</label>
                        <input name="target_departure" value="Tháng 09/2027" placeholder="Ví dụ: Tháng 09/2027">
                    </div>
                    <div class="form-group">
                        <label>Cố vấn học tập phụ trách</label>
                        <select name="advisor_name">
                            <option value="Cô Trần Thu Hà">Cô Trần Thu Hà (036 851 3865)</option>
                            <option value="Thầy Nguyễn Văn Tuấn">Thầy Nguyễn Văn Tuấn (0889 2222 55)</option>
                            <option value="Cô Lê Thùy Anh">Cô Lê Thùy Anh (0912 345 678)</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:18px;display:flex;gap:12px;align-items:center;">
                    <button type="submit" class="btn-primary" style="background:#059669;padding:12px 24px;font-size:14px;">
                        ✓ Tạo tài khoản Học viên & Kích hoạt Portal
                    </button>
                    <button type="button" class="btn-secondary" onclick="switchStudentTab(\'list\')">Hủy bỏ</button>
                </div>
                </form>
            </div>
        </div>

        <div id="viewStudentList" class="table-wrap" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
            <table class="data-table" id="studentsTable">
                <thead>
                    <tr>
                        <th>ID</th><th>Học viên & Tài khoản</th><th>Số điện thoại</th><th>Chương trình & Kỳ bay</th><th>Trạng thái & Tiến độ</th><th>Cố vấn học tập</th><th>Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    ' . ($stRows !== '' ? $stRows : '<tr><td colspan="7" style="text-align:center;padding:28px;color:#94a3b8;">Chưa có tài khoản học viên nào. Hãy bấm "Tạo tài khoản Học viên mới" để thêm học sinh đầu tiên!</td></tr>') . '
                </tbody>
            </table>
        </div>';
    } else {
        // Leads Table View + QR UTM School Generator + Hot Lead Analytics
        $utmOptionsHtml = '<option value="">🏫 Tất cả Trường / Nguồn QR</option>';
        $schoolPillsHtml = '';
        foreach ($utmSchoolStats as $srcKey => $stData) {
            $utmOptionsHtml .= '<option value="' . kipa_h($srcKey) . '">' . kipa_h($srcKey) . ' (' . $stData['total'] . ' Lead • ' . $stData['hot'] . ' Nóng)</option>';
            $schoolPillsHtml .= '<button type="button" onclick="selectLeadSchoolFilter(\'' . kipa_h(addslashes($srcKey)) . '\')" style="padding:6px 12px;border-radius:999px;border:1px solid #bfdbfe;background:#eff6ff;color:#1e40af;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                <span>📍 ' . kipa_h($srcKey) . '</span>
                <span style="background:#0284c7;color:#fff;padding:1px 7px;border-radius:999px;font-size:11px;">' . $stData['total'] . '</span>
                ' . ($stData['hot'] > 0 ? '<span style="background:#dc2626;color:#fff;padding:1px 7px;border-radius:999px;font-size:11px;">🔥 ' . $stData['hot'] . '</span>' : '') . '
            </button>';
        }

        echo '<!-- QR UTM GENERATOR CHO TỪNG TRƯỜNG THPT -->
        <div class="table-card" style="margin-bottom:20px;padding:20px;border:1px solid #bfdbfe;background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
                <div>
                    <h2 style="font-size:17px;font-weight:800;color:#081d36;margin:0;">📱 Tạo Link &amp; Mã QR Hội thảo riêng cho từng Trường THPT</h2>
                    <p style="font-size:12.5px;color:#475569;margin-top:3px;">Gõ tên trường → tự động gắn mã UTM theo dõi nguồn Lead &amp; tạo ảnh QR độ nét cao để chèn lên Slide / Standee / Voucher 5TR.</p>
                </div>
                <button type="button" class="btn-secondary" onclick="toggleQrBuilder()" id="btnToggleQrBuilder" style="padding:7px 14px;font-size:12px;">Thu gọn / Mở rộng</button>
            </div>

            <div id="qrBuilderBody" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;align-items:start;">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:4px;">1. Tên Trường THPT / Địa điểm sự kiện *</label>
                        <input id="qrSchoolName" type="text" value="THPT Lê Hồng Phong" oninput="updateQrUtmBuilder()" placeholder="VD: THPT Lê Hồng Phong, THPT Ngô Quyền..." style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:4px;">2. Vị trí đặt mã QR</label>
                            <select id="qrMedium" onchange="updateQrUtmBuilder()" style="width:100%;padding:10px 10px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;">
                                <option value="slide_hoitruong">Slide màn hình hội trường</option>
                                <option value="standee_checkin">Standee quầy Check-in</option>
                                <option value="voucher_5tr">Thẻ cứng Voucher 5TR</option>
                                <option value="offline">Phiếu khảo sát / Tờ rơi</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:4px;">3. Mã chiến dịch (Campaign)</label>
                            <input id="qrCampaign" type="text" value="unlock_your_future" oninput="updateQrUtmBuilder()" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:4px;">Link UTM tự động sinh ra:</label>
                        <div style="display:flex;gap:8px;">
                            <input id="qrGeneratedUrl" type="text" readonly style="flex:1;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:12px;font-family:monospace;background:#f8fafc;color:#0369a1;">
                            <button type="button" onclick="copyQrUtmUrl()" style="padding:9px 14px;background:#0274BD;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;">📋 Copy</button>
                        </div>
                        <div id="qrCopyFeedback" style="font-size:11.5px;color:#059669;font-weight:700;margin-top:4px;min-height:16px;"></div>
                    </div>
                </div>

                <div style="background:#fff;border:1px solid #dbeafe;border-radius:14px;padding:16px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:10px;">
                    <div id="qrPreviewTitle" style="font-size:13px;font-weight:800;color:#081d36;">QR SỰ KIỆN: THPT LÊ HỒNG PHONG</div>
                    <img id="qrPreviewImg" src="" alt="Mã QR sự kiện KIPA theo trường THPT" style="width:170px;height:170px;border:1px solid #e2e8f0;border-radius:10px;padding:6px;background:#fff;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
                        <a id="qrDownloadLink" href="#" target="_blank" rel="noopener noreferrer" download="kipa-qr-event.png" style="padding:8px 14px;background:#081d36;color:#FFF017;border-radius:8px;font-size:12px;font-weight:800;text-decoration:none;">📥 Mở / Tải ảnh QR PNG</a>
                        <a id="qrTestLink" href="#" target="_blank" rel="noopener noreferrer" style="padding:8px 14px;background:#f1f5f9;color:#0f172a;border:1px solid #cbd5e1;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">🔗 Mở test trang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- HOT LEAD SUMMARY + SCHOOL BREAKDOWN -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;margin-bottom:16px;">
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;">
                <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Tổng Lead trang này</div>
                <div style="font-size:24px;font-weight:800;color:#081d36;margin-top:2px;">' . count($leads) . ' <span style="font-size:12px;color:#64748b;font-weight:600;">/ ' . $total . ' tổng</span></div>
            </div>
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:14px 16px;cursor:pointer;" onclick="quickFilterTemp(\'hot\')">
                <div style="font-size:11px;font-weight:800;color:#dc2626;text-transform:uppercase;">🔥 Lead Nóng (Ưu tiên gọi ngay)</div>
                <div style="font-size:24px;font-weight:800;color:#b91c1c;margin-top:2px;">' . $hotLeadsCount . '</div>
            </div>
            <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:14px 16px;cursor:pointer;" onclick="quickFilterTemp(\'warm\')">
                <div style="font-size:11px;font-weight:800;color:#b45309;text-transform:uppercase;">⚡ Lead Ấm (Mời học thử Zalo)</div>
                <div style="font-size:24px;font-weight:800;color:#b45309;margin-top:2px;">' . $warmLeadsCount . '</div>
            </div>
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 16px;">
                <div style="font-size:11px;font-weight:800;color:#15803d;text-transform:uppercase;">🏫 Số Trường / Nguồn QR ghi nhận</div>
                <div style="font-size:24px;font-weight:800;color:#166534;margin-top:2px;">' . count($utmSchoolStats) . '</div>
            </div>
        </div>' . ($schoolPillsHtml !== '' ? '<div style="margin-bottom:16px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;"><span style="font-size:12px;font-weight:700;color:#475569;">Lọc nhanh theo Trường / QR:</span><button type="button" onclick="selectLeadSchoolFilter(\'\')" style="padding:6px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-size:12px;font-weight:700;cursor:pointer;">Tất cả</button>' . $schoolPillsHtml . '</div>' : '') . '

        <div class="table-card">
            <div class="table-toolbar" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:space-between;">
                <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;flex:1;">
                    <div class="table-search" style="min-width:220px;">
                        <span style="color:#94a3b8;">🔍</span>
                        <input id="leadSearchInput" type="text" placeholder="Tìm theo tên, SĐT, trường, Study Planner..." onkeyup="filterLeadsTable()">
                    </div>
                    <select id="leadTempFilter" onchange="filterLeadsTable()" style="padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;font-weight:600;">
                        <option value="">🌡️ Tất cả mức độ</option>
                        <option value="hot">🔥 Chỉ xem LEAD NÓNG</option>
                        <option value="warm">⚡ Chỉ xem LEAD ẤM</option>
                        <option value="standard">❄️ Lead mới khác</option>
                    </select>
                    <select id="leadUtmFilter" onchange="filterLeadsTable()" style="padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;background:#fff;font-weight:600;">
                        ' . $utmOptionsHtml . '
                    </select>
                </div>
                <button type="button" onclick="exportFilteredLeadsCSV()" style="padding:9px 14px;background:#059669;color:#fff;border:none;border-radius:8px;font-size:12.5px;font-weight:700;cursor:pointer;">📥 Xuất CSV Leads đang lọc</button>
            </div>
            <div class="table-wrap">
                <table class="data-table" id="leadsTable">
                    <thead>
                        <tr>
                            <th>ID</th><th>Thời gian (UTC)</th><th>Phân loại</th><th>Liên hệ</th><th>Biểu mẫu / Nguồn QR</th><th>Nhu cầu</th><th>Chi tiết &amp; 5 Trạm</th><th>Tác vụ</th>
                        </tr>
                    </thead>
                    <tbody>' . ($leadsRows !== '' ? $leadsRows : '<tr><td colspan="8" style="text-align:center;padding:24px;color:#94a3b8;">Chưa có đăng ký nào.</td></tr>') . '</tbody>
                </table>
            </div>
        </div>' . $paginationHtml;
    }

    echo '</main></div>';

    // Script
    ?>
    <script>
        function switchSubview(sub) {
            const views = ['users', 'add', 'roles', 'matrix', 'import'];
            views.forEach(v => {
                const el = document.getElementById('view' + v.charAt(0).toUpperCase() + v.slice(1));
                const btn = document.getElementById('btnSub' + v.charAt(0).toUpperCase() + v.slice(1));
                if (el) el.style.display = (v === sub) ? 'block' : 'none';
                if (btn) {
                    if (v === sub) btn.classList.add('active');
                    else btn.classList.remove('active');
                }
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function toggleAddUserForm() {
            switchSubview('add');
        }

        function openAddUserWithRole(roleKey) {
            switchSubview('add');
            const sel = document.getElementById('addRoleSelect');
            if (sel) {
                sel.value = roleKey;
            }
            const inputUser = document.getElementById('addUsernameInput');
            if (inputUser) inputUser.focus();
        }

        function filterUserTable() {
            const search = (document.getElementById('userSearchInput')?.value || '').toLowerCase().trim();
            const dept = document.getElementById('deptFilter')?.value || '';
            const role = document.getElementById('roleFilter')?.value || '';
            const rows = document.querySelectorAll('#usersTable tbody tr.user-row');

            rows.forEach(r => {
                const rSearch = r.getAttribute('data-search') || '';
                const rDept = r.getAttribute('data-dept') || '';
                const rRole = r.getAttribute('data-role') || '';

                const matchSearch = !search || rSearch.includes(search);
                const matchDept = !dept || rDept === dept;
                const matchRole = !role || rRole === role;

                if (matchSearch && matchDept && matchRole) {
                    r.style.display = '';
                } else {
                    r.style.display = 'none';
                }
            });
        }

        function filterByRole(roleKey) {
            switchSubview('users');
            const roleFilter = document.getElementById('roleFilter');
            if (roleFilter) {
                roleFilter.value = roleKey;
                filterUserTable();
            }
        }

        function handleSearch(val) {
            const userSearch = document.getElementById('userSearchInput');
            if (userSearch) {
                userSearch.value = val;
                filterUserTable();
            }
        }

        function toggleSelectAll(master) {
            const cbs = document.querySelectorAll('.user-cb');
            cbs.forEach(cb => cb.checked = master.checked);
        }

        function slugifyVietnamese(str) {
            return (str || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/Đ/g, 'D')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '') || 'su_kien';
        }

        function toggleQrBuilder() {
            const body = document.getElementById('qrBuilderBody');
            if (!body) return;
            body.style.display = (body.style.display === 'none') ? 'grid' : 'none';
        }

        function updateQrUtmBuilder() {
            const schoolInput = document.getElementById('qrSchoolName');
            const mediumInput = document.getElementById('qrMedium');
            const campInput = document.getElementById('qrCampaign');
            const urlOut = document.getElementById('qrGeneratedUrl');
            const imgOut = document.getElementById('qrPreviewImg');
            const titleOut = document.getElementById('qrPreviewTitle');
            const dlLink = document.getElementById('qrDownloadLink');
            const testLink = document.getElementById('qrTestLink');
            if (!schoolInput || !urlOut) return;

            const schoolRaw = schoolInput.value.trim() || 'Hội thảo KIPA';
            const slug = slugifyVietnamese(schoolRaw);
            const utmSource = slug.startsWith('qr_') ? slug : ('qr_' + slug);
            const utmMedium = mediumInput ? mediumInput.value : 'offline';
            const utmCampaign = slugifyVietnamese(campInput ? campInput.value : 'unlock_your_future') || 'unlock_your_future';

            const fullUrl = 'https://kipaviethan.edu.vn/hoi-thao-tu-van-du-hoc/?utm_source=' + encodeURIComponent(utmSource)
                + '&utm_medium=' + encodeURIComponent(utmMedium)
                + '&utm_campaign=' + encodeURIComponent(utmCampaign);

            urlOut.value = fullUrl;
            if (titleOut) titleOut.textContent = 'QR SỰ KIỆN: ' + schoolRaw.toUpperCase();
            const qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=420x420&margin=12&data=' + encodeURIComponent(fullUrl);
            if (imgOut) imgOut.src = qrApiUrl;
            if (dlLink) {
                dlLink.href = qrApiUrl;
                dlLink.setAttribute('download', 'KIPA-QR-' + utmSource + '.png');
            }
            if (testLink) testLink.href = fullUrl;
        }

        function copyQrUtmUrl() {
            const urlOut = document.getElementById('qrGeneratedUrl');
            const fb = document.getElementById('qrCopyFeedback');
            if (!urlOut) return;
            urlOut.select();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(urlOut.value).then(() => {
                    if (fb) fb.textContent = '✓ Đã sao chép link UTM! Bạn có thể dán ngay vào Slide/Canva.';
                });
            } else {
                document.execCommand('copy');
                if (fb) fb.textContent = '✓ Đã sao chép link UTM!';
            }
        }

        function filterLeadsTable() {
            const q = (document.getElementById('leadSearchInput')?.value || '').toLowerCase().trim();
            const temp = document.getElementById('leadTempFilter')?.value || '';
            const utm = document.getElementById('leadUtmFilter')?.value || '';
            const rows = document.querySelectorAll('#leadsTable tbody tr.lead-row');
            rows.forEach(r => {
                const rSearch = r.getAttribute('data-search') || '';
                const rTemp = r.getAttribute('data-temp') || '';
                const rUtm = r.getAttribute('data-utm') || '';
                const okQ = !q || rSearch.includes(q);
                const okT = !temp || rTemp === temp;
                const okU = !utm || rUtm === utm;
                r.style.display = (okQ && okT && okU) ? '' : 'none';
            });
        }

        function quickFilterTemp(tempVal) {
            const sel = document.getElementById('leadTempFilter');
            if (sel) {
                sel.value = (sel.value === tempVal) ? '' : tempVal;
                filterLeadsTable();
            }
        }

        function selectLeadSchoolFilter(utmVal) {
            const sel = document.getElementById('leadUtmFilter');
            if (sel) {
                sel.value = utmVal;
                filterLeadsTable();
            }
        }

        function exportFilteredLeadsCSV() {
            let csv = "\uFEFFID,ThoiGian,PhanLoai,HoTen,SoDienThoai,Truong_NguonQR,ChuongTrinh,TomTat5Tram_NhuCau\n";
            const rows = document.querySelectorAll('#leadsTable tbody tr.lead-row');
            rows.forEach(r => {
                if (r.style.display === 'none') return;
                const id = (r.querySelector('td')?.innerText || '').trim();
                const created = (r.getAttribute('data-created') || '').replace(/"/g, '""');
                const temp = (r.getAttribute('data-temp-label') || '').replace(/"/g, '""');
                const name = (r.getAttribute('data-name') || '').replace(/"/g, '""');
                const phone = (r.getAttribute('data-phone') || '').replace(/"/g, '""');
                const school = (r.getAttribute('data-school') || '').replace(/"/g, '""');
                const prog = (r.getAttribute('data-program') || '').replace(/"/g, '""');
                const summary = (r.getAttribute('data-summary') || '').replace(/"/g, '""');
                csv += `"${id}","${created}","${temp}","${name}","${phone}","${school}","${prog}","${summary}"\n`;
            });
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.setAttribute('download', 'kipa_leads_event_filtered.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('qrSchoolName')) {
                updateQrUtmBuilder();
            }
        });

        function exportDataCSV() {
            let csv = "ID,HoTen,Username,Email,Phone,PhongBan,VaiTro,PhamVi,TrangThai\n";
            const rows = document.querySelectorAll('#usersTable tbody tr.user-row');
            rows.forEach(r => {
                const cells = r.querySelectorAll('td');
                if (cells.length >= 7) {
                    const name = cells[1].querySelector('.user-name')?.innerText.trim() || '';
                    const handle = cells[1].querySelector('.user-handle')?.innerText.replace('@', '').trim() || '';
                    const email = cells[2].querySelector('.contact-email')?.innerText.trim() || '';
                    const phone = cells[2].querySelector('.contact-phone')?.innerText.trim() || '';
                    const dept = cells[3]?.innerText.trim() || '';
                    const role = cells[4]?.innerText.trim() || '';
                    const scope = cells[5]?.innerText.trim() || '';
                    const status = cells[6]?.innerText.trim() || '';
                    csv += '"' + handle + '","' + name + '","' + handle + '","' + email + '","' + phone + '","' + dept + '","' + role + '","' + scope + '","' + status + '"\n';
                }
            });
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.setAttribute("download", "kipa_staff_accounts.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script></body></html>
    <?php
    exit;
} catch (PDOException $error) {
    error_log('[kipa-admin] Database operation failed: ' . $error->getMessage());
    http_response_code(503);
    $msg = '<section class="card"><h1>Trang quản trị đang tạm thời gián đoạn</h1>';
    $msg .= '<p class="message">Lỗi cơ sở dữ liệu: ' . kipa_h($error->getMessage()) . '</p>';
    $msg .= '<p>Vui lòng thử lại hoặc sử dụng Mã thiết lập máy chủ (setup_token) để đặt lại mật khẩu khẩn cấp: <a href="/api/admin.php?view=reset&mode=token" style="font-weight:bold;color:#0274bd;">Đặt lại bằng setup_token →</a></p>';
    $msg .= '<p style="margin-top:14px;"><a href="/api/admin.php">Tải lại trang quản trị</a></p></section>';
    kipa_admin_page('Tạm thời gián đoạn', $msg);
} catch (RuntimeException $error) {
    error_log('[kipa-admin] Configuration failed.');
    http_response_code(503);
    kipa_admin_page('Chưa cấu hình', '<section class="card"><h1>Backend chưa được cấu hình</h1><p>Hãy hoàn tất thiết lập riêng trên hosting trước khi sử dụng.</p></section>');
}
