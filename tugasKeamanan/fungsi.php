<?php
function caesar_encrypt($text, $shift = 3) {
    $result = '';
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        if (ctype_alpha($char)) {
            $ascii = ord($char);
            $base = ctype_upper($char) ? 65 : 97;
            $result .= chr(($ascii - $base + $shift) % 26 + $base);
        } else {
            $result .= $char;
        }
    }
    return $result;
}
function caesar_decrypt($text, $shift = 3) {
    return caesar_encrypt($text, 26 - $shift);
}
?>