<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\UsersController;
use App\Repository\UsersRepository;
use App\Service\UsersService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالمستخدمين extends TestCase
{
    private $usersController;
    private $usersRepository;
    private $usersService;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->usersRepository = $this->createMock(UsersRepository::class);
        $this->usersService = $this->createMock(UsersService::class);
        $this->pdoMock = $this->createMock(\PDO::class);

        $this->usersController = new UsersController($this->usersRepository, $this->usersService, $this->pdoMock);
    }

    public function testGetUsers()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->usersController->getUsers();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetUserById()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE id = ?', [1])
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->usersController->getUserById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetUserByIdNotFound()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE id = ?', [1])
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->expectException(NotFoundHttpException::class);
        $this->usersController->getUserById(1);
    }

    public function testCreateUser()
    {
        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John', 'email' => 'john@example.com']]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (name, email) VALUES (?, ?)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->usersController->createUser($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateUser()
    {
        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John', 'email' => 'john@example.com']]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE users SET name = ?, email = ? WHERE id = ?', ['John', 'john@example.com', 1])
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->usersController->updateUser(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteUser()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM users WHERE id = ?', [1])
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->usersController->deleteUser(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  `testGetUsers`: Verifies that the `getUsers` method returns a successful response when querying the database for all users.
2.  `testGetUserById`: Tests that the `getUserById` method returns a successful response when retrieving a user by their ID.
3.  `testGetUserByIdNotFound`: Checks that a `NotFoundHttpException` is thrown when attempting to retrieve a user by their ID, but the user does not exist.
4.  `testCreateUser`: Verifies that the `createUser` method creates a new user and returns a successful response.
5.  `testUpdateUser`: Tests that the `updateUser` method updates an existing user and returns a successful response.
6.  `testDeleteUser`: Checks that the `deleteUser` method deletes a user and returns a successful response.

These tests use PHPUnit's mocking capabilities to simulate the behavior of the database and other dependencies, allowing for more efficient and isolated testing.