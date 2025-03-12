<?php

class Page
{
    private $pageName    = '';
    private $table       = '';
    private $id          = 0;
    private $sql         = NULL;
    public $content      = '';
    public $title        = '';
    public $noCache      = false;
    public $fbMetas        = array();
    public $insertFbLike = FALSE;
    
    
    public function __construct( $page, $id, $sql )
    {
        $this->pageName = $page;
        $this->table = ( $page == 'accueil' ) ? 'PAGES' : strtoupper( $page );
        $this->id    = $id;
        $this->sql   = $sql;
        
        $this->setFaceBookMetas();
        
        $this->fetchPage();
    }
    
    private function setFaceBookMetas()
    {
        $this->fbMetas = array(
            'og:site_name'    => 'marc ruetschi architecte epfl - sia',
            'og:type'         => 'website',
            'og:country-name' => 'Switzerland'
        );
    }
    
    private function fetchPage()
    {
        $content = NULL;
        
        if( $this->table === 'PAGES' ) {
                
            $content = $this->sql->select( $this->table, 'ALL', 'WHERE id_page = \'1\'' );
            
            if( $this->sql->rowCount($this->table, 'id_page = \'1\'') == 0 )
            {
                $this->_404();
            }
            else
            {
                $content = $this->sql->fetchAssoc( $content );
                
                $this->title   = $content[ 'title' ];
                $this->content = $content[ 'content' ];
            }
            
        } elseif( $this->table === 'LIENS' ) {
            
            if( $this->id != '0' ) {
                
                $this->noCache = true;
            }
            
            $res = $this->sql->select( $this->table, 'ALL', 'LIMIT 0,30' );
            
            $this->content .= '<div style="height: 15px">&nbsp;</div>' . "\n";
            
            while( $row = $this->sql->fetchAssoc( $res ) ) {
                
                $this->content .= '<div class="link_item">' . "\n"
                                . '<div class="left_side">' . "\n"
                                . '<img src="images/' . $row[ 'image_url' ] . '" alt="'
                                . $row[ 'title' ] . '" title="' . $row[ 'title' ] . '" />' . "\n"
                                . '<h3>' . $row[ 'title' ] . '</h3>' . "\n"
                                . '</div>' . "\n"
                                . '<div class="right_side">' . "\n";
                                
                $xml = @new SimpleXMLElement( $row[ 'links' ] );
                
                foreach( $xml->link as $link ) {
                    
                    $this->content .= '<div class="link_link_item">' . "\n"
                                    . '<span class="link_label">' . $link->label . ':</span>' . "\n"
                                    . '<span class="link_link"><a href="'  . $link->url . '">' . $link->content . '</a></span>' . "\n"
                                    . '</div>' . "\n";
                }
                
                $this->content .= '</div></div>' . "\n";
            }
            
            $this->title = 'liens';
            
        } else if( $this->table === 'REALISATIONS' || $this->table === 'CONCOURS' ) {
            
            if( $this->id == '0' ) {
                
                $id = ( $this->table === 'REALISATIONS' ) ? 2 : ( ( $this->table === 'CONCOURS' ) ? 3 : 1 );
                
                $content = $this->sql->select( 'PAGES', 'ALL', 'WHERE id_page = \'' . $id . '\'' );
                $content = $this->sql->fetchAssoc( $content );
                
                $this->title   = $content[ 'title' ];
                $this->content = $content[ 'content' ];
                
                return 1;
            }
            
            $result = $this->sql->select( 'RELATIONS', 'id_record', 'WHERE url = \'' . $this->id . '\' '
                . 'AND page = \'' . strtolower( $this->table ) . '\'');
            $id = $this->sql->fetchAssoc($result);

            $id = $id[ 'id_record' ];

            $content = $this->sql->select( $this->table, 'ALL', 'WHERE id_' . strtolower( $this->table ) . ' = \'' . $id . '\'' );
                
            if( $this->sql->rowCount($this->table, 'id_' . strtolower( $this->table ) . ' = \'' . $id . '\'') == 0 ) {
                
                $this->_404();
                
            } else {
                
                $content = $this->sql->fetchAssoc( $content );
                
                $this->title = $content[ 'short_title' ];
                
                $this->content .= '<h2>' . $content[ 'long_title' ] . '</h2>' . "\n"
                                . '<img id="illus" src="images/' . $content[ 'image_url' ] . '"'
                                . ' alt="' . $content[ 'short_title' ] . '" title="' . $content[ 'short_title' ] . '" />' . "\n"
                                . '<div id="description">' . "\n"
                                . $content[ 'description' ] . "\n"
                                . '</div>';
                
                $this->insertFbLike                = TRUE;
                $this->fbMetas[ 'og:title' ]       = $content[ 'short_title' ];
                $this->fbMetas[ 'og:description' ] = strip_tags( $content[ 'description' ] );
                $this->fbMetas[ 'og:image' ]       = 'http://www.ruetschi-architecte.ch/images/' . $content[ 'image_url' ];
                
                $content = $this->sql->select( 'PAGES', 'title', 'WHERE url = \'' . $this->pageName . '\'' );
                $content = $this->sql->fetchAssoc( $content );
                
                $this->title = $content[ 'title' ] . ' - '. $this->title;
            }
        
        } else {
            
            $this->_404();
        }
    }
    
    protected function _404()
    {
        $this->content = '<h2>Page non trouvée!</h2>' . "\n"
                       . '<p>La page que vous avez demandée ( <em>'
                       . $_SERVER[ 'REQUEST_URI' ]
                       . '</em> ) n\'existe pas!<br /><br />' . "\n"
                       . '<a href="/">Retour à l\'accueil</a>.</p>' . "\n";
                       
        // $this->content = '<script type="text/javascript">' . "\n"
        //                . '    var GOOG_FIXURL_LANG = \'fr\';' . "\n"
        //                . '    var GOOG_FIXURL_SITE = \'http://www.ruetschi-architecte.ch/\';' . "\n"
        //                . '</script>' . "\n"
        //                . '<script type="text/javascript" '
        //                . 'src="http://linkhelp.clients.google.com/tbproxy/lh/wm/fixurl.js"></script>' . "\n";
        
        $this->title   = 'Page non trouvée!';
        
        $this->noCache = true;
        
        header( 'HTTP/1.0 404 Not Found' );
    }
    
}