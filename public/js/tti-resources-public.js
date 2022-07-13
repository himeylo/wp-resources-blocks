(function( $ ) {
	'use strict';

	/**
	 * All of the code for your public-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */

	function toggleResources() {
	    //$('.format-group').hide();
	    $('.entry-title').after('<p class="toggle-all"><span class="showall">Show</span><span class="hideall">Hide</span> All</p>');

	    $toggleall = $('.toggle-all');
	    $contentblocks = $('.format-group');
	    $toggleall.on('click', function () {
	      $(this).toggleClass('collapsed');
	      $contentblocks.slideToggle(200, function() {
	        $header = $(this).prev();
	        $header.each(function() {
	          $(this).toggleClass('collapsed');
	        });
	      });
	    });

	    function hideAll() {
	      $items = $('.item');
	      $items.each(function() {
	        $(this).addClass('hidden');
	      });
	    }

	    function showAll() {
	      $items = $('.item');
	      $items.each(function() {
	        $(this).removeClass('hidden');
	      });
	    }

	    $headers = $('.resources h3');
	    $headers.on('click', function() {
	      $header = $(this);
	      $content = $header.next();
	      $content.slideToggle(200, function() {
	        $header.toggleClass('collapsed');
	      });
	    });
	  }

	  toggleResources();


	  function connectTaxesWithResources() {
	    function hideAll() {
	      $items = $('.item');
	      $items.each(function() {
	        $(this).addClass('hidden');
	      });
	    }

	    function showAll() {
	      $items = $('.item');
	      $items.each(function() {
	        $(this).removeClass('hidden');
	      });
	    }

	    $topics = $('.sidebar .topics li');

	    $items = $('.item');
	    $topics.on('click', function() {
	      $clicked = $(this);
	      $clicked.toggleClass('selected');
	      $topicsSelected = $('.sidebar .topics li.selected');
	      $items.each(function() {
	        $(this).addClass('hidden');
	      });

	      if ( $topicsSelected.length == 0 ) {
	        $items.each(function() {
	          $(this).removeClass('hidden');
	        });
	      }
	      $topicsSelected.each(function() {
	        $thistopic = $(this);
	        $topicslug = $thistopic.attr('class').replace(' selected', '');
	        console.log('clicked topic slug: ' + $topicslug);
	        $items.each(function() {
	          $thisitem = $(this);
	          $itemspans = $thisitem.find('span');
	          //console.log($itemslugs + '-------');
	          $itemspans.each(function() {
	            $thisspan = $(this);
	            if ( $topicslug == $thisspan.attr('class') ) { $thisitem.removeClass('hidden'); }
	          });
	        });
	      });
	    });

	    $topicsSelectall = $('.sidebar .topics h2 span.select-all');
	    $topicsDeselectall = $('.sidebar .topics h2 span.deselect-all');

	    $topicsSelectall.on('click', function() {
	      showAll();
	      $(this).hide();
	      $(this).parent().find('.deselect-all').show();
	      $topics.each(function() {
	        $thistopic = $(this);
	        if ( ! $thistopic.hasClass('selected') ) {
	          $thistopic.addClass('selected');
	        }
	      });
	    });

	    $topicsDeselectall.on('click', function() {
	      hideAll();
	      $(this).hide();
	      $(this).parent().find('.select-all').show();
	      $topics.each(function() {
	        $thistopic = $(this);
	        if ( $thistopic.hasClass('selected') ) {
	          $thistopic.removeClass('selected');
	        }
	      });
	    });
	  }

	  connectTaxesWithResources();

})( jQuery );
