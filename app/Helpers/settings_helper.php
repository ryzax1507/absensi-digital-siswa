<?php

if (!function_exists('get_setting')) {
    function get_setting($key, $default = '') {
        $db = \Config\Database::connect();
        $setting = $db->table('pengaturan')->where('kunci', $key)->orderBy('id', 'DESC')->get()->getRowArray();
        return $setting ? $setting['nilai'] : $default;
    }
}

if (!function_exists('get_logo_url')) {
    function get_logo_url() {
        $logo = get_setting('LOGO_APLIKASI');
        if ($logo && file_exists(FCPATH . 'assets/img/logo/' . $logo)) {
            return base_url('assets/img/logo/' . $logo);
        }
        return base_url('assets/img/sidebar/logo.png');
    }
}
