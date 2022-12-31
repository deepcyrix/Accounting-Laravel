<p>Hi User,</p>
<br>
<p>
    This {{$details->user->full_name}} has replied to the query {{$details->queries->query}}
</p>

<p>
    <a href="{{$details->user->type == 'clientend' ? route('deep.queries.show', $details->queries->uuid) : ($details->is_approved == true ? route('portal.queries.show', $details->queries->uuid) : route('deep.replies.index'))}}">
        Click here to</a> to view the query and response
</p>