<?php
namespace App;

class Solution
{

/*
----------------------------------------------------------------------
Matematikai alapműveletek
----------------------------------------------------------------------
*/

    public function sum(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy, hogy az a paraméterként megadott számok összegét adja vissza
        return $a + $b;
    }

    public function substract(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy, hogy az a paraméterként megadott számok különbségét adja vissza
        return $a - $b;
    }

    public function multiply(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy, hogy az a paraméterként megadott számok szorzatát adja vissza
        return $a * $b;
    }

    public function divide(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy hogy az, a paraméterként megadott számok hányadosát adja vissza
        return $a / $b;
    }

    public function power(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy hogy az, a paraméterként megadott a változó b-re emelt hatványát adja vissza
        return pow($a, $b);
    }

    public function sqrt(int $a): int
    {
        // Fejezd be, illetve alakítsd át a funkciót úgy hogy az, a paraméterként megadott a változó négyzetgyökét adja vissza
        return sqrt($a);
    }

    public function RDrootOf(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy hogy az, a paraméterként megadott A változó B-ik gyökét adja vissza
        return pow($a, 1/$b);
    }

    public function remainder(int $a, int $b): int
    {
        // Fejezd be a funkciót úgy, hogy az a paraméterként megadott számok osztásából származó maradékot adja vissza
        return $a % $b;
    }

/*
----------------------------------------------------------------------
String alapműveletek
----------------------------------------------------------------------
*/

public function stringLength(string $text): int
{
    // Fejezd be a funkciót úgy, hogy visszaadja a $text karaktereinek számát
    return strlen($text);
}

public function toUpperCase(string $text): string
{
    // Fejezd be a funkciót úgy, hogy a teljes szöveget nagybetűssé alakítja
    return mb_strtoupper($text, 'UTF-8');
}

public function toLowerCase(string $text): string
{
    // Fejezd be a funkciót úgy, hogy a teljes szöveget kisbetűssé alakítja
    return mb_strtolower($text, 'UTF-8');
}

public function reverseString(string $text): string
{
    // Fejezd be a funkciót úgy, hogy visszaadja a szöveg karaktereit fordított sorrendben
    return strrev($text);
}

public function containsWord(string $text, string $word): bool
{
    // Fejezd be a funkciót úgy, hogy igazat adjon vissza, ha a $text tartalmazza a $word-öt
    return strpos($text, $word) !== false;
}

public function substring(string $text, int $start, int $length): string
{
    // Fejezd be a funkciót úgy, hogy visszaadja a $text adott részét ($start pozíciótól $length hosszban)
    return substr($text, $start, $length);
}

public function splitWords(string $text): array
{
    // Fejezd be a funkciót úgy, hogy a mondat szavait szóköz alapján feldarabolja és tömbként adja vissza
    return explode(' ', $text);
}

public function joinWords(array $words): string
{
    // Fejezd be a funkciót úgy, hogy a $words tömb elemeit szóközzel összefűzve visszaadja
    return implode(' ', $words);
}

public function capitalizeFirst(string $word): string
{
    // Fejezd be a funkciót úgy, hogy a $word első betűjét nagybetűssé alakítja
    return ucfirst($word);
}

public function trimText(string $text): string
{
    // Fejezd be a funkciót úgy, hogy eltávolítja a fölösleges szóközöket a szöveg elejéről és végéről
    return trim($text);
}

/*
----------------------------------------------------------------------
Array alapműveletek
----------------------------------------------------------------------
*/

// 1. Számold meg a tömb elemeinek számát
public function countElements(array $arr): int
{
    return count($arr);
}

// 2. Add össze a tömb számait
public function sumArray(array $arr): int
{
    return array_sum($arr);
}

// 3. Add vissza a tömb legnagyobb elemét
public function maxElement(array $arr): int
{
    return max($arr);
}

// 4. Add vissza a tömb legkisebb elemét
public function minElement(array $arr): int
{
    return min($arr);
}

// 5. Ellenőrizd, hogy egy adott érték szerepel-e a tömbben
public function containsValue(array $arr, $value): bool
{
    return in_array($value, $arr);
}

// 6. Add vissza a tömb első elemét
public function firstElement(array $arr)
{
    return $arr[0];
}

// 7. Add vissza a tömb utolsó elemét
public function lastElement(array $arr)
{
    if (empty($arr)) {
        return null;
    }
    return end($arr);
}

// 8. Fordítsd meg a tömböt
public function reverseArray(array $arr): array
{
    return array_reverse($arr);
}

// 9. Rendezd a tömböt növekvő sorrendbe
public function sortArray(array $arr): array
{
    sort($arr);
    return $arr;
}

// 10. Egyesíts két tömböt
public function mergeArrays(array $a, array $b): array
{
    return array_merge($a, $b);
}

// 11. Asszociatív tömbből kérj le egy értéket kulcs alapján
public function getValueByKey(array $arr, string $key)
{
    return $arr[$key];
}

// 12. Adj hozzá egy új kulcs-érték párt az asszociatív tömbhöz
public function addKeyValue(array $arr, string $key, $value): array
{
    $arr[$key] = $value;
    return $arr;
}

// 13. Távolíts el egy elemet a tömbből érték alapján
public function removeValue(array $arr, $value): array
{
    $key = array_search($value, $arr);
    unset($arr[$key]);
    return $arr;
}

// 14. Add vissza a tömb kulcsait
public function getKeys(array $arr): array
{
    return array_keys($arr);
}

// 15. Add vissza a tömb értékeit
public function getValues(array $arr): array
{
    return array_values($arr);
}


}
