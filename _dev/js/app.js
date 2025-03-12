// <![CDATA[

    ( function( $ )
    {
        
        function _documentReady()
        {
            var slideshow = $( '#projects' ).nastyShow( { mode: 'vertical' } )[ 0 ];
            var projects  = $( '.project' ).nastyShow( { mode: 'horizontal' } );
            
            $( document ).bind( 'keydown', 'up', $( slideshow ).data( 'nastyShow' ).previous );
            $( document ).bind( 'keydown', 'down', $( slideshow ).data( 'nastyShow' ).next );
            
            for( var i = 0; i < projects.length; i++ ) {
                
                $( document ).bind( 'keydown', 'left',  $( projects[ i ] ).data( 'nastyShow' ).previous );
                $( document ).bind( 'keydown', 'right', $( projects[ i ] ).data( 'nastyShow' ).next );
            }
        }
        
        $.ajaxSetup( { async: false } );
        $.getScript( 'js/jquery.hotkeys.js' );
        $.getScript( 'js/jquery.easing.1.3.js' );
        $.getScript( 'js/jquery.nastyShow.js' );
        $.ajaxSetup( { async: true } );
        
        $( document ).ready( _documentReady );
        
    } )( jQuery );

// ]]>