<?php
class Database
{
    /**
     * Database settings can be overridden with environment variables.
     * This keeps local XAMPP/Laragon defaults while avoiding hard-coded
     * credentials in production deployments.
     */
    private const HOST = 'localhost';
    private const USERNAME = 'root';
    private const PASSWORD = '';
    private const DBNAME = 'strs_bookstore';

    private static function Connect()
    {
        $host = getenv('STRS_DB_HOST') ?: self::HOST;
        $username = getenv('STRS_DB_USER') ?: self::USERNAME;
        $password = getenv('STRS_DB_PASSWORD');
        $password = $password === false ? self::PASSWORD : $password;
        $dbname = getenv('STRS_DB_NAME') ?: self::DBNAME;

        if (!class_exists('mysqli')) {
            die('PHP mysqli extension is not enabled. Enable mysqli (XAMPP/Laragon: PHP extension) before starting STRS Bookstore.');
        }

        $connect = new mysqli($host, $username, $password, $dbname);
        if ($connect->connect_error) {
            die('Connection failed: ' . $connect->connect_error);
        }
        $connect->set_charset('utf8mb4');
        return $connect;
    }

    /**
     * Sử dụng cho câu truy vấn SELECT
     * @param string $query
     * @param array $format
     * @return array|mixed
     */
    public static function GetData($query, $format = [])
    {
        if (is_array($format)) {
            $connect = self::Connect();
            $resQuery = $connect->query($query);

            if (!$resQuery) {
                die('Invalid query: ' . $connect->error);
            } else {
                $arr = [];
                if ($resQuery->num_rows > 0) {
                    while ($row = $resQuery->fetch_assoc()) {
                        $arr[] = $row;
                    }

                    if (isset($format['cell'])) {
                        $formatRow = isset($format['row']) ? $format['row'] : 0;
                        $formatKey = is_numeric($format['cell'])
                            ? array_keys($arr[$formatRow])[$format['cell']]
                            : $format['cell'];
                        return $arr[$formatRow][$formatKey];
                    }

                    if (isset($format['row'])) {
                        return $arr[$format['row']];
                    }
                }
            }
            $connect->close();
            return $arr;
        }
        return [];
    }

    public static function GetDataWithPagination($query, $offset = 10, $page = 1)
    {
        $countAll = self::GetData('SELECT count(*) FROM categories', ['cell' => 0]);

        $start = ($page - 1) * $offset;
        $data = self::GetData($query . " LIMIT $start, $offset");
        $end = $start + count($data);
        return [
            'data'        => $data,
            'start'       => $start + 1,
            'end'         => $end,
            'countAll'    => $countAll,
            'page_number' => ceil($countAll / $offset),
        ];
    }

    public static function NonQuery($query)
    {
        $connect = self::Connect();
        $result = $connect->query($query);
        $connect->close();
        return $result == true;
    }
}
