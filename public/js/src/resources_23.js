// jQuery(document).ready(function($) {
//     // 'use strict';

//     function toggleResources() {
//         // $('.format-group').hide();
//         $('.content-area').before('<p class="toggle-all"><span class="showall">Show</span><span class="hideall">Hide</span> All</p>');

//         var $toggleall = $('.toggle-all');
//         var $contentblocks = $('.format-group');
//         $toggleall.on('click', function() {
//             $(this).toggleClass('collapsed');
//             $contentblocks.slideToggle(200, function() {
//                 $header = $(this).prev();
//                 $header.each(function() {
//                     $(this).toggleClass('collapsed');
//                 });
//             });
//         });

//         function hideAll() {
//             $items = $('.item');
//             $items.each(function() {
//                 $(this).addClass('hidden');
//             });
//         }

//         function showAll() {
//             $items = $('.item');
//             $items.each(function() {
//                 $(this).removeClass('hidden');
//             });
//         }

//         $headers = $('.resources h3');
//         $headers.on('click', function() {
//             $header = $(this);
//             $content = $header.next();
//             $content.slideToggle(200, function() {
//                 $header.toggleClass('collapsed');
//             });
//         });
//         $topicHeaders = $('.topics-header');
//         $topicHeaders.on('click', function() {
//             $topicHeader = $(this);
//             $content = $topicHeader.next();
//             $content.slideToggle(200, function() {
//                 $topicHeader.toggleClass('collapsed');
//             });
//         });
//     }

//     toggleResources();


//     function connectTaxesWithResources() {
//         var $items = $('.item');

//         function hideAll(items) {
//             items = $('.item');
//             items.each(function() {
//                 $(this).addClass('hidden');
//             });
//         }

//         function showAll(items) {
//             items = $('.item');
//             items.each(function() {
//                 $(this).removeClass('hidden');
//             });
//         }
//         var partsslug;
//         var $topics = $('.sidebar .topics li');
//         var topicsArr = [];

//         $topics.each(function() {
//           var classAttribute = $(this).attr('class').trim();
//           if (classAttribute) {
//             var x = []
//             x.push(classAttribute.split('_'));
//             var individualClasses = x[0][0];
            
//             topicsArr = topicsArr.concat(individualClasses);
//           }
//         });
        
//         $topics.on('click', function() {
//             $clicked = $(this);
//             $clicked.toggleClass('selected');
//             $topicsSelected = $('.sidebar .topics li.selected');
//             $items.each(function() {
//                 $(this).addClass('hidden');
//             });

//             if ($topicsSelected.length == 0) {
//                 $items.each(function() {
//                     $(this).removeClass('hidden');
//                 });
//             }
//             var selectedArr = []
//             var postsArray = []
//             var partsArr = []


//             $topicsSelected.each(function() {
//                 var $thistopic = $(this);
//                 $topicslug = $thistopic.attr('class').replace(' selected', '');
//                 selectedArr.push($topicslug)
//                 $items.each(function() {
//                     $thisitem = $(this);
//                     $itemspans = $thisitem.find('span');
//                     $itemspans.each(function() {
//                         $thisspan = $(this);
//                         var classesArray = $itemspans.attr('class').split(' ');
//                         var topicsObject = {};
//                         for (var index = 0; index < classesArray.length; index++) {
//                             var parts = classesArray[index].split('_');
//                             topicsObject[parts[0]] = parts[1];
//                         }
//                         postsArray.push([$thisitem, topicsObject]);

//                         var valuesArray = [];
//                         for (var key in topicsObject) {
//                             if (topicsObject.hasOwnProperty(key)) {
//                                 valuesArray.push(topicsObject[key]);
//                             }
//                         }
//                         var slug = $topicslug.split('_')[1];
//                         if (valuesArray.includes(slug)) {
//                             // $thisitem.removeClass('hidden');
//                         }
//                     });
//                 });



//             });
//             addSelectedCategories(selectedArr, partsArr);

//             function createObjectWithEmptyArrays(keysArray) {
//                 var result = {};
              
//                 for (var i = 0; i < keysArray.length; i++) {
//                   var key = keysArray[i];
//                   result[key] = [];
//                 }
              
//                 return result;
//               }

//               var filterCriteria = createObjectWithEmptyArrays(topicsArr);



//             addSelectedToFilterCriteria(partsArr, filterCriteria);
          
//             function meetsCategoryCriteria(postObjectArray, categoryCriteria) {
//                 if (Object.keys(categoryCriteria).length === 0) {
//                     return true;
//                 }
//                 return Object.entries(categoryCriteria).every(function(entry) {
//                     var key = entry[0];
//                     var values = entry[1];
//                     if (values.length === 0) {
//                         return true;
//                     }
//                     return values.includes(postObjectArray[key]);
//                 });
//             }

//             var filteredData = postsArray.filter(function(entry) {
//                 return meetsCategoryCriteria(entry[1], filterCriteria);
//             });

//             filteredData.map(function(item) {
//                 if (item[0]) {
//                    item[0].removeClass('hidden');
//                 }
//             });



//         });


//         var $topicsSelectall = $('.sidebar .topics h2 span.select-all');
//         var $topicsDeselectall = $('.sidebar .topics h2 span.deselect-all');

//         $topicsSelectall.on('click', function() {
//             showAll($items);
//             $(this).hide();
//             $(this).parent().find('.deselect-all').show();
//             $topics.each(function() {
//                 $thistopic = $(this);
//                 if (!$thistopic.hasClass('selected')) {
//                     $thistopic.addClass('selected');
//                 }
//             });
//         });

//         $topicsDeselectall.on('click', function() {
//             hideAll($items);
//             $(this).hide();
//             $(this).parent().find('.select-all').show();
//             $topics.each(function() {
//                 $thistopic = $(this);
//                 if ($thistopic.hasClass('selected')) {
//                     $thistopic.removeClass('selected');
//                 }
//             });
//         });
//     }

//     connectTaxesWithResources();

// });



// function addSelectedToFilterCriteria(partsArr, filterCriteria) {
//     partsArr.forEach(function(criteriaArray) {
//         var key = criteriaArray[0];
//         var value = criteriaArray[1];

//         if (filterCriteria.hasOwnProperty(key)) {
//             filterCriteria[key].push(value);
//         }
//     });
// }

// function addSelectedCategories(selectedTaxValue, splitPartsArr) {
//     for (var index = 0; index < selectedTaxValue.length; index++) {
//         var parts = selectedTaxValue[index].split('_');
//         splitPartsArr.push(parts);
//     }
// }
