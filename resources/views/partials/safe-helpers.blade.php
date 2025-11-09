<?php
/**
 * Các helper an toàn dùng trong Blade cho dữ liệu kiểu Model|array|int.
 * Chỉ định nghĩa biến (closure) — không echo ra gì.
 */

/** Lấy id an toàn từ Model|array|int; null nếu không có */
$getId = function ($x) {
    return is_object($x) ? ($x->id ?? null)
         : (is_array($x)  ? ($x['id'] ?? null)
         : (is_int($x)    ? $x : null));
};

/** Truy xuất field an toàn (dựa trên data_get) với giá trị mặc định */
$get = function ($x, $key, $default = null) {
    return data_get($x, $key, $default);
};
