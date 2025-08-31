<?php

use Bitrix\Main\IO\File;
use Bitrix\Main\Application;

/**
 * Создает PERSONAL_PHOTO массив из ссылки на изображение
 * @param string $imageUrl Ссылка на изображение
 * @return array|false Массив PERSONAL_PHOTO или false в случае ошибки
 * Created by Best IT Pro: https://best-itpro.ru/
 */
 
 
function createPersonalPhotoFromUrl($imageUrl)
{
    // Проверяем, что ссылка не пустая
    if (empty($imageUrl)) {
        return false;
    }

    // Получаем расширение файла из URL
    $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
    
    // Проверяем допустимое расширение
    if (!in_array(strtolower($extension), $allowedExtensions)) {
        return false;
    }

    // Скачиваем изображение
    $imageContent = file_get_contents($imageUrl);
    if ($imageContent === false) {
        return false;
    }

    // Создаем временный файл
    $tempDir = $_SERVER['DOCUMENT_ROOT'] . '/upload/';
    $tempFileName = md5($imageUrl . time()) . '.' . $extension;
    $tempFilePath = $tempDir . $tempFileName;

    // Сохраняем временный файл
    if (!File::putFileContents($tempFilePath, $imageContent)) {
        return false;
    }

    // Получаем информацию о файле
    $fileInfo = [
        'name' => basename(parse_url($imageUrl, PHP_URL_PATH)),
        'size' => strlen($imageContent),
        'type' => getimagesize($tempFilePath)['mime'] ?? 'image/jpeg',
        'tmp_name' => $tempFilePath,
        'error' => 0
    ];

    // Создаем CFile для обработки изображения
    $fileId = CFile::SaveFile($fileInfo, 'users');

    if ($fileId) {
        // Получаем информацию о файле для PERSONAL_PHOTO
        $fileArray = CFile::MakeFileArray($fileId);
        
        // Очищаем временный файл
        File::deleteFile($tempFilePath);
        
        return $fileArray;
    }

    // В случае ошибки удаляем временный файл
    File::deleteFile($tempFilePath);
    return false;
}

