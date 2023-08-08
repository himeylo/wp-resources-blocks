jQuery(document).ready(function($) {
    // 'use strict';
  
    function toggleResources() {
        // $('.format-group').hide();
        $('.content-area').before('<p class="toggle-all"><span class="showall">Show</span><span class="hideall">Hide</span> All</p>');
  
        var $toggleall = $('.toggle-all');
        var $contentblocks = $('.format-group');
        $toggleall.on('click', function() {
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
  
        var $topics = $('.sidebar .topics li');
        var partsArr = []
  
        var $items = $('.item');
        $topics.on('click', function() {
            $clicked = $(this);
            $clicked.toggleClass('selected');
            $topicsSelected = $('.sidebar .topics li.selected');
            $items.each(function() {
                $(this).addClass('hidden');
            });
  
            if ($topicsSelected.length == 0) {
                $items.each(function() {
                    $(this).removeClass('hidden');
                });
            }
            var selectedArr = []
            var postsArray = []

            $topicsSelected.each(function() {
                var $thistopic = $(this);
                $topicslug = $thistopic.attr('class').replace(' selected', '');
                // console.log($topicslug)
                selectedArr.push($topicslug)

              
                $items.each(function() {
                    $thisitem = $(this);
                    $itemspans = $thisitem.find('span');
                    $itemspans.each(function() {
                        $thisspan = $(this);
                        // creating an array bc of the multiple classes to filter for
                        // takes all the classes from the span tag and creates an array
                        var classesArray = $itemspans.attr('class').split(' ');
                        // creates an object to store the key value pair of the taxonomy and value of the taxonomy for that specific post
                        var topicsObject = {};
                        // Looping through the array of classes extracted from the span tag
                        for (var index = 0; index < classesArray.length; index++) {
                          // Splitting each class into two parts, the taxonomy and its value, using the underscore '_' as a delimiter
                          var parts = classesArray[index].split('_');
                          // Storing the first part as the key and the second part as the value in the 'topicsObject'
                          topicsObject[parts[0]] = parts[1];
                          // console.log("When his gang have grown up to adulthood, they perform a similarly elaborate heist on a group of bank robbers who have stolen several briefcases of cash. They succeed in stealing the cash, and the video concludes with the gang's leader leaving one of the cases with the ice-cream man, walking away happily eating the same ice cream.")
                        }
  
  
  
                        // console.log(topicsObject)
                         postsArray.push(topicsObject);
                        /** tags for one post
                         * {
                          "application-type-i": "operations",
                          "application-type-ii": "special-event-study",
                          "associated-group": "use-case",
                          "data-aggregation": "raw",
                          "data-science-skill": "low",
                          "data-source": "gps",
                          "data-vendor": "wejo-moonshadow",
                          "geography": "regional"
                        },
                        */

                        // console.log(topicsObject)
                        var valuesArray = [];
                        for (var key in topicsObject) {
                            if (topicsObject.hasOwnProperty(key)) {
                                valuesArray.push(topicsObject[key]);
                            }
                        }

                        // console.log(valuesArray);
                        /** one post object
                         * [  "operations",  "special-event-study",  "use-case",  "raw",  "low",  "gps",  "wejo-moonshadow",  "regional"]
  
                         */
  
                        // using includes, bc there are multiple values to filter for
  
                        // if array of taxonomy-1 includes slug AND array of taxonomy-2 includes slug
                        var slug = $topicslug.split('_')[1];
                        // console.log(slug)

                        if (valuesArray.includes(slug)) {
                            $thisitem.removeClass('hidden');
                        }
                        // console.log($topicslug)
  
                        // if ( $topicslug == $thisspan.attr('class') ) { $thisitem.removeClass('hidden'); }
                    });
                  });
                  
                  
                  
                });
                // console.log("postsArray", postsArray)
            console.log("selectedArr", selectedArr)
            // var selectedArr = []
            for (var index = 0; index < selectedArr.length; index++) {
                //       // Splitting each class into two parts, the taxonomy and its value, using the underscore '_' as a delimiter
                      var parts = selectedArr[index].split('_');
                //       // Storing the first part as the key and the second part as the value in the 'topicsObject'
                //     //   selectedArr.push(parts[0],  parts[1]])
                      partsArr.push(parts)
                      console.log("parts", parts)
                  }

                console.log("partsArr", partsArr)
                  
                var filterCriteria = {
                  'energy-analysis': [],
                  'n-a': [],
                  'operations': [],
                  'planning': [],
                  'safety': [],
                  'before-and-after': [],
                  'bike-ped': [],
                  'commercial-vehicle': [],
                  'corridor-analysis': [],
                  'emissions': [],
                  'equity': [],
                  'ev': [],
                  'o-d': [],
                  'parking-study': [],
                  'regional-analysis': [],
                  'special-event-study': [],
                  'tourism': [],
                  'traffic-signal-analysis': [],
                  'transit': [],
                  'trip-generation': [],
                  'modeled': [],
                  'platform': [],
                  'raw': [],
                  'transformed': [],
                  'high': [],
                  'low': [],
                  'medium': [],
                  'combination': [],
                  'counts': [],
                  'gps': [],
                  'lbs': [],
                  'airsage': [],
                  'foursquare': [],
                  'geotab': [],
                  'here-mobileye': [],
                  'here-waze': [],
                  'inrix': [],
                  'inrix-airsage': [],
                  'inrix-atri': [],
                  'inrix-moonshadow': [],
                  'inrix-ritis': [],
                  'mobileye': [],
                  'otonomo': [],
                  'quadrant': [],
                  'replica': [],
                  'safegraph': [],
                  'streetlight-data': [],
                  'wejo': [],
                  'wejo-moonshadow': [],
                  'corridor': [],
                  'metropolitan': [],
                  'urban': []
                };
//    console.log("selectedArr", selectedArr);
                  // Update filterCriteria based on additionalCriteria
                  partsArr.forEach(function(criteriaArray) {
                    var key = criteriaArray[0];
                    var value = criteriaArray[1];
                    
                    if (filterCriteria.hasOwnProperty(key)) {
                      filterCriteria[key].push(value);
                    }
                  });
                  
                  console.log(filterCriteria);
                  
                  
                  
                  
                  
                  
                  // Function to check if a data entry meets the criteria for a specific category
                  function meetsCategoryCriteria(dataEntry, categoryCriteria) {
                    if (Object.keys(categoryCriteria).length === 0) {
                      return true; // No criteria, so all entries pass
                    }
                    
                    return Object.entries(categoryCriteria).every(function(entry) {
                      var key = entry[0];
                      var values = entry[1];
                      
                      if (values.length === 0) {
                        return true; // Empty criteria array, so this criterion is not used for filtering
                      }
                      
                      return values.includes(dataEntry[key]);
                    });
                  }
                  
                  // Filter the data based on the criteria
                  var filteredData = postsArray.filter(function(entry) {
                    return meetsCategoryCriteria(entry, filterCriteria);
                  });
                  console.log("filteredData", filteredData);

                // console.log(selectedObj);
                // console.log("When his gang have grown up to adulthood, they perform a similarly elaborate heist on a group of bank robbers who have stolen several briefcases of cash. They succeed in stealing the cash, and the video concludes with the gang's leader leaving one of the cases with the ice-cream man, walking away happily eating the same ice cream.")
  
            
            });

  
        var $topicsSelectall = $('.sidebar .topics h2 span.select-all');
        var $topicsDeselectall = $('.sidebar .topics h2 span.deselect-all');
  
        $topicsSelectall.on('click', function() {
            showAll();
            $(this).hide();
            $(this).parent().find('.deselect-all').show();
            $topics.each(function() {
                $thistopic = $(this);
                if (!$thistopic.hasClass('selected')) {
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
                if ($thistopic.hasClass('selected')) {
                    $thistopic.removeClass('selected');
                }
            });
        });
    }
  
    connectTaxesWithResources();
  
  });
  
  
  // posts
  // var dataArr = [{
  //       "application-type-i": "operations",
  //       "application-type-ii": "special-event-study",
  //       "associated-group": "use-case",
  //       "data-aggregation": "raw",
  //       "data-science-skill": "low",
  //       "data-source": "gps",
  //       "data-vendor": "wejo-moonshadow",
  //       "geography": "regional"
  //   },
  //   {
  //       "application-type-i": "operations",
  //       "application-type-ii": "special-event-study",
  //       "associated-group": "use-case",
  //       "data-aggregation": "raw",
  //       "data-science-skill": "low",
  //       "data-source": "gps",
  //       "data-vendor": "wejo-moonshadow",
  //       "geography": "regional"
  //   },
  // ];
  
  
  // // Define the filtering criteria
  // var filterCriteria = {
  //   "application-type-i": ["operations"],
  //   "application-type-ii": ["special-event-study"],
  //   "associated-group": ["use-case"],
  //   "data-aggregation": ["raw"],
  //   "data-science-skill": ["low"],
  //   "data-source": ["gps"],
  //   "data-vendor": ["wejo-moonshadow"],
  //   "geography": ["regional"]
  // };
  
  // function filterPosts() {
  //   // Function to check if a data entry meets the criteria for a specific category
  //   function meetsCategoryCriteria(dataEntry, categoryCriteria) {
  //       return Object.entries(categoryCriteria).every(([key, values]) => values.includes(dataEntry[key]));
  //   }
  
  //   // Filter the data based on the criteria
  //   var filteredData = dataArr.filter(entry => meetsCategoryCriteria(entry, filterCriteria));
  
  // }
  
  // console.log(filteredData);