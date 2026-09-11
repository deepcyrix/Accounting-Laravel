<script type="text/javascript">
  $(document).ready(function() {
    initTooltips();
    // loadPageFromHash();

    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        var pageUrl = new URL($(this).attr('href'), window.location.href);
        var pageNum = pageUrl.searchParams.get('page');
        getData('page=' + pageNum, pageNum);
    });
});

function loadPageFromHash() {
    var hash = window.location.hash;
    var currentUrl = window.location.pathname + window.location.search;
    var storedUrl = sessionStorage.getItem('lastVisitedUrl');
    var storedPage = sessionStorage.getItem('lastVisitedPage');

    // Check if the current URL contains '?search, sort, daterange, and status'
    if (
      currentUrl.includes('search') ||
      currentUrl.includes('sort') ||
      currentUrl.includes('daterange') ||
      currentUrl.includes('status')
    ) {
        // Clear session storage values if the any values is detected
        sessionStorage.removeItem('lastVisitedUrl');
        sessionStorage.removeItem('lastVisitedPage');
        return;
    }

    if (hash && storedUrl === currentUrl && storedPage === null) {
        var pageNum = parseInt(hash.replace('#', ''));
        if (!isNaN(pageNum) && pageNum > 0) {
            getData('page=' + pageNum, pageNum);
        }
    } else if (storedPage !== null && storedUrl === currentUrl) {
        getData('page=' + storedPage, storedPage);
    } else {
        getData('page=1', 1);
    }
}

function initTooltips() {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
        if (!el._tooltip) {
            el._tooltip = new bootstrap.Tooltip(el);
        }
    });
}

function getData(page, pageNum) {
    // Retains the previous query parameters when loading on an ajax call.
    var { origin, pathname, search } = window.location;
    var searchParams = new URLSearchParams(search);
    searchParams.set("page", pageNum);
    var paramsString = searchParams.toString().replace(/%2f/gi, "/");
    var url = `${origin}${pathname}?${paramsString}`;

    $.ajax({
        url: url,
        type: "get",
        datatype: "html"
    }).done(function(data) {
        $("#tag_container").empty().html(data);
        initTooltips();
        window.location.hash = pageNum; // Update hash to indicate current page
        sessionStorage.setItem('lastVisitedUrl', window.location.pathname + window.location.search); // Store current URL in session storage
        sessionStorage.setItem('lastVisitedPage', pageNum); // Store page number in session storage
    }).fail(function(jqXHR, ajaxOptions, thrownError) {
        alert('No response from server');
    });
}
</script>
