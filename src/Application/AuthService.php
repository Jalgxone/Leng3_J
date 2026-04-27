<?php

namespace App\Application;

use App\Domain\User;
use App\Domain\UserRepository;
use App\Domain\Result;

class AuthService
{
    // Repositorio donde se guardan los datos
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    // Función para manejar el inicio de sesión
    public function login(string $username, string $password): Result
    {
        if (empty($username) || empty($password)) {
            return Result::fail("Usuario y contraseña son requeridos.");
        }

        $user = $this->userRepository->findByUsername($username);

        if (!$user) {
            return Result::fail("Usuario no encontrado.");
        }

        if (!$user->verifyPassword($password)) {
            return Result::fail("Contraseña incorrecta.");
        }

        return Result::ok($user);
    }

    public function register(string $username, string $email, string $password): Result
    {
        if (empty($username) || empty($email) || empty($password)) {
            return Result::fail("Todos los campos son requeridos.");
        }

        if ($this->userRepository->findByUsername($username)) {
            return Result::fail("El nombre de usuario ya existe.");
        }

        if ($this->userRepository->findByEmail($email)) {
            return Result::fail("El email ya está registrado.");
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $user = new User(null, $username, $passwordHash, $email);

        if ($this->userRepository->save($user)) {
            return Result::ok("Usuario registrado exitosamente.");
        }

        return Result::fail("Error al guardar el usuario.");
    }
}
