<?php

/**
 * Search History Model
 *
 * @author andrey
 */

final class SearchHistory extends DataBaseAbstract
{

    protected string $tableName = 'search_history';
    private const string ID_FIELD = 'id';
    private const string USER_ID_FIELD = 'user_id';
    private const string LOCATION_CODE_FIELD = 'location_code';
    private const string UPDATED_ON_FIELD = 'updated_on';


    public function getLocationCodeByUserId(int $userId): ?int
    {
        if (true !== Validation::validate($userId, 'int', 4294967294, 1)) {
            return null;
        }

        $result = $this->select(self::LOCATION_CODE_FIELD, sprintf('%s=%s', self::USER_ID_FIELD, $userId));

        if (empty($result)) {
            return null;
        }
        return $result[self::LOCATION_CODE_FIELD];
    }

    public function storeLocationSearch(int $locationCode, int $userId): void
    {
        if (true !== Validation::validate($locationCode, 'int', 4294967294, 1)) {
            return;
        }
        if (true !== Validation::validate($userId, 'int', 4294967294, 1)) {
            return;
        }
        //check if a record exists
        $where = sprintf('%s=%s', self::USER_ID_FIELD, $userId);
        $result = $this->select(self::ID_FIELD, $where);

        $data = [
            self::USER_ID_FIELD => $userId,
            self::LOCATION_CODE_FIELD => $locationCode,
            self::UPDATED_ON_FIELD => $this->getDBServerDateTimeNow()
        ];

        if (empty($result)) {
            $this->create($data);
        } else {
            $this->update($data, $where);
        }
    }

}
