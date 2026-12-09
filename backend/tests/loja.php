<?php
declare(strict_types=1);
require __DIR__.'/http.php';
require __DIR__.'/apoioHttp.php';
define('URL',getenv('APP_URL')?:'http://backend');
$casos=0;
function verificar(bool $ok,string $msg): void { global $casos; $casos++; if(!$ok) throw new RuntimeException($msg); }
function pedidoTeste(string $metodo,string $rota,?array $dados,int $status): array {
 $r=api($metodo,$rota,$dados);
 verificar($r['status']===$status,"$metodo $rota: esperado $status, recebido {$r['status']}: {$r['corpo']}");
 return corpo($r)['data']??[];
}
try {
 $pessoa=pedidoTeste('POST','/pessoas',pessoa(['nome'=>'Pessoa Teste Loja']),201);
 $campos=getenv('TEMA')==='roupas'?['tamanho'=>'M','cor'=>'Azul']:['categoria'=>'Cadernos'];
 $dados=['nome'=>'Produto teste','preco'=>'12.50']+$campos;
 pedidoTeste('POST','/produtos',[],422);
 foreach(['0','-1','1.234','1000000','abc'] as $preco) pedidoTeste('POST','/produtos',array_replace($dados,['preco'=>$preco]),422);
 $produto=pedidoTeste('POST','/produtos',$dados,201);
 verificar($produto['preco_centavos']===1250,'Conversão monetária');
 pedidoTeste('GET','/produtos/'.$produto['id'],null,200);
 pedidoTeste('GET','/produtos/999999',null,404);
 $d=['pessoa_id'=>$pessoa['id'],'itens'=>[['produto_id'=>$produto['id'],'quantidade'=>2]]];
 pedidoTeste('POST','/pedidos',array_replace($d,['pessoa_id'=>999999]),422);
 pedidoTeste('POST','/pedidos',array_replace($d,['itens'=>[]]),422);
 foreach([0,-1,1.5,1000] as $q) pedidoTeste('POST','/pedidos',array_replace($d,['itens'=>[['produto_id'=>$produto['id'],'quantidade'=>$q]]]),422);
 pedidoTeste('POST','/pedidos',array_replace($d,['itens'=>[$d['itens'][0],$d['itens'][0]]]),422);
 pedidoTeste('POST','/pedidos',array_replace($d,['itens'=>[['produto_id'=>999999,'quantidade'=>1]]]),422);
 $pedido=pedidoTeste('POST','/pedidos',$d+['total_centavos'=>1],201);
 verificar($pedido['total_centavos']===2500,'Total calculado no servidor');
 pedidoTeste('PUT','/produtos/'.$produto['id'],array_replace($dados,['preco'=>'20.00']),200);
 $lido=pedidoTeste('GET','/pedidos/'.$pedido['id'],null,200);
 verificar($lido['total_centavos']===2500,'Preço histórico preservado');
 $d['itens'][0]['quantidade']=3;
 $editado=pedidoTeste('PUT','/pedidos/'.$pedido['id'],$d,200);
 verificar($editado['total_centavos']===3750,'Edição preserva preço original');
 pedidoTeste('PUT','/pedidos/'.$pedido['id'],array_replace($d,['itens'=>[]]),422);
 $lido=pedidoTeste('GET','/pedidos/'.$pedido['id'],null,200);
 verificar($lido['total_centavos']===3750,'Erro não altera pedido');
 pedidoTeste('DELETE','/produtos/'.$produto['id'],null,409);
 pedidoTeste('DELETE','/pessoas/'.$pessoa['id'],null,409);
 pedidoTeste('DELETE','/pedidos/'.$pedido['id'],null,204);
 $lido=pedidoTeste('GET','/pedidos/'.$pedido['id'],null,200);
 verificar($lido['status']==='cancelado','Cancelamento preserva pedido');
 pedidoTeste('PUT','/pedidos/'.$pedido['id'],$d,422);
 pedidoTeste('GET','/pedidos',null,200);
 pedidoTeste('GET','/produtos',null,200);
 $temporario=pedidoTeste('POST','/produtos',$dados,201);
 pedidoTeste('DELETE','/produtos/'.$temporario['id'],null,204);
 pedidoTeste('GET','/produtos/'.$temporario['id'],null,404);
 echo "$casos verificações de produtos/pedidos: OK\n";
} catch(Throwable $e) {fwrite(STDERR,"FALHA: ".$e->getMessage()."\n");exit(1);}
