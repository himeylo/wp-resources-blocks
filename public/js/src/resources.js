jQuery(document).ready(function($) {
  // 'use strict';

  var $items = $('.item').addClass('hidden'); // Add hidden class to all items initially
  var visibilityState = {
    topicsSelected: [],
    sliderRange: [0, 0],
    collapsedGroups: {}
  };
  // Try to load persisted collapsed groups
  visibilityState.collapsedGroups = (function(){
    try {
      var raw = localStorage.getItem('tti_resources_collapsed_groups');
      return raw ? JSON.parse(raw) : {};
    } catch (e) { return {}; }
  })();
  console.log(visibilityState);

  function updateVisibility() {
    // First pass: compute whether each item matches the current filters (topics + date)
    var startYear = visibilityState.sliderRange[0];
    var endYear = visibilityState.sliderRange[1];
    var topicsSelected = visibilityState.topicsSelected || [];

    $items.each(function() {
      var $item = $(this);
      var year = $item.data('year') ? $item.data('year') : ( $item.text().match(/\b2\d{3}\b/) ? $item.text().match(/\b2\d{3}\b/)[0] : 1999);
      var passesFilters = true;

      // Topic filtering
      if (topicsSelected.length > 0) {
        passesFilters = $item.find('span').toArray().some(function(span) {
          return topicsSelected.includes($(span).attr('class'));
        });
      }

      // Date range filtering
      if (
        typeof year === "undefined" ||
        (startYear !== null && year < startYear) ||
        (endYear !== null && year > endYear)
      ) {
        passesFilters = false;
      }

      // Store the computed filter-match flag on the element (used for counts)
      $item.data('passesFilter', !!passesFilters);
    });

    // Update counts in each format-group header based on filter matches (ignore collapsed state)
    $('.format-group').each(function() {
      var $group = $(this);
      var visibleCount = $group.find('.item').filter(function() { return $(this).data('passesFilter'); }).length;
      // header is expected to be immediately before the group
      var $header = $group.prev('.format-group-header');
      if (!$header.length) {
        // fallback search
        $header = $('.format-group-header').filter(function() {
          return $(this).next('.format-group')[0] === $group[0];
        });
      }
      if ($header.length) {
        var $count = $header.find('.format-group-count');
        if (!$count.length) {
          // Add aria-live so screen readers are notified when counts change
          $count = $('<span class="format-group-count" aria-live="polite" aria-atomic="true"></span>');
          // place the count before the toggle icon so it sits next to the group name
          var $toggleIcon = $header.find('.format-group-toggle-icon');
          if ($toggleIcon.length) {
            $toggleIcon.before($count);
          } else {
            $header.append($count);
          }
        } else {
          // Ensure existing counts are announced
          $count.removeAttr('aria-hidden');
          $count.attr('aria-live', 'polite');
          $count.attr('aria-atomic', 'true');
        }
        setDebouncedText($count, ' (' + visibleCount + ')', 220);
      }
    });

    // Second pass: apply visibility to items, taking collapsed state into account
    $('.format-group').each(function() {
      var $group = $(this);
      var key = $group.attr('id') || '__format_group_index_' + $group.index('.format-group');
      var isCollapsed = !!visibilityState.collapsedGroups[key];
      var $header = $group.prev('.format-group-header');

      var anyPass = $group.find('.item').filter(function() { return $(this).data('passesFilter'); }).length > 0;

      // Update header/panel collapsed state and aria-expanded
      if (isCollapsed) {
        $group.addClass('collapsed');
        if ($header.length) $header.addClass('collapsed').attr('aria-expanded', 'false');
      } else {
        if (anyPass) {
          $group.removeClass('collapsed');
          if ($header.length) $header.removeClass('collapsed').attr('aria-expanded', 'true');
        } else {
          $group.addClass('collapsed');
          if ($header.length) $header.addClass('collapsed').attr('aria-expanded', 'false');
        }
      }

      // Show/hide children: show only those that pass filters AND the group is not collapsed
      $group.find('.item').each(function() {
        var $it = $(this);
        var passes = !!$it.data('passesFilter');
        if (passes && !isCollapsed) {
          $it.removeClass('hidden');
        } else {
          $it.addClass('hidden');
        }
      });
    });

    // Keep the global toggle button state in sync after visibility changes
    if (typeof updateExpandCollapseAllButtonState === 'function') updateExpandCollapseAllButtonState();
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
      // Ensure there is a wrapper around the title and count so the icon can sit on the far right
      if ($header.find('.header-left').length === 0) {
        var innerHtml = $header.html();
        $header.empty();
        $header.append('<span class="header-left">' + innerHtml + '</span>');
      }
      // Ensure a toggle icon exists at the end of the header
      if ($header.find('.format-group-toggle-icon').length === 0) {
        $header.append('<span class="format-group-toggle-icon" aria-hidden="true"></span>');
      }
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
        $header.removeClass('collapsed');
      } else {
        $panel.addClass('collapsed');
        $header.addClass('collapsed');
      }
    });

    // Click and keyboard handlers
    $(document).on('click', '.format-group-header', function(e) {
      // Ensure clicks on the header or its toggle icon both toggle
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
        updateExpandCollapseAllButtonState();
        // Announce to screen readers
        announce(($header.text() ? $header.text().trim() : 'Group') + ' expanded.');
        persistCollapsedGroups();
      } else {
        if (anyVisible) {
          // Collapse
          visibilityState.collapsedGroups[key] = true;
          $group.addClass('collapsed');
          $childrenItems.addClass('hidden');
          $header.attr('aria-expanded', 'false');
          updateExpandCollapseAllButtonState();
          announce(($header.text() ? $header.text().trim() : 'Group') + ' collapsed.');
          persistCollapsedGroups();
        } else {
          // Nothing visible — ensure expanded state
          delete visibilityState.collapsedGroups[key];
          $group.removeClass('collapsed');
          updateVisibility();
          $header.attr('aria-expanded', 'true');
          updateExpandCollapseAllButtonState();
          announce(($header.text() ? $header.text().trim() : 'Group') + ' expanded.');
          persistCollapsedGroups();
        }
      }
      // persist after any toggle
      persistCollapsedGroups();
    }
  }

  function persistCollapsedGroups() {
    try {
      localStorage.setItem('tti_resources_collapsed_groups', JSON.stringify(visibilityState.collapsedGroups || {}));
    } catch (e) {
      // ignore
    }
  }

  // Debounced aria-live announcer
  var _announceTimer = null;
  function announce(message) {
    if (!$('#format-groups-live').length) return;
    clearTimeout(_announceTimer);
    // Use a short debounce so rapid changes coalesce
    _announceTimer = setTimeout(function() {
      $('#format-groups-live').text(message);
    }, 220);
  }

  // Debounced setter for per-element text updates (used for counts)
  // Prevents many rapid DOM writes/announcements; wait is in ms
  function setDebouncedText($el, text, wait) {
    wait = typeof wait === 'number' ? wait : 220;
    // avoid scheduling if text is unchanged
    if ($el.text() === text) return;
    var timerKey = '__debounce_timer__';
    var existing = $el.data(timerKey);
    if (existing) clearTimeout(existing);
    var t = setTimeout(function() {
      $el.text(text);
      $el.removeData(timerKey);
    }, wait);
    $el.data(timerKey, t);
  }

  // Keep the global toggle button state in sync with individual group states
  function updateExpandCollapseAllButtonState() {
    var $btn = $('#format-groups-toggle-all');
    if (!$btn.length) return;
    // Consider 'all collapsed' if every format-group has a key in collapsedGroups
    var allCollapsed = true;
    $('.format-group').each(function() {
      var $g = $(this);
      var key = $g.attr('id') || '__format_group_index_' + $g.index('.format-group');
      if (!visibilityState.collapsedGroups[key]) {
        allCollapsed = false;
        return false; // break
      }
    });

    // Total items across groups (enable button if there are any items at all)
    var totalItems = $('.format-group').find('.item').length;
    if (totalItems === 0) {
      $btn.prop('disabled', true).addClass('disabled');
    } else {
      $btn.prop('disabled', false).removeClass('disabled');
    }

    // Primary control: if every group is collapsed, offer 'Expand all'; otherwise 'Collapse all'
    if (allCollapsed) {
      $btn.find('.tti-toggle-label').text('Expand all');
      $btn.data('collapsed', true);
      $btn.attr('aria-pressed', 'true');
      $btn.addClass('collapsed');
    } else {
      $btn.find('.tti-toggle-label').text('Collapse all');
      $btn.data('collapsed', false);
      $btn.attr('aria-pressed', 'false');
      $btn.removeClass('collapsed');
    }
  }

  // Adds a single toggle button to collapse/expand all format groups
  function createExpandCollapseAllButton() {
    if ($('.format-group-header').length === 0) return;
    if ($('#format-groups-toggle-all').length) return; // already added

    var anyVisible = $('.format-group').find('.item').filter(function() { return !$(this).hasClass('hidden'); }).length > 0;
    var $firstHeader = $('.format-group-header').first();
    // Create a button with an inline SVG icon (no external assets)
    var label = anyVisible ? 'Collapse all' : 'Expand all';
    var $btn = $('\
      <button id="format-groups-toggle-all" type="button" class="tti-toggle-all-btn" aria-pressed="false">\
        <span class="tti-toggle-label">' + label + '</span>\
        <span class="tti-toggle-icon" aria-hidden="true"></span>\
      </button>\
    ');
    // Insert above the first header
    $firstHeader.before($btn);
    // Add a polite aria-live region for screen reader announcements (visually hidden)
    if ($('#format-groups-live').length === 0) {
      $btn.after('<div id="format-groups-live" class="hide" role="status" aria-live="polite"></div>');
    }

    // Add a 'Reset filters' control next to the button (resets topics and date filters)
    if ($('#format-groups-clear').length === 0) {
      var $clear = $('<button id="format-groups-clear" type="button" class="tti-clear-state" title="Reset all filters">Reset filters</button>');
      $btn.after($clear);
      $clear.on('click', function() {
        // Clear topic selections
        $('.sidebar .topics li').removeClass('selected');
        visibilityState.topicsSelected = [];
        // Show select-all, hide deselect-all
        $('.sidebar .topics h2 span.select-all').show();
        $('.sidebar .topics h2 span.deselect-all').hide();

        // Reset slider UI: hide slider and reset label
        var currentYear = new Date().getFullYear();
        if ($('#slider-range').hasClass('ui-slider')) {
          try { $('#slider-range').slider('values', [1999, currentYear]); } catch (e) {}
        }
        $('#slider-range').hide();
        $('#slider-reset-dates').hide();
        $('#slider-define-range').show();
        $('#year').val('All years');
        visibilityState.sliderRange = [null, null];

        // Refresh visibility and button state
        updateVisibility();
        updateExpandCollapseAllButtonState();
        // Re-enable global toggle if it was disabled
        $('#format-groups-toggle-all').prop('disabled', false).removeClass('disabled');
        announce('Filters reset.');
      });
    }

    // Store state on button: collapsed = false means groups are expanded
    $btn.data('collapsed', !anyVisible);
    $btn.attr('aria-pressed', $btn.data('collapsed') ? 'true' : 'false');
    $btn.toggleClass('collapsed', $btn.data('collapsed'));
  // Disable initial button if no visible items
  var totalItemsInit = $('.format-group').find('.item').length;
  if (totalItemsInit === 0) $btn.prop('disabled', true).addClass('disabled');

    $btn.on('click', function() {
      var $this = $(this);
      var collapsed = $this.data('collapsed');
  if (!collapsed) {
        // Collapse all groups that currently have visible items
        $('.format-group').each(function() {
          var $group = $(this);
          var $children = $group.find('.item');
          var hasVisible = $children.filter(function() { return !$(this).hasClass('hidden'); }).length > 0;
          var key = $group.attr('id') || '__format_group_index_' + $group.index('.format-group');
          if (hasVisible) {
            visibilityState.collapsedGroups[key] = true;
            $group.addClass('collapsed');
            $children.addClass('hidden');
            // update header aria
            var ctrl = $group.attr('id');
            var $header = ctrl ? $('.format-group-header[aria-controls="' + ctrl + '"]') : $group.prev('.format-group-header');
            $header.attr('aria-expanded', 'false');
          }
        });
        $this.find('.tti-toggle-label').text('Expand all');
        $this.data('collapsed', true);
        $this.attr('aria-pressed', 'true');
        $this.addClass('collapsed');
        announce('All groups collapsed.');
        persistCollapsedGroups();
        updateExpandCollapseAllButtonState();
        // keep the button enabled so users can expand groups even if filters hide items
      } else {
        // Expand all: clear collapsed state and refresh visibility
        $('.format-group').each(function() {
          var $group = $(this);
          var key = $group.attr('id') || '__format_group_index_' + $group.index('.format-group');
          if (visibilityState.collapsedGroups[key]) delete visibilityState.collapsedGroups[key];
          $group.removeClass('collapsed');
          var ctrl = $group.attr('id');
          var $header = ctrl ? $('.format-group-header[aria-controls="' + ctrl + '"]') : $group.prev('.format-group-header');
          $header.attr('aria-expanded', 'true');
        });
        updateVisibility();
        $this.find('.tti-toggle-label').text('Collapse all');
        $this.data('collapsed', false);
        $this.attr('aria-pressed', 'false');
        $this.removeClass('collapsed');
        announce('All groups expanded.');
        persistCollapsedGroups();
        updateExpandCollapseAllButtonState();
        $this.prop('disabled', false).removeClass('disabled');
      }
    });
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
  // Ensure initial visibility is calculated and create the global toggle button
  updateVisibility();
  createExpandCollapseAllButton();
  resourceDateSlider();
});