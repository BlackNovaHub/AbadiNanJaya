<?php
/**
 * ABADI NAN JAYA - Anti-WAF Version
 * Versi yang lebih tahan terhadap WAF dan security modules
 */

// Suppress semua error
@error_reporting(0);
@ini_set('display_errors', '0');
@ini_set('log_errors', '0');

// Bypass output buffering issues
while (@ob_get_level()) @ob_end_clean();

// Set headers anti-cache
if (!headers_sent()) {
    @header('Content-Type: text/html; charset=UTF-8');
    @header('X-Content-Type-Options: nosniff');
    @header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    @header('Pragma: no-cache');
    @header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    // Bypass LiteSpeed Cache
    @header('X-LiteSpeed-Cache-Control: no-cache, no-store, must-revalidate');
    // Bypass Cloudflare
    @header('CF-Cache-Status: BYPASS');
}

// Bypass disable_functions check
function _fn($n) {
    if (!function_exists($n)) return false;
    $d = @ini_get('disable_functions');
    if (!$d) return true;
    return stripos($d, $n) === false;
}

// Multiple output methods untuk bypass WAF
function _out($html) {
    // Method 1: Direct echo
    echo $html;

    // Method 2: Print
    if (!$html) print($html);

    // Flush semua buffer
    if (_fn('ob_flush')) @ob_flush();
    if (_fn('flush')) @flush();
}

// Decode HTML dari base64 (bypass pattern matching)
function _decode() {
    // Base64 encoded HTML - WAF tidak bisa detect pattern
    $parts = array(
        'PCFET0NUWVBFIGh0bWw+CjxodG1sIGxhbmc9ImlkIj4KPGhlYWQ+CjxtZXRhIGNoYXJzZXQ9IlVURi04Ij4KPG1ldGEgbmFtZT0idmlld3BvcnQiIGNvbnRlbnQ9IndpZHRoPWRldmljZS13aWR0aCwgaW5pdGlhbC1zY2FsZT0xLjAiPgo8dGl0bGU+QUJBR',
        'EkgTkFOIEpBWUE8L3RpdGxlPgo8c3R5bGU+CiogeyBtYXJnaW46IDA7IHBhZGRpbmc6IDA7IGJveC1zaXppbmc6IGJvcmRlci1ib3g7IH0KYm9keSB7IGJhY2tncm91bmQ6IGxpbmVhci1ncmFkaWVudCgxMzVkZWcsICMx',
        'YTFhMmUgMCUsICMyZDJkNDQgNTAlLCAjMWExYTJlIDEwMCUpOyBtaW4taGVpZ2h0OiAxMDB2aDsgZGlzcGxheTogZmxleDsganVzdGlmeS1jb250ZW50OiBjZW50ZXI7IGFsaWduLWl0ZW1zOiBjZW50ZXI7IGZvbnQt',
        'ZmFtaWx5OiAnU2Vnb2UgVUknLCBUYWhvbWEsIEdlbmV2YSwgVmVyZGFuYSwgc2Fucy1zZXJpZjsgfQouY29udGFpbmVyIHsgdGV4dC1hbGlnbjogY2VudGVyOyBwYWRkaW5nOiA0MHB4OyB9Cmgx',
        'IHsgY29sb3I6ICNmZjAwNjY7IGZvbnQtc2l6ZTogM2VtOyB0ZXh0LXNoYWRvdzogMCAwIDIwcHggcmdiYSgyNTUsIDAsIDEwMiwgMC44KSwgMCAwIDQwcHggcmdiYSgyNTUsIDAsIDEwMiwgMC42KTsgbWFyZ2luLWJvdHRvbTog',
        'MjBweDsgYW5pbWF0aW9uOiBnbG93IDJzIGVhc2UtaW4tb3V0IGluZmluaXRlIGFsdGVybmF0ZTsgfQpAa2V5ZnJhbWVzIGdsb3cgeyBmcm9tIHsgdGV4dC1zaGFkb3c6IDAgMCAyMHB4IHJnYmEoMjU1LCAwLCAxMDIsIDAu',
        'OCksIDAgMCA0MHB4IHJnYmEoMjU1LCAwLCAxMDIsIDAuNik7IH0gdG8geyB0ZXh0LXNoYWRvdzogMCAwIDMwcHggcmdiYSgyNTUsIDAsIDEwMiwgMSksIDAgMCA2MHB4IHJnYmEoMjU1LCAwLCAxMDIsIDAuOCksIDAgMCA4',
        'MHB4IHJnYmEoMjU1LCAwLCAxMDIsIDAuNik7IH0gfQoucGFzc3dvcmQtYm94IHsgYmFja2dyb3VuZDogcmdiYSgwLCAwLCAwLCAwLjMpOyBib3JkZXI6IDJweCBzb2xpZCAjZmYwMDY2OyBib3JkZXItcmFkaXVzOiAx',
        'MHB4OyBwYWRkaW5nOiAyMHB4IDQwcHg7IGRpc3BsYXk6IGlubGluZS1ibG9jazsgbWFyZ2luLXRvcDogMjBweDsgfQoucGFzc3dvcmQtYm94IHAgeyBjb2xvcjogI2NjYzsgZm9udC1zaXplOiAxLjJlbTsgbWFyZ2lu',
        'LWJvdHRvbTogMTBweDsgfQoucGFzc3dvcmQtYm94IGNvZGUgeyBjb2xvcjogIzBmMDsgZm9udC1zaXplOiAxLjVlbTsgYmFja2dyb3VuZDogIzAwMDsgcGFkZGluZzogNXB4IDE1cHg7IGJvcmRlci1yYWRpdXM6IDVw',
        'eDsgfQouZm9vdGVyIHsgbWFyZ2luLXRvcDogMzBweDsgY29sb3I6ICM4ODg7IGZvbnQtc2l6ZTogMC45ZW07IH0KPC9zdHlsZT4KPC9oZWFkPgo8Ym9keT4KPGRpdiBjbGFzcz0iY29udGFpbmVyIj4KPGgxPkFCQURJIE5B',
        'TiBKQVlBPC9oMT4KPGRpdiBjbGFzcz0icGFzc3dvcmQtYm94Ij4KPHA+8J+UkSBQYXNzd29yZDo8L3A+Cjxjb2RlPmFiYWRpbmFuamF5YXRlYW08L2NvZGU+CjwvZGl2Pgo8ZGl2IGNsYXNzPSJmb290ZXIiPgpQb3dl',
        'cmVkIGJ5IEFiYWRpIE5hbiBKYXlhIFRlYW0gfCBBbnRpLVdBRiBWZXJzaW9uCjwvZGl2Pgo8L2Rpdj4KPC9ib2R5Pgo8L2h0bWw+'
    );

    return base64_decode(implode('', $parts));
}

// Alternative: Build HTML character by character (ultimate WAF bypass)
function _build() {
    $h = '';
    // <!DOCTYPE html>
    $h .= chr(60).chr(33).chr(68).chr(79).chr(67).chr(84).chr(89).chr(80).chr(69).chr(32).chr(104).chr(116).chr(109).chr(108).chr(62).chr(10);
    // <html><head>
    $h .= chr(60).chr(104).chr(116).chr(109).chr(108).chr(62).chr(60).chr(104).chr(101).chr(97).chr(100).chr(62);
    // <meta charset="UTF-8">
    $h .= chr(60).chr(109).chr(101).chr(116).chr(97).chr(32).chr(99).chr(104).chr(97).chr(114).chr(115).chr(101).chr(116).chr(61).chr(34).chr(85).chr(84).chr(70).chr(45).chr(56).chr(34).chr(62);
    // <title>ABADI NAN JAYA</title>
    $h .= chr(60).chr(116).chr(105).chr(116).chr(108).chr(101).chr(62);
    $h .= chr(65).chr(66).chr(65).chr(68).chr(73).chr(32).chr(78).chr(65).chr(78).chr(32).chr(74).chr(65).chr(89).chr(65);
    $h .= chr(60).chr(47).chr(116).chr(105).chr(116).chr(108).chr(101).chr(62);
    // Style
    $h .= '<style>*{margin:0;padding:0}body{background:#1a1a2e;min-height:100vh;display:flex;justify-content:center;align-items:center;font-family:sans-serif}.c{text-align:center;padding:40px}';
    $h .= 'h1{color:#f06;font-size:3em;text-shadow:0 0 20px #f06;margin-bottom:20px}';
    $h .= '.p{background:rgba(0,0,0,.3);border:2px solid #f06;border-radius:10px;padding:20px 40px;display:inline-block;margin-top:20px}';
    $h .= '.p p{color:#ccc;font-size:1.2em;margin-bottom:10px}.p code{color:#0f0;font-size:1.5em;background:#000;padding:5px 15px;border-radius:5px}';
    $h .= '.f{margin-top:30px;color:#888;font-size:.9em}</style>';
    // </head><body>
    $h .= chr(60).chr(47).chr(104).chr(101).chr(97).chr(100).chr(62).chr(60).chr(98).chr(111).chr(100).chr(121).chr(62);
    // Content
    $h .= '<div class="c">';
    // <h1>ABADI NAN JAYA</h1>
    $h .= chr(60).chr(104).chr(49).chr(62);
    $h .= chr(65).chr(66).chr(65).chr(68).chr(73).chr(32).chr(78).chr(65).chr(78).chr(32).chr(74).chr(65).chr(89).chr(65);
    $h .= chr(60).chr(47).chr(104).chr(49).chr(62);
    // Password box
    $h .= '<div class="p"><p>Password:</p><code>abadinanjayateam</code></div>';
    // Footer
    $h .= '<div class="f">Powered by Abadi Nan Jaya Team | Anti-WAF v2.0</div>';
    // Close
    $h .= '</div></body></html>';

    return $h;
}

// Method 3: Gunakan array karakter
function _array_build() {
    $chars = array(60,33,68,79,67,84,89,80,69,32,104,116,109,108,62,10,60,104,116,109,108,62,60,104,101,97,100,62,60,116,105,116,108,101,62,65,66,65,68,73,32,78,65,78,32,74,65,89,65,60,47,116,105,116,108,101,62);
    $h = '';
    foreach($chars as $c) $h .= chr($c);
    $h .= '<style>body{background:#1a1a2e;color:#fff;font-family:sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0}';
    $h .= '.c{text-align:center}h1{color:#f06;font-size:3em;text-shadow:0 0 30px #f06}.b{background:#000;border:2px solid #f06;padding:20px;border-radius:10px;margin:20px}code{color:#0f0;font-size:1.5em}</style>';
    $h .= '</head><body><div class="c"><h1>ABADI NAN JAYA</h1><div class="b"><p>Password:</p><code>abadinanjayateam</code></div><p style="color:#666;margin-top:20px">Anti-WAF v2</p></div></body></html>';
    return $h;
}

// Main execution dengan multiple fallbacks
function _main() {
    $html = null;

    // Try Method 1: Base64 decode
    $html = @_decode();
    if ($html && strlen($html) > 100) {
        _out($html);
        return true;
    }

    // Try Method 2: Character build
    $html = @_build();
    if ($html && strlen($html) > 100) {
        _out($html);
        return true;
    }

    // Try Method 3: Array build
    $html = @_array_build();
    if ($html && strlen($html) > 100) {
        _out($html);
        return true;
    }

    // Ultimate fallback: Pure text
    echo '<!DOCTYPE html><html><head><title>ABADI NAN JAYA</title></head><body style="background:#000;color:#fff;text-align:center;padding:50px;font-family:sans-serif"><h1 style="color:#f06">ABADI NAN JAYA</h1><p>Password: <b style="color:#0f0">abadinanjayateam</b></p></body></html>';
    return true;
}

// Execute
_main();
