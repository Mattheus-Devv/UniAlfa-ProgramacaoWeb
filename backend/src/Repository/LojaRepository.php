<?php
declare(strict_types=1);
namespace App\Repository;
use PDO;
final class LojaRepository {
 public function __construct(private PDO $pdo) {}
 public function transacao(callable $acao): mixed { $this->pdo->exec('BEGIN IMMEDIATE'); try { $r=$acao(); $this->pdo->exec('COMMIT'); return $r; } catch(\Throwable $e) { $this->pdo->exec('ROLLBACK'); throw $e; } }
 public function consultar(string $sql,array $params=[]): array { $s=$this->pdo->prepare($sql); $s->execute($params); return $s->fetchAll(); }
 public function executar(string $sql,array $params=[]): void { $s=$this->pdo->prepare($sql); $s->execute($params); }
 public function produto(int $id): ?array { return $this->consultar('SELECT * FROM produtos WHERE id=?',[$id])[0]??null; }
 public function produtos(): array { return $this->consultar('SELECT * FROM produtos ORDER BY nome,id'); }
 public function salvarProduto(array $d,?int $id): int {
  if($id===null) { $this->executar('INSERT INTO produtos(nome,categoria,preco_centavos) VALUES(?,?,?)',array_values($d)); return (int)$this->pdo->lastInsertId(); }
  $this->executar('UPDATE produtos SET nome=?,categoria=?,preco_centavos=? WHERE id=?',[...array_values($d),$id]); return $id;
 }
 public function pedidos(): array {
  $pedidos=$this->consultar('SELECT p.*,pe.nome AS pessoa_nome FROM pedidos p JOIN pessoas pe ON pe.id=p.pessoa_id ORDER BY p.id DESC');
  foreach($pedidos as &$p) {
   $p['itens']=$this->consultar('SELECT i.*,pr.nome AS produto_nome FROM pedido_itens i JOIN produtos pr ON pr.id=i.produto_id WHERE pedido_id=?',[$p['id']]);
   $p['total_centavos']=array_sum(array_map(fn($i)=>$i['quantidade']*$i['preco_centavos'],$p['itens']));
  } return $pedidos;
 }
 public function pedido(int $id): ?array { foreach($this->pedidos() as $p) if((int)$p['id']===$id) return $p; return null; }
 public function pessoaExiste(int $id): bool { return count($this->consultar('SELECT id FROM pessoas WHERE id=?',[$id]))>0; }
 public function salvarPedido(int $pessoa,array $itens,?int $id): int {
  if($id===null) { $this->executar('INSERT INTO pedidos(pessoa_id) VALUES(?)',[$pessoa]); $id=(int)$this->pdo->lastInsertId(); }
  else { $this->executar('UPDATE pedidos SET pessoa_id=? WHERE id=?',[$pessoa,$id]); $this->executar('DELETE FROM pedido_itens WHERE pedido_id=?',[$id]); }
  foreach($itens as $i) $this->executar('INSERT INTO pedido_itens VALUES(?,?,?,?)',[$id,$i['produto_id'],$i['quantidade'],$i['preco_centavos']]);
  return $id;
 }
 public function cancelar(int $id): void { $this->executar("UPDATE pedidos SET status='cancelado' WHERE id=?",[$id]); }
 public function removerProduto(int $id): void { $this->executar('DELETE FROM produtos WHERE id=?',[$id]); }
}
