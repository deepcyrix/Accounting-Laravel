<script type="text/javascript">
  $(window).on('hashchange', function() {
      if (window.location.hash) {
          var pageNum = window.location.hash.replace('#', '');
          var page = 'page=' + pageNum;
          
          // if(window.location.href.includes('?search=')){
          if(window.location.href.includes('?')){
            var search = window.location.href.split('?')[1]; //search=sample#2
            search = search.split('#')[0];// search=sample
            page = search + '&page=' + pageNum; //search=sample&page=2
          }
          
          if (pageNum == Number.NaN || pageNum <= 0) {
              return false;
          }else{
              getData(page,pageNum);
          }
      }
  });
  
  $(document).ready(function()
  {
    $(document).on('click', '.pagination a',function(event)
    {
      event.preventDefault();
      $('li').removeClass('active');
      $(this).parent('li').addClass('active');
      var myurl = $(this).attr('href');
      var page=$(this).attr('href').split('?')[1]; // page=1
      var pageNum=$(this).attr('href').split('page=')[1]; // ex. 1
      getData(page,pageNum);
    });
  });

  function getData(page,pageNum){
    url = '?' + page; //ex. organizations?page=1 or ?search=sample&page=2
    console.log(url);
    $.ajax(
    {
      url: url,
      type: "get",
      datatype: "html"
    }).done(function(data){
      $("#tag_container").empty().html(data);
      location.hash = pageNum; //#1 in url
    }).fail(function(jqXHR, ajaxOptions, thrownError){
      alert('No response from server');
    });
  }
</script>