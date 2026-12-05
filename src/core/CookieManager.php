<?php
/**
 * Session
 *
 * @author andre
 */

final class CookieManager
{
    private const string COOKIE_NAME = 'IUOE_SID';
    private const string COOKIE_FORMAT = 'I:%d:H:%s';
    private string $cookieDomain;

    private const int SESSION_VALID_SEC = 604800; // 7 days to prevent logout if a user stays active

    public function __construct()
    {
        $this->cookieDomain = $_SERVER['HTTP_HOST'];
    }

    public function setSessionCookie(int $identity, int $timeStamp): string
    {
        if (true !== Validation::validate($timeStamp, 'int', 32536771199, 0)) {
            return '';
        }
        if (true !== Validation::validate($identity, 'int', 4294967294, 1)) {
            return '';
        }
        $rawCookie = sprintf('%s##%s', $identity, date('Y-m-d-H-i-s'));
        $cookieHash = md5($rawCookie);

        $cookieValue = sprintf(self::COOKIE_FORMAT, $identity, $cookieHash);

        SetCookie(
            self::COOKIE_NAME,
            $cookieValue,
            $timeStamp + self::SESSION_VALID_SEC,
            '/',
            $this->cookieDomain
        );

        return $cookieHash;
    }

    public function getSessionCookie(): array|bool
    {
        global $_COOKIE;

        if (!isset($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }

        $cookieValue = $_COOKIE[self::COOKIE_NAME];

        // Break the cookie apart
        $cookieValue = explode(':', $cookieValue);

        if (sizeof($cookieValue) !== 4) {
            return false;
        }

        return $cookieValue;
    }

    public function getLoggedUserId(): ?int
    {
        if (($cookie = $this->getSessionCookie()) !== false) {
            return intval($cookie[1]);
        }
        return null;
    }

}