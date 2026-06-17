<?php

function validateRegistrationData($data) {
    $errors = [];
    $status = true;
    
    //проверка email
    if (!isset($data['email']) || empty($data['email'])) {
        $errors[] = 'поле email обязательно для заполнения';
        $status = false;
    } elseif (strpos($data['email'], '@') === false) {
        $errors[] = 'email должен содержать символ "@"';
        $status = false;
    } elseif (strlen($data['email']) <= 5) {
        $errors[] = 'email должен быть длиннее 5 символов';
        $status = false;
    }
    
    //проверка password
    if (!isset($data['password']) || empty($data['password'])) {
        $errors[] = 'поле password обязательно для заполнения';
        $status = false;
    } elseif (strlen($data['password']) <= 8) {
        $errors[] = 'пароль должен быть длиннее 8 символов';
        $status = false;
    } elseif (!preg_match('/[a-zA-Z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
        $errors[] = 'пароль должен содержать буквы и цифры';
        $status = false;
    } elseif (!isset($data['repit_password']) || $data['password'] !== $data['repit_password']) {
        $errors[] = 'пароль не совпадает с повторным паролем';
        $status = false;
    }
    
    //проверка repit_password
    if (!isset($data['repit_password']) || empty($data['repit_password'])) {
        $errors[] = 'поле repit_password обязательно для заполнения';
        $status = false;
    } elseif (!isset($data['password']) || $data['password'] !== $data['repit_password']) {
        $errors[] = 'пароль не совпадает с повторным паролем';
        $status = false;
    }
    
    //проверка phone_number (если есть)
    if (isset($data['phone_number']) && !empty($data['phone_number'])) {
        if (strlen((string)$data['phone_number']) <= 5) {
            $errors[] = 'номер телефона должен быть длиннее 5 символов';
            $status = false;
        }
    }
    
    //проверка name
    if (!isset($data['name']) || empty($data['name'])) {
        $errors[] = 'поле name обязательно для заполнения';
        $status = false;
    } elseif (!preg_match('/^[a-zA-Zа-яА-Я\s]+$/u', $data['name'])) {
        $errors[] = 'имя должно содержать только буквы';
        $status = false;
    }
    
    //проверка came_from
    if (isset($data['came_from']) && !empty($data['came_from'])) {
        $allowed = ['site', 'city', 'tv', 'others'];
        if (!in_array($data['came_from'], $allowed)) {
            $errors[] = 'значение came_from недопустимо';
            $status = false;
        }
    }
    
    //проверка date_birth
    if (!isset($data['date_birth']) || empty($data['date_birth'])) {
        $errors[] = 'поле date_birth обязательно для заполнения';
        $status = false;
    } else {
        $birthDate = new DateTime($data['date_birth']);
        $today = new DateTime('today');
        $age = $birthDate->diff($today)->y;
        
        if ($age < 15 || $age > 67) {
            $errors[] = 'возраст должен быть от 16 до 66 лет';
            $status = false;
        }
    }
    
    //создание ответа
    if ($status) {
        return [
            'status' => true,
            'message' => 'данные успешно проверены'
        ];
    } else {
        return [
            'status' => false,
            'message' => implode('; ', $errors)
        ];
    }
}

//пример использования
$data = [
    'email' => 'user@example.com',
    'password' => 'password123',
    'repit_password' => 'password123',
    'phone_number' => 123456,
    'name' => 'Иванов Иван',
    'came_from' => 'site',
    'date_birth' => '1990-01-01'
];

$result = validateRegistrationData($data);
print_r($result);

?>