// <![CDATA[

/**
 * jQuery.nastyShow() is a jQuery plugin providing keyboard-navigable slideshow.
 * 
 * @example $( '#slideshow' ).nastyShow();
 * @link    http://sixrevisions.com/tutorials/javascript_tutorial/create-a-slick-and-accessible-slideshow-using-jquery/
 * @link    http://starter.pixelgraphics.us/
 * @author  Romain Ruetschi <romain.ruetschi@gmail.com>
 * @license http://romac.github.com/files/BSD.txt New BSD License
 * @version 0.1
 */
( function( $ )
{
    $.nastyShow = function( container, options )
    {
        // To avoid scope issues, use 'base' instead of 'this'
        // to reference this class from internal events and functions.
        var base        = this;
        
        /**
         * Initialize the plugin.
         */
        base.init = function()
        {
            // Override the default options with the supplied ones.
            base.options         = $.extend( {}, $.nastyShow.defaultOptions, options );
            
            // Access to jQuery and DOM versions of the slideshow.
            base.$container      = $( container );
            base.container       = container;
            
            // Add a reverse reference to the DOM object.
            base.$container.data( 'nastyShow', base );
            
            // Access to jQuery version of the slides.
            base.$slides         = base.$container.children();
            
            base.size            = 'width';
            base.margin          = 'marginLeft';
            base.vertical        = false;
            
            if( base.options.mode === 'vertical' ) {
                
                base.size        = 'height';
                base.margin      = 'marginTop';
                base.vertical    = true;
            }
            
            // Compute the slide width and number.
            base.slideSize      = base.$slides[ base.size ]();
            base.slidesNumber   = base.$slides.length;
            base.innerSize      = base.slidesNumber * base.slideSize;
            
            // Init. the current position to 0.
            base.currentPosition = 0;
            
            // Is animating now ?
            base.animating       = false; 
            
            var styles = {
                'overflow' : 'hidden'
            };
            
            styles[ base.size ] = base.slideSize + 'px';
            
            base.$container.css( styles );
            
            delete styles;
            
            // Wrap all .slides with .slideInner div.
            base.$slides.wrapAll( '<div class="slideInner"></div>' );
            
            if( !base.vertical ) {
                
                // Float left to display horizontally.
                base.$slides.css( {
                    'float' : 'left'
                } );
            };
            
            // Set .slideInner width equal to total width of all slides
            base.$slideInner = base.$container.find( '.slideInner' ).css(
                base.size,
                base.slideSize * base.slidesNumber
            );
        };
        
        /**
         * Move to the next slide.
         * 
         * @see    $.nastyShow.move
         * @return void
         */
        base.next = function()
        {
            var position = ( base.currentPosition + 1 ) % base.slidesNumber;
            
            base.move( position, ( base.options.animate.rotate ) ? 'next' : false );
        };
        
        /**
         * Move to the previous slide.
         * 
         * @see    $.nastyShow.move
         * @return void
         */
        base.previous = function()
        {
            var position = base.currentPosition - 1;
            
            if( base.currentPosition === 0 ) {
                
                position = base.slidesNumber - 1;
            }
            
            base.move( position, ( base.options.animate.rotate ) ? 'prev' : false );
        };
        
        /**
         * Move to another slide by its position.
         * 
         * @param integer position The position of the slide to move to.
         * @return void
         */
        base.move = function( position, rotate )
        {
            var maxIndex = base.slidesNumber - 1;
            var rotated  = false;
            
            if( base.animating ) {
                
                return;
            }
            
            base.animating = true;
            
            if( typeof base.options.callbacks.onBeforeChange === 'function' ) {
                 
                base.options.callbacks.onBeforeChange.call(
                    base,
                    base.currentPosition,
                    position,
                    rotated
                );
             }
            
            if( base.options.animate.rotate && rotate ) {
                
                // Taken from AsSlider.js @ Antistatique.net
                if( rotate === 'next' && base.currentPosition === maxIndex && position === 0 ) {
                    
                    var $first = base.$slideInner.children( ':first' );
                    
                    base.$slideInner.css(
                        base.size,
                        ( base.innerSize + base.slideSize ) + 'px'
                    ).css(
                        base.margin,
                        - ( ( maxIndex - 1 ) * base.slideSize )
                    ).append(
                        $first
                    );
                    
                    rotated  = 'next';
                    position = maxIndex;
                    
                } else if( rotate === 'prev' && base.currentPosition === 0 && position === maxIndex ) {
                    
                    $last = base.$slideInner.children( ':last' );
                    
                    base.$slideInner.css(
                        base.size,
                        ( base.innerSize + this.slideSize ) + 'px'
                    ).css(
                        base.margin,
                        ( - base.slideSize ) + 'px'
                    ).prepend(
                        $last
                    );
                    
                    rotated  = 'prev';
                    position = 0;
                }
            }
            
            var options = {};
            
            options[ base.margin ] = ( - position ) * base.slideSize;
            
            base.$slideInner.animate(
                options,
                base.options.animate.easeTime,
                base.options.animate.easeFunc,
                function()
                {
                    base.animating = false;
                    var from       = base.currentPosition;
                    base.currentPosition = position;
                    
                    if( typeof base.options.callbacks.onAfterChange === 'function' ) {
                        
                        base.options.callbacks.onAfterChange.call(
                            base,
                            base.currentPosition,
                            from,
                            rotated
                        );
                     }
                }
            );
            
            delete options;
        };
        
        base.getCurrent = function()
        {
            return base.$slides[ base.currentPosition ];
        };
        
        base.init();
        
        return base;
    };
    
    // Default options.
    $.nastyShow.defaultOptions = {
        mode    : 'horizontal',
        animate : {
            easeTime : 700,
            easeFunc : 'easeInOutExpo',
            rotate   : true
        },
        callbacks : {
            onBeforeChange : null,
            onAfterChange  : null
        }
    };
    
    // The plugin itself.
    $.fn.nastyShow = function( options )
    {
        return this.each( function( key )
        {
            ( new $.nastyShow( this, options ) );
        } );
    };
    
} )( jQuery );

// ]]>