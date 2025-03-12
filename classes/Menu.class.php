<?php

class Menu
{
    
    private $sql         = NULL;

    public $a_act        = '';
    public $r_act        = '';
    public $c_act        = '';
    public $l_act        = '';
    public $concours     = '';
    public $realisations = '';
    
    public function __construct( $sql, $page )
    {
        $this->sql = $sql;
        
        $this->fetchMenuRealisations();
        $this->fetchMenuConcours();
        
        $this->setAct( $page );
    }
    
    private function setAct( $page )
    {
        switch( $page ) {
            
            case 'accueil':
                $this->a_act = 'act ';
            break;
            
            case 'realisations':
                $this->r_act = 'act ';
            break;
            
            case 'concours':
                $this->c_act = 'act ';
            break;
            
            case 'liens':
                $this->l_act = 'class="act" ';
            break;
            
            default:
                $this->a_act = 'act ';
            break;
        }
    }
    
    private function fetchMenuRealisations()
    {
        $res = $this->sql->select( 'REALISATIONS', 'ALL', 'ORDER BY id_realisations DESC' );
        
        while( $row = $this->sql->fetchAssoc( $res ) ) {
            
            $this->realisations .= str_repeat( "\t", 6 ) . '<li><a href="/realisations/' . $this->urlEncode( $row[ 'short_title' ] ) . '/">' . $row[ 'short_title' ] . '</a></li>' . "\n";
        }
    }
    
    private function fetchMenuConcours()
    {
        $res = $this->sql->select( 'CONCOURS', 'ALL', 'ORDER BY id_concours DESC LIMIT 0,30' );
        
        while( $row = $this->sql->fetchAssoc( $res ) ) {
            
            $this->concours .= str_repeat( "\t", 6 ) . '<li><a href="/concours/' . $this->urlEncode( $row[ 'short_title' ] ) . '/">' . $row[ 'short_title' ] . '</a></li>' . "\n";
        }
    }
    
    
    private function urlEncode_old( $str )
    {    
        $accents = array( ' ', 'à', 'á', 'â', 'ã', 'ä', 'å',
                          'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í',
                          'î', 'ï', 'ð', 'ò', 'ó', 'ô', 'õ',
                          'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ' );
                          
        $none    = array( '-', 'a', 'a', 'a', 'a', 'a', 'a',
                          'c', 'e', 'e', 'e', 'e', 'i', 'i',
                          'i', 'i', 'o', 'o', 'o', 'o', 'o',
                          'o', 'u', 'u', 'u', 'u', 'y', 'y' );

        return str_replace( $accents, $none, strtolower( $str ) );
    }
    
    function urlEncode( $str )
    {
        // Convert all applicable characters to HTML entities. Including both double and single quotes.
        $str = htmlentities( strtolower( $str ), ENT_QUOTES, 'UTF-8' );

        // Extras entities which needs to be convert.
        $from = array(
            ' ',       // -
            '&nbsp;',  // -
            '&aelig;', // oe
            '&AElig;', // AE
            '&szlig;', // ss
            '&times;', // x
        );

        // Replacement characters.
        $to = array(
            '-',  //   (space)
            '-',  // &nbsp;
            'oe', // &aelig;
            'AE', // &AElig;
            'ss', // &szlig;
            'x'   // &times;
        );

        // See above.
        $str = str_replace( $from, $to, $str );

        // Replaces multiple dashes by a single one. Ex. --- => -, ------ => -
        $str = preg_replace( '/[\-]+/', '-', $str );

        // Removes all accentued character. Ex. ä => a, Ê => E
        $str = preg_replace( '/&([a-zA-Z])(uml|acute|grave|circ|tilde|cedil|slash);/', '$1', $str );

        // Removes all entities left.
        $str = preg_replace( '/&[^;]+;/', '', $str );

        return strtolower( html_entity_decode( $str ) );
    }
    
    
}