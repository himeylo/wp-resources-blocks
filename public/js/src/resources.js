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
      var startYear = visibilityState.sliderRange[0];
      var endYear = visibilityState.sliderRange[1];
      if (
        typeof year === "undefined" ||
        (startYear !== null && year < startYear) ||
        (endYear !== null && year > endYear)
      ) {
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
    let sliderInitialized = false;

    // Initial state: no date filtering, label says "All years"
    $("#year").val("All years");
    visibilityState.sliderRange = [null, null];

    // Add the "define date range" button if not present
    if ($("#slider-define-range").length === 0) {
      $("#slider-range").after('<button id="slider-define-range" type="button" style="margin-left:10px;">Select year(s)</button>');
    }

    // Add the "Reset dates" button if not present
    if ($("#slider-reset-dates").length === 0) {
      $("#slider-range").after('<button id="slider-reset-dates" type="button" style="margin-left:10px; display:none;">Reset dates</button>');
    }

    // Hide the slider until the user wants to define a range
    $("#slider-range").hide();

    // Handler for "define date range" button
    $("#slider-define-range").on('click', function() {
      // Show the slider
      $("#slider-range").show();
      // Show the reset button
      $("#slider-reset-dates").show();
      // Change button text to "reset" or hide it
      $(this).hide();

      // Initialize the slider if not already done
      if (!sliderInitialized) {
        $("#slider-range").slider({
          range: true,
          min: 1999,
          max: currentYear,
          values: [1999, currentYear],
          slide: function(event, ui) {
            let startYear = ui.values[0];
            let endYear = ui.values[1];
            // If full range, show "Any"
            if (startYear === 1999 && endYear === currentYear) {
              $("#year").val("Any");
              visibilityState.sliderRange = [null, null];
            } else {
              // Only show selected values, otherwise "Any"
              let label = "";
              label += (startYear === 1999) ? "Any" : startYear;
              label += " - ";
              label += (endYear === currentYear) ? "Now" : endYear;
              $("#year").val(label);
              visibilityState.sliderRange = [
                (startYear === 1999) ? null : startYear,
                (endYear === currentYear) ? null : endYear
              ];
            }
            updateVisibility();
          }
        });
        sliderInitialized = true;
      }

      // Set initial label to "Anytime"
      $("#year").val("Anytime");
      visibilityState.sliderRange = [null, null];
      updateVisibility();
    });

    // Handler for "Reset dates" button
    $("#slider-reset-dates").on('click', function() {
      // Reset slider to initial state
      if (sliderInitialized) {
        $("#slider-range").slider("values", [1999, currentYear]);
      }
      $("#slider-range").hide();
      $(this).hide();
      $("#slider-define-range").show();
      $("#year").val("All years");
      visibilityState.sliderRange = [null, null];
      updateVisibility();
    });

    // If the user interacts with the slider before clicking the button (edge case)
    $("#slider-range").on("slide", function(event, ui) {
      let startYear = ui.values[0];
      let endYear = ui.values[1];
      if (startYear === 1999 && endYear === currentYear) {
        $("#year").val("Any");
        visibilityState.sliderRange = [null, null];
      } else {
        let label = "";
        label += (startYear === 1999) ? "Any" : startYear;
        label += " - ";
        label += (endYear === currentYear) ? "Now" : endYear;
        $("#year").val(label);
        visibilityState.sliderRange = [
          (startYear === 1999) ? null : startYear,
          (endYear === currentYear) ? null : endYear
        ];
      }
      updateVisibility();
    });
  }

  connectTaxesWithResources();
  connectFormatGroupAccordion();
  resourceDateSlider();
});