<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\PdoUserRepository;
use App\Repository\Interface\UserRepositoryInterface;
use App\Entity\User;
final class DatabaseController
{
	public function __construct(
		private UserRepositoryInterface $userRepository,
	) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/database', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$user = $this->userRepository->findAll();
		if ($user === []) {
			return Response::json(['error' => 'User not found'], 404);
		}
		$params = [
			'all' => $user,
		];
		return Response::json($params);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/user/create', methods: ['POST'])]
	public function store(Request $request, array $params): Response
	{
		$name = $request->post('name');
		$email = $request->post('email');

		if ($name === null || $email === null) {
			return Response::json(['error' => 'Invalid data'], 400);
		}

		$newUser = new User(null, $name, $email);
		$this->userRepository->save($newUser);
		return Response::json(['message' => 'User created ' . $name], 201);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/user/name/{name}', methods: ['GET'])]
	public function findByNanme(Request $request, array $params): Response
	{
		$name = $params['name'] ?? null;
		if ($name === null) {
			return Response::json(['error' => 'Parameter "name" is required'], 400);
		}

		$user = $this->userRepository->findByName($name);
		if ($user === null) {
			return Response::json(['error' => 'User not found'], 404);
		}
		$params = [
			'id' => $user->getId(),
			'name' => $user->getName(),
			'email' => $user->getEmail(),
		];
		return Response::json($params);
	}
}
