<?php

declare(strict_types=1);

const SITE_DATA_FILE = __DIR__ . '/../data/site.json';

function site_defaults(): array
{
    return [
        'site_title' => '거림소방(주) · 거림스마트솔루션(주)',
        'site_subtitle' => 'Fire Safety and Smart Safety Platform',
        'hero_title' => '소방 현장과 스마트 경보 기술을 분리 운영하는 안전 전문 그룹',
        'hero_desc' => '거림소방(주)은 소방시설 관리업과 소방공사업을 중심으로 운영하고, 거림스마트솔루션(주)은 게이트웨이, IoT 기반 스마트 경보 시스템과 빅트리-X AI 자율주행로봇 연구개발을 별도 축으로 전개합니다.',
        'hero_badge1' => 'AI EVENT ANALYTICS',
        'hero_badge2' => 'EDGE GATEWAY TELEMETRY',
        'hero_badge3' => 'REAL-TIME SAFETY SIGNAL',
        'pill_fire' => '거림소방(주) : 소방시설 관리업 · 소방공사업',
        'pill_smart' => '거림스마트솔루션(주) : 게이트웨이 · IoT · 스마트 경보 · 빅트리-X',
        'pill_mode' => 'AI DATA CENTER · SATELLITE COMMUNICATION MODE',
        'hero_notice_title' => '관리자 모드로 직접 수정 가능',
        'hero_notice_desc' => '신뢰의 안전, 과학의 스마트',
        'hero_metric1_title' => '24/7',
        'hero_metric1_desc' => '위험경보 데이터 스트림',
        'hero_metric2_title' => 'EDGE + APP',
        'hero_metric2_desc' => '게이트웨이에서 모바일까지 즉시 전달',
        'hero_metric3_title' => 'AI READY',
        'hero_metric3_desc' => '빅트리-X 연계 연구개발 확장',
        'hero_metric4_title' => 'DATA FABRIC',
        'hero_metric4_desc' => '현장 이벤트를 통합 관제형 데이터로 표준화',
        'hero_metric5_title' => 'SAT-COM VIEW',
        'hero_metric5_desc' => '우주 통신 시각 언어 기반의 직관적 모니터링',
        'hero_metric6_title' => 'DIGITAL TWIN',
        'hero_metric6_desc' => '설비 상태를 디지털 모델로 예측 대응',
        'ceo_name' => '조복현',
        'phone' => '010-5368-6119',
        'address' => '강원도 동해시 통상자원부 자유무역 청사 1층',
        'company_intro_title' => '현장 소방 운영과 스마트 안전기술을 각기 다른 축으로 운영합니다',
        'company_intro_desc' => '거림소방(주)은 현장 기반 소방 사업을 담당하고, 거림스마트솔루션(주)은 IoT와 AI 기술을 접목한 스마트 안전 솔루션을 전개합니다.',
        'services_intro_title' => '소방 운영 사업과 스마트 안전기술 사업을 나누어 소개합니다',
        'services_intro_desc' => '방문자가 두 회사의 사업영역을 한눈에 구분할 수 있도록, 소방 현장형 사업과 기술형 사업을 각각 분리해 정리했습니다.',
        'fire_company_title' => '거림소방(주)',
        'fire_company_desc' => '소방시설 관리업, 소방공사업을 중심으로 시설 점검, 유지관리, 현장 대응 체계를 담당합니다.',
        'smart_company_title' => '거림스마트솔루션(주)',
        'smart_company_desc' => '게이트웨이와 IoT 기반으로 아파트와 빌딩의 소방 관련 위험경보를 스마트폰으로 전달하는 기술을 운영합니다.',
        'fire_services_title' => '거림소방(주) 사업 영역',
        'fire_services_desc' => '소방시설 관리, 공사, 점검 및 현장 중심 유지관리 체계를 운영합니다.',
        'smart_services_title' => '거림스마트솔루션(주) 사업 영역',
        'smart_services_desc' => 'AI·IoT·게이트웨이 기반 스마트 경보 전달 및 데이터 기반 안전 운영 기술을 전개합니다.',
        'orbit_section_title' => 'AI · IoT · 게이트웨이 · 데이터 통합 안내',
        'orbit_section_desc' => '실시간 위성 궤도 시각화와 함께 안전 신호가 AI 분석, IoT 센서 수집, 게이트웨이 중계, 데이터 관제로 이어지는 과학적 운영 흐름을 한눈에 안내합니다.',
        'orbit_card1_title' => 'AI ANALYTICS',
        'orbit_card1_desc' => '위험 패턴을 예측 분석해 대응 우선순위를 자동 계산',
        'orbit_card2_title' => 'IOT SENSING',
        'orbit_card2_desc' => '현장 센서 이벤트를 초단위로 수집해 이상 신호 감지',
        'orbit_card3_title' => 'GATEWAY ROUTING',
        'orbit_card3_desc' => '엣지 게이트웨이에서 모바일 경보 채널로 안정 전송',
        'orbit_card4_title' => 'DATA COMMAND',
        'orbit_card4_desc' => '통합 데이터 관제로 추적, 기록, 보고 체계를 표준화',
        'orbit_card5_title' => 'EDGE SECURITY',
        'orbit_card5_desc' => '분산 현장 장비와 네트워크 구간을 다층 보안으로 보호',
        'orbit_card6_title' => 'PREDICTIVE RESPONSE',
        'orbit_card6_desc' => '누적 이벤트 데이터를 기반으로 사전 대응 시나리오를 추천',
        'logo_fire' => 'images/logo-kelim-fire.svg',
        'logo_smart' => 'images/logo-kelim-smart.svg',
        'hero_image' => 'images/space-satellite.svg',
        'company_image' => 'images/company-placeholder.svg',
        'service_image' => 'images/service-placeholder.svg',
        'cert_pdf' => '',
        'cert_pdf_title' => '표창장(도지사) PDF 보기',
        'gallery_images' => [],
        'gallery_captions' => [],
    ];
}

function site_load_data(): array
{
    $defaults = site_defaults();
    if (!is_file(SITE_DATA_FILE)) {
        return $defaults;
    }

    $json = file_get_contents(SITE_DATA_FILE);
    if ($json === false) {
        return $defaults;
    }

    $data = json_decode($json, true);
    if (!is_array($data)) {
        return $defaults;
    }

    return array_merge($defaults, $data);
}

function site_save_data(array $input): bool
{
    $defaults = site_defaults();
    $merged = array_merge($defaults, $input);

    $json = json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    return file_put_contents(SITE_DATA_FILE, $json . PHP_EOL, LOCK_EX) !== false;
}

function site_asset_path(string $value, string $fallback): string
{
    $value = trim($value);
    if ($value === '') {
        return $fallback;
    }

    $safePrefix = preg_match('/^(images|uploads)\//', $value) === 1;
    if (!$safePrefix) {
        return $fallback;
    }

    $full = __DIR__ . '/../' . $value;
    if (!is_file($full)) {
        return $fallback;
    }

    return $value;
}

function site_gallery_paths($value): array
{
    if (!is_array($value)) {
        return [];
    }

    $result = [];
    foreach ($value as $item) {
        if (!is_string($item)) {
            continue;
        }
        $path = site_asset_path($item, '');
        if ($path !== '') {
            $result[] = $path;
        }
    }

    return array_values(array_unique($result));
}

function site_gallery_captions($value): array
{
    if (!is_array($value)) {
        return [];
    }

    $result = [];
    foreach ($value as $path => $caption) {
        if (!is_string($path) || !is_string($caption)) {
            continue;
        }

        $safePath = site_asset_path($path, '');
        $safeCaption = trim($caption);
        if ($safePath === '' || $safeCaption === '') {
            continue;
        }

        $result[$safePath] = $safeCaption;
    }

    return $result;
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
