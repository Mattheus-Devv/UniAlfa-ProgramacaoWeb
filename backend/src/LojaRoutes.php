<?php
declare(strict_types=1);
namespace App;
use App\Http\Router;
use App\Http\Request;
final class LojaRoutes {
 public static function register(Router $r,callable $c): void {
  foreach(['produtos','pedidos'] as $tipo) {
   $r->get('/'.$tipo,fn()=>$c()->listar($tipo));
   $r->post('/'.$tipo,fn(Request $q)=>$c()->salvar($tipo,$q));
   $r->get('/'.$tipo.'/{id:int}',fn(Request $q,array $p)=>$c()->buscar($tipo,(int)$p['id']));
   $r->put('/'.$tipo.'/{id:int}',fn(Request $q,array $p)=>$c()->salvar($tipo,$q,(int)$p['id']));
   $r->delete('/'.$tipo.'/{id:int}',fn(Request $q,array $p)=>$c()->remover($tipo,(int)$p['id']));
  }
 }
}
