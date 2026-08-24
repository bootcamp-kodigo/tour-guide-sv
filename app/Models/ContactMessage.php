<?php

namespace App\Models;

class ContactMessage
{
    private static $dataFile;

    public static function init()
    {
        if (!self::$dataFile) {
            self::$dataFile = storage_path('app/data/contacts.json');
        }
    }

    public static function save($data)
    {
        self::init();

        if (!file_exists(self::$dataFile)) {
            file_put_contents(self::$dataFile, json_encode([]));
        }

        $messages = json_decode(file_get_contents(self::$dataFile), true);

        $messages[] = [
            'id' => count($messages) + 1,
            'destination_id' => $data['destination_id'] ?? null,
            'destination_title' => $data['destination_title'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'date' => $data['date'] ?? null,
            'people' => $data['people'] ?? null,
            'message' => $data['message'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        file_put_contents(self::$dataFile, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return true;
    }

    public static function all()
    {
        self::init();

        if (!file_exists(self::$dataFile)) {
            return [];
        }

        return json_decode(file_get_contents(self::$dataFile), true);
    }
}
