<?php

namespace App\Services\BladeServices;

use App\DTOs\ClientSearchResultDTO;
use App\Support\BucketContext;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CommentsColorService
{
    public static function GetCommentBGColor($color) {
        $colorfound = BucketContext::db()
                ->table('COLORES')
                ->where('ID', $color)
                ->first();
        if(!$colorfound) {
            dd($color);
        }
        return CommentsColorService::vbIntToHex($colorfound->COLOR);
    }

    public static function GetCommentForeColor($color) {
        $color = BucketContext::db()
                ->table('COLORES')
                ->where('ID', $color)
                ->first();
        return CommentsColorService::vbIntToHex($color->LETRA);
    }

    public static function vbIntToHex($vb_int) {
        $color_components = CommentsColorService::convertARGBtoHEX6($vb_int);
        // Format to a 6-digit hex string (ignoring alpha for standard web hex color)
        $hex = sprintf("#%02x%02x%02x", $color_components['r'], $color_components['g'], $color_components['b']);
        return $hex;
    }

    public static function convertARGBtoHEX6(string $vb_int) {
        $vb_int = (int)$vb_int;

        // Use bitwise operations to extract components
        // PHP treats integers as signed 32-bit on most systems.

        // Red component (bits 16-23)
        $r = ($vb_int >> 16) & 0xFF;
        // Green component (bits 8-15)
        $g = ($vb_int >> 8) & 0xFF;
        // Blue component (bits 0-7)
        $b = $vb_int & 0xFF;
        // Alpha component (bits 24-31). Often 255 for opaque colors in VB.NET
        $a = ($vb_int >> 24) & 0xFF;

        // Return as an associative array
        return [
            'r' => $r,
            'g' => $g,
            'b' => $b,
            'a' => $a
        ];
    }


}