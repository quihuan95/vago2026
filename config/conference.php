<?php

return [
    'name' => 'VAGO 2026',
    'full_name_en' => 'International Conference of Obstetrics and Gynecology 2026',
    'full_name_vi' => 'Hội nghị Sản phụ khoa Quốc tế 2026',
    'organizer_en' => 'Vietnam Gynaecology and Obstetrics Association',
    'organizer_vi' => 'Hội Phụ sản Việt Nam',
    'prefix' => 'VAGO26',
    'logo' => env('CONFERENCE_LOGO', '/images/logo/logo.png'),
    'favicon' => env('CONFERENCE_FAVICON', '/favicon-32x32.png'),

    'dates' => [
        'start' => '2026-08-27',
        'end' => '2026-08-28',
        'display_en' => '27–28 August 2026',
        'display_vi' => '27–28 tháng 8 năm 2026',
        'display_short_en' => 'Hanoi, 27–28/8/2026',
        'display_short_vi' => 'Hà Nội, 27–28/8/2026',
    ],

    'venue' => [
        'name_en' => 'Meliá Hanoi',
        'name_vi' => 'Meliá Hanoi',
        'address_en' => '44 Ly Thuong Kiet, Cua Nam, Hanoi, Vietnam',
        'address_vi' => '44 Lý Thường Kiệt, Cửa Nam, Hà Nội, Việt Nam',
        'city' => 'Hanoi',
        'country' => 'VN',
    ],

    'venue_maps_url' => env(
        'CONFERENCE_VENUE_MAPS_URL',
        'https://www.google.com/maps/search/?api=1&query=Melia+Hanoi+44+Ly+Thuong+Kiet'
    ),
    'venue_maps_embed' => env(
        'CONFERENCE_VENUE_MAPS_EMBED',
        'https://www.google.com/maps?q=Melia+Hanoi+44+Ly+Thuong+Kiet&output=embed'
    ),

    'format' => [
        'en' => 'Hybrid (in-person and online)',
        'vi' => 'Hybrid (trực tiếp kết hợp trực tuyến)',
    ],

    'contact' => [
        'email' => env('CONFERENCE_CONTACT_EMAIL', 'vago.vn@gmail.com'),
        'registration_form' => env(
            'CONFERENCE_REGISTRATION_FORM',
            'https://docs.google.com/forms/d/e/1FAIpQLScnPqZZVWgJ-pDId2I3IkoN2Gu0L9QMOcLh2AMxm3aJxn7YOg/viewform'
        ),
        'abstract_form' => env(
            'CONFERENCE_ABSTRACT_FORM',
            'https://docs.google.com/forms/d/e/1FAIpQLScnPqZZVWgJ-pDId2I3IkoN2Gu0L9QMOcLh2AMxm3aJxn7YOg/viewform'
        ),
    ],

    'deadlines' => [
        'abstract' => '2026-08-07',
        'abstract_display_en' => '00:00 (GMT+7), 07/08/2026',
        'abstract_display_vi' => '00:00 ngày 07/08/2026 (GMT+7)',
        'acceptance' => '2026-08-15',
        'full_manuscript' => '2026-08-20',
        'early_bird' => '2026-08-01',
    ],

    'locales' => ['en', 'vi'],
    'default_locale' => 'vi',

    'tracks' => require __DIR__.'/abstract_tracks.php',

    /*
     * Display table for the fees page (VND). fee1 / fee2 labels are provisional
     * until the Organizing Committee confirms (on-site vs online, etc.).
     */
    'registration_fees' => [
        [
            'date' => '2026-08-27',
            'date_display_en' => '27/08/2026',
            'date_display_vi' => '27/08/2026',
            'audience_en' => 'Executive Committee members, members and invited delegates',
            'audience_vi' => 'Thành viên BCH, Hội viên và Đại biểu có giấy mời',
            'fee1_en' => 'Free of charge',
            'fee1_vi' => 'Không thu phí',
            'fee2_en' => 'Not applicable',
            'fee2_vi' => 'Không áp dụng',
            'note_en' => 'Only applicable to Executive Committee members, members and invited delegates',
            'note_vi' => 'Chỉ áp dụng cho thành viên BCH, hội viên và đại biểu có giấy mời',
        ],
        [
            'date' => '2026-08-28',
            'date_display_en' => '28/08/2026',
            'date_display_vi' => '28/08/2026',
            'audience_en' => 'Members',
            'audience_vi' => 'Hội viên',
            'fee1_en' => 'VND 2,000,000',
            'fee1_vi' => '2.000.000 đồng',
            'fee2_en' => 'VND 500,000',
            'fee2_vi' => '500.000 đồng',
            'note_en' => null,
            'note_vi' => null,
        ],
        [
            'date' => '2026-08-28',
            'date_display_en' => '28/08/2026',
            'date_display_vi' => '28/08/2026',
            'audience_en' => 'Non-members',
            'audience_vi' => 'Tự do',
            'fee1_en' => 'VND 2,500,000',
            'fee1_vi' => '2.500.000 đồng',
            'fee2_en' => 'VND 700,000',
            'fee2_vi' => '700.000 đồng',
            'note_en' => null,
            'note_vi' => null,
        ],
    ],

    'fee_currency' => 'VND',

    /*
     * Amounts used by the online registration wizard (on-site / fee1 rates, VND).
     * Stored in registrations.amount_usd for legacy column compatibility.
     */
    'fees' => [
        'member' => 2_000_000,
        'non_member' => 2_500_000,
        // Legacy keys kept for older sessions
        'doctor' => 2_500_000,
        'student_trainee_nurse' => 2_000_000,
    ],

    'wire_transfer' => [
        'account_name' => env('WIRE_ACCOUNT_NAME', 'HỘI PHỤ SẢN VIỆT NAM'),
        'account_number' => env('WIRE_ACCOUNT_NUMBER', '12310000033700'),
        'bank_name' => env('WIRE_BANK_NAME', 'Ngân hàng Đầu tư và Phát triển Việt Nam (BIDV)'),
        'bank_branch' => env('WIRE_BANK_BRANCH', 'Quang Trung, Hà Nội'),
        'swift' => env('WIRE_SWIFT', ''),
        'description_en' => 'VAGO26 registration – {delegate_id}',
        'description_vi' => 'Đăng ký VAGO26 – {delegate_id}',
    ],

    'upload' => [
        'identity' => [
            'extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_kb' => 5120,
        ],
        'abstract' => [
            'extensions' => ['doc', 'docx'],
            'max_kb' => 10240,
        ],
        'payment_proof' => [
            'extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_kb' => 5120,
        ],
    ],

    'mail' => [
        'cc' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('MAIL_CC', ''))
        ))),
        'secretariat_fallback' => env('MAIL_SECRETARIAT', 'vago.vn@gmail.com'),
    ],
];
