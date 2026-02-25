jQuery(document).ready(function ($) {
  'use strict';

  var $items = $('.item').addClass('hidden');
  var visibilityState = {
    topicsSelected: [],
    sliderRange: [null, null],
    collapsedGroups: {},
  };

  // Debounce timer for announcements
  var _announceTimer = null;

  /**
   * Updates visibility of all items based on current filters
   */
  function updateVisibility() {
    var startYear = visibilityState.sliderRange[0];
    var endYear = visibilityState.sliderRange[1];
    var topicsSelected = visibilityState.topicsSelected || [];

    // First pass: determine which items match filters
    $items.each(function () {
      var $item = $(this);
      var year = getItemYear($item);

      var passesFilters = true;

      // Topic filtering
      if (topicsSelected.length > 0) {
        passesFilters = $item
          .find('span')
          .toArray()
          .some(function (span) {
            return topicsSelected.includes($(span).attr('class'));
          });
      }

      // Date range filtering
      if (
        year &&
        ((startYear !== null && year < startYear) || (endYear !== null && year > endYear))
      ) {
        passesFilters = false;
      }

      $item.data('passesFilter', passesFilters);

      // Highlight topic spans that are selected in the filter
      $item.find('.topics span').each(function () {
        var $span = $(this);
        var spanClass = $span.attr('class');
        if (topicsSelected.includes(spanClass)) {
          $span.addClass('selected');
        } else {
          $span.removeClass('selected');
        }
      });
    });

    // Update counts and visibility for each group
    $('.format-group').each(function () {
      var $group = $(this);
      var key = $group.attr('id') || 'group_' + $group.index('.format-group');
      var isCollapsed = !!visibilityState.collapsedGroups[key];

      // Find header (should be previous sibling)
      var $header = $group.prev('.format-group-header');

      // Count items that pass filters
      var visibleCount = $group.find('.item').filter(function () {
        return $(this).data('passesFilter');
      }).length;

      // Update count display
      updateGroupCount($header, visibleCount);

      // Update collapsed state and aria attributes
      if (visibleCount > 0) {
        if (isCollapsed) {
          $group.addClass('collapsed');
          $header.addClass('collapsed').attr('aria-expanded', 'false');
        } else {
          $group.removeClass('collapsed');
          $header.removeClass('collapsed').attr('aria-expanded', 'true');
        }
      } else {
        // No visible items - collapse and disable interaction
        $group.addClass('collapsed');
        $header.addClass('collapsed').attr('aria-expanded', 'false');
      }

      // Show/hide individual items
      $group.find('.item').each(function () {
        var $item = $(this);
        if ($item.data('passesFilter') && !isCollapsed) {
          $item.removeClass('hidden');
        } else {
          $item.addClass('hidden');
        }
      });
    });

    // Update the global toggle button
    updateExpandCollapseAllButtonState();
  }

  /**
   * Updates the count display in a group header
   */
  function updateGroupCount($header, count) {
    if (!$header.length) return;

    var $count = $header.find('.format-group-count');

    if (!$count.length) {
      $count = $('<span class="format-group-count" aria-live="polite" aria-atomic="true"></span>');
      var $headerLeft = $header.find('.header-left');

      // Insert count inside header-left wrapper (next to title, not icon)
      if ($headerLeft.length) {
        $headerLeft.append($count);
      } else {
        var $toggleIcon = $header.find('.format-group-toggle-icon');
        if ($toggleIcon.length) {
          $toggleIcon.before($count);
        } else {
          $header.append($count);
        }
      }
    }

    setDebouncedText($count, ' (' + count + (count === 1 ? ' item)' : ' items)'), 150);
  }

  /**
   * Toggles a topic item's selected state and updates aria-pressed
   */
  function toggleTopic($topic) {
    $topic.toggleClass('selected');
    $topic.attr('aria-pressed', $topic.hasClass('selected') ? 'true' : 'false');

    visibilityState.topicsSelected = $('.sidebar .topics li.selected')
      .map(function () {
        return $(this)
          .attr('class')
          .replace(/\s*selected\s*/g, '')
          .trim();
      })
      .get();

    updateVisibility();
  }

  /**
   * Connects topic filter clicks and keyboard events
   */
  function connectTaxesWithResources() {
    var $topics = $('.sidebar .topics li');
    var $topicsSelectall = $('.sidebar .topics h2 button.select-all');
    var $topicsDeselectall = $('.sidebar .topics h2 button.deselect-all');

    $topics.on('click', function () {
      toggleTopic($(this));
    });

    // Keyboard support for topic items
    $topics.on('keydown', function (e) {
      var key = e.which || e.keyCode;
      if (key === 13 || key === 32) {
        e.preventDefault();
        toggleTopic($(this));
      }
    });

    $topicsSelectall.on('click', function () {
      $topics.addClass('selected').attr('aria-pressed', 'true');

      visibilityState.topicsSelected = $topics
        .map(function () {
          return $(this)
            .attr('class')
            .replace(/\s*selected\s*/g, '')
            .trim();
        })
        .get();

      updateVisibility();
      $(this).hide();
      $(this).siblings('.deselect-all').show();
    });

    $topicsDeselectall.on('click', function () {
      $topics.removeClass('selected').attr('aria-pressed', 'false');
      visibilityState.topicsSelected = [];
      updateVisibility();
      $(this).hide();
      $(this).siblings('.select-all').show();
    });
  }

  /**
   * Sets up accordion functionality for format groups
   */
  function connectFormatGroupAccordion() {
    // Initialize headers with proper attributes
    $('.format-group-header').each(function (index) {
      var $header = $(this);

      // Wrap content for proper layout
      if ($header.find('.header-left').length === 0) {
        var innerHtml = $header.html();
        $header.empty().append('<span class="header-left">' + innerHtml + '</span>');
      }

      // Add toggle icon
      if ($header.find('.format-group-toggle-icon').length === 0) {
        $header.append('<span class="format-group-toggle-icon" aria-hidden="true"></span>');
      }

      // Make focusable
      if (!$header.attr('tabindex')) {
        $header.attr('tabindex', '0');
      }

      // Link to panel
      var $panel = $header.next('.format-group');
      var panelId = $panel.attr('id') || 'group_' + index;

      $panel.attr('id', panelId);
      $header.attr('role', 'button').attr('aria-controls', panelId);

      // Set initial state
      var anyVisible =
        $panel.find('.item').filter(function () {
          return !$(this).hasClass('hidden');
        }).length > 0;

      $header.attr('aria-expanded', anyVisible ? 'true' : 'false');
      $panel.toggleClass('collapsed', !anyVisible);
      $header.toggleClass('collapsed', !anyVisible);
    });

    // Click handler
    $(document).on('click', '.format-group-header', function (e) {
      e.preventDefault();
      toggleFormatGroup($(this));
    });

    // Keyboard handler
    $(document).on('keydown', '.format-group-header', function (e) {
      var key = e.which || e.keyCode;
      if (key === 13 || key === 32) {
        e.preventDefault();
        toggleFormatGroup($(this));
      } else if (key === 36) {
        // Home - jump to first header
        e.preventDefault();
        $('.format-group-header').first().trigger('focus');
      } else if (key === 35) {
        // End - jump to last header
        e.preventDefault();
        $('.format-group-header').last().trigger('focus');
      }
    });
  }

  /**
   * Toggles a format group between collapsed and expanded
   */
  function toggleFormatGroup($header) {
    var $group = $header.next('.format-group');
    if (!$group.length) return;

    var key = $group.attr('id');
    var currentlyCollapsed = !!visibilityState.collapsedGroups[key];

    // Count items that pass filters
    var visibleCount = $group.find('.item').filter(function () {
      return $(this).data('passesFilter');
    }).length;

    if (visibleCount === 0) {
      // Can't expand if nothing to show
      announce('No items to display in this group');
      return;
    }

    if (currentlyCollapsed) {
      // Expand
      delete visibilityState.collapsedGroups[key];
      $group.removeClass('collapsed');
      $header.removeClass('collapsed').attr('aria-expanded', 'true');

      // Show items that pass filters
      $group.find('.item').each(function () {
        if ($(this).data('passesFilter')) {
          $(this).removeClass('hidden');
        }
      });

      announce($header.text().trim() + ' expanded');
    } else {
      // Collapse
      visibilityState.collapsedGroups[key] = true;
      $group.addClass('collapsed');
      $header.addClass('collapsed').attr('aria-expanded', 'false');

      // Hide all items
      $group.find('.item').addClass('hidden');

      announce($header.text().trim() + ' collapsed');
    }

    updateExpandCollapseAllButtonState();
  }

  /**
   * Announces message to screen readers
   */
  function announce(message) {
    var $live = $('#format-groups-live');
    if (!$live.length) return;

    clearTimeout(_announceTimer);
    _announceTimer = setTimeout(function () {
      $live.text(message);
    }, 150);
  }

  /**
   * Sets text with debouncing to prevent rapid updates
   */
  function setDebouncedText($el, text, wait) {
    wait = wait || 150;

    if ($el.text() === text) return;

    var timerKey = '__debounce_timer__';
    var existing = $el.data(timerKey);

    if (existing) clearTimeout(existing);

    var timer = setTimeout(function () {
      $el.text(text);
      $el.removeData(timerKey);
    }, wait);

    $el.data(timerKey, timer);
  }

  /**
   * Updates the expand/collapse all button state
   */
  function updateExpandCollapseAllButtonState() {
    var $btn = $('#format-groups-toggle-all');
    if (!$btn.length) return;

    var totalGroups = 0;
    var collapsedGroups = 0;

    $('.format-group').each(function () {
      var $group = $(this);
      var key = $group.attr('id');

      // Count groups with visible items
      var hasVisibleItems =
        $group.find('.item').filter(function () {
          return $(this).data('passesFilter');
        }).length > 0;

      if (hasVisibleItems) {
        totalGroups++;
        if (visibilityState.collapsedGroups[key]) {
          collapsedGroups++;
        }
      }
    });

    // Disable if no groups have items
    if (totalGroups === 0) {
      $btn.prop('disabled', true).addClass('disabled');
      return;
    } else {
      $btn.prop('disabled', false).removeClass('disabled');
    }

    // Update button text and state
    var allCollapsed = collapsedGroups === totalGroups;

    if (allCollapsed) {
      $btn.find('.tti-toggle-label').text('Expand all');
      $btn.addClass('collapsed').attr('aria-pressed', 'true');
    } else {
      $btn.find('.tti-toggle-label').text('Collapse all');
      $btn.removeClass('collapsed').attr('aria-pressed', 'false');
    }
  }

  /**
   * Creates the expand/collapse all button
   */
  function createExpandCollapseAllButton() {
    if ($('.format-group-header').length === 0) return;
    if ($('#format-groups-toggle-all').length) return;

    var $firstHeader = $('.format-group-header').first();

    var $btn = $(
      '<button id="format-groups-toggle-all" type="button" class="tti-toggle-all-btn" aria-pressed="false">' +
        '<span class="tti-toggle-label">Collapse all</span>' +
        '<span class="tti-toggle-icon" aria-hidden="true"></span>' +
        '</button>'
    );

    $firstHeader.before($btn);

    // Add live region for announcements
    if ($('#format-groups-live').length === 0) {
      $btn.after(
        '<div id="format-groups-live" class="hide" role="status" aria-live="polite"></div>'
      );
    }

    // Add reset button
    if ($('#format-groups-clear').length === 0) {
      var $clear = $(
        '<button id="format-groups-clear" type="button" class="tti-clear-state">Reset filters</button>'
      );
      $btn.after($clear);

      $clear.on('click', function () {
        // Reset topics
        $('.sidebar .topics li').removeClass('selected').attr('aria-pressed', 'false');
        visibilityState.topicsSelected = [];
        $('.sidebar .topics h2 button.select-all').show();
        $('.sidebar .topics h2 button.deselect-all').hide();

        // Reset date slider
        var yearRange = calculateYearRange();
        var minYear = yearRange.min;
        var maxYear = yearRange.max;

        if ($('#slider-range').hasClass('ui-slider')) {
          try {
            $('#slider-range').slider('values', [minYear, maxYear]);
          } catch (e) {}
        }
        $('#slider-range').hide();
        $('#slider-reset-dates').hide();
        $('#slider-define-range').show();
        $('#year').val('All years');
        visibilityState.sliderRange = [null, null];

        updateVisibility();
        announce('Filters reset');
      });
    }

    // Button click handler
    $btn.on('click', function () {
      var allCollapsed = $(this).hasClass('collapsed');

      if (allCollapsed) {
        // Expand all groups with visible items
        $('.format-group').each(function () {
          var $group = $(this);
          var key = $group.attr('id');
          var hasVisibleItems =
            $group.find('.item').filter(function () {
              return $(this).data('passesFilter');
            }).length > 0;

          if (hasVisibleItems) {
            delete visibilityState.collapsedGroups[key];
          }
        });

        updateVisibility();
        announce('All groups expanded');
      } else {
        // Collapse all groups with visible items
        $('.format-group').each(function () {
          var $group = $(this);
          var key = $group.attr('id');
          var hasVisibleItems =
            $group.find('.item').filter(function () {
              return $(this).data('passesFilter');
            }).length > 0;

          if (hasVisibleItems) {
            visibilityState.collapsedGroups[key] = true;
          }
        });

        updateVisibility();
        announce('All groups collapsed');
      }
    });
  }

  /**
   * Extracts year from item (from data attribute or text)
   */
  function getItemYear($item) {
    var year = $item.data('year');

    if (!year) {
      var match = $item.text().match(/\b(19|20)\d{2}\b/);
      year = match ? parseInt(match[0]) : null;
    }

    return year ? parseInt(year) : null;
  }

  /**
   * Calculates min and max years from all items
   */
  function calculateYearRange() {
    var years = [];

    $items.each(function () {
      var year = getItemYear($(this));
      if (year) {
        years.push(year);
      }
    });

    if (years.length === 0) {
      // Fallback if no years found
      return {
        min: 1999,
        max: new Date().getFullYear(),
      };
    }

    return {
      min: Math.min.apply(null, years),
      max: Math.max.apply(null, years),
    };
  }

  /**
   * Sets up the date range slider
   */
  function resourceDateSlider() {
    var yearRange = calculateYearRange();
    var minYear = yearRange.min;
    var maxYear = yearRange.max;
    var sliderInitialized = false;

    $('#year').val('All years');
    visibilityState.sliderRange = [null, null];

    // Add buttons if not present
    if ($('#slider-define-range').length === 0) {
      $('#slider-range').after(
        '<button id="slider-define-range" type="button">Select year(s)</button>'
      );
    }

    if ($('#slider-reset-dates').length === 0) {
      $('#slider-range').after(
        '<button id="slider-reset-dates" type="button" style="display:none;">Reset dates</button>'
      );
    }

    $('#slider-range').hide();

    // Show slider
    $('#slider-define-range').on('click', function () {
      $('#slider-range').show();
      $('#slider-reset-dates').show();
      $(this).hide();

      if (!sliderInitialized) {
        $('#slider-range').slider({
          range: true,
          min: minYear,
          max: maxYear,
          values: [minYear, maxYear],
          create: function () {
            // Add ARIA labels to slider handles
            $(this).find('.ui-slider-handle').each(function (i) {
              var label = i === 0 ? 'Minimum year' : 'Maximum year';
              $(this).attr('aria-label', label);
            });
          },
          slide: function (event, ui) {
            var startYear = ui.values[0];
            var endYear = ui.values[1];

            if (startYear === minYear && endYear === maxYear) {
              $('#year').val('All years');
              visibilityState.sliderRange = [null, null];
            } else {
              var label = startYear + ' - ' + endYear;
              $('#year').val(label);
              visibilityState.sliderRange = [startYear, endYear];
            }

            updateVisibility();
          },
        });
        sliderInitialized = true;
      }

      $('#year').val('All years');
      visibilityState.sliderRange = [null, null];
      updateVisibility();
    });

    // Reset slider
    $('#slider-reset-dates').on('click', function () {
      if (sliderInitialized) {
        $('#slider-range').slider('values', [minYear, maxYear]);
      }
      $('#slider-range').hide();
      $(this).hide();
      $('#slider-define-range').show();
      $('#year').val('All years');
      visibilityState.sliderRange = [null, null];
      updateVisibility();
    });
  }

  // Initialize everything
  connectTaxesWithResources();
  connectFormatGroupAccordion();
  updateVisibility();
  createExpandCollapseAllButton();
  resourceDateSlider();
});
