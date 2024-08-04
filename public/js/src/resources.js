jQuery(document).ready(function($) {
	// 'use strict';

  function toggleResources() {
    // $('.format-group').hide();
    // $('.content-area').before('<p class="toggle-all"><span class="showall">Show</span><span class="hideall">Hide</span> All</p>');

    var $toggleall = $('.toggle-all');
    var $contentblocks = $('.format-group');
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

  // toggleResources();


  function connectTaxesWithResources() {
    hideAll();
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

    var $topics = $('.sidebar .topics li');
    var $formats = $('.format-group');
    var $taxes = $topics.add($formats);

    var $items = $('.item');
    $topics.on('click', function() {
      $clicked = $(this);
      $clicked.toggleClass('selected');
      $topicsSelected = $('.sidebar .topics li.selected');
      $items.each(function() {
        // $(this).addClass('hidden');
      });

      if ( $topicsSelected.length == 0 ) {
        $items.each(function() {
          $(this).addClass('hidden');
        });
      }
      $topicsSelected.each(function() {
        var $thistopic = $(this);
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

    var $topicsSelectall = $('.sidebar .topics h2 span.select-all');
    var $topicsDeselectall = $('.sidebar .topics h2 span.deselect-all');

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

});
