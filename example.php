<?php

/*
Пример использования функции createPersonalPhotoFromUrl($imageUrl)
createPersonalPhotoFromUrl($imageUrl) example to use
Created by Best IT Pro: https://best-itpro.ru/


Рекомендации по использованию:

1. Добавьте функцию в файл /local/php_interface/include/functions.php
2. Убедитесь, что у скрипта есть права на обновление пользователей

Подробнее:
https://best-itpro.ru/news/funktsiya_dlya_zagruzki_foto_v_bitrix_framework/

*/

// Подключаем ядро Битрикс
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

$imageUrl = 'https://best-itpro.ru/images/createPersonalPhotoFromUrl_avatar.png';
$personalPhoto = createPersonalPhotoFromUrl($imageUrl);

if ($personalPhoto) {

    // ID пользователя битрикс
    $userId = 3;

    $user = new CUser;
    $rsUser = $user->GetByID($userId);
    $arUser = $rsUser->Fetch();

    // Проверяем, существует ли пользователь с таким ID
    if($arUser) {
        // Обновляем фото пользователя
        $user->Update($userId, ['PERSONAL_PHOTO' => $personalPhoto]);

        // Или используем для других целей
        echo "Фото для USER ID " . $userId. " успешно загружено: " . $personalPhoto['name'] ."<br/>";
    }
    else {
        echo "Пользователь с USER ID " . $userId. " не найден!<br/>" ;
    }

} else {
    echo "Внимание! Ошибка загрузки фото<br/>";
}

