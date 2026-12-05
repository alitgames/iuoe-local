<?php

/**
 * Session Model
 *
 * @author andrey
 */

final class Session extends DataBaseAbstract
{

    protected string $tableName = 'session';
    private const string ID_FIELD = 'id';
    private const string IDENTITY_FIELD = 'identity';
    private const string COOKIE_HASH_FIELD = 'cookie_hash';
    private const string SECONDS_VALID_FIELD = 'seconds_valid';
    private const string UPDATED_ON_FIELD = 'updated_on';
    private const int SESSION_VALID_SEC = 600;

    private function deleteExpiredSessions(): void
    {
        $model = new self();
        $model->delete('( unix_timestamp(now()) - unix_timestamp(updated_on) ) > seconds_valid');
    }

    public function initSession(int $identity): void
    {
        $this->deleteExpiredSessions();

        if (true !== Validation::validate($identity, 'int', 4294967294, 1)) {
            return;
        }

        // set cookie
        $cookie = new CookieManager();
        $cookieHash = $cookie->setSessionCookie($identity, $this->getDBServerDateTimestamp());

        // store in the DB
        $model = new self();
        $data = [
            self::IDENTITY_FIELD => $identity,
            self::COOKIE_HASH_FIELD => $cookieHash,
            self::SECONDS_VALID_FIELD => self::SESSION_VALID_SEC,
            self::UPDATED_ON_FIELD => $this->getDBServerDateTimeNow()
        ];

        $model->create($data);
    }

    public function verifySession(): int|bool
    {
        $this->deleteExpiredSessions();

        $cookie = new CookieManager();
        if (false === ($sessionCookie = $cookie->getSessionCookie())) {
            return false;
        }

        $sessionIdentifier = $sessionCookie[1];
        $cookieHash = $sessionCookie[3];

        $model = new self();
        $data = [
            self::ID_FIELD,
            self::IDENTITY_FIELD,
            self::COOKIE_HASH_FIELD,
            self::SECONDS_VALID_FIELD,
            self::UPDATED_ON_FIELD
        ];
        $result = $model->select(implode(',', $data), sprintf('%s=%s ORDER BY updated_on DESC', self::IDENTITY_FIELD, $sessionIdentifier));

        if (empty($result)) {
            return false;
        }

        // verify cookie hash with session hash
        if ($result[self::COOKIE_HASH_FIELD] !== $cookieHash) {
            return false;
        }

        // update date
        $data = [
            self::IDENTITY_FIELD => $sessionIdentifier,
            self::COOKIE_HASH_FIELD => $cookieHash,
            self::SECONDS_VALID_FIELD => self::SESSION_VALID_SEC,
            self::UPDATED_ON_FIELD => $this->getDBServerDateTimeNow()
        ];

        $model->update($data, sprintf('%s=%d', self::ID_FIELD, $result[self::ID_FIELD]));

        return intval($sessionIdentifier);
    }

    public function logOut(): void
    {
        if (false !== ($sessionIdentity = $this->verifySession())) {
            $model = new self();
            $model->deleteSessionByUserId($sessionIdentity);
        }
    }

    private function deleteSessionByUserId(int $identity): void
    {
        $this->delete(sprintf('%s=%d', self::IDENTITY_FIELD, $identity));
    }

}
