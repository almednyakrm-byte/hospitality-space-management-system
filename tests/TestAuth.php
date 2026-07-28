<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);

        $this->connection->method('connect')->willReturn(true);
        $this->connection->method('fetchAll')->willReturn([
            ['id' => 1, 'username' => 'testuser', 'password' => 'testpassword'],
        ]);

        $this->authRepository->method('getUserByUsername')->willReturn(new User(1, 'testuser', 'testpassword'));
        $this->authRepository->method('saveUser')->willReturn(true);
    }

    public function testLogin()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User(1, $username, $password));

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegister()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->authRepository->expects($this->once())
            ->method('saveUser')
            ->with(new User(null, $username, $password))
            ->willReturn(true);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailed()
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

1.  **testLogin**: Tests the login functionality with a valid username and password.
2.  **testRegister**: Tests the registration functionality with a new username and password.
3.  **testLoginFailed**: Tests the login functionality with an invalid username and password.

Each test method uses the `createMock` method to create mock objects for the database connection and the auth repository. The `expects` method is used to specify the expected behavior of the mock objects. The `willReturn` method is used to specify the return value of the mock objects.

The `assertEquals` and `assertTrue` assertions are used to verify the expected behavior of the auth service.