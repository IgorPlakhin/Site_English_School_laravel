<?php

namespace App\Support;
use App\Models\DailyWord;
use App\Models\WordOfDay;

class WordApi
{
    private const API_KEY = 'rrtr4867m789376necj9seqs0qn51rdk7u79e4vlavqkok0ny';
    private const API_URL = 'https://api.wordnik.com/v4';

    public static function wordnikGet(string $path, array $params = []): ?array
    {
        $url = self::API_URL . $path;
        if ($params) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => ['api_key: ' . self::API_KEY],
            CURLOPT_CAINFO => 'C:/MAMP/htdocs/eng-site/cert/cacert.pem',
        ]);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err || $response === false || $httpCode !== 200) {
            return null;
        }

        $data = json_decode($response, true);
        return is_array($data) ? $data : null;
    }

 public static function getWordOfTheDay(): ?array
{
    $today = now()->toDateString();

    // 1. Какое слово назначено на сегодня?
    $daily = DailyWord::with('word')->where('day', $today)->first();
    if ($daily && $daily->word) {
        return $daily->word->toArray();
    }

    // 2. Есть ли вообще запись за дату Wordnik
    $row = WordOfDay::where('api_date', $today)->first();

    if (!$row) {
        $data = self::wordnikGet('/words.json/wordOfTheDay', ['api_key' => self::API_KEY]);
        if ($data === null) {
            return null;
        }
        $row = self::store($data, $data['publishDate'] ?? $today);
        if ($row === null) {
            return null;
        }
    }

    // 3. Назначаем слово на сегодня (если ещё не назначено)
    // DailyWord::updateOrCreate(['day' => $today], ['word_id' => $row->id]);

    return $row->toArray();
}

private static function store(array $data, string $apiDate): ?WordOfDay
{
    $word = $data['word'] ?? null;
    if (!$word) {
        return null;
    }

    return WordOfDay::updateOrCreate(
        ['word' => $word, 'api_date' => $apiDate],
        [
            'part_of_speech' => $data['definitions'][0]['partOfSpeech'] ?? null,
            'definition'     => $data['definitions'][0]['text'] ?? null,
            'example'        => $data['examples'][0]['text'] ?? null,
            'source'         => 'wordnik',
            'raw_payload'    => $data,
        ]
    );
}
}
