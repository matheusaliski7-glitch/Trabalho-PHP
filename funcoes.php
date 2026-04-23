<?php
function totalReceitas($transacoes){
    $total = 0;
    foreach($transacoes as $t){ if($t['tipo']=='receita') $total += $t['valor']; }
    return $total;
}
function totalDespesas($transacoes){
    $total = 0;
    foreach($transacoes as $t){ if($t['tipo']=='despesa') $total += $t['valor']; }
    return $total;
}
function saldo($transacoes){ return totalReceitas($transacoes) - totalDespesas($transacoes); }
function real($v){ return 'R$ ' . number_format($v,2,',','.'); }
function percentualDespesa($valor,$total){ return $total>0 ? ($valor/$total)*100 : 0; }
?>