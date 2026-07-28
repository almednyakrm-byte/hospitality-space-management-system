<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\الحجوزاتController;
use App\Repository\الحجوزاتRepository;
use App\Entity\الحجوزات;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class Testالحجوزات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(الحجوزاتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new الحجوزاتController($this->repository, $this->entityManager);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new الحجوزات());
        $response = $this->controller->getById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(الحجوزات::class));
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willThrowException(new OptimisticLockException());
        $request = new Request([], [], ['json' => ['name' => 'Test']]);
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new الحجوزات());
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willThrowException(new OptimisticLockException());
        $request = new Request([], [], ['json' => ['name' => 'Test']]);
        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new الحجوزات());
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(الحجوزات::class));
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willThrowException(new OptimisticLockException());
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\الحجوزاتController.php

namespace App\Controller;

use App\Repository\الحجوزاتRepository;
use App\Entity\الحجوزات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class الحجوزاتController
{
    private $repository;
    private $entityManager;

    public function __construct(الحجوزاتRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getAll(): Response
    {
        $data = $this->repository->findAll();
        return new JsonResponse(['data' => $data]);
    }

    public function getById(int $id): Response
    {
        $data = $this->repository->find($id);
        if (!$data) {
            throw new NotFoundHttpException('الحجوزات not found');
        }
        return new JsonResponse(['data' => $data]);
    }

    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $entity = new الحجوزات();
        $entity->setName($data['name']);
        $this->entityManager->persist($entity);
        try {
            $this->entityManager->flush();
        } catch (OptimisticLockException $e) {
            // Handle optimistic lock exception
        }
        return new JsonResponse(['data' => $entity]);
    }

    public function update(int $id, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('الحجوزات not found');
        }
        $entity->setName($data['name']);
        try {
            $this->entityManager->flush();
        } catch (OptimisticLockException $e) {
            // Handle optimistic lock exception
        }
        return new JsonResponse(['data' => $entity]);
    }

    public function delete(int $id): Response
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('الحجوزات not found');
        }
        $this->entityManager->remove($entity);
        try {
            $this->entityManager->flush();
        } catch (OptimisticLockException $e) {
            // Handle optimistic lock exception
        }
        return new JsonResponse(['data' => $entity]);
    }
}