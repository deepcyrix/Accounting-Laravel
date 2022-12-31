/**
 * jsTree
 */

'use strict';

$(function () {

    var theme = $('html').hasClass('light-style') ? 'default' : 'default-dark',
      cfiCategTree = $('#tree-cfinflows-categories'),
      cfoCategTree = $('#tree-cfoutflows-categories'),
      treeSearch = $('#tree-search');

  // CashFlow Category Tree
  // --------------------------------------------------------------------
  if (cfiCategTree.length) {

    cfiCategTree.jstree({
      core: {
        themes: {
          // name: 'proton',
          'responsive': true,
          'icons': false,
          'variant' : 'large'
        }, 
        check_callback: true,
        data: {
          url: assetsPath + 'doi/json/cashpos-categories.json',
          dataType: 'json',
          data: function (node) {
            return {
              id: node.id
            };
          }
        },
        strings: {  
          new_node: "HI!",  
        }  
      },

      plugins: [
        'types', 
        'state', 
        'dnd', 
        'wholerow', 
        'search', 
        'contextmenu', 
        'unique',
        'checkbox'
      ],
      types: {
        types: {
            default: {
              icon: 'ti ti-folder'
            },
            html: {
              icon: 'ti ti-brand-html5 text-danger'
            },
            css: {
              icon: 'ti ti-brand-css3 text-info'
            },
            img: {
              icon: 'ti ti-photo text-success'
            },
            js: {
              icon: 'ti ti-brand-javascript text-warning'
            }
          } 
      },
      search: {
        show_only_matches: true,
      },
      checkbox: {
        visible: false
      }
    });
  }

  // Search
  //---------------------------------------------
  var to = false;
  treeSearch.keyup(function () {
    if(to) { clearTimeout(to); }
    to = setTimeout(function () {
      var v = treeSearch.val();
      cfiCategTree.jstree(true).search(v);
    }, 250);
  });

  $("#search-contains").click( function() {

  });

  $("#search-exactmatch").click( function() {

  });

  // Checkboxes toggle
  //----------------------------------------------
  $("a#toggle-checkbox").click( function() {
    cfiCategTree.jstree(true).toggle_checkboxes();
  });
  // Hover states
  // $('#container').on('ready.jstree', function () {
  //   $('#container').off('click.jstree', '.jstree-anchor');
  // });
  // $('#container').bind('hover_node.jstree', function (e, data) {
  //     $('#' + data.node.id + '_my').show();
  // });
  // $('#container').bind('dehover_node.jstree', function (e, data) {
  //     $('#' + data.node.id + '_my').hide();
  // });

  // Collapse/Expand Tree
  //----------------------------------------------
  $('#collapse-tree').click( function() {
     cfiCategTree.jstree('close_all');
  });
  $('#expand-tree').click( function() {
     cfiCategTree.jstree('open_all');
  });

  $('#add-main').on('click', function() {
    // cfiCategTree.jstree().create_node('#', {
    //   "id": "5",
    //   "text": "Parent"
    // }, "last", function() {
    //   alert("Parent created");
    // });

    cfiCategTree.jstree().create_node('#', {'id' : '5', 'text' : 'PARENT'}, 'last'); 
  });

});