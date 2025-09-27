<?php

class NegociacaoService
{
    public static function podeEditar($negociacao_id)
    {
        $negociacao = new Negociacao($negociacao_id);
        
        if(EtapaNegociacao::where('permite_edicao', '=', 'T')->where('id', '=', $negociacao->etapa_negociacao_id)->first())
        {
            return true;
        }
        
        return false;
    }
    
    public static function podeExcluir($negociacao_id)
    {
        $negociacao = new Negociacao($negociacao_id);
        
        if(EtapaNegociacao::where('permite_exclusao', '=', 'T')->where('id', '=', $negociacao->etapa_negociacao_id)->first())
        {
            return true;
        }
        
        return false;
    }
}
