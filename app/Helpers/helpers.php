<?php

use Illuminate\Support\Str;

if (! function_exists('waLink')) {
    /**
     * Build a WhatsApp click-to-chat link with a prefilled message.
     */
    function waLink(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) config('travel.wa_number', '6281234567890'));

        if (Str::startsWith($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        $link = 'https://wa.me/'.$number;

        if ($message !== '') {
            $link .= '?text='.rawurlencode($message);
        }

        return $link;
    }
}

if (! function_exists('waNumberDisplay')) {
    /**
     * Human friendly WhatsApp number, e.g. +62 812-3456-7890.
     */
    function waNumberDisplay(): string
    {
        $number = preg_replace('/\D+/', '', (string) config('travel.wa_number', '6281234567890'));

        if (Str::startsWith($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        if (Str::startsWith($number, '62')) {
            $national = substr($number, 2);
            $groups = trim(chunk_split($national, 4, ' '));

            return '+62 '.$groups;
        }

        return '+'.$number;
    }
}

if (! function_exists('rupiah')) {
    /**
     * Format a number as Indonesian Rupiah.
     */
    function rupiah(int|float $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }
}
