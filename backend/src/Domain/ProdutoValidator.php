<?php
declare(strict_types=1);
namespace App\Domain;
use App\Exception\ValidationException;
final class ProdutoValidator {
 public static function validar(array $dados): array {
  $erros=[]; $result=[];
  foreach (['nome','categoria'] as $campo) {
   $valor=is_string($dados[$campo]??null)?trim($dados[$campo]):'';
   if(mb_strlen($valor)<1 || mb_strlen($valor)>100) $erros[$campo]='Informe de 1 a 100 caracteres.';
   $result[$campo]=$valor;
  }
  $preco=$dados['preco']??null;
  if(!is_scalar($preco) || !preg_match('/^\d{1,6}(\.\d{1,2})?$/D',(string)$preco) || (float)$preco<=0) $erros['preco']='Informe um preço positivo com até duas casas decimais (máximo 999999,99).';
  if($erros) throw new ValidationException($erros);
  $result['preco_centavos']=(int)round((float)$preco*100);
  return $result;
 }
}
