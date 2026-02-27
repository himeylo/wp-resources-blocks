/**
 * TTI Resources — Shared view script.
 *
 * Vanilla JS (no jQuery). Handles:
 *   - Accordion toggle for format-group headers
 *   - Topic filter buttons (cross-block)
 *   - Dual-range year slider (native <input type="range">)
 *   - Toggle-all / Reset-filters buttons
 *   - Screen-reader live-region announcements
 *   - Event bus for cross-block communication
 *
 * Discovers blocks on the page via data-tti-* attributes.
 *
 * @package TTI_Resources
 */

( function () {
	'use strict';

	/* ───────────────────────────── state ───────────────────────────── */

	const state = {
		topicsSelected: [],
		yearRange: [ null, null ],
		showUndated: true,
		collapsedGroups: {},
	};

	/* ──────────────────────────── event bus ────────────────────────── */

	const bus = {
		_handlers: {},
		on( event, fn ) {
			( this._handlers[ event ] = this._handlers[ event ] || [] ).push( fn );
		},
		emit( event, data ) {
			( this._handlers[ event ] || [] ).forEach( ( fn ) => fn( data ) );
		},
	};

	/* ──────────────────────────── helpers ──────────────────────────── */

	let _announceTimer = null;

	function announce( message ) {
		const live = document.getElementById( 'tti-resources-live' );
		if ( ! live ) return;
		clearTimeout( _announceTimer );
		_announceTimer = setTimeout( () => {
			live.textContent = message;
		}, 150 );
	}

	function getItemYear( item ) {
		const attr = item.dataset.year;
		if ( attr ) {
			const n = parseInt( attr, 10 );
			return isNaN( n ) ? null : n;
		}
		const match = item.textContent.match( /\b(19|20)\d{2}\b/ );
		return match ? parseInt( match[ 0 ], 10 ) : null;
	}

	/* ────────────────────── visibility engine ─────────────────────── */

	function updateVisibility() {
		const resourceLists = document.querySelectorAll(
			'[data-tti-resource-list]'
		);
		if ( ! resourceLists.length ) return;

		const { topicsSelected, yearRange } = state;
		const [ startYear, endYear ] = yearRange;

		resourceLists.forEach( ( list ) => {
			const items = list.querySelectorAll( '.item' );

			// First pass: mark items that pass filters
			items.forEach( ( item ) => {
				let passes = true;

				// Topic filter
				if ( topicsSelected.length > 0 ) {
					const spans = item.querySelectorAll( '.topics span[data-slug]' );
					passes = Array.from( spans ).some( ( span ) => {
						return topicsSelected.includes( span.dataset.slug );
					} );
				}

				// Year filter
				if ( passes && ( startYear !== null || endYear !== null ) ) {
					const year = getItemYear( item );
					if ( year === null ) {
						if ( ! state.showUndated ) {
							passes = false;
						}
					} else if (
						( startYear !== null && year < startYear ) ||
						( endYear !== null && year > endYear )
					) {
						passes = false;
					}
				}

				item._passesFilter = passes;

				// Highlight matching topic icons
				item.querySelectorAll( '.topics span' ).forEach( ( span ) => {
					const cls = span.className
						.replace( /\s*selected\s*/g, '' )
						.trim();
					span.classList.toggle(
						'selected',
						topicsSelected.includes( cls )
					);
				} );
			} );

			// Second pass: update groups
			const groups = list.querySelectorAll( '.format-group' );
			groups.forEach( ( group ) => {
				const key =
					group.id || 'group_' + Array.from( groups ).indexOf( group );
				const isCollapsed = !! state.collapsedGroups[ key ];
				const header = group.previousElementSibling;
				const isHeader =
					header &&
					header.classList.contains( 'format-group-header' );

				const groupItems = group.querySelectorAll( '.item' );
				let visibleCount = 0;
				groupItems.forEach( ( item ) => {
					if ( item._passesFilter ) visibleCount++;
				} );

				// Update count
				if ( isHeader ) {
					updateGroupCount( header, visibleCount );
				}

				// Collapsed / expanded
				const btn = isHeader ? header.querySelector( 'button' ) : null;
				if ( visibleCount > 0 ) {
					if ( isCollapsed ) {
						group.classList.add( 'collapsed' );
						if ( isHeader ) {
							header.classList.add( 'collapsed' );
							if ( btn ) btn.setAttribute( 'aria-expanded', 'false' );
						}
					} else {
						group.classList.remove( 'collapsed' );
						if ( isHeader ) {
							header.classList.remove( 'collapsed' );
							if ( btn ) btn.setAttribute( 'aria-expanded', 'true' );
						}
					}
				} else {
					group.classList.add( 'collapsed' );
					if ( isHeader ) {
						header.classList.add( 'collapsed' );
						if ( btn ) btn.setAttribute( 'aria-expanded', 'false' );
					}
				}

				// Show / hide individual items
				groupItems.forEach( ( item ) => {
					if ( item._passesFilter && ! isCollapsed ) {
						item.classList.remove( 'hidden' );
					} else {
						item.classList.add( 'hidden' );
					}
				} );
			} );

			updateToggleAllState( list );
		} );
	}

	function updateGroupCount( header, count ) {
		if ( ! header ) return;
		let countEl = header.querySelector( '.format-group-count' );
		if ( ! countEl ) {
			countEl = document.createElement( 'span' );
			countEl.className = 'format-group-count';
			countEl.setAttribute( 'aria-live', 'polite' );
			countEl.setAttribute( 'aria-atomic', 'true' );
			const btn = header.querySelector( 'button' );
			const left = header.querySelector( '.header-left' );
			if ( left ) {
				left.appendChild( countEl );
			} else if ( btn ) {
				btn.appendChild( countEl );
			} else {
				header.appendChild( countEl );
			}
		}
		const text =
			' (' + count + ( count === 1 ? ' item)' : ' items)' );
		if ( countEl.textContent !== text ) {
			countEl.textContent = text;
		}
	}

	function updateToggleAllState( list ) {
		const btn = list.querySelector( '.tti-toggle-all-btn' );
		if ( ! btn ) return;

		const groups = list.querySelectorAll( '.format-group' );
		let totalGroups = 0;
		let collapsedCount = 0;

		groups.forEach( ( group ) => {
			const key =
				group.id || 'group_' + Array.from( groups ).indexOf( group );
			const hasVisible = Array.from(
				group.querySelectorAll( '.item' )
			).some( ( item ) => item._passesFilter );

			if ( hasVisible ) {
				totalGroups++;
				if ( state.collapsedGroups[ key ] ) collapsedCount++;
			}
		} );

		if ( totalGroups === 0 ) {
			btn.disabled = true;
			btn.classList.add( 'disabled' );
			return;
		}
		btn.disabled = false;
		btn.classList.remove( 'disabled' );

		const allCollapsed = collapsedCount === totalGroups;
		const label = btn.querySelector( '.tti-toggle-label' );
		if ( label ) {
			label.textContent = allCollapsed ? 'Expand all' : 'Collapse all';
		}
		btn.classList.toggle( 'collapsed', allCollapsed );
		btn.setAttribute( 'aria-pressed', allCollapsed ? 'true' : 'false' );
	}

	/* ────────────────────── resource list init ────────────────────── */

	function initResourceList( list ) {
		const startCollapsed = list.dataset.startCollapsed === 'true';

		// Add items hidden class initially
		list.querySelectorAll( '.item' ).forEach( ( item ) => {
			item.classList.add( 'hidden' );
			item._passesFilter = true;
		} );

		// Initialize headers
		const headers = list.querySelectorAll( '.format-group-header' );
		headers.forEach( ( header, index ) => {
			const btn = header.querySelector( 'button' );

			// Wrap button content in .header-left span if not present
			if ( btn && ! btn.querySelector( '.header-left' ) ) {
				const inner = btn.innerHTML;
				btn.innerHTML =
					'<span class="header-left">' + inner + '</span>';
			}

			// Add toggle icon inside button
			if ( btn && ! btn.querySelector( '.format-group-toggle-icon' ) ) {
				const icon = document.createElement( 'span' );
				icon.className = 'format-group-toggle-icon';
				icon.setAttribute( 'aria-hidden', 'true' );
				btn.appendChild( icon );
			}

			// Link to panel
			const panel = header.nextElementSibling;
			if ( panel && panel.classList.contains( 'format-group' ) ) {
				const panelId = panel.id || 'group_' + index;
				panel.id = panelId;

				if ( btn ) {
					btn.setAttribute( 'aria-controls', panelId );
				}

				if ( startCollapsed ) {
					state.collapsedGroups[ panelId ] = true;
					if ( btn ) btn.setAttribute( 'aria-expanded', 'false' );
					header.classList.add( 'collapsed' );
					panel.classList.add( 'collapsed' );
				} else {
					if ( btn ) btn.setAttribute( 'aria-expanded', 'true' );
				}
			}

			// Click handler on button
			if ( btn ) {
				btn.addEventListener( 'click', ( e ) => {
					e.preventDefault();
					toggleFormatGroup( header, list );
				} );
			}

			// Keyboard handler on button — Home/End navigate between header buttons
			if ( btn ) {
				btn.addEventListener( 'keydown', ( e ) => {
					if ( e.key === 'Home' ) {
						e.preventDefault();
						const firstBtn = headers[ 0 ].querySelector( 'button' );
						if ( firstBtn ) firstBtn.focus();
					} else if ( e.key === 'End' ) {
						e.preventDefault();
						const lastBtn = headers[ headers.length - 1 ].querySelector( 'button' );
						if ( lastBtn ) lastBtn.focus();
					}
				} );
			}
		} );

		// Attach event listeners to server-rendered control buttons
		attachControlButtons( list );

		// Create live region
		if ( ! document.getElementById( 'tti-resources-live' ) ) {
			const live = document.createElement( 'div' );
			live.id = 'tti-resources-live';
			live.className = 'sr-only';
			live.setAttribute( 'role', 'status' );
			live.setAttribute( 'aria-live', 'polite' );
			document.body.appendChild( live );
		}

		// Initial visibility
		updateVisibility();
	}

	function toggleFormatGroup( header, list ) {
		const group = header.nextElementSibling;
		if ( ! group || ! group.classList.contains( 'format-group' ) ) return;

		const key = group.id;
		const currentlyCollapsed = !! state.collapsedGroups[ key ];

		const visibleCount = Array.from(
			group.querySelectorAll( '.item' )
		).filter( ( item ) => item._passesFilter ).length;

		if ( visibleCount === 0 ) {
			announce( 'No items to display in this group' );
			return;
		}

		const label = header.dataset.label || header.textContent.trim();

		if ( currentlyCollapsed ) {
			delete state.collapsedGroups[ key ];
			announce( label + ' expanded' );
		} else {
			state.collapsedGroups[ key ] = true;
			announce( label + ' collapsed' );
		}

		updateVisibility();
	}

	function attachControlButtons( list ) {
		const toggleBtn = list.querySelector( '.tti-toggle-all-btn' );
		const clearBtn = list.querySelector( '.tti-clear-state' );

		if ( toggleBtn ) {
			toggleBtn.addEventListener( 'click', () => {
				const allCollapsed = toggleBtn.classList.contains( 'collapsed' );
				const groups = list.querySelectorAll( '.format-group' );

				groups.forEach( ( group ) => {
					const key = group.id;
					const hasVisible = Array.from(
						group.querySelectorAll( '.item' )
					).some( ( item ) => item._passesFilter );

					if ( hasVisible ) {
						if ( allCollapsed ) {
							delete state.collapsedGroups[ key ];
						} else {
							state.collapsedGroups[ key ] = true;
						}
					}
				} );

				updateVisibility();
				announce(
					allCollapsed
						? 'All groups expanded'
						: 'All groups collapsed'
				);
			} );
		}

		if ( clearBtn ) {
			clearBtn.addEventListener( 'click', () => {
				bus.emit( 'resetFilters' );
				announce( 'Filters reset' );
			} );
		}
	}

	/* ────────────────────── resource filters init ─────────────────── */

	function initResourceFilters( filterBlock ) {
		initTopicFilters( filterBlock );
		initYearSlider( filterBlock );
	}

	/* ─────────────────── topic filter buttons ─────────────────────── */

	function initTopicFilters( filterBlock ) {
		const buttons = filterBlock.querySelectorAll(
			'.tti-topic-filters button.tti-topic-btn'
		);
		const selectAllBtn = filterBlock.querySelector( '.tti-select-all' );
		const deselectAllBtn =
			filterBlock.querySelector( '.tti-deselect-all' );

		buttons.forEach( ( btn ) => {
			btn.addEventListener( 'click', () => {
				btn.classList.toggle( 'selected' );
				btn.setAttribute(
					'aria-pressed',
					btn.classList.contains( 'selected' ) ? 'true' : 'false'
				);

				state.topicsSelected = Array.from( buttons )
					.filter( ( b ) => b.classList.contains( 'selected' ) )
					.map( ( b ) => b.dataset.slug );

				bus.emit( 'filtersChanged' );
			} );
		} );

		if ( selectAllBtn ) {
			selectAllBtn.addEventListener( 'click', () => {
				buttons.forEach( ( btn ) => {
					btn.classList.add( 'selected' );
					btn.setAttribute( 'aria-pressed', 'true' );
				} );
				state.topicsSelected = Array.from( buttons ).map( ( b ) => b.dataset.slug );
				selectAllBtn.style.display = 'none';
				if ( deselectAllBtn )
					deselectAllBtn.style.display = '';
				bus.emit( 'filtersChanged' );
			} );
		}

		if ( deselectAllBtn ) {
			deselectAllBtn.style.display = 'none';
			deselectAllBtn.addEventListener( 'click', () => {
				buttons.forEach( ( btn ) => {
					btn.classList.remove( 'selected' );
					btn.setAttribute( 'aria-pressed', 'false' );
				} );
				state.topicsSelected = [];
				deselectAllBtn.style.display = 'none';
				if ( selectAllBtn )
					selectAllBtn.style.display = '';
				bus.emit( 'filtersChanged' );
			} );
		}
	}

	function resetTopicFilters( filterBlock ) {
		const buttons = filterBlock.querySelectorAll(
			'.tti-topic-filters button.tti-topic-btn'
		);
		const selectAllBtn = filterBlock.querySelector( '.tti-select-all' );
		const deselectAllBtn =
			filterBlock.querySelector( '.tti-deselect-all' );

		buttons.forEach( ( btn ) => {
			btn.classList.remove( 'selected' );
			btn.setAttribute( 'aria-pressed', 'false' );
		} );

		if ( selectAllBtn ) selectAllBtn.style.display = '';
		if ( deselectAllBtn ) deselectAllBtn.style.display = 'none';
	}

	/* ──────────────────── dual-range year slider ──────────────────── */

	function initYearSlider( filterBlock ) {
		const sliderWrap = filterBlock.querySelector( '.tti-year-slider' );
		if ( ! sliderWrap ) return;

		const minInput = sliderWrap.querySelector( '.tti-year-min' );
		const maxInput = sliderWrap.querySelector( '.tti-year-max' );
		const track = sliderWrap.querySelector( '.tti-year-track' );
		const display = sliderWrap.querySelector( '.tti-year-display' );
		const defineBtn = sliderWrap.querySelector( '.tti-year-define' );
		const resetBtn = sliderWrap.querySelector( '.tti-year-reset' );
		const undatedToggle = sliderWrap.querySelector( '.tti-undated-toggle' );
		const undatedCheckbox = sliderWrap.querySelector( '.tti-undated-checkbox' );
		const sliderContainer = sliderWrap.querySelector(
			'.tti-year-slider-inputs'
		);

		// Single-year mode: toggle button instead of slider
		const singleYearBtn = sliderWrap.querySelector( '.tti-single-year-toggle' );
		if ( singleYearBtn ) {
			const singleYear = parseInt( singleYearBtn.dataset.year, 10 );

			singleYearBtn.addEventListener( 'click', () => {
				const isActive = singleYearBtn.getAttribute( 'aria-pressed' ) === 'true';
				if ( isActive ) {
					singleYearBtn.setAttribute( 'aria-pressed', 'false' );
					singleYearBtn.classList.remove( 'selected' );
					state.yearRange = [ null, null ];
					state.showUndated = true;
				} else {
					singleYearBtn.setAttribute( 'aria-pressed', 'true' );
					singleYearBtn.classList.add( 'selected' );
					state.yearRange = [ singleYear, singleYear ];
					state.showUndated = false;
				}
				if ( display ) {
					display.textContent = isActive ? 'All years' : String( singleYear );
				}
				bus.emit( 'filtersChanged' );
			} );
			return;
		}

		if ( ! minInput || ! maxInput ) return;

		const globalMin = parseInt( minInput.min, 10 );
		const globalMax = parseInt( maxInput.max, 10 );

		// Initially hidden
		if ( sliderContainer ) sliderContainer.style.display = 'none';
		if ( resetBtn ) resetBtn.style.display = 'none';
		if ( undatedToggle ) undatedToggle.style.display = 'none';

		function updateTrack() {
			if ( ! track ) return;
			const range = globalMax - globalMin || 1;
			const left =
				( ( parseInt( minInput.value, 10 ) - globalMin ) / range ) *
				100;
			const right =
				( ( globalMax - parseInt( maxInput.value, 10 ) ) / range ) *
				100;
			track.style.left = left + '%';
			track.style.right = right + '%';
		}

		let sliderActive = false;

		function updateDisplay() {
			const minVal = parseInt( minInput.value, 10 );
			const maxVal = parseInt( maxInput.value, 10 );

			if ( minVal === globalMin && maxVal === globalMax ) {
				if ( display ) display.textContent = 'All years';
				// Keep range set when slider is active so undated check still runs
				state.yearRange = sliderActive ? [ globalMin, globalMax ] : [ null, null ];
			} else {
				if ( display )
					display.textContent = minVal + ' \u2013 ' + maxVal;
				state.yearRange = [ minVal, maxVal ];
			}

			updateTrack();
			bus.emit( 'filtersChanged' );
		}

		minInput.addEventListener( 'input', () => {
			if (
				parseInt( minInput.value, 10 ) > parseInt( maxInput.value, 10 )
			) {
				minInput.value = maxInput.value;
			}
			updateDisplay();
		} );

		maxInput.addEventListener( 'input', () => {
			if (
				parseInt( maxInput.value, 10 ) < parseInt( minInput.value, 10 )
			) {
				maxInput.value = minInput.value;
			}
			updateDisplay();
		} );

		if ( defineBtn ) {
			defineBtn.addEventListener( 'click', () => {
				sliderActive = true;
				if ( sliderContainer )
					sliderContainer.style.display = '';
				if ( resetBtn ) resetBtn.style.display = '';
				if ( undatedToggle ) undatedToggle.style.display = '';
				defineBtn.style.display = 'none';
				updateDisplay();
			} );
		}

		if ( undatedCheckbox ) {
			undatedCheckbox.addEventListener( 'change', () => {
				state.showUndated = undatedCheckbox.checked;
				bus.emit( 'filtersChanged' );
			} );
		}

		if ( resetBtn ) {
			resetBtn.addEventListener( 'click', () => {
				sliderActive = false;
				resetYearSliderInternal(
					minInput,
					maxInput,
					globalMin,
					globalMax,
					display,
					sliderContainer,
					defineBtn,
					resetBtn,
					track
				);
				bus.emit( 'filtersChanged' );
			} );
		}
	}

	function resetYearSliderInternal(
		minInput,
		maxInput,
		globalMin,
		globalMax,
		display,
		sliderContainer,
		defineBtn,
		resetBtn,
		track
	) {
		minInput.value = globalMin;
		maxInput.value = globalMax;
		state.yearRange = [ null, null ];
		state.showUndated = true;
		if ( display ) display.textContent = 'All years';
		if ( sliderContainer ) sliderContainer.style.display = 'none';
		if ( defineBtn ) defineBtn.style.display = '';
		if ( resetBtn ) resetBtn.style.display = 'none';
		if ( track ) {
			track.style.left = '0%';
			track.style.right = '0%';
		}
		// Hide and reset undated toggle
		const wrap = minInput.closest( '.tti-year-slider' );
		if ( wrap ) {
			const undatedToggle = wrap.querySelector( '.tti-undated-toggle' );
			const undatedCheckbox = wrap.querySelector( '.tti-undated-checkbox' );
			if ( undatedToggle ) undatedToggle.style.display = 'none';
			if ( undatedCheckbox ) undatedCheckbox.checked = true;
		}
	}

	function resetYearSlider( filterBlock ) {
		const sliderWrap = filterBlock.querySelector( '.tti-year-slider' );
		if ( ! sliderWrap ) return;

		// Handle single-year toggle reset
		const singleYearBtn = sliderWrap.querySelector( '.tti-single-year-toggle' );
		if ( singleYearBtn ) {
			singleYearBtn.setAttribute( 'aria-pressed', 'false' );
			singleYearBtn.classList.remove( 'selected' );
			const display = sliderWrap.querySelector( '.tti-year-display' );
			if ( display ) display.textContent = 'All years';
			const undatedToggle = sliderWrap.querySelector( '.tti-undated-toggle' );
			const undatedCheckbox = sliderWrap.querySelector( '.tti-undated-checkbox' );
			if ( undatedToggle ) undatedToggle.style.display = 'none';
			if ( undatedCheckbox ) undatedCheckbox.checked = true;
			state.showUndated = true;
			return;
		}

		const minInput = sliderWrap.querySelector( '.tti-year-min' );
		const maxInput = sliderWrap.querySelector( '.tti-year-max' );
		const track = sliderWrap.querySelector( '.tti-year-track' );
		const display = sliderWrap.querySelector( '.tti-year-display' );
		const defineBtn = sliderWrap.querySelector( '.tti-year-define' );
		const resetBtn = sliderWrap.querySelector( '.tti-year-reset' );
		const sliderContainer = sliderWrap.querySelector(
			'.tti-year-slider-inputs'
		);

		if ( ! minInput || ! maxInput ) return;

		const globalMin = parseInt( minInput.min, 10 );
		const globalMax = parseInt( maxInput.max, 10 );

		resetYearSliderInternal(
			minInput,
			maxInput,
			globalMin,
			globalMax,
			display,
			sliderContainer,
			defineBtn,
			resetBtn,
			track
		);
	}

	/* ──────────────────────── main init ────────────────────────────── */

	function init() {
		document
			.querySelectorAll( '[data-tti-resource-list]' )
			.forEach( initResourceList );
		document
			.querySelectorAll( '[data-tti-resource-filters]' )
			.forEach( initResourceFilters );

		// Register cross-block listeners once, outside per-block inits
		bus.on( 'filtersChanged', () => {
			updateVisibility();
		} );

		bus.on( 'resetFilters', () => {
			document.querySelectorAll( '[data-tti-resource-filters]' ).forEach( ( fb ) => {
				resetTopicFilters( fb );
				resetYearSlider( fb );
			} );
			state.topicsSelected = [];
			state.yearRange = [ null, null ];
			state.collapsedGroups = {};
			bus.emit( 'filtersChanged' );
		} );
	}

	// Run on DOMContentLoaded or immediately if already loaded
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
