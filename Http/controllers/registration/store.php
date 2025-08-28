<?php

use Core\App;
use Core\Validator;
use Core\Database;

$db = App::resolve(Database::class);

$email = $_POST["email"];
$password = $_POST["password"];

$errors = [];

if (!Validator::email($email)) {
    $errors['email'] = "Please Provide A Valid Email Address";
}

if (!Validator::string($password, 7, 255)) {
    $errors['password'] = "Please Provide A Password Of At Least 7 Characters";
}

if (!empty($errors)) {
    return view('registration/create.view.php', ['errors' => $errors]);
}


$user = $db->query('select * from users where email = :email', [
    'email' => $email
])->find();

if ($user) {
    header("location: /");
    exit();
} else {
    $db->query('insert into users (email, password) values (:email, :password)', [
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT)
    ]);


    login($user);

    header("location: /");
    exit();
}