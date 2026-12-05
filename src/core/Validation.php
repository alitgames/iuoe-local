<?php

// validation helper
final class Validation
{
  public static function validate($val, string $type, $max = null, $min = null, $filter = false): true|string
  {

    if ($type === 'int' || $type === 'integer') {
      if (!filter_var($val, FILTER_VALIDATE_INT) && filter_var($val, FILTER_VALIDATE_INT) !== 0) {
        return 'Value is not integer.';
      }
      if (isset($min) && $val < $min) {
        return sprintf('Value mast be greater than %s.', $min);
      }
      if (isset($max) && $val > $max) {
        return sprintf('Value mast be smaller than %s.', $max);
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'string' || $type === 'str') {
      if (!is_string(trim($val))) {
        return 'Value is not string.';
      }
      if (isset($min) && strlen($val) < $min) {
        return sprintf('Value mast be longer than %s characters.', $min);
      }
      if (isset($max) && strlen($val) > $max) {
        return sprintf('Value mast be smaller than %s characters.', $max);
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'float' || $type === 'decimal') {
      if (!filter_var($val, FILTER_VALIDATE_FLOAT) && filter_var($val, FILTER_VALIDATE_FLOAT) !== 0) {
        return 'Value is not decimal.';
      }
      if (isset($min) && $val < $min) {
        return sprintf('Value mast be greater than %d.', $min);
      }
      if (isset($max) && $val > $max) {
        return sprintf('Value mast be smaller than %s.', $max);
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'bool') {
      if (null === filter_var($val, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)) {
        return 'Value is not boolean. 1 or 0';
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'email') {
      if (!filter_var($val, FILTER_VALIDATE_EMAIL)) {
        return 'Value is not email.';
      }
      if (isset($min) && strlen($val) < $min) {
        return sprintf('Value mast be longer than %s characters.', $min);
      }
      if (isset($max) && strlen($val) > $max) {
        return sprintf('Value mast be smaller than %s characters.', $max);
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'date') {
      $date = DateTime::createFromFormat('Y-m-d', $val);
      if (!$date || $date->format('Y-m-d') != $val) {
        return 'Value is not in valid date format ex."2021-12-31".';
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    if ($type === 'datetime') {//TODO not tested
      $date = DateTime::createFromFormat('Y-m-d H:i:s', $val);
      if (!$date || $date->format('Y-m-d H:i:s') != $val) {
        return 'Value is not in valid date format "Y-m-d H:i:s".';
      }
      if ($filter) {
        //do some PHP sanitize filtering here
      }
    }

    return true;
  }

}