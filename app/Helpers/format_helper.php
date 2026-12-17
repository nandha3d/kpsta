<?php

if (!function_exists('display_date')) {

    /**
     * Format a stored date for display, or return $fallback when there isn't a
     * usable one.
     *
     * Rows imported into this database can carry MySQL's zero date
     * ('0000-00-00 00:00:00'). strtotime() maps that to a negative year, so
     * date() rendered it as "Nov 30, -0001" on the public pages. Anything that
     * isn't a real date is treated as absent instead.
     */
    function display_date($value, $format = 'M d, Y', $fallback = '') {
        if (empty($value)) {
            return $fallback;
        }

        // Zero dates, in the usual variants
        if (strpos((string) $value, '0000-00-00') === 0) {
            return $fallback;
        }

        $timestamp = strtotime($value);
        if ($timestamp === FALSE || $timestamp <= 0) {
            return $fallback;
        }

        return date($format, $timestamp);
    }
}

if (!function_exists('posted_filename')) {

    /**
     * Read a client-supplied file name from POST, safely.
     *
     * Two problems this solves:
     *
     *  1. The callers read $_POST['pdfName'] directly, so a request without
     *     that field raised "Undefined array key" (a notice on PHP 7, a
     *     warning on PHP 8).
     *  2. The value was concatenated straight onto an upload directory and
     *     handed to unlink(), so a name like "../../config/database.php"
     *     escaped the intended directory. basename() strips any path, and
     *     leading dots are removed so the result cannot be a traversal
     *     fragment or a dotfile.
     *
     * @param  string $key POST field to read.
     * @return string      A bare file name, or '' when absent/unusable.
     */
    function posted_filename($key) {
        if (!isset($_POST[$key]) OR !is_string($_POST[$key])) {
            return '';
        }

        $name = basename(trim($_POST[$key]));
        $name = ltrim($name, '.');

        // Reject anything that still carries a separator or a null byte.
        if ($name === '' OR strpbrk($name, "/\\\0") !== FALSE) {
            return '';
        }

        return $name;
    }

}

if (!function_exists('plain_text')) {

    /**
     * Turn stored rich-text HTML into clean plain text for share messages and
     * meta tags: strips tags, decodes entities (&nbsp;, &amp; ...) and
     * collapses whitespace. Optionally truncates to $limit characters.
     */
    function plain_text($html, $limit = 0) {
        $text = strip_tags(str_ireplace(['<br>', '<br/>', '<br />', '</p>'], ' ', (string) $html));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text); // decoded &nbsp;
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($limit > 3 && mb_strlen($text) > $limit) {
            $text = rtrim(mb_substr($text, 0, $limit - 3)) . '...';
        }
        return $text;
    }
}

if (!function_exists('news_share_image')) {

    /**
     * Build (once) a WhatsApp/Facebook friendly preview image for a news photo.
     *
     * WhatsApp only shows the large preview card when og:image is a landscape
     * image under ~300 KB; larger files are ignored and it falls back to the
     * favicon. This creates a 1200x630 centre-cropped JPEG in uploads/news/og/
     * and returns ['url', 'width', 'height'], or null when it can't.
     */
    function news_share_image($fileName) {
        $fileName = basename(trim((string) $fileName));
        if ($fileName === '' || !function_exists('imagecreatetruecolor')) {
            return null;
        }

        $srcPath = FCPATH . 'uploads/news/' . $fileName;
        if (!is_file($srcPath)) {
            return null;
        }

        $ogDir   = FCPATH . 'uploads/news/og/';
        $ogName  = pathinfo($fileName, PATHINFO_FILENAME) . '_og.jpg';
        $ogPath  = $ogDir . $ogName;
        $w = 1200; $h = 630;

        if (!is_file($ogPath) || filemtime($ogPath) < filemtime($srcPath)) {
            $info = @getimagesize($srcPath);
            if (!$info) {
                return null;
            }
            switch ($info[2]) {
                case IMAGETYPE_JPEG: $src = @imagecreatefromjpeg($srcPath); break;
                case IMAGETYPE_PNG:  $src = @imagecreatefrompng($srcPath); break;
                case IMAGETYPE_GIF:  $src = @imagecreatefromgif($srcPath); break;
                case IMAGETYPE_WEBP: $src = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($srcPath) : false; break;
                default: $src = false;
            }
            if (!$src) {
                return null;
            }

            $sw = imagesx($src); $sh = imagesy($src);
            $dst = imagecreatetruecolor($w, $h);
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));

            // Centre-crop to 1.91:1 (keep the upper part for tall photos/posters).
            $targetRatio = $w / $h;
            if ($sw / $sh > $targetRatio) {
                $cw = (int) round($sh * $targetRatio); $ch = $sh;
                $cx = (int) round(($sw - $cw) / 2);   $cy = 0;
            } else {
                $cw = $sw; $ch = (int) round($sw / $targetRatio);
                $cx = 0;   $cy = (int) round(($sh - $ch) / 4);
            }
            imagecopyresampled($dst, $src, 0, 0, $cx, $cy, $w, $h, $cw, $ch);

            if (!is_dir($ogDir)) {
                @mkdir($ogDir, 0755, true);
            }
            // Step quality down until the file is comfortably under 300 KB.
            foreach ([82, 72, 62, 52] as $q) {
                if (!@imagejpeg($dst, $ogPath, $q)) {
                    break;
                }
                clearstatcache(true, $ogPath);
                if (filesize($ogPath) < 280 * 1024) {
                    break;
                }
            }
            imagedestroy($src);
            imagedestroy($dst);
            if (!is_file($ogPath)) {
                return null;
            }
        }

        return [
            'url'    => base_url('uploads/news/og/' . rawurlencode($ogName)) . '?v=' . filemtime($ogPath),
            'width'  => $w,
            'height' => $h,
        ];
    }
}
