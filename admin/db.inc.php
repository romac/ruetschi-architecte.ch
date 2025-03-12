<?php

require_once( '../classes/MySql.class.php' );

class Db extends MySql
{
    
    const HOST     = 'localhost';
    const DATABASE = 'ruetschi-architectecom';
    const USER     = 'sysruetschi';
    const PASSWORD = 'PiagoLupatif';
    
    /**
     * A reference to this class instance.
     *
     * @var Db object.
     */
    private static $_instance = NULL;

    /**
     * Creates or returns the only instance of the Db class.
     *
     * @return Db the only instance of the Db class.
     */
    public static function getInstance()
    {
        if( !is_object( self::$_instance ) ) {
            
            self::$_instance = new self(
                self::HOST,
                self::DATABASE,
                self::USER,
                self::PASSWORD
            );
            
            self::$_instance->query( 'SET NAMES UTF8' );
        }
        
        return self::$_instance;
    }
    
    public function slug( $str )
    {
        setlocale( LC_ALL, 'fr_CH' );
        
        $str = str_replace(
            array(
                ' ',
                '\'',
                '"'
            ),
            array(
                '-',
                '',
                ''
            ),
            $str
        );
        
        $str = iconv( 'UTF-8', 'ASCII//TRANSLIT', mb_strtolower( $str, 'UTF-8' ) );
        
        return $str;
    }
    
    public function freeResult( $res )
    {
        return mysql_free_result( $res );
    }
    
}
