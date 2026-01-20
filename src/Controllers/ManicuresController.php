<?php

namespace App\Controllers;

use App\Models\ManicureModel;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Monolog\Level;
use Monolog\Processor\PsrLogMessageProcessor;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ManicuresController extends BaseController
{
    private ManicureModel $manicureModel;

    public function __construct()
    {
        parent::__construct();
        $this->manicureModel = new ManicureModel();
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $manicures = $this->manicureModel->obterTodas();

        return $this->render('manicures/index', compact('manicures'));
    }

    public function exibirForm(ServerRequestInterface $request): ResponseInterface
    {
        return $this->render('manicures/form');
    }

    public function gravar(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $request->getParsedBody();
        $this->manicureModel->gravar($dados);

        $logger = new Logger('manicures');
        $handler = new StreamHandler(__DIR__ . '/../../storage/logs/manicures.log', Level::Debug);
        $logger->pushProcessor(new PsrLogMessageProcessor());

        $logger->pushHandler($handler);

        $logger->info('Nova manicure cadastrada: {nome}, {telefone}', [
            'nome' => $dados['nome'],
            'telefone' => $dados['telefone']
        ]);

        return $this->render('manicures/index');
    }

    public function excluir(ServerRequestInterface $request): ResponseInterface
    {
        $id = $request->getAttribute('id');
        $this->manicureModel->excluir($id);
        return $this->render('manicures/index');
    }
}   