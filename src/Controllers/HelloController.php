<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Laminas\Diactoros\Response;
use Laminas\Diactoros\Response\HtmlResponse;
use \Twig\Loader\FilesystemLoader;
use \Twig\Environment;
use \Twig\Extension\DebugExtension;

class HelloController
{
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $looader =  new FilesystemLoader(__DIR__ . '/../Views');

        $twig = new Environment($looader, [
            'cache' => __DIR__ . '/../cache/twig',
            'debug' => true,
            'auto_reload' => true,
        ]);

        $twig->addExtension(new DebugExtension());

        return new HtmlResponse($twig->render('index.html.twig', [
            'name' => 'Fulano de Tal',
            'items' => [
                'item 1',
                'item 2',
                'item 3',
                'item 4',
            ],
        ]));
    }

    public function quemSomos(ServerRequestInterface $request): ResponseInterface
    {
        $response = new Response();
        $response->getBody()->write('<h1>somos bla bla bla</h1>');
        return $response;
    }
}
