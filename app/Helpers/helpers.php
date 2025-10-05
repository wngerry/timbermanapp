<?php

// Helpers untuk filter dan sorting

if (!function_exists('remove_filter')) {
    /**
     * Generate URL untuk menghapus filter tertentu
     */
    function remove_filter($key)
    {
        $query = request()->query();
        unset($query[$key]);
        
        return url()->current() . '?' . http_build_query($query);
    }
}

if (!function_exists('sort_url')) {
    /**
     * Generate URL untuk sorting
     */
    function sort_url($column)
    {
        $query = request()->query();
        $currentSort = request('sort', 'created_at');
        $currentDirection = request('direction', 'desc');
        
        if ($currentSort == $column) {
            $query['direction'] = $currentDirection == 'asc' ? 'desc' : 'asc';
        } else {
            $query['sort'] = $column;
            $query['direction'] = 'asc';
        }
        
        return url()->current() . '?' . http_build_query($query);
    }
}

if (!function_exists('is_active_filter')) {
    /**
     * Cek apakah filter aktif
     */
    function is_active_filter($key, $value)
    {
        return request($key) == $value;
    }
}