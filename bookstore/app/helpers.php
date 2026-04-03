<?php

if (!function_exists('book_cover')) {
    function book_cover($image, $alt = 'Book Cover', $placeholder = true)
    {
        if ($image) {
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                return $image;
            }
            return asset('storage/' . $image);
        }
        
        if ($placeholder) {
            return 'https://placehold.co/400x500/C9A227/white?text=' . urlencode($alt);
        }
        
        return null;
    }
}

if (!function_exists('slider_image')) {
    function slider_image($image, $alt = 'Slide', $placeholder = true)
    {
        if ($image) {
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                return $image;
            }
            return asset('storage/' . $image);
        }
        
        if ($placeholder) {
            return 'https://placehold.co/600x800/C9A227/white?text=' . urlencode($alt);
        }
        
        return null;
    }
}
