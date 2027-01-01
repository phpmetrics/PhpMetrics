<?php

namespace Hal\Component\Json;

class JsonEncoder
{
    /**
     * Encodes reports for files. Analyzed code may contain invalid UTF-8 (comments,
     * strings, file names): json_encode() would return false and write an empty file.
     *
     * @param mixed $value
     * @return string
     * @throws \RuntimeException
     */
    public static function encode($value)
    {
        $flags = JSON_PRETTY_PRINT;
        // PHP >= 7.2 replaces invalid bytes with U+FFFD, older versions output null
        // for the faulty strings instead of failing
        $flags |= defined('JSON_INVALID_UTF8_SUBSTITUTE') ? JSON_INVALID_UTF8_SUBSTITUTE : JSON_PARTIAL_OUTPUT_ON_ERROR;

        $json = json_encode($value, $flags);
        if (false === $json) {
            throw new \RuntimeException('Unable to encode the report to JSON: ' . json_last_error_msg());
        }

        return $json;
    }
}
