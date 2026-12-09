<?php
declare(strict_types=1);
namespace App\Controller;
use App\Http\Response;
use App\Http\Request;
use App\Service\LojaService;
final class LojaController {
 public function __construct(private LojaService $service) {}
 public function listar(string $tipo): Response { return Response::json(['data'=>$this->service->listar($tipo)]); }
 public function buscar(string $tipo,int $id): Response { return Response::json(['data'=>$this->service->buscar($tipo,$id)]); }
 public function salvar(string $tipo,Request $r,?int $id=null): Response { $d=$this->service->salvar($tipo,$r->json(),$id); return Response::json(['data'=>$d],$id===null?201:200,$id===null?['Location'=>'/'.$tipo.'/'.$d['id']]:[]); }
 public function remover(string $tipo,int $id): Response { $this->service->remover($tipo,$id); return Response::noContent(); }
}
