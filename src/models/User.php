<?php

/**
 * Model User
 *
 * @author Andrey Litviakov
 */

final class User extends DataBaseAbstract
{

    protected string $tableName = 'user';
    private const string ID_FIELD = 'id';
    private const string PASSWORD_HASH_FIELD = 'password_hash';
    private const string LOGIN_FIELD = 'login';

    public function getUserNameById(int $id): string
    {
        if (true !== Validation::validate($id, 'int', 4294967294, 1)) {
            return '';
        }

        $result = $this->select(self::LOGIN_FIELD, sprintf('%s=%s', self::ID_FIELD, $id));

        if (empty($result)) {
            return '';
        }
        return $result[self::LOGIN_FIELD];
    }

    public function verifyUser(string $login, string $password): int|bool
    {
        if (
            Validation::validate($login, 'string', 32, 1) !== true
            || Validation::validate($password, 'string', 255, 1) !== true
        ) {
            return false;
        }
        //TODO login validation here

        $fields = [
            self::ID_FIELD,
            self::PASSWORD_HASH_FIELD
        ];
        $result = $this->select(implode(',', $fields), sprintf('%s="%s" AND active=1', self::LOGIN_FIELD, $login));

        if (empty($result)) {
            return false;
        }

        if (!password_verify($password, $result['password_hash'])) {
            return false;
        }
        return intval($result[self::ID_FIELD]);
    }

}
