<script type="text/javascript">
  $(document).ready(function () {
        $('#btn-openSidebar').on('click', function () {
            $('.navbar-vertical, #content').addClass('active');
            $(this, '#hover-menu').hide();
            localStorage.setItem('sidebarMenuState', 'open');
        });

        if (localStorage.getItem('sidebarMenuState') == 'open') {
            $('.navbar-vertical, #content').addClass('active');
            // remove transitions\
            $('#btn-openSidebar').hide();
        }

        $('#btn-closeSidebar').on('click', function () {
            $('.navbar-vertical, #content').removeClass('active');
            $('#btn-openSidebar').show();
            localStorage.setItem('sidebarMenuState', 'close');
        });

        if (localStorage.getItem('sidebarMenuState') == 'close') {
            $('.navbar-vertical, #content').removeClass('active');
            $('#btn-openSidebar').show();
        }
    });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/structure/sidemenu-js.blade.php ENDPATH**/ ?>