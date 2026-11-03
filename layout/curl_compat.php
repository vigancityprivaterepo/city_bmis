<?php
// TCPDF 6.11 lists cURL options in class constants, so loading it fails with
// "Undefined constant CURLOPT_..." when PHP's curl extension is not loaded.
// Under XAMPP's Apache it often is not: Apache's own libssh2/nghttp2 DLLs shadow
// the ones php_curl.dll needs. These are libcurl's fixed values. TCPDF only uses
// them to download remote files, which BMIS never asks it to do.
if (!extension_loaded('curl')) {
    foreach ([
        'CURLOPT_CONNECTTIMEOUT' => 78, 'CURLOPT_MAXREDIRS' => 68, 'CURLOPT_PROTOCOLS' => 181,
        'CURLPROTO_HTTP' => 1, 'CURLPROTO_HTTPS' => 2, 'CURLPROTO_FTP' => 4, 'CURLPROTO_FTPS' => 8,
        'CURLOPT_SSL_VERIFYHOST' => 81, 'CURLOPT_SSL_VERIFYPEER' => 64, 'CURLOPT_TIMEOUT' => 13,
        'CURLOPT_USERAGENT' => 10018, 'CURLOPT_FAILONERROR' => 45, 'CURLOPT_RETURNTRANSFER' => 19913,
        'CURLOPT_FOLLOWLOCATION' => 52, 'CURLOPT_URL' => 10002, 'CURLINFO_HTTP_CODE' => 2097154,
    ] as $name => $value) {
        if (!defined($name)) {
            define($name, $value);
        }
    }
}
