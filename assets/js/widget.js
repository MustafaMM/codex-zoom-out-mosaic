( function( $, window ) {
	'use strict';

	if ( ! window.gsap || ! window.ScrollTrigger ) {
		return;
	}

	window.gsap.registerPlugin( window.ScrollTrigger );

	class CodexZoomOutMosaicHandler extends elementorModules.frontend.handlers.Base {
		onInit() {
			super.onInit();
			this.root = this.$element[ 0 ].querySelector( '.czom-widget' );
			this.destroyed = false;

			if ( ! this.root ) {
				return;
			}

			this.stage = this.root.querySelector( '.czom-stage' );
			this.plane = this.root.querySelector( '.czom-plane' );
			this.overlay = this.root.querySelector( '.czom-overlay' );
			this.headline = this.root.querySelector( '.czom-headline' );
			this.images = Array.from( this.root.querySelectorAll( '.czom-image' ) );
			this.settings = this.readSettings();
			this.resizeTimer = null;
			this.visibilityObserver = null;
			this.visibilityScrollHandler = null;
			this.visibilityFrame = null;
			this.nativeScrollHandler = null;
			this.nativeScrollFrame = null;
			this.nativeDistance = 0;
			this.nativeSmoothing = 0;
			this.progressTween = null;
			this.resizeHandler = this.onResize.bind( this );

			this.updateViewportWidth();
			window.addEventListener( 'resize', this.resizeHandler, { passive: true } );
			this.setup();

			this.waitForImages().then( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.setup();
				}
			} );
		}

		deferAnimationUntilStart() {
			const waitForStart = () => {
				if ( this.destroyed || ! this.root ) {
					return;
				}

				if ( this.visibilityFrame ) {
					window.cancelAnimationFrame( this.visibilityFrame );
				}

				this.visibilityFrame = window.requestAnimationFrame( () => {
					this.visibilityFrame = null;
					const bounds = this.root.getBoundingClientRect();

					if ( bounds.top <= 1 || bounds.bottom <= 0 ) {
						window.removeEventListener( 'scroll', this.visibilityScrollHandler );
						this.visibilityScrollHandler = null;
						this.buildAnimation();
					}
				} );
			};

			const bounds = this.root.getBoundingClientRect();
			if ( bounds.bottom > 0 && bounds.top < window.innerHeight ) {
				this.visibilityScrollHandler = waitForStart;
				window.addEventListener( 'scroll', this.visibilityScrollHandler, { passive: true } );
				waitForStart();
				return;
			}

			if ( typeof window.IntersectionObserver !== 'function' ) {
				this.buildAnimation();
				return;
			}

			this.visibilityObserver = new window.IntersectionObserver( ( entries ) => {
				if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
					this.visibilityObserver.disconnect();
					this.visibilityObserver = null;
					this.visibilityScrollHandler = waitForStart;
					window.addEventListener( 'scroll', this.visibilityScrollHandler, { passive: true } );
					waitForStart();
				}
			}, { threshold: 0 } );
			this.visibilityObserver.observe( this.root );
		}

		readSettings() {
			try {
				return JSON.parse( this.root.getAttribute( 'data-czom-settings' ) || '{}' );
			} catch ( error ) {
				return {};
			}
		}

		updateViewportWidth() {
			const width = document.documentElement.clientWidth || window.innerWidth;
			this.root.style.setProperty( '--czom-viewport-width', `${ width }px` );
		}

		waitForImages() {
			return Promise.allSettled( this.images.map( ( image ) => {
				if ( image.complete ) {
					return image.decode ? image.decode().catch( () => undefined ) : Promise.resolve();
				}

				return new Promise( ( resolve ) => {
					image.addEventListener( 'load', resolve, { once: true } );
					image.addEventListener( 'error', resolve, { once: true } );
				} );
			} ) );
		}

		isEditor() {
			return document.body.classList.contains( 'elementor-editor-active' ) ||
				( window.elementorFrontend && typeof window.elementorFrontend.isEditMode === 'function' && window.elementorFrontend.isEditMode() );
		}

		filterString( prefix ) {
			const grayscale = Math.max( 0, Math.min( 100, Number( this.settings[ `${ prefix }Grayscale` ] ) || 0 ) );
			const contrast = Math.max( 40, Math.min( 160, Number( this.settings[ `${ prefix }Contrast` ] ) || 100 ) );
			const brightness = Math.max( 30, Math.min( 130, Number( this.settings[ `${ prefix }Brightness` ] ) || 100 ) );

			return `grayscale(${ grayscale }%) contrast(${ contrast }%) brightness(${ brightness }%)`;
		}

		layoutMetrics() {
			const rootStyles = window.getComputedStyle( this.root );
			const planeStyles = window.getComputedStyle( this.plane );
			const columns = Math.max( 1, parseInt( rootStyles.getPropertyValue( '--czom-cols' ), 10 ) || 10 );
			const rows = Math.max( 1, Math.ceil( this.images.length / columns ) );
			const gap = Math.max( 0, parseFloat( planeStyles.columnGap ) || 0 );
			const documentWidth = document.documentElement.clientWidth || window.innerWidth;
			const width = Math.min( this.stage.clientWidth || documentWidth, documentWidth );
			const height = this.stage.clientHeight || window.innerHeight;
			const overscan = Math.max( 1, Math.min( 1.3, Number( this.settings.finalOverscan ) || 1 ) );

			return {
				startWidth: Math.max( 1, ( width - gap ) / 2 ),
				startHeight: Math.max( 1, ( height - gap ) / 2 ),
				finalWidth: Math.max( 1, ( ( width * overscan ) - ( gap * ( columns - 1 ) ) ) / columns ),
				finalHeight: Math.max( 1, ( ( height * overscan ) - ( gap * ( rows - 1 ) ) ) / rows )
			};
		}

		setup() {
			this.cleanupAnimation();
			this.root.classList.remove( 'czom-widget--static', 'czom-widget--editor' );
			this.resetInlineStyles();

			if ( this.isEditor() ) {
				this.applyStaticState( true );
				return;
			}

			const mobileBehavior = this.settings.mobileBehavior || 'static';
			const minimumWidth = mobileBehavior === 'animate' ? 0 : 768;
			const animateQuery = minimumWidth > 0
				? `(min-width: ${ minimumWidth }px) and (prefers-reduced-motion: no-preference)`
				: '(prefers-reduced-motion: no-preference)';
			const staticQuery = minimumWidth > 0
				? `(max-width: ${ minimumWidth - 1 }px), (prefers-reduced-motion: reduce)`
				: '(prefers-reduced-motion: reduce)';

			this.media = window.gsap.matchMedia();
			this.media.add( animateQuery, () => {
				this.buildAnimation();
				return () => this.resetInlineStyles();
			} );
			this.media.add( staticQuery, () => {
				this.applyStaticState( false );
				return () => this.root.classList.remove( 'czom-widget--static' );
			} );
		}

		buildAnimation() {
			if ( ! this.stage || ! this.plane ) {
				return;
			}

			this.root.classList.remove( 'czom-widget--static', 'czom-widget--editor' );
			this.resetInlineStyles();

			const distance = Math.max( 200, Math.min( 700, Number( this.settings.scrollDistance ) || 300 ) );
			const headlineStart = Math.max( 0.35, Math.min( 0.9, Number( this.settings.headlineStart ) || 0.55 ) );
			const configuredSmoothing = Number( this.settings.continuity );
			const smoothing = Number.isFinite( configuredSmoothing ) && configuredSmoothing > 0
				? Math.max( 0.05, Math.min( 0.5, configuredSmoothing ) )
				: 0.18;
			const overlayStart = Math.max( 0, Math.min( 80, Number( this.settings.overlayStart ) || 0 ) ) / 100;
			const overlayEnd = Math.max( 0, Math.min( 80, Number( this.settings.overlayEnd ) || 0 ) ) / 100;

			const metrics = this.layoutMetrics();

			window.gsap.set( this.plane, {
				'--czom-cell-width': `${ metrics.startWidth }px`,
				'--czom-cell-height': `${ metrics.startHeight }px`,
				filter: this.filterString( 'start' ),
				opacity: 1
			} );

			if ( this.overlay ) {
				window.gsap.set( this.overlay, { opacity: overlayStart } );
			}

			if ( this.headline ) {
				window.gsap.set( this.headline, {
					y: 48,
					scaleX: 1,
					scaleY: 1,
					opacity: 0
				} );
			}

			this.timeline = window.gsap.timeline( { paused: true } );
			this.timeline.to(
				this.plane,
				{
					'--czom-cell-width': `${ metrics.finalWidth }px`,
					'--czom-cell-height': `${ metrics.finalHeight }px`,
					filter: this.filterString( 'end' ),
					duration: 1,
					ease: 'none'
				},
				0
			);

			if ( this.overlay ) {
				this.timeline.to( this.overlay, { opacity: overlayEnd, duration: 1, ease: 'none' }, 0 );
			}

			if ( this.headline ) {
				this.timeline.to(
					this.headline,
					{
						y: 0,
						scaleX: 1,
						scaleY: 1,
						opacity: 1,
						duration: 1 - headlineStart,
						ease: 'none'
					},
					headlineStart
				);
			}

			this.timeline.pause( 0 );
			this.attachNativeScroll( distance, smoothing );
		}

		attachNativeScroll( distance, smoothing ) {
			this.nativeDistance = distance;
			this.nativeSmoothing = smoothing;
			this.nativeScrollHandler = () => {
				if ( this.nativeScrollFrame ) {
					return;
				}

				this.nativeScrollFrame = window.requestAnimationFrame( () => {
					this.nativeScrollFrame = null;
					this.updateNativeProgress();
				} );
			};

			window.addEventListener( 'scroll', this.nativeScrollHandler, { passive: true } );
			this.updateNativeProgress( true );
		}

		updateNativeProgress( immediate = false ) {
			if ( ! this.root || ! this.timeline || ! this.nativeDistance ) {
				return;
			}

			const scrollPosition = window.scrollY || window.pageYOffset || 0;
			const sectionTop = scrollPosition + this.root.getBoundingClientRect().top;
			const distancePixels = Math.max( 1, window.innerHeight * ( this.nativeDistance / 100 ) );
			const progress = Math.max( 0, Math.min( 1, ( scrollPosition - sectionTop ) / distancePixels ) );

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( ! immediate && this.nativeSmoothing > 0 ) {
				this.progressTween = window.gsap.to( this.timeline, {
					progress,
					duration: this.nativeSmoothing,
					ease: 'power2.out',
					overwrite: true,
					onUpdate: () => {
						this.root.dataset.czomRendered = this.timeline.progress().toFixed( 4 );
					},
					onComplete: () => {
						this.progressTween = null;
					}
				} );
				return;
			}

			this.timeline.progress( progress ).pause();
			this.root.dataset.czomRendered = progress.toFixed( 4 );
		}

		applyStaticState( editor ) {
			this.cleanupTimeline();
			this.resetInlineStyles();
			this.root.classList.add( editor ? 'czom-widget--editor' : 'czom-widget--static' );
			const metrics = this.layoutMetrics();
			window.gsap.set( this.plane, {
				'--czom-cell-width': `${ metrics.finalWidth }px`,
				'--czom-cell-height': `${ metrics.finalHeight }px`,
				filter: this.filterString( 'end' ),
				opacity: 1
			} );

			if ( this.overlay ) {
				const overlayEnd = Math.max( 0, Math.min( 80, Number( this.settings.overlayEnd ) || 0 ) ) / 100;
				window.gsap.set( this.overlay, { opacity: overlayEnd } );
			}

			if ( this.headline ) {
				window.gsap.set( this.headline, { y: 0, scaleX: 1, scaleY: 1, opacity: 1 } );
			}
		}

		resetInlineStyles() {
			if ( this.plane ) {
				window.gsap.set( this.plane, { clearProps: 'filter,opacity' } );
				this.plane.style.removeProperty( '--czom-cell-width' );
				this.plane.style.removeProperty( '--czom-cell-height' );
			}
			if ( this.overlay ) {
				window.gsap.set( this.overlay, { clearProps: 'opacity' } );
			}
			if ( this.headline ) {
				window.gsap.set( this.headline, { clearProps: 'transform,transformOrigin,opacity' } );
			}
		}

		cleanupTimeline() {
			if ( this.nativeScrollHandler ) {
				window.removeEventListener( 'scroll', this.nativeScrollHandler );
				this.nativeScrollHandler = null;
			}

			if ( this.nativeScrollFrame ) {
				window.cancelAnimationFrame( this.nativeScrollFrame );
				this.nativeScrollFrame = null;
			}

			this.nativeDistance = 0;

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( this.scrollTrigger ) {
				this.scrollTrigger.kill( true );
				this.scrollTrigger = null;
			}

			if ( this.timeline ) {
				this.timeline.kill();
				this.timeline = null;
			}
		}

		cleanupAnimation() {
			if ( this.visibilityObserver ) {
				this.visibilityObserver.disconnect();
				this.visibilityObserver = null;
			}
			if ( this.visibilityScrollHandler ) {
				window.removeEventListener( 'scroll', this.visibilityScrollHandler );
				this.visibilityScrollHandler = null;
			}
			if ( this.visibilityFrame ) {
				window.cancelAnimationFrame( this.visibilityFrame );
				this.visibilityFrame = null;
			}
			if ( this.media ) {
				this.media.revert();
				this.media = null;
			}
			this.cleanupTimeline();
		}

		onResize() {
			window.clearTimeout( this.resizeTimer );
			this.resizeTimer = window.setTimeout( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.setup();
				}
			}, 220 );
		}

		onDestroy() {
			this.destroyed = true;
			window.clearTimeout( this.resizeTimer );
			window.removeEventListener( 'resize', this.resizeHandler );
			this.cleanupAnimation();
			this.resetInlineStyles();
			if ( this.root ) {
				this.root.classList.remove( 'czom-widget--static', 'czom-widget--editor' );
			}
			super.onDestroy();
		}
	}

	window.CodexZoomOutMosaicHandler = CodexZoomOutMosaicHandler;

	$( window ).on( 'elementor/frontend/init', () => {
		const addHandler = ( $element ) => {
			elementorFrontend.elementsHandler.addHandler( CodexZoomOutMosaicHandler, {
				$element
			} );
		};

		elementorFrontend.hooks.addAction( 'frontend/element_ready/czom-zoom-out-mosaic.default', addHandler );
	} );
}( jQuery, window ) );
