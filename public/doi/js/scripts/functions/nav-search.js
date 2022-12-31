
  $.ajaxSetup({ cache: false });
  var $html = $("html")
  var $body = $("body")
  var assetPath = '../../../';
  if ($body.attr('data-framework') === 'laravel') {
    var assetPath = $('html').attr('data-asset-path');
    // console.log(assetPath)
  }
  var $filename = $(".search-input input").data("search")

  $('#search-open').click(function(){
    $('#search-con').removeClass('d-none')
  })

  $('#search-close').click(function(){
    $('#search-con').addClass('d-none')
  })


  $('.overlay').click(function(){
    $(".page").removeClass("show-overlay")
    $(".nav-search-container").addClass("d-none")
    $(".search-input .search").val("")
    $(".search-input .search").blur()
    $(".search-list").addClass("d-none") 
  })

  // Filter
  $(".search-input .search").on("keyup", function (e) {
    if(e.keyCode !== 38 && e.keyCode !== 40 && e.keyCode !== 13){
         //on esc press
        if (e.keyCode == 27) {
          $(".page").removeClass("show-overlay")
          $(".nav-search-container").addClass("d-none")
          $(".search-input .search").val("")
          $(".search-input .search").blur()
          $(".search-list").addClass("d-none") 
        }
        // Define variables
        var value = $(this).val().toLowerCase(), //get values of input on keyup
          activeClass = "",
          bookmark = false,
          liList = $("ul.search-list li") // get all the list items of the search
        liList.remove()
      // If input value is blank
      if (value != "") {
        $(".page").addClass("show-overlay")
        $(".search-list").removeClass("d-none")
        
        var $startList = "",
          $otherList = "",
          $htmlList = "",
          $activeItemClass = "",
          $bookmarkIcon = "",
          a = 0

        // getting json data from file for search results
        $.getJSON(assetPath + "doi/" + $filename + ".json", function (data) {
          for (var i = 0; i < data.listItems.length; i++) {
            // Search list item start with entered letters and create list
            if (data.listItems[i].name.toLowerCase().indexOf(value) == 0 && a < 10) {
              if (a === 0) {
                $activeItemClass = "current_item"
              } else {
                $activeItemClass = ""
              }
              $startList += `
              <li class="list-group-item `+$activeItemClass+`">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span><i class="`+data.listItems[i].icon+`"></i></span>
                  </div>
                  <div class="col text-truncate">
                    <a class="text-body d-block" href="`+assetPath+``+data.listItems[i].url +`">  
                      <span>`+data.listItems[i].name+`</span> 
                    </a>
                  </div
                </div>
              </li>`
              a++
            }
          }
          
          if ($startList == "" && $otherList == "") {
            $otherList =
            `
              <li class="list-group-item">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span><i class="ti ti-alert-circle"></i></span>
                  </div>
                  <div class="col text-truncate">
                    <a class="text-body d-block" href="#">  
                      <span>No Items Found</span> 
                    </a>
                  </div
                </div>
              </li>`
          }

          $htmlList = $startList.concat($otherList) // merging start with and other list
          $("ul.search-list").html($htmlList) // Appending list to <ul>
        })
      }
      else{
        // if search input blank, hide overlay
        if ($(".page").hasClass("show-overlay")) { 
            $(".page").removeClass("show-overlay")
          }
          // If filter box is empty
          if ($(".search-list").hasClass("search-list")) {
            $(".search-list").addClass("d-none")
          }
      }
      
    }
  })
