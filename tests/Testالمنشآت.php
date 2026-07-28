<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المنشآتController;
use App\Repository\المنشآتRepository;
use App\Entity\المنشآت;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالمنشآت extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->controller = new المنشآتController($this->repository = $this->createMock(المنشآتRepository::class));
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository->method('findAll')->willReturn([
            new المنشآت(1, 'المنشأة 1'),
            new المنشآت(2, 'المنشأة 2'),
        ]);
        $this->repository->method('find')->willReturn(new المنشآت(1, 'المنشأة 1'));
        $this->repository->method('save')->willReturn(new المنشآت(1, 'المنشأة 1'));
        $this->repository->method('remove')->willReturn(null);
    }

    public function testGetAll()
    {
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(2, count($response->getContent()));
    }

    public function testGetOne()
    {
        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(1, $response->getContent()->getId());
    }

    public function testGetOneNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getOne(3);
    }

    public function testCreate()
    {
        $request = new Request([], [], [], [], [], ['المنشأة' => 'المنشأة جديدة']);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('المنشأة جديدة', $response->getContent()->getName());
    }

    public function testUpdate()
    {
        $request = new Request([], [], [], [], [], ['المنشأة' => 'المنشأة المعدلة']);
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('المنشأة المعدلة', $response->getContent()->getName());
    }

    public function testUpdateNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->update(3, new Request());
    }

    public function testDelete()
    {
        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->delete(3);
    }
}



// App\Controller\المنشآتController.php

namespace App\Controller;

use App\Repository\المنشآتRepository;
use App\Entity\المنشآت;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class المنشآتController
{
    private $repository;

    public function __construct(المنشآتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return new Response(json_encode($this->repository->findAll()));
    }

    public function getOne($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        return new Response(json_encode($entity));
    }

    public function create(Request $request)
    {
        $entity = new المنشآت();
        $entity->setName($request->get('المنشأة'));
        $this->repository->save($entity);
        return new Response('', Response::HTTP_CREATED);
    }

    public function update($id, Request $request)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        $entity->setName($request->get('المنشأة'));
        $this->repository->save($entity);
        return new Response(json_encode($entity));
    }

    public function delete($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        $this->repository->remove($entity);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}