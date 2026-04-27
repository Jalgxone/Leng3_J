<?php

// Cargamos las clases con Composer para los tests
require_once __DIR__ . '/../vendor/autoload.php';

use App\Application\AuthService;
use App\Domain\User;
use App\Domain\UserRepository;
use App\Domain\Result;

/**
 * Clase falsa (Mock) para probar el sistema sin base de datos real
 */
class InMemoryUserRepository implements UserRepository {
    private array $users = [];

    public function findByUsername(string $username): ?User {
        return $this->users[$username] ?? null;
    }

    public function findByEmail(string $email): ?User {
        foreach ($this->users as $user) {
            if ($user->getEmail() === $email) return $user;
        }
        return null;
    }

    public function save(User $user): bool {
        $this->users[$user->getUsername()] = $user;
        return true;
    }
}

// Pequeña función para comparar resultados en los tests
function assertEquals($expected, $actual, $message) {
    if ($expected === $actual) {
        echo "[OK] $message\n";
    } else {
        echo "[ERROR] $message. Se esperaba: " . var_export($expected, true) . ", pero se obtuvo: " . var_export($actual, true) . "\n";
    }
}

echo "Ejecutando Pruebas Unitarias de AuthService...\n";

$repo = new InMemoryUserRepository();
$service = new AuthService($repo);

// Test 1: Registro Exitoso
$res1 = $service->register("testuser", "test@example.com", "password123");
assertEquals(true, $res1->isSuccess(), "El registro debería tener éxito.");

// Test 2: Registro Duplicado
$res2 = $service->register("testuser", "otro@example.com", "pass");
assertEquals(false, $res2->isSuccess(), "El registro duplicado debería fallar.");
assertEquals("El nombre de usuario ya existe.", $res2->getError(), "Mensaje de error correcto para duplicado.");

// Test 3: Login Exitoso
$res3 = $service->login("testuser", "password123");
assertEquals(true, $res3->isSuccess(), "El login debería ser exitoso.");
assertEquals("testuser", $res3->getValue()->getUsername(), "El usuario retornado es el correcto.");

// Test 4: Contraseña Incorrecta
$res4 = $service->login("testuser", "wrong_password");
assertEquals(false, $res4->isSuccess(), "Login con contraseña incorrecta debería fallar.");
assertEquals("Contraseña incorrecta.", $res4->getError(), "Mensaje de error para contraseña incorrecta.");

echo "\nPruebas finalizadas.\n";
