<?php

function logofy($image)
{
    if ($image) {
        return $image;
    } else {
        return asset('/doi/assets/branding/fw-logo-icon.png');
    }
}
