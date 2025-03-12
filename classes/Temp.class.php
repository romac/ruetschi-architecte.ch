<?php

class Temp
{

    private $_page     = array();
    private $_config   = array();
    private $_pageName = '';
    private $_tempFile = '';

    /**
     * Class Constructor
     *
     * @return void
     * @author Romac
     **/
    public function __construct( $pageName )
    {
        $this->_config[ 'folder' ] = 'temp/';
        $this->_config[ 'prefix' ] = '';
        $this->_config[ 'suffix' ] = '/index.html';
        $this->_config[ 'maxAge' ] = -1;

        $this->_pageName = $pageName;

        $this->_tempFile = $this->_config[ 'folder' ] . $this->_config[ 'prefix' ] . $this->_pageName . $this->_config[ 'suffix' ];
    }

     public function newCache()
    {
        if( !$this->_isTempVersion() || ( $this->_isTempVersion() && $this->_tooOld() ) || $this->_forceEmptyCache() ) {

            return true;

        } else {

            return false;
        }
    }

    /**
     * Check if a temp file already exists for the asked page
     *
     * @return boolean
     * @author Romac
     **/
    private function _isTempVersion()
    {
        if( file_exists( $this->_tempFile ) ) {

            return true;

        } else {

            return false;
        }
    }

    /**
     * Check the age of a temp file
     *
     * @return boolean
     * @author Romac
     **/
    private function _tooOld()
    {
        $lastMod     = filemtime( $this->_tempFile );
        $currentTime = time();

        if( ( $currentTime - $lastMod ) > $this->_config[ 'maxAge' ] && $this->_config[ 'maxAge' ] >= 0 )
        {
            return true;

        } else {

            return false;
        }
    }

    /**
     * Check if the cache need to be cleared
     *
     * @return boolean
     * @author Romac
     **/
    private function _forceEmptyCache()
    {
        if( ( isset( $_GET[  'no_cache' ] ) && $_GET[  'no_cache' ] == '1' ) ||
            ( isset( $_POST[ 'no_cache' ] ) && $_POST[ 'no_cache' ] == '1' )
        ) {

            return true;

        } else {

            return false;
        }
    }

    /**
     * Generate the temp file
     *
     * @return void
     * @author Romac
     **/
    public function generateTempFile()
    {
        $tempContent = ob_get_clean();

        if( substr( $this->_tempFile, -1 ) === '/' )
        {
            $path = $this->_tempFile;
            $file = 'index.html';
        }
        else
        {
            $parts = explode( '/', $this->_tempFile );
            $file  = array_pop( $parts );
            $path  = implode( '/', $parts ) . '/';
        }

        rmdir( dirname( dirname( __FILE__ ) ) . '/temp' );

        if( !file_exists( $path ) )
        {
            $this->mkdirDeep( $path, 0777, TRUE );
        }

        $fp = fopen( $path . $file, 'w+' );

        fwrite( $fp, $tempContent );

        fclose( $fp );

        chmod( $path . $file, 0777 );
    }

    public function mkdirDeep( $path, $mode = 0777 )
    {
        $path  = '';
        $parts = explode( '/', $path );

        foreach( $parts as $part )
        {
            $path .= array_shift( $parts );

            if( file_exists( $path ) )
            {
                continue;
            }

            mkdir( $path, $mode );
            chmod( $path, $mode );
        }
    }

    /**
     * Get the temp file
     *
     * @return    string    the path + filename of the temp file, ready to be included.
     * @author Romac
     **/
    public function getTempFile()
    {
        return $this->_tempFile;
    }

    public function is404()
    {
        if( !array_search( 'HTTP/1.0 404 Not Found', headers_list() ) ) {

            return false;

        } else {

            return true;
        }
    }

}
