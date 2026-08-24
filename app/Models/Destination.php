<?php

namespace App\Models;

class Destination
{
    private static $dataFile;

    public static function init()
    {
        if (!self::$dataFile) {
            self::$dataFile = storage_path('app/data/destinations.json');
        }
    }

    public static function all()
    {
        self::init();
        $json = file_get_contents(self::$dataFile);
        return json_decode($json, true);
    }

    public static function find($id)
    {
        $destinations = self::all();
        foreach ($destinations as $destination) {
            if ($destination['id'] == $id) {
                return $destination;
            }
        }
        return null;
    }

    public static function categories()
    {
        $destinations = self::all();
        $categories = array_unique(array_column($destinations, 'category'));
        sort($categories);
        return array_values($categories);
    }

    public static function filter($params = [])
    {
        $destinations = self::all();

        if (empty($params['category'])) {
            return $destinations;
        }

        return array_values(array_filter($destinations, function ($dest) use ($params) {
            return $dest['category'] === $params['category'];
        }));
    }
}
