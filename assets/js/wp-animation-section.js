( function () {
    function rafThrottle( fn ) {
        var frame = null;
        return function () {
            var args = arguments;
            if ( frame ) {
                window.cancelAnimationFrame( frame );
            }
            frame = window.requestAnimationFrame( function () {
                fn.apply( null, args );
                frame = null;
            } );
        };
    }

    function clamp( value, min, max ) {
        return Math.min( Math.max( value, min ), max );
    }

    function initAnimationSection( section ) {
        if ( section.dataset.initialized ) {
            return;
        }

        var frames = section.querySelectorAll( '.wp-animation-frame-item' );
        var copies = Array.prototype.slice.call( section.querySelectorAll( '.wp-animation-copy-slide' ) );

        if ( ! frames.length || ! copies.length ) {
            return;
        }

        section.dataset.initialized = 'true';

        var sectionTop = 0;
        var sectionHeight = 0;
        var activeFrameIndex = -1;

        function refreshBounds() {
            var rect = section.getBoundingClientRect();
            sectionTop = rect.top + window.scrollY;
            sectionHeight = section.offsetHeight;
        }

        function update() {
            var scrollY = window.scrollY || window.pageYOffset;
            var rawProgress = ( scrollY - sectionTop + window.innerHeight * 0.25 ) / ( sectionHeight + window.innerHeight * 0.5 );
            var progress = clamp( rawProgress, 0, 1 );
            var frameIndex = Math.min( frames.length - 1, Math.floor( progress * frames.length ) );
            var copyIndex = Math.min( copies.length - 1, Math.floor( progress * copies.length ) );

            if ( frameIndex !== activeFrameIndex ) {
                if ( activeFrameIndex >= 0 && frames[ activeFrameIndex ] ) {
                    frames[ activeFrameIndex ].classList.remove( 'is-visible' );
                }
                frames[ frameIndex ].classList.add( 'is-visible' );
                activeFrameIndex = frameIndex;
            }

            copies.forEach( function ( copy, index ) {
                copy.classList.toggle( 'is-visible', index === copyIndex );
            } );
        }

        refreshBounds();
        update();

        window.addEventListener( 'scroll', rafThrottle( update ) );
        window.addEventListener( 'resize', rafThrottle( function () {
            refreshBounds();
            update();
        } ) );
    }

    function initHomeAnimations() {
        var sections = document.querySelectorAll( '.wp-animation-section' );
        if ( ! sections.length ) {
            return;
        }

        Array.prototype.forEach.call( sections, initAnimationSection );
    }

    document.addEventListener( 'DOMContentLoaded', initHomeAnimations );
    window.addEventListener( 'load', initHomeAnimations );
    setTimeout( initHomeAnimations, 800 );
    document.addEventListener( 'vc_frontend_loaded', initHomeAnimations );
} )();
