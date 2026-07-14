<?php

namespace investmap\utility;

class Helper
{
    public static function formatSizeUnits(int $bytes): ?string
    {
        if ($bytes == 0) {
            return null;
        }
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }

    public static function shortContent(string $content, int $limit = 20): string
    {
        $content = html_entity_decode(strip_tags($content));
        //preg_match_all('/\w+/u', $content, $matches);
        $words = explode(' ', $content);

        $firstWords = array_slice($words, 0, $limit);

        return implode(' ', $firstWords);
    }

    public static function cardClassToTypeMapper(): array
    {
        return [
            1 => "property",
            2 => "industrial",
            3 => "tech",
            4 => "partner",
        ];
    }

    public static function typeToCardClass(int $type): string
    {
        $className = Helper::cardClassToTypeMapper();
        return isset($className[$type]) ? $className[$type] : $className[1];
    }
}
