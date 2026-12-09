<?php
declare(strict_types=1);
namespace App\Service;
use App\Repository\LojaRepository;
use App\Domain\ProdutoValidator;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;
final class LojaService {
 public function __construct(private LojaRepository $repo) {}
 public function listar(string $tipo): array { return $tipo==='produtos'?$this->repo->produtos():$this->repo->pedidos(); }
 public function buscar(string $tipo,int $id): array { return ($tipo==='produtos'?$this->repo->produto($id):$this->repo->pedido($id))??throw new NotFoundException('Registro não encontrado.'); }
 public function salvar(string $tipo,array $dados,?int $id): array {
  return $this->repo->transacao(function() use($tipo,$dados,$id) {
   $anterior=$id===null?null:$this->buscar($tipo,$id);
   if($tipo==='produtos') return $this->buscar($tipo,$this->repo->salvarProduto(ProdutoValidator::validar($dados),$id));
   if(($anterior['status']??'')==='cancelado') throw new ValidationException(['pedido'=>'Pedido cancelado não pode ser editado.']);
   $pessoa=filter_var($dados['pessoa_id']??null,FILTER_VALIDATE_INT);
   if(!$pessoa || !$this->repo->pessoaExiste($pessoa)) throw new ValidationException(['pessoa_id'=>'Selecione uma pessoa cadastrada.']);
   $itens=$dados['itens']??null;
   if(!is_array($itens) || !array_is_list($itens) || count($itens)<1 || count($itens)>50) throw new ValidationException(['itens'=>'Informe de 1 a 50 produtos.']);
   $lista=[]; $vistos=[];
   foreach($itens as $i) {
    if(!is_array($i)) throw new ValidationException(['itens'=>'Item inválido.']);
    $pid=filter_var($i['produto_id']??null,FILTER_VALIDATE_INT); $q=filter_var($i['quantidade']??null,FILTER_VALIDATE_INT);
    $produto=$pid?$this->repo->produto($pid):null;
    if(!$produto || !$q || $q<1 || $q>999 || isset($vistos[$pid])) throw new ValidationException(['itens'=>'Use produtos existentes, sem repetição, e quantidades inteiras de 1 a 999.']);
    $preco=$produto['preco_centavos'];
    foreach($anterior['itens']??[] as $ant) if((int)$ant['produto_id']===$pid) $preco=$ant['preco_centavos'];
    $lista[]=['produto_id'=>$pid,'quantidade'=>$q,'preco_centavos'=>$preco]; $vistos[$pid]=true;
   }
   return $this->buscar($tipo,$this->repo->salvarPedido($pessoa,$lista,$id));
  });
 }
 public function remover(string $tipo,int $id): void { $this->repo->transacao(function()use($tipo,$id){ $this->buscar($tipo,$id); if($tipo==='produtos') $this->repo->removerProduto($id); else $this->repo->cancelar($id); }); }
}
