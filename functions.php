<?php

// Разбиение ФИО на массив
function getPartsFromFullname($fullname) {
    $keys = ['surname', 'name', 'patronomyc'];
    return array_combine($keys, explode(' ', $fullname));
}

// Объединение ФИО в строку
function getFullnameFromParts($surname, $name, $patronomyc) {
    return $surname . ' ' . $name . ' ' . $patronomyc;
}

// Сокращение ФИО (Иван И.)
function getShortName($fullname) {
    $parts = getPartsFromFullname($fullname);
    return $parts['name'] . ' ' . mb_substr($parts['surname'], 0, 1) . '.';
}

// Определение пола
function getGenderFromName($fullname) {
    $parts = getPartsFromFullname($fullname);
    $genderScore = 0;

    // Проверка признаков (через mb_substr для кириллицы)
    if (mb_substr($parts['patronomyc'], -3) === 'вна') $genderScore--;
    if (mb_substr($parts['name'], -1) === 'а') $genderScore--;
    if (mb_substr($parts['surname'], -2) === 'ва') $genderScore--;

    if (mb_substr($parts['patronomyc'], -2) === 'ич') $genderScore++;
    if (mb_substr($parts['name'], -1) === 'й' || mb_substr($parts['name'], -1) === 'н') $genderScore++;
    if (mb_substr($parts['surname'], -1) === 'в') $genderScore++;

    return $genderScore <=> 0;
}

// Гендерный состав
function getGenderDescription($personsArray) {
    $total = count($personsArray);
    
    $males = array_filter($personsArray, fn($p) => getGenderFromName($p['fullname']) === 1);
    $females = array_filter($personsArray, fn($p) => getGenderFromName($p['fullname']) === -1);
    $undef = array_filter($personsArray, fn($p) => getGenderFromName($p['fullname']) === 0);

    $mPercent = round((count($males) / $total) * 100, 1);
    $fPercent = round((count($females) / $total) * 100, 1);
    $uPercent = round((count($undef) / $total) * 100, 1);

    return "Гендерный состав аудитории:\n" .
           "---------------------------\n" .
           "Мужчины - $mPercent%\n" .
           "Женщины - $fPercent%\n" .
           "Не удалось определить - $uPercent%";
}

// Идеальный подбор пары
function getPerfectPartner($surname, $name, $patronomyc, $personsArray) {
    $s = mb_convert_case($surname, MB_CASE_TITLE, "UTF-8");
    $n = mb_convert_case($name, MB_CASE_TITLE, "UTF-8");
    $p = mb_convert_case($patronomyc, MB_CASE_TITLE, "UTF-8");

    $fullname = getFullnameFromParts($s, $n, $p);
    $gender = getGenderFromName($fullname);

    if ($gender === 0) return "Не удалось определить пол для подбора пары.";

    do {
        $partner = $personsArray[array_rand($personsArray)];
        $partnerGender = getGenderFromName($partner['fullname']);
    } while ($partnerGender === 0 || $gender === $partnerGender);

    $percent = rand(5000, 10000) / 100;
    
    return getShortName($fullname) . " + " . getShortName($partner['fullname']) . " = \n" .
           "♡ Идеально на $percent% ♡";
}