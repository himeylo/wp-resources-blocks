jQuery(document).ready(function($) {
  // 'use strict';

  var $items = $('.item').addClass('hidden'); // Add hidden class to all items initially
  var visibilityState = {
    topicsSelected: [],
    sliderRange: [2000, new Date().getFullYear()]
  };

  function updateVisibility() {
    $items.each(function() {
      var $item = $(this);
      var year = $item.data('year');
      var isVisible = true;

      // Check topic selection
      if (visibilityState.topicsSelected.length > 0) {
        isVisible = $item.find('span').toArray().some(function(span) {
          return visibilityState.topicsSelected.includes($(span).attr('class'));
        });
      }

      // Check date range
      if (year < visibilityState.sliderRange[0] || year > visibilityState.sliderRange[1]) {
        isVisible = false;
      }

      if (isVisible) {
        $item.removeClass('hidden');
      } else {
        $item.addClass('hidden');
      }
    });
  }

  function connectTaxesWithResources() {
    var $topics = $('.sidebar .topics li');
    var $topicsSelectall = $('.sidebar .topics h2 span.select-all');
    var $topicsDeselectall = $('.sidebar .topics h2 span.deselect-all');

    $topics.on('click', function() {
      var $clicked = $(this);
      $clicked.toggleClass('selected');
      var $topicsSelected = $('.sidebar .topics li.selected');

      visibilityState.topicsSelected = $topicsSelected.map(function() {
        return $(this).attr('class').replace(' selected', '');
      }).get();

      updateVisibility();
    });

    $topicsSelectall.on('click', function() {
      $topics.addClass('selected');
      visibilityState.topicsSelected = $topics.map(function() {
        return $(this).attr('class').replace(' selected', '');
      }).get();
      updateVisibility();
      $(this).hide();
      $(this).parent().find('.deselect-all').show();
    });

    $topicsDeselectall.on('click', function() {
      $topics.removeClass('selected');
      visibilityState.topicsSelected = [];
      updateVisibility();
      $(this).hide();
      $(this).parent().find('.select-all').show();
    });
  }

  function resourceDateSlider() {
    const currentYear = new Date().getFullYear();

    $("#slider-range").slider({
      range: true,
      min: 2000,
      max: currentYear,
      values: [2000, 2000],
      slide: function(event, ui) {
        $("#year").val(ui.values[0] + " - " + ui.values[1]);
        visibilityState.sliderRange = ui.values;
        updateVisibility();
      }
    });

    $("#year").val($("#slider-range").slider("values", 0) + " - " + $("#slider-range").slider("values", 1));
    visibilityState.sliderRange = $("#slider-range").slider("values");
    updateVisibility();

      // Add event listener for click event on the document
      $(document).on('click', function() {
          // Set the slider values to a specific range, e.g., 2005 to 2015
          const newValues = [2000, currentYear];
          $("#slider-range").slider("values", newValues);
          $("#year").val(newValues[0] + " - " + newValues[1]);
          visibilityState.sliderRange = newValues;
          updateVisibility();
      });
  }

  connectTaxesWithResources();
  resourceDateSlider();
});