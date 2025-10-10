jQuery(document).ready(function($) {
  // 'use strict';

  var $items = $('.item').addClass('hidden'); // Add hidden class to all items initially
  var visibilityState = {
    topicsSelected: [],
    sliderRange: [0, 0],
    collapsedGroups: {}
  };
  console.log(visibilityState);

  function updateVisibility() {
    $items.each(function() {
      var $item = $(this);
      var year = $item.data('year') ? $item.data('year') : ( $item.text().match(/\b2\d{3}\b/) ? $item.text().match(/\b2\d{3}\b/)[0] : 1999);
      var isVisible = true;

      // Check topic selection
      if (visibilityState.topicsSelected.length > 0) {
        isVisible = $item.find('span').toArray().some(function(span) {
          return visibilityState.topicsSelected.includes($(span).attr('class'));
        });
      }

      // Check date range
      if (typeof year === undefined || year < visibilityState.sliderRange[0] || year > visibilityState.sliderRange[1]) {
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

  function connectFormatGroupAccordion() {
    // Initialize headers for accessibility
    $('.format-group-header').each(function(index) {
      var $header = $(this);
      // Ensure the header is focusable
      if (!$header.attr('tabindex')) $header.attr('tabindex', '0');
      // Link header to the next sibling .format-group (accordion panel)
      var $panel = $header.next('.format-group');
      if (!$panel.length) {
        // fallback: closest .format-group (existing behavior)
        $panel = $header.closest('.format-group');
      }
      var panelId = $panel.attr('id') || '__format_group_index_' + index;
      $panel.attr('id', panelId);
      $header.attr('role', 'button');
      $header.attr('aria-controls', panelId);
      // aria-expanded should reflect whether any children are visible
      var anyVisible = $panel.find('.item').filter(function() { return !$(this).hasClass('hidden'); }).length > 0;
      $header.attr('aria-expanded', anyVisible ? 'true' : 'false');
      if (anyVisible) {
        $panel.removeClass('collapsed');
      } else {
        $panel.addClass('collapsed');
      }
    });

    // Click and keyboard handlers
    $(document).on('click', '.format-group-header', function(e) {
      e.preventDefault();
      toggleFormatGroup($(this));
    });

    // Support Enter and Space to toggle when header is focused
    $(document).on('keydown', '.format-group-header', function(e) {
      var key = e.which || e.keyCode;
      if (key === 13 || key === 32) { // Enter or Space
        e.preventDefault();
        toggleFormatGroup($(this));
      }
    });

    function toggleFormatGroup($header) {
      var $group = $header.next('.format-group');
      if (!$group.length) {
        $group = $header.closest('.format-group');
      }
      if (!$group.length) return;
      var key = $group.attr('id') || '__format_group_index_' + $group.index('.format-group');
      var currentlyCollapsed = !!visibilityState.collapsedGroups[key];
      var $childrenItems = $group.find('.item');
      var anyVisible = $childrenItems.filter(function() { return !$(this).hasClass('hidden'); }).length > 0;

      if (currentlyCollapsed) {
        // Expand
        delete visibilityState.collapsedGroups[key];
        updateVisibility();
        $group.removeClass('collapsed');
        $header.attr('aria-expanded', 'true');
      } else {
        if (anyVisible) {
          // Collapse
          visibilityState.collapsedGroups[key] = true;
          $group.addClass('collapsed');
          $childrenItems.addClass('hidden');
          $header.attr('aria-expanded', 'false');
        } else {
          // Nothing visible — ensure expanded state
          delete visibilityState.collapsedGroups[key];
          $group.removeClass('collapsed');
          updateVisibility();
          $header.attr('aria-expanded', 'true');
        }
      }
    }
  }

  function resourceDateSlider() {
    const currentYear = new Date().getFullYear();

    $("#slider-range").slider({
      range: true,
      min: 1999,
      max: currentYear,
      values: [2000, 2000],
      slide: function(event, ui) {
        const startYear = ui.values[0] === 1999 ? "unset" : ui.values[0];
        const endYear = ui.values[1] === 1999 ? "unset" : ui.values[1];
        $("#year").val(startYear + " - " + endYear);
        visibilityState.sliderRange = ui.values;
        updateVisibility();
      }
    });

    const initialStartYear = $("#slider-range").slider("values", 0) === 1999 ? "unset" : $("#slider-range").slider("values", 0);
    const initialEndYear = $("#slider-range").slider("values", 1) === 1999 ? "unset" : $("#slider-range").slider("values", 1);
    $("#year").val(initialStartYear + " - " + initialEndYear);
    visibilityState.sliderRange = $("#slider-range").slider("values");
    updateVisibility();

    // Add event listener for click event on the document
    let isFirstClick = true;

    $(document).on('click', function() {
      if (isFirstClick) {
        // Set the slider values to a specific range, e.g., 1999 to currentYear
        const newValues = [1999, currentYear];
        $("#slider-range").slider("values", newValues);
        const startYear = newValues[0] === 1999 ? "unset" : newValues[0];
        const endYear = newValues[1] === 1999 ? "unset" : newValues[1];
        $("#year").val(startYear + " - " + endYear);
        visibilityState.sliderRange = newValues;
        updateVisibility();

        // Set the flag to false after the first click
        isFirstClick = false;
      }
    });
  }

  connectTaxesWithResources();
  connectFormatGroupAccordion();
  resourceDateSlider();
});