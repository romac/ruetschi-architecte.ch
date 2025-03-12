<?php

/**
 * MySQL
 *
 * @version    0.0.3
 * @package    default
 * @author    Romac
 **/
class MySql
{
    
    private $link = NULL;
    
    /**
     * MySQL Database Connection
     *
     * @param    string    $host    The Host IP
     * @param    string    $db        The DB Name
     * @param    string    $user    The User Name
     * @param    string    $pass    The Password
     * @return    resource        MySQL Database Connection
     **/
    public function __construct( $host, $db, $user, $pass )
    {
        
        $this->link = mysql_connect( $host, $user, $pass );
        
        mysql_select_db( $db, $this->link );

    }
    
    /**
     * Select Query
     *
     * Return a MySQL SELECT query
     *
     * @param    string    $table    The table name
     * @param    string    $fields    The comma separated fields names
     * @param    string    $whereClause    A MySQL formatted WHERE clause
     * @return    void
     **/
    public function select( $table, $fields, $clause = '' )
    {
    
        $fields = ( $fields == 'ALL' ) ? '*' : $fields;
    
        if( $clause == '' ) {
        
            $selectQuery = 'SELECT ' . $fields . ' FROM `' . $table . '`';
            //print $selectQuery . "\n\n";
        } else {
        
            $selectQuery = 'SELECT ' . $fields . ' FROM `' . $table . '` ' . $clause;
            //print $selectQuery . "\n\n";

        }
        
        $selectRes = mysql_query( $selectQuery, $this->link );
        
        return $selectRes;
        
    }

    /**
     * Insert Query
     *
     * Return a MySQL INSERT query
     *
     * @param    string    $table    The table name
     * @param    string    $fields    comma separated fields name
     * @param    string    $values    comma separated values
     * @return    void
     **/
    public function insert( $table, $fields, $values, $debug = false )
    {
    
        $insertQuery = 'INSERT INTO `' . $table . '` (' . $fields . ') '
                        . 'VALUES( ' . $values . ' )';
        
        if( $debug ) {
    
            print $insertQuery . "\n";
        }
        
        mysql_query( $insertQuery, $this->link ) or die( mysql_error() );

    }


    /**
     * Update Query
     *
     * Execute a MySQL UPDATE query
     *
     * @param    string    $table    The table name
     * @param    array    $array    An array with fields names as keys and their values
     * @param    string    $whereClause    
     * @return     void
     **/
    public function update( $table, $array, $whereClause )
    {
        $arrayKeys  = array_keys( $array );
        $arrayValues = array_values( $array );
        
        $fields_str = array_shift( $arrayKeys ) . ' = \'' . array_shift( $arrayValues ) . '\'';
        
        
        for( $i = 0, $nb_els = count( $arrayKeys ); $i < $nb_els; $i++ ) {
            
            $fields_str .= ', ' . $arrayKeys[ $i ] . ' = \'' . $arrayValues[ $i ] . '\' ';
        }
        
        $updateQuery = 'UPDATE `' . $table . '` SET ' . $fields_str . ' WHERE ' . $whereClause;
        
        mysql_query( $updateQuery, $this->link );
    
    }

    /**
     * Delete Query
     *
     * Execute a MySQL DELETE query
     * 
     * @param    string    $table    table name
     * @param    string    $whereCause    MySQL formatted WHERE clause
     * @return     void
     **/
    public function delete( $table, $whereClause )
    {
        $deleteQuery = 'DELETE FROM ' . $table . ' WHERE ' . $whereClause;
    
        mysql_query( $deleteQuery, $this->link );
        
    }
    
    public function query( $query )
    {
        return mysql_query( $query, $this->link );
    }
    
    public function &getLink()
    {
        return $this->link;
    }
    
    public function fetchAssoc( $res )
    {
        return mysql_fetch_assoc( $res );
    }
    
}