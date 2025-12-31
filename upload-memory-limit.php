<?php
/**
 * Plugin Name: FiveMoreTalents - Upload Memory Limit
 * Description: Limits memory usage during file uploads to prevent upload errors and Cloudflare-related issues, improving site stability and performance.
 * Author: Five More Talents
 * Author URI: https://fivemoretalents.com
 * Version: 1.0.0
 * License: GPL2
 * Text Domain: wp-upload-memory-limit
 * Requires at least: 4.0
 * Tested up to: 6.8
 * Requires PHP: 8.0
 *
 * @copyright: 2025 Five More Talents (support@fivemoretalents.com)
 **/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
/**
 * Set the upload size limit to 100MB.
 *
 * @param int $size The current upload size limit.
 *
 * @return int The new upload size limit.
 */
function fmt_upload_size_limit( $size ) {
    $limit_mb = 100;
    return $limit_mb * 1024 * 1024;
}
add_filter( 'upload_size_limit', 'fmt_upload_size_limit' );
