$(function () {
    var pusher = new Pusher(pusherKey, {
            cluster: 'ap1',
            forceTLS: false,
            wsHost: window.location.hostname,
            wsPort: 6001,
        });
    var channel = pusher.subscribe('Thread');
    channel.bind('ReplyToQueryEvent', function(e) {
        alert('success');
        $('#replies').append(`
        <div class="card-body">
                        <div class="row">
                          <div class="col-1">
                            <span class="avatar">EP</span>
                          </div>
                          <div class="col-11 mt-2">
                            <h4 class="mb-0 pb-0">`+e.data.username+`</h4>
                          </div>
                        </div>
                        <div style="margin-left: 9%">
                          <p>
                            `+e.data.content+`
                          </p>
                          <span style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="LIKE"><i class="ti ti-thumb-up fs-2"></i></span>

                          <small>1hour Ago</small>
                        </div>

                    </div>
        `);
        $('#reply_create').val('');
        var repliesDiv = document.querySelector('#replies');
        repliesDiv.scrollTop = repliesDiv.scrollHeight;
        // window.location.reload();
    });
});