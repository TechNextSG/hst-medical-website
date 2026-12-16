<?php
/* LOCAL TEST SITE ONLY (WordPress Playground runs on SQLite, not MySQL).
   WP EasyCart uses three MySQL forms the SQLite translator cannot read; MySQL runs them as written:
   1. table-qualified columns in an INSERT column list: INSERT INTO t( t.col )
   2. CONVERT_TZ( x, @@session.time_zone, '+00:00' ) - the test site's clock is already UTC
   3. TIMESTAMPDIFF( SECOND, UTC_TIMESTAMP(), NOW() ) - the server's UTC offset, 0 here
   Not needed, and not to be copied, on a real MySQL host. */
if (class_exists('WP_SQLite_DB') || (defined('DB_ENGINE') && DB_ENGINE === 'sqlite')) {
    add_filter('query', function ($q) {
        if (stripos(ltrim($q), 'INSERT') === 0) {
            $q = preg_replace_callback('/^(\s*INSERT\s+INTO\s+`?(\w+)`?\s*\()([^)]*)\)/i', function ($m) {
                return $m[1] . preg_replace('/`?' . preg_quote($m[2], '/') . '`?\./', '', $m[3]) . ')';
            }, $q);
        }
        if (stripos($q, 'CONVERT_TZ') !== false) {
            $q = preg_replace('/CONVERT_TZ\(\s*([\w.`]+)\s*,\s*@@session\.time_zone\s*,\s*\'\+00:00\'\s*\)/i', '$1', $q);
        }
        if (stripos($q, 'TIMESTAMPDIFF( SECOND, UTC_TIMESTAMP(), NOW() )') !== false) {
            $q = str_ireplace('TIMESTAMPDIFF( SECOND, UTC_TIMESTAMP(), NOW() )', '0', $q);
        }
        return $q;
    });
}
